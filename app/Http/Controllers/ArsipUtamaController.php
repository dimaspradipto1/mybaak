<?php

namespace App\Http\Controllers;

use App\DataTables\ArsipUtamaDataTable;
use App\Exports\ArsipUtamaTemplateExport;
use App\Http\Requests\ArsipUtamaRequest;
use App\Imports\ArsipUtamaImport;
use App\Models\ArsipUtama;
use App\Models\DocumentTag;
use App\Models\KategoriArsip;
use App\Models\UnitKerja;
use App\Models\User;
use App\Traits\HandleGoogleDrive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class ArsipUtamaController extends Controller
{
    use HandleGoogleDrive;

    public function index(ArsipUtamaDataTable $dataTable)
    {
        $user = Auth::user();
        $title = 'Arsip Utama';
        $kategoriArsips = KategoriArsip::orderBy('kategori_arsip', 'asc')->get();

        // Ambil data unit kerja berdasarkan hak akses
        $unitKerjaQuery = UnitKerja::with('children');

        $isHigherLevel = $user->is_superadmin || $user->is_admin || ($user->role && strtoupper($user->role->nama_role) == 'REKTOR');

        if (!$isHigherLevel && $user->role?->unit_kerja_id) {
            $myUnit = $user->role->unitKerja;
            // Hanya tampilkan unit dia dan bawahannya
            $unitKerjas = collect([$myUnit->load('children')]);
        } else {
            // Admin atau User Tanpa Unit (Super User) melihat semua akar organisasi
            $unitKerjas = UnitKerja::whereNull('parent_id')->with('children')->get();

            // Fallback: Jika tidak ada unit root, ambil semua
            if ($unitKerjas->isEmpty()) {
                $unitKerjas = UnitKerja::with('children')->get();
            }
        }

        $taggedCount = 0;
        if (Schema::hasTable('document_tags')) {
            $taggedCount = DocumentTag::where('user_id', $user->id)
                ->where('taggable_type', ArsipUtama::class)
                ->count();
        }

        return $dataTable->render('pages.arsiputama.index', compact('title', 'kategoriArsips', 'unitKerjas', 'taggedCount'));
    }

    /**
     * Ambil daftar pengguna aktif (non-mahasiswa) dikelompokkan berdasarkan Unit Kerja / Role untuk Select2 Multi-Tag.
     */
    protected function getGroupedTaggableUsers()
    {
        return User::with(['role.unitKerja'])
            ->where('is_active', 1)
            ->where('id', '!=', Auth::id())
            ->whereHas('role', function ($q) {
                $q->whereRaw('UPPER(nama_role) != ?', ['MAHASISWA']);
            })
            ->orderBy('name', 'asc')
            ->get()
            ->groupBy(function ($user) {
                return $user->role?->unitKerja?->nama_unit
                    ?? $user->role?->nama_role
                    ?? 'Lainnya';
            })
            ->sortKeys();
    }

    /**
     * Cek apakah user saat ini berhak mengubah / menghapus arsip.
     */
    protected function canModifyArsip(ArsipUtama $arsiputama): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($user->is_superadmin || $user->is_admin || ($user->role && strtoupper($user->role->nama_role) == 'REKTOR')) {
            return true;
        }

        if ((int) $arsiputama->user_id === (int) $user->id) {
            return true;
        }

        $unitKerja = $user->role?->unitKerja;
        if ($unitKerja) {
            $roleName = strtoupper($user->role->nama_role);
            if (str_contains($roleName, 'KEPALA') || str_contains($roleName, 'KA. BIRO') || str_contains($roleName, 'DEKAN') || str_contains($roleName, 'KAPRODI') || str_contains($roleName, 'REKTOR')) {
                $accessibleUnitIds = $unitKerja->getAllDescendantIds();
                $itemUnitId = $arsiputama->unit_kerja_id ?? $arsiputama->user?->role?->unit_kerja_id;
                if ($itemUnitId && in_array($itemUnitId, $accessibleUnitIds)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function create()
    {
        $title = 'Form Arsip Utama';
        $kategoriArsips = KategoriArsip::orderBy('kategori_arsip', 'asc')->get();
        $groupedUsers = $this->getGroupedTaggableUsers();
        return view('pages.arsiputama.create', compact('title', 'kategoriArsips', 'groupedUsers'));
    }

    public function store(ArsipUtamaRequest $request)
    {
        try {
            $data = $request->validated();
            $taggedUsers = $request->input('tagged_users', []);
            unset($data['tagged_users'], $data['custom_kategori']);

            // Handle custom category
            if ($request->filled('custom_kategori')) {
                $newKategori = KategoriArsip::firstOrCreate([
                    'kategori_arsip' => $request->custom_kategori
                ]);
                $data['kategori_arsip_id'] = $newKategori->id;
            } elseif (!is_numeric($data['kategori_arsip_id'])) {
                // Fallback for select2 tags
                $newKategori = KategoriArsip::firstOrCreate([
                    'kategori_arsip' => $data['kategori_arsip_id']
                ]);
                $data['kategori_arsip_id'] = $newKategori->id;
            }

            $data['user_id'] = Auth::id();
            if (Schema::hasColumn('arsip_utamas', 'unit_kerja_id')) {
                $data['unit_kerja_id'] = Auth::user()->role?->unit_kerja_id;
            }

            // Cek apakah arsip dengan nama, kategori, dan tahun yang sama sudah ada
            $existingArsip = ArsipUtama::where('nama_arsip', $data['nama_arsip'])
                ->where('kategori_arsip_id', $data['kategori_arsip_id'])
                ->where('tahun_arsip', $data['tahun_arsip'])
                ->first();

            if ($existingArsip) {
                Alert::warning('Peringatan', 'Data arsip dengan nama, kategori, dan tahun tersebut sudah pernah ditambahkan.')
                    ->autoclose(5000)->toToast()->timerProgressBar();
                return redirect()->back()->withInput();
            }

            if ($request->hasFile('file_arsip')) {
                $uploaded = $request->file('file_arsip');
                $safeOriginal = preg_replace('/[^A-Za-z0-9\.\-_ ]/', '', $uploaded->getClientOriginalName());

                $service     = $this->driveService();
                $folderId    = env('GOOGLE_DRIVE_ARSIP_UTAMA_FOLDER_ID');

                if (!$folderId) {
                    throw new \Exception('GOOGLE_DRIVE_ARSIP_UTAMA_FOLDER_ID tidak ditemukan di .env');
                }

                $fileMetadata = new \Google\Service\Drive\DriveFile([
                    'name'    => $safeOriginal,
                    'parents' => [$folderId],
                ]);

                $content = File::get($uploaded->getRealPath());
                $file    = $service->files->create($fileMetadata, [
                    'data'       => $content,
                    'uploadType' => 'multipart',
                    'fields'     => 'id',
                ]);

                $fileId = $file->getId();
                $this->makeDriveFilePublic($fileId);
                $data['file_arsip'] = "https://drive.google.com/file/d/{$fileId}/view";
            }

            $arsip = ArsipUtama::create($data);

            if (Schema::hasTable('document_tags') && !empty($taggedUsers)) {
                $arsip->syncTaggedUsers($taggedUsers, Auth::id());
            }

            Alert::success('Berhasil', 'Arsip Utama berhasil ditambahkan')
                ->autoclose(4000)->toToast()->timerProgressBar()
                ->iconHtml('<i class="fa fa-check-circle"></i>');

            return redirect()->route('arsiputama.index');
        } catch (\Throwable $th) {
            Log::error('Error storing ArsipUtama: ' . $th->getMessage());
            Alert::error('Gagal', 'Gagal menambahkan data: ' . $th->getMessage())
                ->autoclose(5000)->toToast()->timerProgressBar()
                ->iconHtml('<i class="fa fa-times-circle"></i>');
            return redirect()->back()->withInput();
        }
    }

    public function show(ArsipUtama $arsiputama)
    {
        //
    }

    public function edit(ArsipUtama $arsiputama)
    {
        if (!$this->canModifyArsip($arsiputama)) {
            Alert::warning('Akses Ditolak', 'Anda hanya memiliki akses lihat (Read-Only) untuk dokumen ini.')
                ->autoclose(4000)->toToast();
            return redirect()->route('arsiputama.index');
        }

        $title = 'Edit Arsip Utama';
        $kategoriArsips = KategoriArsip::orderBy('kategori_arsip', 'asc')->get();
        $groupedUsers = $this->getGroupedTaggableUsers();
        $selectedTagIds = Schema::hasTable('document_tags')
            ? $arsiputama->documentTags()->pluck('user_id')->map(fn ($id) => (int) $id)->all()
            : [];

        return view('pages.arsiputama.edit', compact('title', 'arsiputama', 'kategoriArsips', 'groupedUsers', 'selectedTagIds'));
    }

    public function update(ArsipUtamaRequest $request, ArsipUtama $arsiputama)
    {
        if (!$this->canModifyArsip($arsiputama)) {
            Alert::warning('Akses Ditolak', 'Anda tidak memiliki izin untuk mengubah dokumen ini.')
                ->autoclose(4000)->toToast();
            return redirect()->route('arsiputama.index');
        }

        try {
            $data = $request->validated();
            $taggedUsers = $request->input('tagged_users', []);
            unset($data['tagged_users'], $data['custom_kategori']);

            // Handle custom category
            if ($request->filled('custom_kategori')) {
                $newKategori = KategoriArsip::firstOrCreate([
                    'kategori_arsip' => $request->custom_kategori
                ]);
                $data['kategori_arsip_id'] = $newKategori->id;
            } elseif (!is_numeric($data['kategori_arsip_id'])) {
                // Fallback for select2 tags
                $newKategori = KategoriArsip::firstOrCreate([
                    'kategori_arsip' => $data['kategori_arsip_id']
                ]);
                $data['kategori_arsip_id'] = $newKategori->id;
            }

            // Cek apakah arsip lain dengan nama, kategori, dan tahun yang sama sudah ada
            $existingArsip = ArsipUtama::where('nama_arsip', $data['nama_arsip'])
                ->where('kategori_arsip_id', $data['kategori_arsip_id'])
                ->where('tahun_arsip', $data['tahun_arsip'])
                ->where('id', '!=', $arsiputama->id)
                ->first();

            if ($existingArsip) {
                Alert::warning('Peringatan', 'Data arsip dengan nama, kategori, dan tahun tersebut sudah ada.')
                    ->autoclose(5000)->toToast()->timerProgressBar();
                return redirect()->back()->withInput();
            }

            if ($request->hasFile('file_arsip')) {
                // Hapus file lama di Google Drive
                if ($arsiputama->file_arsip && str_contains($arsiputama->file_arsip, 'drive.google.com')) {
                    $this->deleteDriveFile($arsiputama->file_arsip);
                }

                $uploaded = $request->file('file_arsip');
                $safeOriginal = preg_replace('/[^A-Za-z0-9\.\-_ ]/', '', $uploaded->getClientOriginalName());

                $service  = $this->driveService();
                $folderId = env('GOOGLE_DRIVE_ARSIP_UTAMA_FOLDER_ID');

                if (!$folderId) {
                    throw new \Exception('GOOGLE_DRIVE_ARSIP_UTAMA_FOLDER_ID tidak ditemukan di .env');
                }

                $fileMetadata = new \Google\Service\Drive\DriveFile([
                    'name'    => $safeOriginal,
                    'parents' => [$folderId],
                ]);

                $content = File::get($uploaded->getRealPath());
                $file    = $service->files->create($fileMetadata, [
                    'data'       => $content,
                    'uploadType' => 'multipart',
                    'fields'     => 'id',
                ]);

                $fileId = $file->getId();
                $this->makeDriveFilePublic($fileId);
                $data['file_arsip'] = "https://drive.google.com/file/d/{$fileId}/view";
            } else {
                unset($data['file_arsip']);
            }

            $arsiputama->update($data);

            if (Schema::hasTable('document_tags')) {
                $arsiputama->syncTaggedUsers($taggedUsers, Auth::id());
            }

            Alert::success('Berhasil', 'Data Berhasil Diubah')
                ->autoclose(3000)->toToast()->timerProgressBar()
                ->iconHtml('<i class="fa fa-check-circle"></i>');

            return redirect()->route('arsiputama.index');
        } catch (\Throwable $th) {
            Log::error('Error updating ArsipUtama: ' . $th->getMessage());
            Alert::error('Gagal', 'Data Gagal Diubah: ' . $th->getMessage())
                ->autoclose(3000)->toToast()->timerProgressBar()
                ->iconHtml('<i class="fa fa-times-circle"></i>');
            return redirect()->back()->withInput();
        }
    }

    public function destroy(ArsipUtama $arsiputama)
    {
        if (!$this->canModifyArsip($arsiputama)) {
            Alert::warning('Akses Ditolak', 'Anda tidak memiliki izin untuk menghapus dokumen ini.')
                ->autoclose(4000)->toToast();
            return redirect()->route('arsiputama.index');
        }

        if ($arsiputama->file_arsip && str_contains($arsiputama->file_arsip, 'drive.google.com')) {
            $this->deleteDriveFile($arsiputama->file_arsip);
        }

        $arsiputama->delete();

        Alert::success('Berhasil', 'Data Berhasil Dihapus')
            ->autoclose(3000)->toToast()->timerProgressBar()
            ->iconHtml('<i class="fa fa-check-circle"></i>');

        return redirect()->route('arsiputama.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new ArsipUtamaImport, $request->file('file'));

            Alert::success('Sukses', 'Data Arsip Utama berhasil diimpor')
                ->autoclose(4000)
                ->toToast();
        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat impor: ' . $e->getMessage())
                ->autoclose(5000)
                ->toToast();
        }

        return redirect()->back();
    }

    public function exportTemplate()
    {
        return Excel::download(new ArsipUtamaTemplateExport, 'format_import_arsip_utama.xlsx');
    }

    public function toggleStatus(Request $request)
    {
        try {
            $arsip = ArsipUtama::findOrFail($request->id);
            if (!$this->canModifyArsip($arsip)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin mengubah status dokumen ini.'
                ], 403);
            }
            $arsip->is_active = $request->status;
            $arsip->save();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Halaman khusus "Dibagikan ke Saya" (Shared with Me) — menampilkan semua dokumen yang men-tag pengguna ini.
     */
    public function sharedWithMe(Request $request)
    {
        $title = 'Dibagikan ke Saya';
        $search = trim((string) $request->get('q', ''));
        $statusFilter = $request->get('status', '');

        $tagsQuery = DocumentTag::with(['taggable', 'tagger.role.unitKerja'])
            ->where('user_id', Auth::id())
            ->latest();

        if ($statusFilter === 'unread') {
            $tagsQuery->whereNull('read_at');
        } elseif ($statusFilter === 'read') {
            $tagsQuery->whereNotNull('read_at');
        }

        $tags = $tagsQuery->get()->filter(function ($tag) use ($search) {
            if (!$tag->taggable) {
                return false;
            }
            if ($search === '') {
                return true;
            }
            $docName = strip_tags((string) ($tag->taggable->nama_arsip ?? $tag->taggable->nama_dokumen ?? ''));
            $taggerName = (string) ($tag->tagger?->name ?? '');
            $tahun = (string) ($tag->taggable->tahun_arsip ?? $tag->taggable->tahun ?? '');
            return stripos($docName, $search) !== false
                || stripos($taggerName, $search) !== false
                || stripos($tahun, $search) !== false;
        });

        $unreadCount = DocumentTag::where('user_id', Auth::id())->whereNull('read_at')->count();

        return view('pages.arsiputama.shared', compact('title', 'tags', 'search', 'statusFilter', 'unreadCount'));
    }

    /**
     * Tandai tag sudah dibaca lalu arahkan ke file dokumen (atau halaman Dibagikan ke Saya).
     */
    public function openTag(DocumentTag $documentTag)
    {
        if ((int) $documentTag->user_id !== (int) Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (is_null($documentTag->read_at)) {
            $documentTag->update(['read_at' => now()]);
        }

        $doc = $documentTag->taggable;
        if ($doc && !empty($doc->file_arsip)) {
            return redirect()->away($doc->file_arsip);
        }

        return redirect()->route('arsiputama.shared');
    }

    /**
     * Tandai semua tag dokumen pengguna saat ini sebagai sudah dibaca.
     */
    public function markAllTagsRead()
    {
        DocumentTag::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        Alert::success('Berhasil', 'Semua notifikasi tag dokumen telah ditandai sudah dibaca.')
            ->autoclose(3000)->toToast();

        return redirect()->back();
    }
}
