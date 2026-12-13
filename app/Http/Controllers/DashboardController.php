<?php

namespace App\Http\Controllers;

use App\Models\Akreditasi;
use App\Models\ArsipUtama;
use App\Models\Dosen;
use App\Models\DocumentTag;
use App\Models\Kurikulum;
use App\Models\LpjKepanitiaan;
use App\Models\Mahasiswa;
use App\Models\Pedoman;
use App\Models\Pegawai;
use App\Models\ProgramStudi;
use App\Models\SkKepanitiaan;
use App\Models\SopAkademik;
use App\Models\SuratAkademik;
use App\Models\SuratAktif;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Models\Wasdalbin;
use App\Services\AutoApproveSuratService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Dashboard menyesuaikan isi dengan peran pengguna:
     * - Mahasiswa       : status & riwayat pengajuan surat miliknya.
     * - Admin           : pusat kendali (antrian surat, tren, arsip, data master).
     * - Staf/Pengelola  : widget sesuai hak akses (antrian surat dan/atau arsip miliknya).
     */
    public function index()
    {
        app(AutoApproveSuratService::class)->runIfDue();

        $user = auth()->user()->loadMissing('role');
        $roleName = $user->role->nama_role ?? '';

        $isMahasiswa = $user->is_mahasiswa;
        $isAdmin = !$isMahasiswa && (
            $user->is_superadmin
            || $user->is_admin
            || str_contains(strtoupper($roleName), 'ADMIN')
            || Gate::check('admin_view')
        );

        $data = [
            'title' => 'Dashboard',
            'roleName' => $roleName,
            'isMahasiswa' => $isMahasiswa,
            'isAdmin' => $isAdmin,
            'greeting' => $this->greeting(),
            'today' => now()->locale('id'),
            'tahunAkademikAktif' => TahunAkademik::latest()->value('tahun_akademik'),
        ];

        if ($isMahasiswa) {
            return view('layouts.dashboard.index', $data + $this->mahasiswaData($user));
        }

        $canAktif = $isAdmin || Gate::check('surat_aktif_view');
        $canAkademik = $isAdmin || Gate::check('surat_akademik_view');
        $data['canSurat'] = $canAktif || $canAkademik;
        $data['canAktif'] = $canAktif;
        $data['canAkademik'] = $canAkademik;
        $data['canProcessAktif'] = $isAdmin || $user->is_staffbaak || Gate::check('surat_aktif_edit');
        $data['canProcessAkademik'] = $isAdmin || $user->is_staffbaak || Gate::check('surat_akademik_edit');

        if ($data['canSurat']) {
            $data += $this->suratData($canAktif, $canAkademik);
        }

        $data += $this->arsipData($user, $isAdmin);

        if ($isAdmin) {
            $data['masterData'] = [
                ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'fa-users', 'route' => 'users.index'],
                ['label' => 'Mahasiswa', 'value' => Mahasiswa::count(), 'icon' => 'fa-user-graduate', 'route' => 'mahasiswa.index'],
                ['label' => 'Dosen', 'value' => Dosen::count(), 'icon' => 'fa-chalkboard-user', 'route' => 'dosen.index'],
                ['label' => 'Pegawai', 'value' => Pegawai::count(), 'icon' => 'fa-id-badge', 'route' => 'pegawai.index'],
            ];
            $data += $this->rekapSemesterData();
        }

        return view('layouts.dashboard.index', $data);
    }

    private function greeting(): string
    {
        $hour = (int) now()->format('G');

        return match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }

    private function hasAkademikStatus(): bool
    {
        static $has;

        return $has ??= Schema::hasColumn('surat_akademiks', 'status');
    }

    /* ------------------------------------------------------------------
     |  SURAT (Admin & staf pemroses)
     * ------------------------------------------------------------------ */

    private function suratData(bool $canAktif, bool $canAkademik): array
    {
        $canAkademik = $canAkademik && $this->hasAkademikStatus();
        $now = now();
        $startThisMonth = $now->copy()->startOfMonth();
        $startLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        // Pengajuan pending yang auto-approve dalam < 24 jam ke depan
        $nearDeadline = $now->copy()->subDays(AutoApproveSuratService::AUTO_APPROVE_DAYS - 1);

        $sources = array_filter([
            'aktif' => $canAktif ? SuratAktif::class : null,
            'akademik' => $canAkademik ? SuratAkademik::class : null,
        ]);

        $status = ['pending' => 0, 'diterima' => 0, 'ditolak' => 0];
        $thisMonth = 0;
        $lastMonth = 0;
        $todayCount = 0;
        $nearDeadlineCount = 0;

        foreach ($sources as $model) {
            $counts = $model::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            foreach ($status as $key => $value) {
                $status[$key] += (int) ($counts[$key] ?? 0);
            }
            $thisMonth += $model::where('created_at', '>=', $startThisMonth)->count();
            $lastMonth += $model::whereBetween('created_at', [$startLastMonth, $startThisMonth])->count();
            $todayCount += $model::whereDate('created_at', $now->toDateString())->count();
            $nearDeadlineCount += $model::where('status', 'pending')->where('created_at', '<=', $nearDeadline)->count();
        }

        $total = array_sum($status);
        $decided = $status['diterima'] + $status['ditolak'];

        return [
            'suratStats' => [
                'status' => $status,
                'total' => $total,
                'thisMonth' => $thisMonth,
                'lastMonth' => $lastMonth,
                'growth' => $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100) : null,
                'today' => $todayCount,
                'nearDeadline' => $nearDeadlineCount,
                'approvalRate' => $decided > 0 ? round($status['diterima'] / $decided * 100) : null,
            ],
            'antrianSurat' => $this->antrianSurat($canAktif, $canAkademik),
            'trenBulanan' => $this->trenBulanan($canAktif, $canAkademik),
            'topProdi' => $this->topProdi($canAktif, $canAkademik),
            'autoApproveDays' => AutoApproveSuratService::AUTO_APPROVE_DAYS,
        ];
    }

    /**
     * Pengajuan pending, paling lama di atas (paling mendesak).
     */
    private function antrianSurat(bool $canAktif, bool $canAkademik): Collection
    {
        $limit = 8;
        $items = collect();

        if ($canAktif) {
            SuratAktif::with(['users:id,name', 'programStudi:id,program_studi'])
                ->where('status', 'pending')->oldest()->take($limit)->get()
                ->each(fn ($s) => $items->push([
                    'jenis' => 'aktif',
                    'label' => 'Surat Keterangan Aktif',
                    'detail' => 'Semester ' . $s->semester,
                    'nama' => $s->users?->name ?? '-',
                    'npm' => $s->npm,
                    'prodi' => $s->programStudi?->program_studi,
                    'created_at' => $s->created_at,
                    'show_url' => route('suratAktif.show', $s),
                    'status_url' => route('suratAktif.quickStatus', $s),
                ]));
        }

        if ($canAkademik) {
            SuratAkademik::with(['user:id,name', 'programStudi:id,program_studi'])
                ->where('status', 'pending')->oldest()->take($limit)->get()
                ->each(fn ($s) => $items->push([
                    'jenis' => 'akademik',
                    'label' => 'Surat Akademik',
                    'detail' => $s->permohonan ?: 'Layanan akademik',
                    'nama' => $s->user?->name ?? '-',
                    'npm' => $s->npm,
                    'prodi' => $s->programStudi?->program_studi,
                    'created_at' => $s->created_at,
                    'show_url' => route('suratAkademik.show', $s),
                    'status_url' => route('suratAkademik.quickStatus', $s),
                ]));
        }

        $deadlineHours = AutoApproveSuratService::AUTO_APPROVE_DAYS * 24;

        return $items
            ->sortBy(fn ($i) => $i['created_at']?->getTimestamp() ?? 0)
            ->take($limit)
            ->map(function ($i) use ($deadlineHours) {
                $ageHours = $i['created_at'] ? (int) $i['created_at']->diffInHours(now()) : 0;
                $i['age_label'] = $i['created_at']?->locale('id')->diffForHumans() ?? '-';
                $i['sla'] = match (true) {
                    $ageHours >= $deadlineHours - 24 => 'danger',
                    $ageHours >= 24 => 'warning',
                    default => 'normal',
                };

                return $i;
            })
            ->values();
    }

    /**
     * Jumlah pengajuan per bulan selama 12 bulan terakhir.
     */
    private function trenBulanan(bool $canAktif, bool $canAkademik): array
    {
        $start = now()->subMonthsNoOverflow(11)->startOfMonth();
        $months = collect(range(0, 11))->map(fn ($i) => $start->copy()->addMonthsNoOverflow($i));

        $countByMonth = function (string $model) use ($start) {
            return $model::where('created_at', '>=', $start)
                ->get(['created_at'])
                ->countBy(fn ($row) => $row->created_at->format('Y-m'));
        };

        $aktif = $canAktif ? $countByMonth(SuratAktif::class) : collect();
        $akademik = $canAkademik ? $countByMonth(SuratAkademik::class) : collect();

        return [
            'labels' => $months->map(fn (Carbon $m) => $m->locale('id')->translatedFormat('M y'))->all(),
            'aktif' => $canAktif ? $months->map(fn ($m) => (int) ($aktif[$m->format('Y-m')] ?? 0))->all() : null,
            'akademik' => $canAkademik ? $months->map(fn ($m) => (int) ($akademik[$m->format('Y-m')] ?? 0))->all() : null,
        ];
    }

    /**
     * Lima program studi dengan pengajuan terbanyak dalam 12 bulan terakhir.
     */
    private function topProdi(bool $canAktif, bool $canAkademik): Collection
    {
        $since = now()->subYear();
        $totals = collect();

        foreach (array_filter([$canAktif ? SuratAktif::class : null, $canAkademik ? SuratAkademik::class : null]) as $model) {
            $model::where('created_at', '>=', $since)
                ->selectRaw('program_studi_id, COUNT(*) as total')
                ->groupBy('program_studi_id')
                ->pluck('total', 'program_studi_id')
                ->each(fn ($total, $id) => $totals->put($id, ($totals[$id] ?? 0) + (int) $total));
        }

        $top = $totals->sortDesc()->take(5);
        $names = ProgramStudi::whereKey($top->keys())->pluck('program_studi', 'id');
        $max = max(1, (int) $top->max());

        return $top->map(fn ($total, $id) => [
            'nama' => $names[$id] ?? 'Tidak diketahui',
            'total' => $total,
            'persen' => round($total / $max * 100),
        ])->values();
    }

    /* ------------------------------------------------------------------
     |  ARSIP (Admin & pengelola arsip)
     * ------------------------------------------------------------------ */

    private function arsipModules(): array
    {
        return [
            ['label' => 'Arsip Utama', 'model' => ArsipUtama::class, 'perm' => 'arsip_utama', 'owner' => 'user_id', 'judul' => 'nama_arsip', 'route' => 'arsiputama', 'icon' => 'fa-box-archive', 'color' => '#00A551'],
            ['label' => 'SK Kepanitiaan', 'model' => SkKepanitiaan::class, 'perm' => 'sk_kepanitiaan', 'owner' => 'users_id', 'judul' => 'nama_dokumen', 'route' => 'skkepanitiaan', 'icon' => 'fa-file-signature', 'color' => '#2563eb'],
            ['label' => 'LPJ Kepanitiaan', 'model' => LpjKepanitiaan::class, 'perm' => 'lpj_kepanitiaan', 'owner' => 'users_id', 'judul' => 'nama_dokumen', 'route' => 'lpjkepanitiaan', 'icon' => 'fa-file-invoice', 'color' => '#0891b2'],
            ['label' => 'Kurikulum Prodi', 'model' => Kurikulum::class, 'perm' => 'kurikulum', 'owner' => 'users_id', 'judul' => 'nama_kurikulum', 'route' => 'kurikulum', 'icon' => 'fa-graduation-cap', 'color' => '#d97706'],
            ['label' => 'Pedoman', 'model' => Pedoman::class, 'perm' => 'pedoman', 'owner' => 'users_id', 'judul' => 'nama_pedoman', 'route' => 'pedoman', 'icon' => 'fa-book', 'color' => '#7c3aed'],
            ['label' => 'SOP Akademik', 'model' => SopAkademik::class, 'perm' => 'sop_akademik', 'owner' => 'users_id', 'judul' => 'nama_sop', 'route' => 'sopakademik', 'icon' => 'fa-list-check', 'color' => '#db2777'],
            ['label' => 'Wasdalbin', 'model' => Wasdalbin::class, 'perm' => 'wasdalbin', 'owner' => 'users_id', 'judul' => 'nama_wasdalbin', 'route' => 'wasdalbin', 'icon' => 'fa-clipboard-check', 'color' => '#475569'],
            ['label' => 'Akreditasi', 'model' => Akreditasi::class, 'perm' => 'akreditasi', 'owner' => 'users_id', 'judul' => 'nama_dokumen', 'route' => 'akreditasi', 'icon' => 'fa-award', 'color' => '#ca8a04'],
        ];
    }

    private function arsipData(User $user, bool $isAdmin): array
    {
        $startThisMonth = now()->startOfMonth();
        $modules = collect($this->arsipModules())
            ->filter(fn ($m) => Gate::check($m['perm'] . '_view'))
            ->filter(fn ($m) => Schema::hasTable((new $m['model'])->getTable()))
            ->values();

        $arsipModules = collect();
        $recent = collect();
        $myUploads = 0;

        foreach ($modules as $m) {
            $base = fn () => $m['model'] === ArsipUtama::class
                ? ArsipUtama::query()->visibleTo($user)
                : $m['model']::query();

            $total = $base()->count();
            $baru = $base()->where('created_at', '>=', $startThisMonth)->count();
            $mine = $m['model']::where($m['owner'], $user->id)->count();
            $myUploads += $mine;

            $arsipModules->push($m + [
                'total' => $total,
                'baru' => $baru,
                'milik_saya' => $mine,
                'can_create' => Gate::check($m['perm'] . '_create'),
            ]);

            // Admin melihat unggahan terbaru dari semua orang; staf melihat unggahannya sendiri.
            $recentQuery = $isAdmin ? $base() : $m['model']::where($m['owner'], $user->id);
            $recentQuery->latest()->take(5)->get()->each(fn ($doc) => $recent->push([
                'judul' => strip_tags((string) ($doc->{$m['judul']} ?? '-')),
                'modul' => $m['label'],
                'icon' => $m['icon'],
                'color' => $m['color'],
                'pengunggah_id' => $doc->{$m['owner']},
                'created_at' => $doc->created_at,
                'url' => route($m['route'] . '.index'),
            ]));
        }

        $recent = $recent->sortByDesc(fn ($r) => $r['created_at']?->getTimestamp() ?? 0)->take(6)->values();
        $uploaderNames = User::whereKey($recent->pluck('pengunggah_id')->unique())->pluck('name', 'id');
        $recent = $recent->map(fn ($r) => $r + ['pengunggah' => $uploaderNames[$r['pengunggah_id']] ?? '-']);

        // Dokumen yang di-tag ke pengguna ini (belum dibaca dulu, lalu terbaru)
        $tagsQuery = DocumentTag::where('user_id', $user->id);
        $dokumenUntukSaya = (clone $tagsQuery)->with(['taggable', 'tagger:id,name'])
            ->orderByRaw('read_at IS NULL DESC')->latest()->take(6)->get()
            ->filter(fn ($t) => $t->taggable)
            ->map(fn ($t) => [
                'judul' => strip_tags((string) ($t->taggable->nama_arsip ?? $t->taggable->nama_dokumen ?? $t->taggable->nama_kurikulum ?? $t->taggable->nama_pedoman ?? $t->taggable->nama_sop ?? $t->taggable->nama_wasdalbin ?? 'Dokumen')),
                'modul' => $this->labelForModel($t->taggable_type),
                'oleh' => $t->tagger?->name ?? 'Pengguna',
                'unread' => is_null($t->read_at),
                'created_at' => $t->created_at,
                'url' => route('arsiputama.tags.open', $t),
            ])->values();

        return [
            'arsipModules' => $arsipModules,
            'arsipTotal' => $arsipModules->sum('total'),
            'arsipBaruBulanIni' => $arsipModules->sum('baru'),
            'arsipMilikSaya' => $myUploads,
            'arsipTerbaru' => $recent,
            'dokumenUntukSaya' => $dokumenUntukSaya,
            'tagBelumDibaca' => (clone $tagsQuery)->whereNull('read_at')->count(),
            'tagTotal' => (clone $tagsQuery)->count(),
        ];
    }

    private function labelForModel(string $class): string
    {
        return collect($this->arsipModules())->firstWhere('model', $class)['label'] ?? 'Arsip';
    }

    /* ------------------------------------------------------------------
     |  REKAP PER SEMESTER (Admin)
     * ------------------------------------------------------------------ */

    private function rekapSemesterData(): array
    {
        $hasAkademikStatus = $this->hasAkademikStatus();
        $yearsPaginated = TahunAkademik::latest()->paginate(5, ['*'], 'rekap_page');
        $rekapSemester = [];

        $gasalAkademikQuery = fn ($q) => $q->where('semester', 'LIKE', '%Ganjil%')
            ->orWhere('semester', 'LIKE', '%Gasal%')
            ->orWhere('semester', 'LIKE', '%I%')
            ->orWhere('semester', 'LIKE', '%III%')
            ->orWhere('semester', 'LIKE', '%V%')
            ->orWhere('semester', 'LIKE', '%VII%');

        $genapAkademikQuery = fn ($q) => $q->where('semester', 'LIKE', '%Genap%')
            ->orWhere('semester', 'LIKE', '%II%')
            ->orWhere('semester', 'LIKE', '%IV%')
            ->orWhere('semester', 'LIKE', '%VI%')
            ->orWhere('semester', 'LIKE', '%VIII%');

        foreach ($yearsPaginated as $tahun) {
            $y = $tahun->tahun_akademik;
            $startYear = explode('/', $y)[0];
            $endYear = explode('/', $y)[1] ?? $startYear;

            foreach ([
                'Gasal' => [['Gasal', 'Ganjil'], $startYear, $gasalAkademikQuery],
                'Genap' => [['Genap'], $endYear, $genapAkademikQuery],
            ] as $label => [$statusSemester, $year, $akademikScope]) {
                $aktif = SuratAktif::where('tahun_akademik', $y)->whereIn('status_semester', $statusSemester);
                $akademik = SuratAkademik::whereYear('created_at', $year)->where($akademikScope);

                $rekapSemester[] = [
                    'tahun' => $y,
                    'semester' => $label,
                    'aktif_pending' => (clone $aktif)->where('status', 'pending')->count(),
                    'aktif_diterima' => (clone $aktif)->where('status', 'diterima')->count(),
                    'akademik_pending' => $hasAkademikStatus ? (clone $akademik)->where('status', 'pending')->count() : 0,
                    'akademik_diterima' => $hasAkademikStatus ? (clone $akademik)->where('status', 'diterima')->count() : 0,
                ];
            }
        }

        return compact('yearsPaginated', 'rekapSemester');
    }

    /* ------------------------------------------------------------------
     |  MAHASISWA
     * ------------------------------------------------------------------ */

    private function mahasiswaData(User $user): array
    {
        $profil = $user->mahasiswa()->with('programStudi')->first();
        $days = AutoApproveSuratService::AUTO_APPROVE_DAYS;

        $riwayat = collect();

        SuratAktif::where('users_id', $user->id)->latest()->take(10)->get()
            ->each(fn ($s) => $riwayat->push([
                'jenis' => 'Surat Keterangan Aktif',
                'detail' => 'Semester ' . $s->semester . ($s->tahun_akademik ? ' · ' . $s->tahun_akademik : ''),
                'icon' => 'fa-id-card',
                'status' => strtolower((string) ($s->status ?: 'pending')),
                'created_at' => $s->created_at,
                'updated_at' => $s->updated_at,
                'show_url' => route('suratAktif.show', $s),
                'index_url' => route('suratAktif.index'),
            ]));

        SuratAkademik::where('users_id', $user->id)->latest()->take(10)->get()
            ->each(fn ($s) => $riwayat->push([
                'jenis' => 'Surat Akademik',
                'detail' => $s->permohonan ?: 'Layanan akademik',
                'icon' => 'fa-file-signature',
                'status' => strtolower((string) ($s->status ?: 'pending')),
                'created_at' => $s->created_at,
                'updated_at' => $s->updated_at,
                'show_url' => route('suratAkademik.show', $s),
                'index_url' => route('suratAkademik.index'),
            ]));

        $riwayat = $riwayat->sortByDesc(fn ($r) => $r['created_at']?->getTimestamp() ?? 0)->values();

        $terakhir = $riwayat->first();
        if ($terakhir && $terakhir['status'] === 'pending' && $terakhir['created_at']) {
            $terakhir['estimasi'] = $terakhir['created_at']->copy()->addDays($days)->locale('id');
        }

        return [
            'profil' => $profil,
            'pengajuanTerakhir' => $terakhir,
            'riwayatPengajuan' => $riwayat->take(6),
            'ringkasanPengajuan' => [
                'total' => $riwayat->count(),
                'pending' => $riwayat->where('status', 'pending')->count(),
                'diterima' => $riwayat->where('status', 'diterima')->count(),
                'ditolak' => $riwayat->where('status', 'ditolak')->count(),
            ],
            'autoApproveDays' => $days,
        ];
    }
}
