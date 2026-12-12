<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pegawai;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\DataTables\PegawaiDataTable;
use App\Http\Requests\PegawaiRequest;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PegawaiImport;
use App\Exports\PegawaiTemplateExport;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PegawaiDataTable $pegawaiDataTable)
    {
        $title = 'Pegawai';
        return $pegawaiDataTable->render('pages.pegawai.index', compact('title'));
    }

    public function exportTemplate()
    {
        return Excel::download(new PegawaiTemplateExport, 'template_pegawai.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new PegawaiImport, $request->file('file'));
            Alert::success('Berhasil', 'Data Pegawai berhasil diimport')
                ->autoclose(3000)
                ->toToast()
                ->timerProgressBar();
        } catch (\Throwable $e) {
            Log::error('Import Pegawai Error: ' . $e->getMessage());
            Alert::error('Gagal', 'Terjadi kesalahan saat import: ' . $e->getMessage())
                ->autoclose(5000)
                ->toToast()
                ->timerProgressBar();
        }

        return redirect()->route('pegawai.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Form Pegawai';
        $users = User::all();
        $programStudis = ProgramStudi::orderBy('program_studi')->get();
        return view('pages.pegawai.create', compact('users', 'programStudis', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PegawaiRequest $request)
    {
        try {
            $selectedUser = User::findOrFail($request->users_id);

            $pegawai = new Pegawai();
            $pegawai->users_id   = $selectedUser->id;
            $pegawai->nama_staff = $selectedUser->name;
            $pegawai->jabatan    = $request->jabatan;
            $pegawai->nidn       = $request->filled('nidn') ? $request->nidn : null;
            $pegawai->nup        = $request->filled('nup') ? $request->nup : null;
            $pegawai->homebase   = $request->filled('homebase') ? $request->homebase : null;

            if (Schema::hasColumn('pegawais', 'nip')) {
                $pegawai->nip = $request->filled('nip') ? $request->nip : null;
            }
            if (Schema::hasColumn('pegawais', 'nuptk')) {
                $pegawai->nuptk = $request->filled('nuptk') ? $request->nuptk : null;
            }
            if (Schema::hasColumn('pegawais', 'kategori')) {
                $pegawai->kategori = $request->input('kategori', 'Tendik');
            }
            if (Schema::hasColumn('pegawais', 'program_studi_id')) {
                $pegawai->program_studi_id = $request->filled('program_studi_id') ? $request->program_studi_id : null;
            }

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                if ($pegawai->file && file_exists(public_path('storage/pegawai/' . $pegawai->file))) {
                    unlink(public_path('storage/pegawai/' . $pegawai->file));
                }

                $path = $file->storeAs('pegawai', $file->getClientOriginalName(), 'public');
                $pegawai->file = 'storage/' . $path;
            } else {
                $pegawai->file = null;
            }

            $pegawai->save();
            $pegawai->syncToDosen();

            $msg = strtolower((string) ($pegawai->kategori ?? '')) === 'dosen'
                ? 'Data Pegawai berhasil disimpan & otomatis disinkronkan ke Data Dosen'
                : 'Data Pegawai berhasil disimpan';

            Alert::success('Berhasil', $msg)
                ->autoclose(3000)
                ->toToast()
                ->timerProgressBar()
                ->iconHtml('<i class="fa fa-check-circle"></i>');

            return redirect()->route('pegawai.index');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan pegawai: ' . $e->getMessage());
            Alert::error('Error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->autoclose(5000)
                ->toToast()
                ->timerProgressBar()
                ->iconHtml('<i class="fa fa-times-circle"></i>');
            return back()->withInput();
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        return view('pages.pegawai.show', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        $title = 'Form Pegawai';
        $users = User::all();
        $programStudis = ProgramStudi::orderBy('program_studi')->get();
        return view('pages.pegawai.edit', compact('pegawai', 'users', 'programStudis', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        // Validasi input
        $request->validate([
            'url'              => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'users_id'         => 'required|exists:users,id',
            'nama_staff'       => 'required|string|max:255',
            'jabatan'          => 'required|string|max:255',
            'kategori'         => 'nullable|in:Tendik,Dosen',
            'nidn'             => 'nullable|string|max:50',
            'nip'              => 'nullable|string|max:50',
            'nup'              => 'nullable|string|max:50',
            'nuptk'            => 'nullable|string|max:50',
            'homebase'         => 'nullable|string|max:255',
            'program_studi_id' => 'nullable|exists:program_studis,id',
        ]);

        $selectedUser = User::findOrFail($request->users_id);
        $newName = trim((string) $request->nama_staff);

        // Sinkronkan perubahan nama ke tabel users (Pengguna)
        if ($newName !== '' && $selectedUser->name !== $newName) {
            $selectedUser->update(['name' => $newName]);
        }

        // Mengupdate data lainnya
        $pegawai->users_id   = $selectedUser->id;
        $pegawai->nama_staff = $newName !== '' ? $newName : $selectedUser->name;
        $pegawai->jabatan    = $request->jabatan;
        $pegawai->nidn       = $request->filled('nidn') ? $request->nidn : null;
        $pegawai->nup        = $request->filled('nup') ? $request->nup : null;
        $pegawai->homebase   = $request->filled('homebase') ? $request->homebase : null;

        if (Schema::hasColumn('pegawais', 'nip')) {
            $pegawai->nip = $request->filled('nip') ? $request->nip : null;
        }
        if (Schema::hasColumn('pegawais', 'nuptk')) {
            $pegawai->nuptk = $request->filled('nuptk') ? $request->nuptk : null;
        }
        if (Schema::hasColumn('pegawais', 'kategori')) {
            $pegawai->kategori = $request->input('kategori', 'Tendik');
        }
        if (Schema::hasColumn('pegawais', 'program_studi_id')) {
            $pegawai->program_studi_id = $request->filled('program_studi_id') ? $request->program_studi_id : null;
        }

        // Cek jika ada file gambar yang diupload
        if ($request->hasFile('url')) {
            if ($pegawai->file && file_exists(public_path('storage/pegawai/' . $pegawai->file))) {
                unlink(public_path('storage/pegawai/' . $pegawai->file));
            }

            $file = $request->file('url');
            $filename = $file->getClientOriginalName();
            $file->storeAs('pegawai', $filename, 'public');
            $pegawai->file = 'storage/pegawai/' . $filename;
        }

        $pegawai->save();
        $pegawai->syncToDosen();

        $msg = strtolower((string) ($pegawai->kategori ?? '')) === 'dosen'
            ? 'Data Pegawai berhasil diperbarui & otomatis disinkronkan ke Data Dosen'
            : 'Data Pegawai berhasil diperbarui';

        Alert::success('Berhasil', $msg)
            ->autoclose(3000)
            ->toToast()
            ->timerProgressBar()
            ->iconHtml('<i class="fa fa-check-circle"></i>');

        return redirect()->route('pegawai.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai = Pegawai::findOrFail($pegawai->id);

        if ($pegawai->file) {
            $fullPath = public_path($pegawai->file);

            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $pegawai->delete();

        Alert::success('Success', 'Data and file deleted successfully')
            ->autoclose(3000)
            ->toToast()
            ->timerProgressBar();
        return redirect()->route('pegawai.index');
    }
}
