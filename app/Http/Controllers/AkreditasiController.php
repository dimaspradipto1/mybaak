<?php

namespace App\Http\Controllers;

use App\DataTables\AkreditasiDataTable;
use App\Http\Requests\AkreditasiRequest;
use App\Models\Akreditasi;
use App\Traits\HandleGoogleDrive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class AkreditasiController extends Controller
{
    use HandleGoogleDrive;

    public function index(AkreditasiDataTable $dataTable)
    {
        Gate::authorize('akreditasi_view');

        $title = 'Akreditasi';
        return $dataTable->render('pages.akreditasi.index', compact('title'));
    }

    public function create()
    {
        Gate::authorize('akreditasi_create');

        $title = 'Form Akreditasi';
        return view('pages.akreditasi.create', compact('title'));
    }

    public function store(AkreditasiRequest $request)
    {
        $fileUrl = null;

        try {
            $fileUrl = $this->uploadDokumen($request->file('file'));

            DB::transaction(function () use ($request, $fileUrl) {
                $akreditasi = Akreditasi::create([
                    'users_id' => Auth::id(),
                    'nama_dokumen' => $request->validated('nama_dokumen'),
                    'file' => $fileUrl,
                ]);
                $akreditasi->syncTaggedUsers($request->validated('tagged_users') ?? [], Auth::id());
            });
        } catch (\Throwable $th) {
            return $this->gagal($th, $fileUrl);
        }

        return $this->berhasil('Dokumen akreditasi berhasil ditambahkan');
    }

    public function edit(Akreditasi $akreditasi)
    {
        Gate::authorize('akreditasi_edit');

        $title = 'Form Edit Akreditasi';
        return view('pages.akreditasi.edit', compact('akreditasi', 'title'));
    }

    public function update(AkreditasiRequest $request, Akreditasi $akreditasi)
    {
        $fileLama = $akreditasi->file;
        $fileBaru = null;

        try {
            if ($request->hasFile('file')) {
                $fileBaru = $this->uploadDokumen($request->file('file'));
            }

            DB::transaction(function () use ($request, $akreditasi, $fileBaru, $fileLama) {
                $akreditasi->update([
                    'nama_dokumen' => $request->validated('nama_dokumen'),
                    'file' => $fileBaru ?? $fileLama,
                ]);
                $akreditasi->syncTaggedUsers($request->validated('tagged_users') ?? [], Auth::id());
            });
        } catch (\Throwable $th) {
            return $this->gagal($th, $fileBaru);
        }

        // File lama baru dihapus setelah penggantinya tersimpan.
        if ($fileBaru) {
            $this->hapusDokumen($fileLama);
        }

        return $this->berhasil('Dokumen akreditasi berhasil diubah');
    }

    public function destroy(Akreditasi $akreditasi)
    {
        Gate::authorize('akreditasi_delete');

        $akreditasi->delete();
        $this->hapusDokumen($akreditasi->file);

        return $this->berhasil('Dokumen akreditasi berhasil dihapus');
    }

    /**
     * Unggah dokumen ke folder Akreditasi di Google Drive dan kembalikan tautannya.
     */
    protected function uploadDokumen(UploadedFile $uploaded): string
    {
        $folderId = env('GOOGLE_DRIVE_AKREDITASI_FOLDER_ID');
        if (!$folderId) {
            throw new \Exception('GOOGLE_DRIVE_AKREDITASI_FOLDER_ID tidak ditemukan di .env');
        }

        $file = $this->driveService()->files->create(new DriveFile([
            'name' => preg_replace('/[^A-Za-z0-9\.\-_ ]/', '', $uploaded->getClientOriginalName()),
            'parents' => [$folderId],
        ]), [
            'data' => File::get($uploaded->getRealPath()),
            'mimeType' => 'application/pdf',
            'uploadType' => 'multipart',
            'fields' => 'id',
            'supportsAllDrives' => true,
        ]);

        $fileUrl = "https://drive.google.com/file/d/{$file->getId()}/view";

        try {
            $this->makeDriveFilePublic($file->getId());
        } catch (\Throwable $th) {
            $this->hapusDokumen($fileUrl);
            throw $th;
        }

        return $fileUrl;
    }

    protected function hapusDokumen(?string $fileUrl): void
    {
        $this->deleteDriveFile($fileUrl);
    }

    private function berhasil(string $pesan)
    {
        Alert::success('Berhasil', $pesan)
            ->autoclose(4000)->toToast()->timerProgressBar()
            ->iconHtml('<i class="fa fa-check-circle"></i>');

        return redirect()->route('akreditasi.index');
    }

    private function gagal(\Throwable $th, ?string $fileTerunggah)
    {
        // Jangan tinggalkan file yatim di Drive bila data gagal disimpan.
        $this->hapusDokumen($fileTerunggah);
        Log::error('Error menyimpan Akreditasi: ' . $th->getMessage());

        // Penyebab teknis hanya ditampilkan ke admin, pengguna lain cukup pesan umum.
        $user = Auth::user();
        $pesan = $user->is_superadmin || $user->is_admin
            ? 'Dokumen gagal disimpan: ' . e(Str::limit($th->getMessage(), 200))
            : 'Dokumen gagal disimpan. Silakan coba lagi atau hubungi admin.';

        Alert::error('Gagal', $pesan)
            ->autoclose(10000)->toToast()->timerProgressBar()
            ->iconHtml('<i class="fa fa-times-circle"></i>');

        return redirect()->back()->withInput();
    }
}
