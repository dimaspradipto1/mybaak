<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;
        $pegawai = $user->pegawai;
        $dosen = $user->dosen;
        $profile = $user->profile;
        $programStudis = \App\Models\ProgramStudi::all();
        $title = 'Profil Saya';

        return view('pages.profile.index', compact('user', 'mahasiswa', 'pegawai', 'dosen', 'profile', 'programStudis', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();

        // Update User Name
        if ($request->filled('name')) {
            $user->update(['name' => $request->name]);
        }

        // Update Profile (General Personal Info & Identifiers)
        $profileData = $request->only([
            'nip',
            'nidn',
            'nuptk',
            'nidk',
            'nupn',
            'nbm',
            'gelar_depan',
            'gelar_belakang',
            'tempat_lahir',
            'tgl_lahir',
            'agama',
            'jenis_kelamin',
            'no_wa',
            'no_telp',
            'email_pribadi',
            'alamat'
        ]);

        $profileData = array_filter($profileData, fn($value) => !is_null($value));

        // Handle Photo Upload
        if ($request->hasFile('foto')) {
            $request->validate([
                'foto' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            $oldFile = $user->profile->foto ?? null;
            if ($oldFile) {
                if (Storage::disk('public')->exists($oldFile)) {
                    Storage::disk('public')->delete($oldFile);
                }
                $oldPublicPath = public_path('storage/' . $oldFile);
                if (!is_link(public_path('storage')) && is_file($oldPublicPath)) {
                    @unlink($oldPublicPath);
                }
            }

            $file = $request->file('foto');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profiles', $filename, 'public');

            // Fallback untuk shared hosting/cPanel jika public/storage bukan symlink
            if (!is_link(public_path('storage'))) {
                $targetDir = public_path('storage/profiles');
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                $sourcePath = Storage::disk('public')->path($path);
                if (is_file($sourcePath)) {
                    @copy($sourcePath, $targetDir . DIRECTORY_SEPARATOR . $filename);
                }
            }

            $profileData['foto'] = $path;
        }

        $profile = $user->profile()->updateOrCreate(
            ['users_id' => $user->id],
            $profileData
        );

        // Jika hanya ganti foto (auto-submit tanpa mode edit), langsung selesai tanpa menyentuh tabel pegawai/mahasiswa
        $isPhotoOnly = $request->hasFile('foto') && !$request->filled('name') && !$request->has('email_pribadi') && !$request->has('alamat');
        if ($isPhotoOnly) {
            return redirect()->route('profile.index')->with('success', 'Foto profil berhasil diperbarui.');
        }

        // Update based on Role (Specific Institutional Info)
        if ($user->is_mahasiswa) {
            $currentMahasiswa = $user->mahasiswa;
            $mahasiswaData = array_filter([
                'npm' => $request->npm ?? ($currentMahasiswa->npm ?? null),
                'program_studi_id' => $request->program_studi_id ?? ($currentMahasiswa->program_studi_id ?? null),
                'fakultas' => $request->fakultas ?? ($currentMahasiswa->fakultas ?? null),
                'jenjang_pendidikan' => $request->jenjang_pendidikan ?? ($currentMahasiswa->jenjang_pendidikan ?? null),
                'semester' => $request->semester ?? ($currentMahasiswa->semester ?? null),
                'status_cuti' => $request->status_cuti ?? ($currentMahasiswa->status_cuti ?? 'Belum Pernah Cuti'),
            ], fn($value) => !is_null($value));

            if ($currentMahasiswa || !empty($mahasiswaData['npm'])) {
                $mahasiswa = $user->mahasiswa()->updateOrCreate(
                    ['users_id' => $user->id],
                    $mahasiswaData
                );
                $profile->update(['mahasiswa_id' => $mahasiswa->id, 'npm' => $mahasiswa->npm]);
            }
        }

        if ($user->pegawai || $user->is_tata_usaha || $user->is_staffbaak || $user->is_admin || $user->is_superadmin) {
            $currentPegawai = $user->pegawai;
            if ($currentPegawai) {
                $pegawaiData = array_filter([
                    'nama_staff' => $request->name ?? $currentPegawai->nama_staff,
                    'jabatan' => $request->jabatan ?? $currentPegawai->jabatan,
                    'nidn' => $request->nidn ?? $currentPegawai->nidn,
                    'nup' => $request->nup ?? $currentPegawai->nup,
                    'homebase' => $request->homebase ?? $currentPegawai->homebase,
                ], fn($value) => !is_null($value));

                if (!empty($pegawaiData)) {
                    $currentPegawai->update($pegawaiData);
                    $profile->update(['pegawai_id' => $currentPegawai->id]);
                }
            } elseif ($request->filled('jabatan') || $request->filled('homebase')) {
                $pegawai = $user->pegawai()->create([
                    'nama_staff' => $request->name ?? $user->name,
                    'jabatan' => $request->jabatan ?? '-',
                    'nidn' => $request->nidn ?? '-',
                    'nup' => $request->nup ?? '-',
                    'homebase' => $request->homebase ?? '-',
                ]);
                $profile->update(['pegawai_id' => $pegawai->id]);
            }
        }

        if ($user->dosen) {
            $currentDosen = $user->dosen;
            $dosenData = array_filter([
                'nama_dosen' => $request->name ?? ($currentDosen->nama_dosen ?? $user->name),
                'nidn' => $request->nidn ?? ($currentDosen->nidn ?? null),
                'nup' => $request->nup ?? ($currentDosen->nup ?? null),
                'nuptk' => $request->nuptk ?? ($currentDosen->nuptk ?? null),
            ], fn($value) => !is_null($value));

            $dosen = $user->dosen()->updateOrCreate(
                ['email' => $user->email],
                $dosenData
            );
            $profile->update(['dosen_id' => $dosen->id]);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        //
    }
}
