@extends('layouts.dashboard.template')

@section('title', 'Template Surat')

@push('style')
    <style>
        .tpl-preview-sticky {
            position: sticky;
            top: 76px;
        }
        .tpl-preview-frame {
            background: #eef2f7;
            border: 1px solid #dbe2ea;
            border-radius: 10px;
            padding: 10px 12px;
        }
        .tpl-preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 11.5px;
            color: #475569;
            font-weight: 600;
        }
        .tpl-paper-stage {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow: hidden;
        }
        .tpl-paper {
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12);
            padding: 16px 22px;
            color: #111;
            line-height: 1.32;
            font-size: 10.5px;
            width: 560px;
            min-width: 560px;
            min-height: 740px;
            display: flex;
            flex-direction: column;
            transform-origin: top center;
            flex-shrink: 0;
        }
        .tpl-paper.font-arial {
            font-family: Arial, Helvetica, sans-serif;
        }
        .tpl-paper.font-times {
            font-family: "Times New Roman", Times, serif;
        }
        .tpl-kop {
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: center;
        }
        .tpl-kop img {
            width: 52px;
            height: auto;
            flex-shrink: 0;
        }
        .tpl-kop-text {
            flex: 1;
        }
        .tpl-kop-text .yayasan {
            font-size: 11px;
            font-weight: 700;
            color: #006600;
            margin: 0;
        }
        .tpl-kop-text .univ {
            font-size: 17px;
            font-weight: 800;
            color: #006600;
            margin: 1px 0;
        }
        .tpl-kop-text .addr {
            font-size: 8.5px;
            color: #222;
            margin: 0;
        }
        .tpl-kop-line-thick {
            border-top: 2.5px solid #006600;
            margin: 6px 0 2px 0;
        }
        .tpl-kop-line-thin {
            border-top: 1px solid #006600;
            margin-bottom: 12px;
        }
        .tpl-doc-title {
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            text-decoration: underline;
            margin: 0;
        }
        .tpl-doc-no {
            text-align: center;
            font-size: 10.5px;
            margin: 2px 0 10px 0;
        }
        .tpl-table {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0 8px 18px;
            font-size: 10.5px;
        }
        .tpl-table td {
            padding: 1.5px 2px;
            vertical-align: top;
        }
        .tpl-table td:first-child {
            width: 120px;
        }
        .tpl-table td:nth-child(2) {
            width: 10px;
            text-align: center;
        }
        .tpl-qr-placeholder {
            width: 54px;
            height: 54px;
            border: 1.5px dashed #94a3b8;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 6px 0;
            color: #334155;
            font-size: 24px;
            background: #f8fafc;
        }
        .tpl-catatan {
            margin-top: auto;
            padding-top: 14px;
            text-align: center;
            font-size: 8.5px;
            font-style: italic;
            color: #555;
        }
        .tpl-sig-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            text-align: center;
            font-size: 10px;
        }
        .tpl-sig-grid .sig-col {
            width: 46%;
        }
        .tpl-sig-space {
            height: 28px;
        }
        .tpl-form-card label {
            font-size: 10px !important;
            margin-bottom: 2px;
        }
        .tpl-form-card .form-control {
            font-size: 12px;
            padding: 5px 9px;
            height: auto;
        }
        .tpl-form-card .mb-3 {
            margin-bottom: 0.55rem !important;
        }
        .tpl-form-card hr {
            margin: 0.65rem 0;
        }
        .tpl-form-card .select2-container--default .select2-selection--single {
            height: 32px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 12px;
        }
        .tpl-form-card .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 30px;
            padding-left: 9px;
        }
        .tpl-form-card .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 30px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-top: 4px solid #046B26 !important;">
                <div class="card-header bg-white border-bottom py-2 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <h6 class="mb-0 font-weight-bold text-dark">
                            <i class="fa-solid fa-file-pen text-success mr-1"></i> Template Surat
                        </h6>
                        <span class="text-muted small d-none d-md-inline">Edit redaksi di kiri, lihat live preview di kanan.</span>
                    </div>
                    {{-- Tab Navigasi --}}
                    <ul class="nav nav-pills mb-0" id="templateTabs" role="tablist" style="gap: 6px;">
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold px-3 py-1 small {{ $activeTab === 'surat_aktif' ? 'active' : 'bg-light text-dark' }}"
                                id="tab-surat-aktif" data-toggle="tab" href="#pane-surat-aktif" role="tab">
                                <i class="fa-solid fa-file-circle-check mr-1"></i> Surat Keterangan Aktif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold px-3 py-1 small {{ $activeTab === 'surat_akademik' ? 'active' : 'bg-light text-dark' }}"
                                id="tab-surat-akademik" data-toggle="tab" href="#pane-surat-akademik" role="tab">
                                <i class="fa-solid fa-file-signature mr-1"></i> Surat Layanan Akademik
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-3">
                    @if (!$tableReady)
                        <div class="alert alert-warning d-flex align-items-center py-2 mb-3" role="alert">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                            <div class="small">
                                Tabel <code>surat_templates</code> belum tersedia di database. Jalankan <code>php artisan migrate</code> terlebih dahulu agar perubahan dapat disimpan.
                            </div>
                        </div>
                    @endif

                    <div class="tab-content" id="templateTabsContent">
                        {{-- ==================== TAB 1: SURAT KETERANGAN AKTIF ==================== --}}
                        <div class="tab-pane fade {{ $activeTab === 'surat_aktif' ? 'show active' : '' }}"
                            id="pane-surat-aktif" role="tabpanel">
                            <div class="row">
                                {{-- SISI KIRI: FORM EDITOR --}}
                                <div class="col-lg-6 mb-4 mb-lg-0 tpl-form-card">
                                    <form action="{{ route('suratTemplate.update', 'surat_aktif') }}" method="POST" id="form-aktif">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            {{-- 1. Judul & Nomor Surat --}}
                                            <div class="col-md-7 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">1. Judul Surat</label>
                                                <input type="text" id="aktif_judul_surat" name="judul_surat" class="form-control aktif-live"
                                                    value="{{ old('judul_surat', $templateAktif->judul_surat) }}" required>
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Kode Nomor Surat</label>
                                                <input type="text" id="aktif_kode_nomor" name="kode_nomor_surat" class="form-control aktif-live"
                                                    value="{{ old('kode_nomor_surat', $templateAktif->kode_nomor_surat) }}"
                                                    placeholder="Contoh: UIS.B1/LL">
                                                <small class="text-muted">Format: <code>001/[Kode]/XII/{{ date('Y') }}</code></small>
                                            </div>

                                            {{-- 2. Pembuka & Jabatan Pejabat --}}
                                            <div class="col-md-5 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">2. Teks Pembuka</label>
                                                <input type="text" id="aktif_pembuka" name="teks_pembuka" class="form-control aktif-live"
                                                    value="{{ old('teks_pembuka', $templateAktif->teks_pembuka) }}">
                                            </div>
                                            <div class="col-md-7 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Jabatan Penandatangan (di Tabel)</label>
                                                <input type="text" id="aktif_jabatan" name="jabatan_penandatangan" class="form-control aktif-live"
                                                    value="{{ old('jabatan_penandatangan', $templateAktif->jabatan_penandatangan) }}">
                                            </div>

                                            {{-- 3. Sub-Pembuka Mahasiswa --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">3. Teks Sub-Pembuka (Mahasiswa)</label>
                                                <input type="text" id="aktif_sub_pembuka" name="teks_sub_pembuka" class="form-control aktif-live"
                                                    value="{{ old('teks_sub_pembuka', $templateAktif->teks_sub_pembuka) }}">
                                            </div>

                                            {{-- 4. Paragraf Isi Utama --}}
                                            <div class="col-12 mb-3">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                                                    <label class="font-weight-bold text-uppercase text-muted mb-0">4. Paragraf Isi Utama</label>
                                                    <div class="small text-muted">
                                                        Variabel:
                                                        <button type="button" class="btn btn-xs btn-outline-success py-0 px-1 insert-var" data-target="#aktif_teks_isi" data-var="{fakultas}">{fakultas}</button>
                                                        <button type="button" class="btn btn-xs btn-outline-success py-0 px-1 insert-var" data-target="#aktif_teks_isi" data-var="{semester}">{semester}</button>
                                                        <button type="button" class="btn btn-xs btn-outline-success py-0 px-1 insert-var" data-target="#aktif_teks_isi" data-var="{tahun_akademik}">{tahun_akademik}</button>
                                                        <button type="button" class="btn btn-xs btn-outline-success py-0 px-1 insert-var" data-target="#aktif_teks_isi" data-var="{prodi}">{prodi}</button>
                                                    </div>
                                                </div>
                                                <textarea id="aktif_teks_isi" name="teks_isi" rows="3" class="form-control aktif-live">{{ old('teks_isi', $templateAktif->teks_isi) }}</textarea>
                                            </div>

                                            {{-- 5. Paragraf Penutup --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">5. Paragraf Penutup</label>
                                                <textarea id="aktif_penutup" name="teks_penutup" rows="2" class="form-control aktif-live">{{ old('teks_penutup', $templateAktif->teks_penutup) }}</textarea>
                                            </div>

                                            {{-- 6. Bagian Tanda Tangan (Kota, Label Jabatan, Pejabat TTD) --}}
                                            <div class="col-md-4 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">6. Kota Surat</label>
                                                <input type="text" id="aktif_kota" name="kota_surat" class="form-control aktif-live"
                                                    value="{{ old('kota_surat', $templateAktif->kota_surat) }}" required>
                                            </div>
                                            <div class="col-md-8 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Label Jabatan (di Atas QR/TTD)</label>
                                                <input type="text" id="aktif_label_ttd" name="label_penandatangan" class="form-control aktif-live"
                                                    value="{{ old('label_penandatangan', $templateAktif->label_penandatangan) }}">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Pejabat Penandatangan (TTD / QR)</label>
                                                <select id="aktif_penandatangan_id" name="penandatangan_id" class="form-control aktif-live">
                                                    <option value="" data-nama="Leni Utami, S.Si, MKM" data-nup="7770708444">-- Otomatis (Kepala BAAK) --</option>
                                                    @foreach ($pegawais as $pg)
                                                        <option value="{{ $pg->id }}"
                                                            data-nama="{{ $pg->nama_staff }}"
                                                            data-nup="{{ $pg->nup ?: ($pg->nip ?: ($pg->nidn ?: '-')) }}"
                                                            {{ old('penandatangan_id', $defaultAktifSignerId) == $pg->id ? 'selected' : '' }}>
                                                            {{ $pg->nama_staff }} — {{ $pg->jabatan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- 7. Tembusan & 8. Catatan Kaki --}}
                                            <div class="col-md-4 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">7. Tembusan</label>
                                                <textarea id="aktif_tembusan" name="teks_tembusan" rows="3" class="form-control aktif-live" placeholder="- Arsip">{{ old('teks_tembusan', $templateAktif->teks_tembusan) }}</textarea>
                                            </div>
                                            <div class="col-md-8 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">8. Catatan Kaki (TTD Elektronik)</label>
                                                <textarea id="aktif_catatan" name="catatan_kaki" rows="3" class="form-control aktif-live">{{ old('catatan_kaki', $templateAktif->catatan_kaki) }}</textarea>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                            <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                                onclick="confirmResetTemplate('reset-aktif-form', 'Surat Keterangan Aktif')">
                                                <i class="fa-solid fa-rotate-left mr-1"></i> Reset Default
                                            </button>
                                            <button type="submit" class="btn btn-success px-4 font-weight-bold shadow-sm">
                                                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Surat Aktif
                                            </button>
                                        </div>
                                    </form>

                                    <form id="reset-aktif-form" action="{{ route('suratTemplate.reset', 'surat_aktif') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>

                                {{-- SISI KANAN: LIVE PREVIEW SURAT AKTIF --}}
                                <div class="col-lg-6">
                                    <div class="tpl-preview-sticky">
                                        <div class="tpl-preview-frame">
                                            <div class="tpl-preview-header">
                                                <span><i class="fa-solid fa-eye text-success mr-1"></i> Live Preview Surat Keterangan Aktif</span>
                                                <span class="badge badge-success px-2 py-1">A4 1 Lembar</span>
                                            </div>

                                            <div class="tpl-paper-stage" id="stage_aktif">
                                                <div class="tpl-paper font-arial" id="paper_aktif">
                                                <div class="tpl-kop">
                                                    <img src="{{ asset('assets/images/logouis.png') }}" alt="Logo UIS">
                                                    <div class="tpl-kop-text">
                                                        <p class="yayasan">YAYASAN PENDIDIKAN IBNU SINA BATAM (YAPISTA)</p>
                                                        <p class="univ">UNIVERSITAS IBNU SINA (UIS)</p>
                                                        <p class="addr">Jalan Teuku Umar, Lubuk Baja Kota Batam Indonesia Telp. 0778 425391</p>
                                                        <p class="addr">Email: info@uis.ac.id/ibnusina@gmail.com | Website: uis.ac.id</p>
                                                    </div>
                                                </div>
                                                <div class="tpl-kop-line-thick"></div>
                                                <div class="tpl-kop-line-thin"></div>

                                                <p class="tpl-doc-title" id="prev_aktif_judul">{{ $templateAktif->judul_surat }}</p>
                                                <p class="tpl-doc-no">No: 474/<span id="prev_aktif_kode">{{ $templateAktif->kode_nomor_surat ?: 'UIS.B1/LL' }}</span>/XII/{{ date('Y') }}</p>

                                                <p class="mb-1" id="prev_aktif_pembuka">{{ $templateAktif->teks_pembuka }}</p>
                                                <table class="tpl-table">
                                                    <tr><td>Nama</td><td>:</td><td id="prev_aktif_ttd_nama_top">Leni Utami, S.Si, MKM</td></tr>
                                                    <tr><td>Jabatan</td><td>:</td><td id="prev_aktif_jabatan">{{ $templateAktif->jabatan_penandatangan }}</td></tr>
                                                </table>

                                                <p class="mb-1" id="prev_aktif_sub_pembuka">{{ $templateAktif->teks_sub_pembuka }}</p>
                                                <table class="tpl-table">
                                                    <tr><td>Nama Mahasiswa</td><td>:</td><td>M. ALDWI REFANSA</td></tr>
                                                    <tr><td>Tempat/Tgl Lahir</td><td>:</td><td>Batam, 19 November 2006</td></tr>
                                                    <tr><td>NPM</td><td>:</td><td>261726201206</td></tr>
                                                    <tr><td>Program Studi</td><td>:</td><td>S1-TEKNIK INDUSTRI</td></tr>
                                                    <tr><td>Jenjang Pendidikan</td><td>:</td><td>S-1</td></tr>
                                                </table>

                                                <p class="mb-2 text-justify" id="prev_aktif_isi"></p>
                                                <p class="mb-2 text-justify" id="prev_aktif_penutup"></p>

                                                <div class="d-flex justify-content-end mt-2">
                                                    <div style="width: 190px; font-size: 10.5px;">
                                                        <p class="mb-0"><span id="prev_aktif_kota">{{ $templateAktif->kota_surat }}</span>, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                                                        <p class="mb-0">Universitas Ibnu Sina</p>
                                                        <p class="mb-0" id="prev_aktif_label_ttd">{{ $templateAktif->label_penandatangan }}</p>
                                                        <div class="tpl-qr-placeholder" title="QR Code Validasi Otomatis">
                                                            <i class="fa-solid fa-qrcode"></i>
                                                        </div>
                                                        <p class="mb-0 font-weight-bold" style="text-decoration: underline;" id="prev_aktif_ttd_nama">Leni Utami, S.Si, MKM</p>
                                                        <p class="mb-0">NUP. <span id="prev_aktif_ttd_nup">7770708444</span></p>
                                                    </div>
                                                </div>

                                                <div id="prev_aktif_tembusan_wrap" class="mt-2" style="font-size: 10.5px;">
                                                    <p class="mb-0">Tembusan:</p>
                                                    <div id="prev_aktif_tembusan" style="margin-left: 12px;"></div>
                                                </div>

                                                <div id="prev_aktif_catatan_wrap" class="tpl-catatan">
                                                    <p class="mb-0" id="prev_aktif_catatan"></p>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ==================== TAB 2: SURAT LAYANAN AKADEMIK ==================== --}}
                        <div class="tab-pane fade {{ $activeTab === 'surat_akademik' ? 'show active' : '' }}"
                            id="pane-surat-akademik" role="tabpanel">
                            <div class="row">
                                {{-- SISI KIRI: FORM EDITOR --}}
                                <div class="col-lg-6 mb-4 mb-lg-0 tpl-form-card">
                                    <form action="{{ route('suratTemplate.update', 'surat_akademik') }}" method="POST" id="form-akademik">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            {{-- 1. Judul & Kode Nomor --}}
                                            <div class="col-md-7 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">1. Judul Formulir / Surat</label>
                                                <input type="text" id="akad_judul" name="judul_surat" class="form-control akad-live"
                                                    value="{{ old('judul_surat', $templateAkademik->judul_surat) }}" required>
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Kode Nomor Surat</label>
                                                <input type="text" id="akad_kode_nomor" name="kode_nomor_surat" class="form-control akad-live"
                                                    value="{{ old('kode_nomor_surat', $templateAkademik->kode_nomor_surat) }}"
                                                    placeholder="Contoh: UIS.B1/LA">
                                                <small class="text-muted">Format PDF: <code>001/[Kode]/XII/{{ date('Y') }}</code></small>
                                            </div>

                                            {{-- 2. Teks Pembuka --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">2. Teks Pembuka</label>
                                                <input type="text" id="akad_pembuka" name="teks_pembuka" class="form-control akad-live"
                                                    value="{{ old('teks_pembuka', $templateAkademik->teks_pembuka) }}">
                                            </div>

                                            {{-- 3. Pengantar & Daftar Lampiran --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">3. Kalimat Pengantar Lampiran</label>
                                                <input type="text" id="akad_isi" name="teks_isi" class="form-control akad-live"
                                                    value="{{ old('teks_isi', $templateAkademik->teks_isi) }}">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">4. Daftar Lampiran (1 baris per poin)</label>
                                                <textarea id="akad_lampiran" name="teks_lampiran" rows="4" class="form-control akad-live">{{ old('teks_lampiran', $templateAkademik->teks_lampiran) }}</textarea>
                                                <small class="text-muted">Setiap baris baru otomatis diberi nomor urut (1, 2, 3, dst).</small>
                                            </div>

                                            {{-- 5. Kalimat Penutup --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">5. Kalimat Penutup</label>
                                                <textarea id="akad_penutup" name="teks_penutup" rows="2" class="form-control akad-live">{{ old('teks_penutup', $templateAkademik->teks_penutup) }}</textarea>
                                            </div>

                                            {{-- 6. Bagian Tanda Tangan Pemohon --}}
                                            <div class="col-md-5 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">6. Kota Surat</label>
                                                <input type="text" id="akad_kota" name="kota_surat" class="form-control akad-live"
                                                    value="{{ old('kota_surat', $templateAkademik->kota_surat) }}" required>
                                            </div>
                                            <div class="col-md-7 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Label Pemohon (di Atas TTD Mahasiswa)</label>
                                                <input type="text" id="akad_label_ttd" name="label_penandatangan" class="form-control akad-live"
                                                    value="{{ old('label_penandatangan', $templateAkademik->label_penandatangan) }}"
                                                    placeholder="Contoh: Hormat Saya">
                                            </div>

                                            {{-- 7. Pejabat Penandatangan Bawah (Ka. BAAK & Ka. BAUK) --}}
                                            <div class="col-md-6 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">7. Pejabat TTD 1 (Ka. BAAK)</label>
                                                <select id="akad_penandatangan_id" name="penandatangan_id" class="form-control akad-live">
                                                    <option value="" data-nama="Leni Utami, S.Si, MKM" data-nup="7770708444">-- Otomatis (Ka. BAAK) --</option>
                                                    @foreach ($pegawais as $pg)
                                                        <option value="{{ $pg->id }}"
                                                            data-nama="{{ $pg->nama_staff }}"
                                                            data-nup="{{ $pg->nup ?: ($pg->nip ?: ($pg->nidn ?: '-')) }}"
                                                            {{ old('penandatangan_id', $defaultAkadSigner1Id) == $pg->id ? 'selected' : '' }}>
                                                            {{ $pg->nama_staff }} — {{ $pg->jabatan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">Pejabat TTD 2 (Ka. BAUK)</label>
                                                <select id="akad_penandatangan_2_id" name="penandatangan_2_id" class="form-control akad-live">
                                                    <option value="" data-nama="Andi Hidayatul Fadlilah, S.E., M.Si.AK" data-nup="1011088401">-- Otomatis (Ka. BAUK) --</option>
                                                    @foreach ($pegawais as $pg)
                                                        <option value="{{ $pg->id }}"
                                                            data-nama="{{ $pg->nama_staff }}"
                                                            data-nup="{{ $pg->nup ?: ($pg->nip ?: ($pg->nidn ?: '-')) }}"
                                                            {{ old('penandatangan_2_id', $defaultAkadSigner2Id) == $pg->id ? 'selected' : '' }}>
                                                            {{ $pg->nama_staff }} — {{ $pg->jabatan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- 8. Catatan Kaki --}}
                                            <div class="col-12 mb-3">
                                                <label class="font-weight-bold text-uppercase text-muted">8. Catatan Kaki (Opsional)</label>
                                                <textarea id="akad_catatan" name="catatan_kaki" rows="2" class="form-control akad-live" placeholder="Kosongkan jika tidak perlu catatan kaki">{{ old('catatan_kaki', $templateAkademik->catatan_kaki) }}</textarea>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                            <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                                onclick="confirmResetTemplate('reset-akademik-form', 'Surat Layanan Akademik')">
                                                <i class="fa-solid fa-rotate-left mr-1"></i> Reset Default
                                            </button>
                                            <button type="submit" class="btn btn-success px-4 font-weight-bold shadow-sm">
                                                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Surat Akademik
                                            </button>
                                        </div>
                                    </form>

                                    <form id="reset-akademik-form" action="{{ route('suratTemplate.reset', 'surat_akademik') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>

                                {{-- SISI KANAN: LIVE PREVIEW SURAT AKADEMIK --}}
                                <div class="col-lg-6">
                                    <div class="tpl-preview-sticky">
                                        <div class="tpl-preview-frame">
                                            <div class="tpl-preview-header">
                                                <span><i class="fa-solid fa-eye text-primary mr-1"></i> Live Preview Surat Layanan Akademik</span>
                                                <span class="badge badge-primary px-2 py-1">A4 1 Lembar</span>
                                            </div>

                                            <div class="tpl-paper-stage" id="stage_akademik">
                                                <div class="tpl-paper font-times" id="paper_akademik">
                                                <div class="tpl-kop">
                                                    <img src="{{ asset('assets/images/logouis.png') }}" alt="Logo UIS">
                                                    <div class="tpl-kop-text">
                                                        <p class="yayasan">YAYASAN PENDIDIKAN IBNU SINA BATAM (YAPISTA)</p>
                                                        <p class="univ">UNIVERSITAS IBNU SINA (UIS)</p>
                                                        <p class="addr">Jalan Teuku Umar, Lubuk Baja Kota Batam Indonesia Telp. 0778 425391</p>
                                                        <p class="addr">Email: info@uis.ac.id/ibnusina@gmail.com | Website: uis.ac.id</p>
                                                    </div>
                                                </div>
                                                <div class="tpl-kop-line-thick"></div>
                                                <div class="tpl-kop-line-thin"></div>

                                                <p class="tpl-doc-title" style="text-decoration: none;" id="prev_akad_judul">{{ $templateAkademik->judul_surat }}</p>
                                                <p class="tpl-doc-no text-muted" style="font-size: 9.5px;">No PDF: 006/<span id="prev_akad_kode">{{ $templateAkademik->kode_nomor_surat ?: 'UIS.B1/LA' }}</span>/XII/{{ date('Y') }}</p>

                                                <p class="mb-1">Fakultas &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : Fakultas Sains dan Teknologi</p>
                                                <p class="mb-1" id="prev_akad_pembuka">{{ $templateAkademik->teks_pembuka }}</p>

                                                <table class="tpl-table">
                                                    <tr><td>NAMA</td><td>:</td><td>Rinaldi letasado</td></tr>
                                                    <tr><td>NPM</td><td>:</td><td>261736201054</td></tr>
                                                    <tr><td>Semester</td><td>:</td><td>I (Satu)</td></tr>
                                                    <tr><td>Prodi</td><td>:</td><td>S1-TEKNIK PERKAPALAN</td></tr>
                                                    <tr><td>Sudah/Belum Pernah Cuti</td><td>:</td><td>Belum Pernah Cuti</td></tr>
                                                    <tr><td>Mengajukan Permohonan</td><td>:</td><td>Pindah Kelas</td></tr>
                                                    <tr><td>Alasan Cuti Akademik</td><td>:</td><td>Pindah kelas malam karena bekerja</td></tr>
                                                </table>

                                                <p class="mb-1" id="prev_akad_isi"></p>
                                                <ol id="prev_akad_lampiran" class="pl-4 mb-2" style="font-size: 10.5px;"></ol>
                                                <p class="mb-2" id="prev_akad_penutup"></p>

                                                <div class="tpl-sig-grid">
                                                    <div class="sig-col">
                                                        <p class="mb-0">Mengetahui/Menyetujui</p>
                                                        <p class="mb-0">Pembimbing Akademik</p>
                                                        <div class="tpl-sig-space"></div>
                                                        <p class="mb-0 font-weight-bold" style="text-decoration: underline;">YUNI HARDI, ST., MM</p>
                                                        <p class="mb-0">NIDN: 1026067406</p>
                                                    </div>
                                                    <div class="sig-col">
                                                        <p class="mb-0"><span id="prev_akad_kota">{{ $templateAkademik->kota_surat }}</span>, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                                                        <p class="mb-0" id="prev_akad_label_ttd">{{ $templateAkademik->label_penandatangan }}</p>
                                                        <div class="tpl-sig-space"></div>
                                                        <p class="mb-0 font-weight-bold" style="text-decoration: underline;">Rinaldi letasado</p>
                                                        <p class="mb-0">261736201054</p>
                                                    </div>
                                                </div>

                                                <div class="text-center mt-2" style="font-size: 10px;">
                                                    <p class="mb-0">Ketua Prodi</p>
                                                    <div class="tpl-sig-space" style="height: 22px;"></div>
                                                    <p class="mb-0 font-weight-bold" style="text-decoration: underline;">YUNI HARDI, ST., MM</p>
                                                    <p class="mb-0">NUP: 1026067406</p>
                                                </div>

                                                <div class="tpl-sig-grid mt-2">
                                                    <div class="sig-col">
                                                        <p class="mb-0">Ka. BAAK</p>
                                                        <div class="tpl-sig-space" style="height: 22px;"></div>
                                                        <p class="mb-0 font-weight-bold" style="text-decoration: underline;" id="prev_akad_kabaak_nama">Leni Utami, S.Si, MKM</p>
                                                        <p class="mb-0">NUP. <span id="prev_akad_kabaak_nup">7770708444</span></p>
                                                    </div>
                                                    <div class="sig-col">
                                                        <p class="mb-0">Ka. BAUK</p>
                                                        <div class="tpl-sig-space" style="height: 22px;"></div>
                                                        <p class="mb-0 font-weight-bold" style="text-decoration: underline;" id="prev_akad_kabauk_nama">Andi Hidayatul Fadlilah, S.E., M.Si.AK</p>
                                                        <p class="mb-0">NUP. <span id="prev_akad_kabauk_nup">1011088401</span></p>
                                                    </div>
                                                </div>

                                                <div id="prev_akad_catatan_wrap" class="tpl-catatan" style="display: none;">
                                                    <p class="mb-0" id="prev_akad_catatan"></p>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function escapeHtml(text) {
                return (text || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function nl2br(text) {
                return escapeHtml(text).replace(/\r?\n/g, '<br>');
            }

            function renderAktifPreview() {
                $('#prev_aktif_judul').text($('#aktif_judul_surat').val() || 'SURAT KETERANGAN');
                $('#prev_aktif_kode').text($('#aktif_kode_nomor').val() || 'UIS.B1/LL');
                $('#prev_aktif_kota').text($('#aktif_kota').val() || 'Batam');
                $('#prev_aktif_pembuka').text($('#aktif_pembuka').val() || '');
                $('#prev_aktif_sub_pembuka').text($('#aktif_sub_pembuka').val() || '');
                $('#prev_aktif_jabatan').text($('#aktif_jabatan').val() || '');
                $('#prev_aktif_label_ttd').text($('#aktif_label_ttd').val() || 'Kepala BAAK');

                const selAktifSigner = $('#aktif_penandatangan_id option:selected');
                if (selAktifSigner.length) {
                    const sNama = selAktifSigner.data('nama') || 'Leni Utami, S.Si, MKM';
                    const sNup = selAktifSigner.data('nup') || '-';
                    $('#prev_aktif_ttd_nama_top').text(sNama);
                    $('#prev_aktif_ttd_nama').text(sNama);
                    $('#prev_aktif_ttd_nup').text(sNup);
                }

                let isi = $('#aktif_teks_isi').val() || '';
                isi = isi
                    .replace(/\{fakultas\}/g, 'Fakultas Sains dan Teknologi')
                    .replace(/\{semester\}/g, 'Gasal')
                    .replace(/\{tahun_akademik\}/g, '2026/2027')
                    .replace(/\{prodi\}/g, 'S1-TEKNIK INDUSTRI')
                    .replace(/\{nama\}/g, 'M. ALDWI REFANSA')
                    .replace(/\{npm\}/g, '261726201206');
                $('#prev_aktif_isi').html(nl2br(isi));
                $('#prev_aktif_penutup').html(nl2br($('#aktif_penutup').val() || ''));

                const tembusanLines = ($('#aktif_tembusan').val() || '')
                    .split(/\r?\n/)
                    .map(s => s.trim())
                    .filter(Boolean);
                if (tembusanLines.length > 0) {
                    $('#prev_aktif_tembusan_wrap').show();
                    $('#prev_aktif_tembusan').html(tembusanLines.map(l => '<p class="mb-0">' + escapeHtml(l) + '</p>').join(''));
                } else {
                    $('#prev_aktif_tembusan_wrap').hide();
                }

                const catatan = ($('#aktif_catatan').val() || '').trim();
                if (catatan) {
                    $('#prev_aktif_catatan_wrap').show();
                    $('#prev_aktif_catatan').html(nl2br(catatan));
                } else {
                    $('#prev_aktif_catatan_wrap').hide();
                }
            }

            function renderAkademikPreview() {
                $('#prev_akad_judul').text($('#akad_judul').val() || 'FORMULIR LAYANAN AKADEMIK');
                $('#prev_akad_kode').text($('#akad_kode_nomor').val() || 'UIS.B1/LA');
                $('#prev_akad_kota').text($('#akad_kota').val() || 'Batam');
                $('#prev_akad_pembuka').text($('#akad_pembuka').val() || '');
                $('#prev_akad_label_ttd').text($('#akad_label_ttd').val() || 'Hormat Saya');
                $('#prev_akad_isi').html(nl2br($('#akad_isi').val() || ''));
                $('#prev_akad_penutup').html(nl2br($('#akad_penutup').val() || ''));

                const selKabaak = $('#akad_penandatangan_id option:selected');
                if (selKabaak.length) {
                    $('#prev_akad_kabaak_nama').text(selKabaak.data('nama') || 'Leni Utami, S.Si, MKM');
                    $('#prev_akad_kabaak_nup').text(selKabaak.data('nup') || '-');
                }
                const selKabauk = $('#akad_penandatangan_2_id option:selected');
                if (selKabauk.length) {
                    $('#prev_akad_kabauk_nama').text(selKabauk.data('nama') || 'Andi Hidayatul Fadlilah, S.E., M.Si.AK');
                    $('#prev_akad_kabauk_nup').text(selKabauk.data('nup') || '-');
                }

                const lampiranLines = ($('#akad_lampiran').val() || '')
                    .split(/\r?\n/)
                    .map(s => s.trim())
                    .filter(Boolean);
                if (lampiranLines.length > 0) {
                    $('#prev_akad_lampiran').show().html(lampiranLines.map(l => '<li>' + escapeHtml(l) + '</li>').join(''));
                } else {
                    $('#prev_akad_lampiran').hide().empty();
                }

                const catatan = ($('#akad_catatan').val() || '').trim();
                if (catatan) {
                    $('#prev_akad_catatan_wrap').show();
                    $('#prev_akad_catatan').html(nl2br(catatan));
                } else {
                    $('#prev_akad_catatan_wrap').hide();
                }
            }

            function fitPaperPreview(stageId, paperId) {
                const stage = document.getElementById(stageId);
                const paper = document.getElementById(paperId);
                if (!stage || !paper || stage.offsetParent === null) return;

                paper.style.transform = 'none';
                stage.style.height = 'auto';

                const stageRect = stage.getBoundingClientRect();
                const availHeight = Math.max(360, window.innerHeight - stageRect.top - 28);
                const availWidth = Math.max(240, stage.clientWidth - 8);

                const paperHeight = paper.scrollHeight;
                const paperWidth = paper.offsetWidth;

                const scale = Math.min(availHeight / paperHeight, availWidth / paperWidth, 0.92);
                paper.style.transform = 'scale(' + scale.toFixed(4) + ')';
                stage.style.height = Math.ceil(paperHeight * scale + 8) + 'px';
            }

            function fitAllPreviews() {
                fitPaperPreview('stage_aktif', 'paper_aktif');
                fitPaperPreview('stage_akademik', 'paper_akademik');
            }

            $(document).ready(function () {
                if ($.fn.select2) {
                    $('#aktif_penandatangan_id, #akad_penandatangan_id, #akad_penandatangan_2_id').select2({
                        width: '100%',
                        placeholder: 'Cari nama atau jabatan pegawai...'
                    });
                }

                renderAktifPreview();
                renderAkademikPreview();
                fitAllPreviews();

                $('.aktif-live').on('input change select2:select', function () {
                    renderAktifPreview();
                    fitPaperPreview('stage_aktif', 'paper_aktif');
                });
                $('.akad-live').on('input change select2:select', function () {
                    renderAkademikPreview();
                    fitPaperPreview('stage_akademik', 'paper_akademik');
                });

                $(window).on('load resize', fitAllPreviews);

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
                    target.trigger('input');
                });

                $('#templateTabs a[data-toggle="tab"]').on('shown.bs.tab', function () {
                    $('#templateTabs a').removeClass('bg-light text-dark');
                    $('#templateTabs a:not(.active)').addClass('bg-light text-dark');
                    fitAllPreviews();
                });
            });
        })();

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
