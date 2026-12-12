@extends('layouts.dashboard.template')

@section('title', 'Custom Isi Surat')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-top: 4px solid #046B26 !important;">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 font-weight-bold text-dark">
                            <i class="fa-solid fa-file-pen text-success mr-2"></i> Custom Isi Surat
                        </h5>
                        <p class="text-muted small mb-0">
                            Atur redaksi judul, isi paragraf, lampiran, penutup, dan catatan kaki untuk cetak maupun PDF Google Drive.
                        </p>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (!$tableReady)
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                            <div>
                                Tabel <code>surat_templates</code> belum tersedia di database. Jalankan <code>php artisan migrate</code> terlebih dahulu agar perubahan dapat disimpan.
                            </div>
                        </div>
                    @endif

                    {{-- Tab Navigasi --}}
                    <ul class="nav nav-pills mb-4" id="templateTabs" role="tablist" style="gap: 8px;">
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold px-4 py-2 {{ $activeTab === 'surat_aktif' ? 'active' : 'bg-light text-dark' }}"
                                id="tab-surat-aktif" data-toggle="tab" href="#pane-surat-aktif" role="tab">
                                <i class="fa-solid fa-file-circle-check mr-2"></i> Surat Keterangan Aktif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold px-4 py-2 {{ $activeTab === 'surat_akademik' ? 'active' : 'bg-light text-dark' }}"
                                id="tab-surat-akademik" data-toggle="tab" href="#pane-surat-akademik" role="tab">
                                <i class="fa-solid fa-file-signature mr-2"></i> Surat Layanan Akademik
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="templateTabsContent">
                        {{-- TAB 1: SURAT KETERANGAN AKTIF --}}
                        <div class="tab-pane fade {{ $activeTab === 'surat_aktif' ? 'show active' : '' }}"
                            id="pane-surat-aktif" role="tabpanel">
                            <form action="{{ route('suratTemplate.update', 'surat_aktif') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-5 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Judul Surat</label>
                                        <input type="text" name="judul_surat" class="form-control"
                                            value="{{ old('judul_surat', $templateAktif->judul_surat) }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kode Nomor Surat</label>
                                        <input type="text" name="kode_nomor_surat" class="form-control"
                                            value="{{ old('kode_nomor_surat', $templateAktif->kode_nomor_surat) }}"
                                            placeholder="Contoh: UIS.B1/LL">
                                        <small class="text-muted">Format akhir: <code>001/[Kode]/XII/2026</code></small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kota Surat</label>
                                        <input type="text" name="kota_surat" class="form-control"
                                            value="{{ old('kota_surat', $templateAktif->kota_surat) }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Teks Pembuka (Pejabat)</label>
                                        <input type="text" name="teks_pembuka" class="form-control"
                                            value="{{ old('teks_pembuka', $templateAktif->teks_pembuka) }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Teks Sub-Pembuka (Mahasiswa)</label>
                                        <input type="text" name="teks_sub_pembuka" class="form-control"
                                            value="{{ old('teks_sub_pembuka', $templateAktif->teks_sub_pembuka) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Jabatan Penandatangan (di Tabel)</label>
                                        <input type="text" name="jabatan_penandatangan" class="form-control"
                                            value="{{ old('jabatan_penandatangan', $templateAktif->jabatan_penandatangan) }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Label Jabatan (di Atas QR/TTD)</label>
                                        <input type="text" name="label_penandatangan" class="form-control"
                                            value="{{ old('label_penandatangan', $templateAktif->label_penandatangan) }}">
                                    </div>

                                    <div class="col-12 mb-3">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                                            <label class="font-weight-bold small text-uppercase text-muted mb-0">Paragraf Isi Utama</label>
                                            <div class="small text-muted">
                                                Klik untuk sisipkan variabel:
                                                <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 ml-1 insert-var" data-target="#aktif_teks_isi" data-var="{fakultas}">{fakultas}</button>
                                                <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 ml-1 insert-var" data-target="#aktif_teks_isi" data-var="{semester}">{semester}</button>
                                                <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 ml-1 insert-var" data-target="#aktif_teks_isi" data-var="{tahun_akademik}">{tahun_akademik}</button>
                                                <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 ml-1 insert-var" data-target="#aktif_teks_isi" data-var="{prodi}">{prodi}</button>
                                            </div>
                                        </div>
                                        <textarea id="aktif_teks_isi" name="teks_isi" rows="3" class="form-control">{{ old('teks_isi', $templateAktif->teks_isi) }}</textarea>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Paragraf Penutup</label>
                                        <textarea name="teks_penutup" rows="2" class="form-control">{{ old('teks_penutup', $templateAktif->teks_penutup) }}</textarea>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Tembusan (1 baris per item)</label>
                                        <textarea name="teks_tembusan" rows="3" class="form-control" placeholder="- Arsip">{{ old('teks_tembusan', $templateAktif->teks_tembusan) }}</textarea>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Catatan Kaki (Tanda Tangan Elektronik)</label>
                                        <textarea name="catatan_kaki" rows="3" class="form-control">{{ old('catatan_kaki', $templateAktif->catatan_kaki) }}</textarea>
                                    </div>
                                </div>

                                <hr>
                                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                        onclick="confirmResetTemplate('reset-aktif-form', 'Surat Keterangan Aktif')">
                                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset ke Default
                                    </button>
                                    <button type="submit" class="btn btn-success px-4 font-weight-bold shadow-sm">
                                        <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Template Surat Aktif
                                    </button>
                                </div>
                            </form>

                            <form id="reset-aktif-form" action="{{ route('suratTemplate.reset', 'surat_aktif') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>

                        {{-- TAB 2: SURAT LAYANAN AKADEMIK --}}
                        <div class="tab-pane fade {{ $activeTab === 'surat_akademik' ? 'show active' : '' }}"
                            id="pane-surat-akademik" role="tabpanel">
                            <form action="{{ route('suratTemplate.update', 'surat_akademik') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-5 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Judul Formulir / Surat</label>
                                        <input type="text" name="judul_surat" class="form-control"
                                            value="{{ old('judul_surat', $templateAkademik->judul_surat) }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kode Nomor Surat</label>
                                        <input type="text" name="kode_nomor_surat" class="form-control"
                                            value="{{ old('kode_nomor_surat', $templateAkademik->kode_nomor_surat) }}"
                                            placeholder="Contoh: UIS.B1/LA">
                                        <small class="text-muted">Format akhir: <code>001/[Kode]/XII/2026</code></small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kota Surat</label>
                                        <input type="text" name="kota_surat" class="form-control"
                                            value="{{ old('kota_surat', $templateAkademik->kota_surat) }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Teks Pembuka</label>
                                        <input type="text" name="teks_pembuka" class="form-control"
                                            value="{{ old('teks_pembuka', $templateAkademik->teks_pembuka) }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Label Pemohon (di Atas TTD Mahasiswa)</label>
                                        <input type="text" name="label_penandatangan" class="form-control"
                                            value="{{ old('label_penandatangan', $templateAkademik->label_penandatangan) }}"
                                            placeholder="Contoh: Hormat Saya">
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kalimat Pengantar Lampiran</label>
                                        <input type="text" name="teks_isi" class="form-control"
                                            value="{{ old('teks_isi', $templateAkademik->teks_isi) }}">
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Daftar Lampiran (1 baris per poin bernomor)</label>
                                        <textarea name="teks_lampiran" rows="4" class="form-control">{{ old('teks_lampiran', $templateAkademik->teks_lampiran) }}</textarea>
                                        <small class="text-muted">Setiap baris baru akan otomatis diberi nomor urut (1, 2, 3, dst).</small>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Kalimat Penutup</label>
                                        <textarea name="teks_penutup" rows="2" class="form-control">{{ old('teks_penutup', $templateAkademik->teks_penutup) }}</textarea>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="font-weight-bold small text-uppercase text-muted">Catatan Kaki (Opsional)</label>
                                        <textarea name="catatan_kaki" rows="2" class="form-control" placeholder="Kosongkan jika tidak perlu catatan kaki">{{ old('catatan_kaki', $templateAkademik->catatan_kaki) }}</textarea>
                                    </div>
                                </div>

                                <hr>
                                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                    <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                        onclick="confirmResetTemplate('reset-akademik-form', 'Surat Layanan Akademik')">
                                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset ke Default
                                    </button>
                                    <button type="submit" class="btn btn-success px-4 font-weight-bold shadow-sm">
                                        <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Template Surat Akademik
                                    </button>
                                </div>
                            </form>

                            <form id="reset-akademik-form" action="{{ route('suratTemplate.reset', 'surat_akademik') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.insert-var').on('click', function () {
                const target = $($(this).data('target'));
                const token = $(this).data('var');
                if (!target.length) return;
                const el = target[0];
                const start = el.selectionStart || el.value.length;
                const end = el.selectionEnd || el.value.length;
                el.value = el.value.substring(0, start) + token + el.value.substring(end);
                el.focus();
                el.selectionStart = el.selectionEnd = start + token.length;
            });

            $('#templateTabs a[data-toggle="tab"]').on('shown.bs.tab', function () {
                $('#templateTabs a').removeClass('bg-light text-dark');
                $('#templateTabs a:not(.active)').addClass('bg-light text-dark');
            });
        });

        function confirmResetTemplate(formId, label) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Reset Template?',
                    text: 'Isi template ' + label + ' akan dikembalikan ke teks standar bawaan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#046B26',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Reset',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    }
                });
            } else if (confirm('Reset template ' + label + ' ke default?')) {
                document.getElementById(formId).submit();
            }
        }
    </script>
@endpush
