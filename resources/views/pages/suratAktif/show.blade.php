<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Aktif</title>
    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('assets/images/logouis.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 16mm;
        }

        html, body {
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 0;
            line-height: 1.4;
            color: #222;
            font-size: 13px;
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

        .page {
            width: 210mm;
            min-width: 210mm;
            min-height: 273mm;
            background: #fff;
            padding: 14mm 18mm;
            box-sizing: border-box;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.12);
            border-radius: 6px;
            display: flex;
            flex-direction: column;
            transform-origin: top center;
            flex-shrink: 0;
        }

        .page-body {
            flex: 1 0 auto;
        }

        @media print {
            html, body {
                width: 100%;
                height: auto;
                overflow: hidden;
                background: #fff !important;
                margin: 0;
                padding: 0;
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

            .page {
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                min-width: 0 !important;
                min-height: 268mm !important;
                max-height: 272mm !important;
                transform: none !important;
                page-break-after: avoid;
                break-after: avoid;
            }
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .kop-surat img {
            float: left;
            width: 84px;
            margin-right: 10px;
        }

        .kop-surat h1 {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
            color: green;
        }

        .kop-surat h2 {
            font-size: 30px;
            margin: 2px 0;
            color: green;
        }

        .kop-surat p {
            font-size: 13px;
            margin: 2px 0;
            color: black;
            margin-left: 94px;
        }

        .kop-surat hr {
            border: none;
            border-top: 3px solid green;
            margin: 6px 0 2px 0;
            clear: both;
        }

        .kop-surat hr.thin {
            border-top: 1px solid green;
            margin: 0;
        }

        .letter-header {
            width: 100%;
            text-align: center;
            margin-top: 10px;
            margin-bottom: 14px;
        }

        .letter-header td {
            vertical-align: top;
        }

        .content {
            margin-top: 8px;
            text-align: justify;
        }

        .content p {
            margin: 6px 0;
        }

        .details-table {
            margin: 6px 0 8px 42px;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .details-table td:first-child {
            width: 150px;
        }

        .details-table td:nth-child(2) {
            width: 14px;
            text-align: center;
        }

        .signature-section {
            margin-top: 24px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .signature-box {
            text-align: left;
            width: 260px;
            font-size: 13px;
        }

        .signature-box p {
            margin: 1px 0;
        }

        .footer-tembusan {
            margin-top: 24px;
            font-size: 13px;
        }

        .footer-tembusan p {
            margin: 0;
        }

        .catatan {
            margin-top: auto;
            padding-top: 18px;
            font-size: 10px;
            font-style: italic;
            text-align: center;
            color: #444;
            page-break-inside: avoid;
        }

        .catatan p {
            margin: 2px 0;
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
    $tpl = \App\Models\SuratTemplate::forType(\App\Models\SuratTemplate::KODE_SURAT_AKTIF);
    $kodeNomor = $tpl->kode_nomor_surat ?: 'UIS.B1/LL';
    $kotaSurat = $tpl->kota_surat ?: 'Batam';
    $isiSurat = \App\Models\SuratTemplate::replacePlaceholders($tpl->teks_isi, [
        '{fakultas}' => $suratAktif->fakultas ?? '',
        '{semester}' => $suratAktif->status_semester ?? ($suratAktif->semester ?? '-'),
        '{tahun_akademik}' => $suratAktif->tahun_akademik ?? '-',
        '{nama}' => $suratAktif->users->name ?? '-',
        '{npm}' => $suratAktif->npm ?? '-',
        '{prodi}' => $program_studi ?? '-',
    ]);
    $tembusanItems = $tpl->getTembusanItems();
    ?>

    <div class="preview-wrapper">
        <div id="previewHeader" class="no-print">
            {{-- Tombol Aksi Kanan Atas --}}
            <div class="preview-toolbar">
                <a href="{{ route('suratAktif.download', $suratAktif) }}" class="preview-btn preview-btn-download">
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
            <div id="paperSheet" class="page">
                <div class="page-body">
                    <!-- Kop Surat Section -->
                    <div class="kop-surat">
                        <img src="{{ asset('assets/images/logouis.png') }}" alt="Logo Universitas Ibnu Sina">
                        <div class="text-center">
                            <h1>YAYASAN PENDIDIKAN IBNU SINA BATAM (YAPISTA)</h1>
                            <h2>UNIVERSITAS IBNU SINA (UIS)</h2>
                            <p>Jalan Teuku Umar, Lubuk Baja Kota Batam Indonesia Telp. 0778 425391</p>
                            <p>Email: info@uis.ac.id/ibnusina@gmail.com | Website: uis.ac.id</p>
                        </div>
                        <hr>
                        <hr class="thin">
                    </div>

                    <!-- Letter Header -->
                    <table class="letter-header">
                        <tr>
                            <td style="text-align: center; font-size: 18px; font-weight: bold; text-decoration: underline;">
                                {{ $tpl->judul_surat ?: 'SURAT KETERANGAN' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center; font-size: 13px; padding-top: 2px;">
                                No: {{ str_pad($no_surat, 3, '0', STR_PAD_LEFT) }}/{{ $kodeNomor }}/{{ $bulanRomawi }}/{{ \Carbon\Carbon::now()->format('Y') }}
                            </td>
                        </tr>
                    </table>

                    <div class="content">
                        <p>{{ $tpl->teks_pembuka ?: 'Yang bertanda tangan di bawah ini:' }}</p>
                    </div>

                    <table class="details-table">
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                            <td>{{ $pegawai->nama_staff ?? 'Data tidak ditemukan' }}</td>
                        </tr>
                        <tr>
                            <td>Jabatan</td>
                            <td>:</td>
                            <td>{{ $tpl->jabatan_penandatangan ?: 'Kepala Biro Administrasi Akademik Kemahasiswaan' }}</td>
                        </tr>
                    </table>

                    <div class="content">
                        <p>{{ $tpl->teks_sub_pembuka ?: 'Dengan ini menerangkan bahwa:' }}</p>
                    </div>

                    <table class="details-table">
                        <tr>
                            <td>Nama Mahasiswa</td>
                            <td>:</td>
                            <td>{{ $suratAktif->users->name }}</td>
                        </tr>
                        <tr>
                            <td>Tempat/Tgl Lahir</td>
                            <td>:</td>
                            <td>{{ $suratAktif->tempat_lahir }}, {{ \Carbon\Carbon::parse($suratAktif->tgl_lahir)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td>NPM</td>
                            <td>:</td>
                            <td>{{ $suratAktif->npm }}</td>
                        </tr>
                        <tr>
                            <td>Program Studi</td>
                            <td>:</td>
                            <td>{{ $program_studi }}</td>
                        </tr>
                        <tr>
                            <td>Jenjang Pendidikan</td>
                            <td>:</td>
                            <td>{{ $suratAktif->jenjang_pendidikan }}</td>
                        </tr>
                    </table>

                    <div class="content">
                        <p>{!! nl2br(e($isiSurat)) !!}</p>
                        @if(!empty($tpl->teks_penutup))
                            <p>{!! nl2br(e($tpl->teks_penutup)) !!}</p>
                        @endif
                    </div>

                    <!-- Signature Section -->
                    <div class="signature-section">
                        <div class="signature-box">
                            <p>{{ $kotaSurat }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                            <p>Universitas Ibnu Sina</p>
                            <p>{{ $tpl->label_penandatangan ?: 'Kepala BAAK' }}</p>

                            <div style="margin: 8px 0 6px 0;">
                                @php
                                    $dns2d = new \Milon\Barcode\DNS2D();
                                    echo $dns2d->getBarcodeSVG(route('suratAktif.validasi', $suratAktif), 'QRCODE', 2.4, 2.4);
                                @endphp
                            </div>

                            <p style="font-weight: bold; text-decoration: underline;">
                                {{ $pegawai->nama_staff ?? 'Data tidak ditemukan' }}
                            </p>
                            <p>NUP. {{ $pegawai->nup ?? 'Data tidak ditemukan' }}</p>
                        </div>
                    </div>

                    @if(!empty($tembusanItems))
                        <!-- Tembusan -->
                        <div class="footer-tembusan">
                            <p>Tembusan:</p>
                            @foreach($tembusanItems as $tItem)
                                <p style="margin-left: 18px;">{{ $tItem }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(!empty($tpl->catatan_kaki))
                    <!-- Catatan Elektronik (tetap di bawah halaman 1) -->
                    <div class="catatan">
                        <p>{!! nl2br(e($tpl->catatan_kaki)) !!}</p>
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
