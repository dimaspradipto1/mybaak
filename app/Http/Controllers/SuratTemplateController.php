<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use RealRashid\SweetAlert\Facades\Alert;

class SuratTemplateController extends Controller
{
    private function authorizeAccess(): void
    {
        $user = Auth::user();
        $allowed = $user && (
            $user->is_superadmin
            || $user->is_admin
            || $user->is_staffbaak
            || $user->can('role_view')
            || $user->can('surat_aktif_edit')
            || $user->can('surat_akademik_edit')
        );

        abort_unless($allowed, 403, 'Anda tidak memiliki akses untuk mengubah template isi surat.');
    }

    public function index(Request $request)
    {
        $this->authorizeAccess();

        $title = 'Template Surat';
        $activeTab = $request->get('tab', SuratTemplate::KODE_SURAT_AKTIF);
        if (!in_array($activeTab, [SuratTemplate::KODE_SURAT_AKTIF, SuratTemplate::KODE_SURAT_AKADEMIK], true)) {
            $activeTab = SuratTemplate::KODE_SURAT_AKTIF;
        }

        $templateAktif = SuratTemplate::forType(SuratTemplate::KODE_SURAT_AKTIF);
        $templateAkademik = SuratTemplate::forType(SuratTemplate::KODE_SURAT_AKADEMIK);
        $pegawais = Pegawai::orderBy('nama_staff')->get(['id', 'nama_staff', 'jabatan', 'nup', 'nidn', 'nip']);
        $defaultAktifSignerId = $templateAktif->penandatangan_id ?: $templateAktif->resolvePenandatangan()?->id;
        $defaultAkadSigner1Id = $templateAkademik->penandatangan_id ?: $templateAkademik->resolvePenandatangan()?->id;
        $defaultAkadSigner2Id = $templateAkademik->penandatangan_2_id ?: $templateAkademik->resolvePenandatangan2()?->id;
        $tableReady = Schema::hasTable('surat_templates');

        return view('pages.suratTemplate.index', compact(
            'title',
            'activeTab',
            'templateAktif',
            'templateAkademik',
            'pegawais',
            'defaultAktifSignerId',
            'defaultAkadSigner1Id',
            'defaultAkadSigner2Id',
            'tableReady'
        ));
    }

    public function update(Request $request, string $kode)
    {
        $this->authorizeAccess();

        if (!in_array($kode, [SuratTemplate::KODE_SURAT_AKTIF, SuratTemplate::KODE_SURAT_AKADEMIK], true)) {
            abort(404);
        }

        if (!Schema::hasTable('surat_templates')) {
            Alert::error('Database Belum Dimigrasi', 'Silakan jalankan php artisan migrate terlebih dahulu.')
                ->autoclose(5000)->toToast()->timerProgressBar();
            return redirect()->route('suratTemplate.index', ['tab' => $kode]);
        }

        $validated = $request->validate([
            'judul_surat' => 'required|string|max:150',
            'kode_nomor_surat' => 'nullable|string|max:80',
            'kota_surat' => 'required|string|max:80',
            'teks_pembuka' => 'nullable|string',
            'teks_sub_pembuka' => 'nullable|string',
            'jabatan_penandatangan' => 'nullable|string|max:200',
            'label_penandatangan' => 'nullable|string|max:120',
            'penandatangan_id' => 'nullable|exists:pegawais,id',
            'penandatangan_2_id' => 'nullable|exists:pegawais,id',
            'teks_isi' => 'nullable|string',
            'teks_lampiran' => 'nullable|string',
            'teks_penutup' => 'nullable|string',
            'teks_tembusan' => 'nullable|string',
            'catatan_kaki' => 'nullable|string',
        ]);

        if (!Schema::hasColumn('surat_templates', 'penandatangan_id')) {
            unset($validated['penandatangan_id']);
        }
        if (!Schema::hasColumn('surat_templates', 'penandatangan_2_id')) {
            unset($validated['penandatangan_2_id']);
        }

        $defaults = SuratTemplate::defaults($kode);

        SuratTemplate::updateOrCreate(
            ['kode' => $kode],
            array_merge($defaults, $validated)
        );

        $label = $kode === SuratTemplate::KODE_SURAT_AKTIF ? 'Surat Keterangan Aktif' : 'Surat Layanan Akademik';
        Alert::success('Berhasil!', "Template isi {$label} berhasil diperbarui.")
            ->autoclose(3500)->toToast()->timerProgressBar();

        return redirect()->route('suratTemplate.index', ['tab' => $kode]);
    }

    public function reset(string $kode)
    {
        $this->authorizeAccess();

        if (!in_array($kode, [SuratTemplate::KODE_SURAT_AKTIF, SuratTemplate::KODE_SURAT_AKADEMIK], true)) {
            abort(404);
        }

        if (Schema::hasTable('surat_templates')) {
            SuratTemplate::updateOrCreate(
                ['kode' => $kode],
                SuratTemplate::defaults($kode)
            );
        }

        $label = $kode === SuratTemplate::KODE_SURAT_AKTIF ? 'Surat Keterangan Aktif' : 'Surat Layanan Akademik';
        Alert::success('Direset!', "Template {$label} dikembalikan ke pengaturan default.")
            ->autoclose(3500)->toToast()->timerProgressBar();

        return redirect()->route('suratTemplate.index', ['tab' => $kode]);
    }
}
