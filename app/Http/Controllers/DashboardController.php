<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dosen;
use App\Models\Pegawai;
use App\Models\Mahasiswa;
use App\Models\SuratAktif;
use App\Models\Wasdalbin;
use App\Models\SkKepanitiaan;
use App\Models\LpjKepanitiaan;
use App\Models\Kurikulum;
use App\Models\Pedoman;
use App\Models\SopAkademik;
use Illuminate\Http\Request;
use App\Models\SuratAkademik;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        app(\App\Services\AutoApproveSuratService::class)->runIfDue();

        $title = 'Dashboard';
        $user = auth()->user();
        $roleName = $user->role->nama_role ?? '';

        // Data Umum (Untuk Admin/Super Admin)
        $totalUser = User::count();
        $pegawai = Pegawai::count();
        $mahasiswa = Mahasiswa::count();
        $suratAkademikCount = SuratAkademik::count();
        $dosen = Dosen::count();

        // Data Arsip
        $skKepanitiaanCount = SkKepanitiaan::count();
        $lpjKepanitiaanCount = LpjKepanitiaan::count();
        $kurikulumCount = Kurikulum::count();
        $pedomanCount = Pedoman::count();
        $sopAkademikCount = SopAkademik::count();
        $wasdalbinCount = Wasdalbin::count();

        $hasAkademikStatus = Schema::hasColumn('surat_akademiks', 'status');

        // Statistik Surat (Gabungan Surat Aktif & Surat Akademik)
        $suratAktifpending = SuratAktif::where('status', 'pending')->count()
            + ($hasAkademikStatus ? SuratAkademik::where('status', 'pending')->count() : 0);
        $suratAktifDiterima = SuratAktif::where('status', 'diterima')->count()
            + ($hasAkademikStatus ? SuratAkademik::where('status', 'diterima')->count() : 0);
        $suratAktifDitolak = SuratAktif::where('status', 'ditolak')->count()
            + ($hasAkademikStatus ? SuratAkademik::where('status', 'ditolak')->count() : 0);

        // Dashboard Mahasiswa & User-specific (Sinkron antara Surat Aktif & Surat Akademik)
        $latestSuratAktif = SuratAktif::where('users_id', auth()->id())
            ->latest('updated_at')
            ->latest('id')
            ->first();
        $latestSuratAkademik = SuratAkademik::where('users_id', auth()->id())
            ->latest('updated_at')
            ->latest('id')
            ->first();

        $submissionCandidates = collect();

        if ($latestSuratAktif) {
            $submissionCandidates->push([
                'key' => 'aktif',
                'type' => 'Surat Keterangan Aktif',
                'status' => strtolower((string) ($latestSuratAktif->status ?: 'pending')),
                'timestamp' => $latestSuratAktif->updated_at ?? $latestSuratAktif->created_at,
                'created_at' => $latestSuratAktif->created_at,
                'show_url' => route('suratAktif.show', $latestSuratAktif),
                'index_url' => route('suratAktif.index'),
            ]);
        }

        if ($latestSuratAkademik) {
            $submissionCandidates->push([
                'key' => 'akademik',
                'type' => 'Surat Layanan Akademik',
                'status' => strtolower((string) ($latestSuratAkademik->status ?: 'pending')),
                'timestamp' => $latestSuratAkademik->updated_at ?? $latestSuratAkademik->created_at,
                'created_at' => $latestSuratAkademik->created_at,
                'show_url' => route('suratAkademik.show', $latestSuratAkademik),
                'index_url' => route('suratAkademik.index'),
            ]);
        }

        $sortedSubmissions = $submissionCandidates->sortByDesc(function ($item) {
            return $item['timestamp'] ? $item['timestamp']->getTimestamp() : 0;
        })->values();

        $latestSubmission = $sortedSubmissions->first();
        $otherSubmission = $sortedSubmissions->count() > 1 ? $sortedSubmissions->get(1) : null;
        
        // Data Khusus untuk Role Tertentu (Monitoring)
        $suratMenunggu = [];
        if (str_contains($roleName, 'APPROVAL')) {
            $suratMenunggu = SuratAktif::where('status', 'pending')->latest()->take(5)->get();
        } elseif (str_contains($roleName, 'TATA USAHA')) {
            $suratMenunggu = SuratAktif::latest()->take(5)->get();
        }

        // Data untuk grafik 5 tahun terakhir
        $currentYear = date('Y');
        $chartData = [];
        for ($i = 0; $i < 5; $i++) {
            $year = $currentYear - (4 - $i); // Menampilkan 5 tahun terakhir ke belakang
            $chartData[] = [
                'year' => $year,
                'pending' => SuratAktif::where('status', 'pending')->whereYear('created_at', $year)->count(),
                'diterima' => SuratAktif::where('status', 'diterima')->whereYear('created_at', $year)->count(),
                'ditolak' => SuratAktif::where('status', 'ditolak')->whereYear('created_at', $year)->count(),
                'akademik' => SuratAkademik::whereYear('created_at', $year)->count()
            ];
        }

        // Rekapitulasi per Semester (Gasal & Genap)
        // Fetch paginated academic years (5 years per page = 10 rows in the table)
        $yearsPaginated = \App\Models\TahunAkademik::latest()->paginate(5, ['*'], 'rekap_page');
        $rekapSemester = [];

        foreach ($yearsPaginated as $y_obj) {
            $y = $y_obj->tahun_akademik;
            // Logic for Year Row (e.g. 2025/2026)
            $startYear = explode('/', $y)[0];
            $endYear = explode('/', $y)[1] ?? $startYear;

            // Gasal (Ganjil)
            $gasalAkademikQuery = function ($q) {
                $q->where('semester', 'LIKE', '%Ganjil%')
                    ->orWhere('semester', 'LIKE', '%Gasal%')
                    ->orWhere('semester', 'LIKE', '%I%')
                    ->orWhere('semester', 'LIKE', '%III%')
                    ->orWhere('semester', 'LIKE', '%V%')
                    ->orWhere('semester', 'LIKE', '%VII%');
            };

            $rekapSemester[$y . ' - Gasal'] = [
                'aktif_pending' => SuratAktif::where('tahun_akademik', $y)->whereIn('status_semester', ['Gasal', 'Ganjil'])->where('status', 'pending')->count(),
                'aktif_diterima' => SuratAktif::where('tahun_akademik', $y)->whereIn('status_semester', ['Gasal', 'Ganjil'])->where('status', 'diterima')->count(),
                'akademik_pending' => SuratAkademik::whereYear('created_at', $startYear)
                    ->when($hasAkademikStatus, fn ($q) => $q->where('status', 'pending'))
                    ->where($gasalAkademikQuery)
                    ->count(),
                'akademik_diterima' => $hasAkademikStatus
                    ? SuratAkademik::whereYear('created_at', $startYear)
                        ->where('status', 'diterima')
                        ->where($gasalAkademikQuery)
                        ->count()
                    : 0,
            ];

            // Genap
            $genapAkademikQuery = function ($q) {
                $q->where('semester', 'LIKE', '%Genap%')
                    ->orWhere('semester', 'LIKE', '%II%')
                    ->orWhere('semester', 'LIKE', '%IV%')
                    ->orWhere('semester', 'LIKE', '%VI%')
                    ->orWhere('semester', 'LIKE', '%VIII%');
            };

            $rekapSemester[$y . ' - Genap'] = [
                'aktif_pending' => SuratAktif::where('tahun_akademik', $y)->where('status_semester', 'Genap')->where('status', 'pending')->count(),
                'aktif_diterima' => SuratAktif::where('tahun_akademik', $y)->where('status_semester', 'Genap')->where('status', 'diterima')->count(),
                'akademik_pending' => SuratAkademik::whereYear('created_at', $endYear)
                    ->when($hasAkademikStatus, fn ($q) => $q->where('status', 'pending'))
                    ->where($genapAkademikQuery)
                    ->count(),
                'akademik_diterima' => $hasAkademikStatus
                    ? SuratAkademik::whereYear('created_at', $endYear)
                        ->where('status', 'diterima')
                        ->where($genapAkademikQuery)
                        ->count()
                    : 0,
            ];
        }

        return view('layouts.dashboard.index', compact(
            'yearsPaginated',
            'suratAktifpending',
            'suratAktifDiterima',
            'suratAktifDitolak',
            'totalUser',
            'mahasiswa',
            'pegawai',
            'dosen',
            'suratAkademikCount',
            'skKepanitiaanCount',
            'lpjKepanitiaanCount',
            'kurikulumCount',
            'pedomanCount',
            'sopAkademikCount',
            'wasdalbinCount',
            'chartData',
            'rekapSemester',
            'latestSuratAktif',
            'latestSuratAkademik',
            'latestSubmission',
            'otherSubmission',
            'suratMenunggu',
            'roleName',
            'title'
        ));
    }
}
