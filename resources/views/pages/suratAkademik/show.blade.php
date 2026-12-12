<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Layanan Akademik</title>
    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('assets/images/logouis.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 16mm;
        }

        html, body {
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 0;
            font-size: 12px;
            line-height: 1.3;
            color: #000;
            background-color: #eef2f7;
        }

        /* Toolbar Preview di Atas (tidak ikut tercetak) */
        .preview-wrapper {
            max-width: 210mm;
            margin: 10px auto 12px auto;
            padding: 0 12px;
            box-sizing: border-box;
        }

        .preview-toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 2px 0;
        }

        .preview-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .preview-btn-download {
            background-color: #0284c7;
            color: #ffffff;
        }
        .preview-btn-download:hover {
            background-color: #0369a1;
        }

        .preview-btn-print {
            background-color: #046B26;
            color: #ffffff;
        }
        .preview-btn-print:hover {
            background-color: #03541e;
        }

        .preview-divider {
            border: none;
            border-top: 1.5px solid #cbd5e1;
            margin: 8px 0 12px 0;
        }

        .paper-stage {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow: hidden;
        }

        .paper-sheet {
            background: #ffffff;
            width: 210mm;
            min-width: 210mm;
            min-height: 270mm;
            padding: 12mm 16mm;
            box-sizing: border-box;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.12);
            border-radius: 6px;
            transform-origin: top center;
            flex-shrink: 0;
        }

        @media print {
            html, body {
                width: 100%;
                height: auto;
                overflow: hidden;
                background-color: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .preview-wrapper {
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .paper-stage {
                height: auto !important;
                overflow: visible !important;
                display: block !important;
            }
            .paper-sheet {
                width: 100% !important;
                min-width: 0 !important;
                transform: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                min-height: auto !important;
            }
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .kop-surat img {
            float: left;
            width: 82px;
            margin-right: 10px;
        }

        .kop-surat h1 {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
            color: green;
        }

        .kop-surat h2 {
            font-size: 28px;
            margin: 2px 0;
            color: green;
        }

        .kop-surat h3 {
            font-size: 20px;
            margin: 0;
            color: red;
        }

        .kop-surat p {
            font-size: 13px;
            margin: 2px 0;
            color: black;
            margin-left: 92px;
        }

        .kop-surat .contact-info {
            margin-top: 3px;
            font-size: 12px;
        }

        .kop-surat hr {
            border: none;
            border-top: 3px solid green;
            margin: 4px 0 2px 0;
            clear: both;
        }

        .kop-surat hr.thin {
            border-top: 1px solid green;
            margin: 0;
        }

        .letter-header {
            width: 100%;
            margin-top: 6px;
            margin-bottom: 10px;
        }

        .letter-header td {
            vertical-align: top;
        }

        .content {
            margin-top: 8px;
            text-align: justify;
        }

        .row {
            display: flex;
            justify-content: flex-start;
            margin: 4px 0;
        }

        .col {
            margin-right: 10px;
        }

        .row p {
            margin: 0;
        }

        .details-table {
            margin: 8px 0 10px 15px;
            border-collapse: collapse;
            width: calc(100% - 15px);
        }

        .details-table td {
            font-size: 12px;
            line-height: 1.4;
            padding: 2px 4px;
            text-align: left;
            vertical-align: top;
        }

        .details-table td:first-child {
            width: 195px;
        }

        .details-table td:nth-child(2) {
            width: 14px;
            text-align: center;
        }

        .details-table td:last-child {
            padding-left: 4px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            width: 100%;
            margin-top: 16px;
            page-break-inside: avoid;
        }

        .signature-section.centered {
            justify-content: center;
            margin-top: 14px;
        }

        .signature-item {
            width: 44%;
            text-align: center;
        }

        .signature-item.center {
            width: 50%;
            text-align: center;
        }

        .signature-item p {
            margin: 2px 0;
            font-size: 12px;
            line-height: 1.3;
        }

        .signature-space {
            height: 52px;
        }
    </style>

</head>

<body>
    <?php
    use Carbon\Carbon;
    Carbon::setLocale('id');
    
    $bulan = Carbon::now()->format('F Y');
    $petaRomawi = [
        'January' => 'I',
        'February' => 'II',
        'March' => 'III',
        'April' => 'IV',
        'May' => 'V',
        'June' => 'VI',
        'July' => 'VII',
        'August' => 'VIII',
        'September' => 'IX',
        'October' => 'X',
        'November' => 'XI',
        'December' => 'XII',
    ];
    $bulanRomawi = $petaRomawi[date('F', strtotime($bulan))];
    $tpl = \App\Models\SuratTemplate::forType(\App\Models\SuratTemplate::KODE_SURAT_AKADEMIK);
    $kotaSurat = $tpl->kota_surat ?: 'Batam';
    $lampiranItems = $tpl->getLampiranItems();
    ?>

    <div class="preview-wrapper">
        <div id="previewHeader" class="no-print">
            {{-- Tombol Aksi Kanan Atas --}}
            <div class="preview-toolbar">
                <a href="{{ route('suratAkademik.download', $suratAkademik) }}" class="preview-btn preview-btn-download">
                    <i class="fa-solid fa-download"></i> Download PDF
                </a>
                <button type="button" onclick="window.print()" class="preview-btn preview-btn-print">
                    <i class="fa-solid fa-print"></i> Cetak
                </button>
            </div>

            {{-- Garis Pembatas HR Setelah Tombol --}}
            <hr class="preview-divider">
        </div>

        {{-- Area Preview Lembar A4 (Otomatis menyesuaikan tinggi layar tanpa scroll) --}}
        <div id="paperStage" class="paper-stage">
            <div id="paperSheet" class="paper-sheet">

    <!-- Kop Surat Section -->
    <div class="kop-surat">
        <!-- Logo Universitas Ibnu Sina -->
        <img src="{{ asset('assets/images/logouis.png') }}" alt="Logo Universitas Ibnu Sina">

        <!-- Informasi Universitas -->
        <div class="text-center">
            <h1>YAYASAN PENDIDIKAN IBNU SINA BATAM (YAPISTA)</h1>
            <h2>UNIVERSITAS IBNU SINA (UIS)</h2>
            <p>Jalan Teuku Umar, Lubuk Baja Kota Batam Indonesia Telp. 0778 425391</p>
            <p>Email: info@uis.ac.id/ibnusina@gmail.com | Website: uis.ac.id</p>
        </div>

        <!-- Garis Pembatas -->
        <hr>
        <hr class="thin">
    </div>

    <!-- Letter Content Section -->
    <table class="letter-header" style="width: 100%; text-align: center;">
        <tr>
            <td colspan="3" style="text-align: center; font-size: 18px; font-weight: bold;">
                {{ $tpl->judul_surat ?: 'FORMULIR LAYANAN AKADEMIK' }}</td>
        </tr>
    </table>

    <div class="row">
        <div class="col">
            <p>Fakultas</p>
        </div>
        <div class="col">
            <p style="margin-left: 185px;">:</p>
        </div>
        <div class="col">
            <p>{{ $fakultas }}</p>
        </div>
    </div>


    <div class="content">
        <p style="font-size: 12px; line-height: 0.5;">
            {{ $tpl->teks_pembuka ?: 'Yang bertanda tangan di bawah ini:' }}
        </p>
    </div>

    <table class="details-table">
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">NAMA</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5; margin-left: -20px;">
                {{ $suratAkademik->user->name ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">NPM</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->npm }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Semester</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->semester }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Prodi</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->programStudi->program_studi ?? ($programStudi->program_studi ?? '-') }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Sudah/Belum Pernah Cuti</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->status_cuti }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Alamat/No. Telp/HP</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->alamat }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Mengajukan Permohonan</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->permohonan }}
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">Alasan Cuti Akademik</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5;">
                {{ $suratAkademik->alasan_cuti }}
            </td>
        </tr>
    </table>

    <div class="content">
        @if(!empty($tpl->teks_isi))
            <p style="font-size: 12px; line-height: 1.5;">
                {!! nl2br(e($tpl->teks_isi)) !!}
            </p>
        @endif
        @if(!empty($lampiranItems))
            <ol style="font-size: 12px; line-height: 1.5; margin-top: -10px;">
                @foreach($lampiranItems as $lItem)
                    <li>{{ $lItem }}</li>
                @endforeach
            </ol>
        @endif
        @if(!empty($tpl->teks_penutup))
            <p style="font-size: 12px; line-height: 1.5;">
                {!! nl2br(e($tpl->teks_penutup)) !!}
            </p>
        @endif
    </div>

    <!-- Signature Section 1: Pembimbing Akademik & Mahasiswa -->
    <div class="signature-section">
        <div class="signature-item">
            <p>Mengetahui/Menyetujui</p>
            <p>Pembimbing Akademik</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">{{ $dosen->nama_dosen ?? '-' }}</p>
            <p>NIDN: {{ $dosen->nidn ?? '-' }}</p>
        </div>

        <div class="signature-item">
            <p>{{ $kotaSurat }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>{{ $tpl->label_penandatangan ?: 'Hormat Saya' }}</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">
                {{ $suratAkademik->user->name ?? '-' }}</p>
            <p>{{ $suratAkademik->npm ?? '-' }}</p>
        </div>
    </div>

    <!-- Signature Section 2: Ketua Prodi (Centered) -->
    <div class="signature-section centered">
        <div class="signature-item center">
            <p>Ketua Prodi</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">{{ $kaprodi->nama_dosen ?? '-' }}</p>
            <p>NUP: {{ $kaprodi->nup ?? ($kaprodi->nidn ?? '-') }}</p>
        </div>
    </div>

    <!-- Signature Section 3: Ka. BAAK & Ka. BAUK -->
    <div class="signature-section">
        <div class="signature-item">
            <p>Ka. BAAK</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">
                {{ $kabaak->nama_staff ?? '-' }}</p>
            <p>NUP. {{ $kabaak->nup ?? '-' }}</p>
        </div>

        <div class="signature-item">
            <p>Ka. BAUK</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">
                {{ $kabauk->nama_staff ?? '-' }}</p>
            <p>NUP. {{ $kabauk->nup ?? '-' }}</p>
        </div>
    </div>

    @if(!empty($tpl->catatan_kaki))
        <div style="margin-top: 14px; text-align: center; font-size: 10px; font-style: italic; color: #444;">
            <p style="margin: 0;">{!! nl2br(e($tpl->catatan_kaki)) !!}</p>
        </div>
    @endif

            </div>
        </div>
    </div>

    <script>
        (function () {
            function fitPaperToViewport() {
                const paper = document.getElementById('paperSheet');
                const stage = document.getElementById('paperStage');
                const header = document.getElementById('previewHeader');
                if (!paper || !stage) return;

                paper.style.transform = 'none';
                stage.style.height = 'auto';

                const headerHeight = header ? header.offsetHeight : 60;
                const availableHeight = Math.max(320, window.innerHeight - headerHeight - 36);
                const availableWidth = Math.max(280, window.innerWidth - 32);

                const paperHeight = paper.scrollHeight;
                const paperWidth = paper.offsetWidth;

                const scaleByHeight = availableHeight / paperHeight;
                const scaleByWidth = availableWidth / paperWidth;
                const scale = Math.min(scaleByHeight, scaleByWidth, 0.92);

                paper.style.transform = 'scale(' + scale.toFixed(4) + ')';
                stage.style.height = Math.ceil(paperHeight * scale + 12) + 'px';
            }

            window.addEventListener('DOMContentLoaded', fitPaperToViewport);
            window.addEventListener('load', fitPaperToViewport);
            window.addEventListener('resize', fitPaperToViewport);
            window.addEventListener('beforeprint', function () {
                const paper = document.getElementById('paperSheet');
                const stage = document.getElementById('paperStage');
                if (paper) paper.style.transform = 'none';
                if (stage) stage.style.height = 'auto';
            });
            window.addEventListener('afterprint', fitPaperToViewport);
        })();
    </script>

</body>

</html>
