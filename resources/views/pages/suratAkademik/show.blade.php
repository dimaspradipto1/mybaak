<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Layanan Akademik</title>
    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('assets/images/logouis.png') }}" type="image/x-icon">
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
        }

        @media print {
            html, body {
                width: 100%;
                height: auto;
                overflow: hidden;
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

<body onload="window.print()">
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
    ?>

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
                FORMULIR LAYANAN AKADEMIK</td>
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
            Yang bertanda tangan di bawah ini:
        </p>
    </div>

    <table class="details-table">
        <tr>
            <td style="font-size: 12px; line-height: 1.5;">NAMA</td>
            <td style="font-size: 12px; line-height: 1.5;">:</td>
            <td style="font-size: 12px; line-height: 1.5; margin-left: -20px;">
                {{ $suratAkademik->user->name }}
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
                {{ $suratAkademik->programStudi->program_studi }}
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
        <p style="font-size: 12px; line-height: 1.5;">
            Sebagai bahan pertimbangan bersama ini kami lampirkan:
        </p>
        <ol style="font-size: 12px; line-height: 1.5; margin-top: -10px;">
            <li>Surat Pernyataan Mahasiswa Cuti/Pindah Prodi/Pindah Kelas</li>
            <li>KHS Terakhir</li>
            <li>Surat Keterangan lain yang relevan (Surat Keterangan Sakit, Surat Keterangan Bekerja dll)</li>
        </ol>
        <p style="font-size: 12px; line-height: 1.5;">
            Atas perhatian saudara kami ucapkan terima kasih.
        </p>
    </div>

    <!-- Signature Section 1: Pembimbing Akademik & Mahasiswa -->
    <div class="signature-section">
        <div class="signature-item">
            <p>Mengetahui/Menyetujui</p>
            <p>Pembimbing Akademik</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">{{ $dosen->nama_dosen }}</p>
            <p>NIDN: {{ $dosen->nidn }}</p>
        </div>

        <div class="signature-item">
            <p>Batam, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Hormat Saya</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">
                {{ $suratAkademik->user->name }}</p>
            <p>{{ $suratAkademik->npm }}</p>
        </div>
    </div>

    <!-- Signature Section 2: Ketua Prodi (Centered) -->
    <div class="signature-section centered">
        <div class="signature-item center">
            <p>Ketua Prodi</p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline; font-weight: bold; white-space: nowrap;">{{ $kaprodi->nama_dosen }}</p>
            <p>NUP: {{ $kaprodi->nup }}</p>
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

    <!-- Footer Section -->
    {{-- <div class="footer" style="margin-top: 90px;">
        <p>Tembusan:</p>
        <p style="margin-left: 25px; margin-bottom: 30px; margin-top: -10px;">- Arsip</p>
    </div> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Array nama bulan dalam bahasa Indonesia
            var bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September",
                "Oktober", "November", "Desember"
            ];
            var tanggalSekarang = new Date();
            var tanggal = tanggalSekarang.getDate();
            var namaBulan = bulan[tanggalSekarang.getMonth()];
            var tahun = tanggalSekarang.getFullYear();
            var tanggalIndonesia = `Batam, ${tanggal} ${namaBulan} ${tahun}`;
            document.getElementById("tanggal").textContent = tanggalIndonesia;
        });
    </script>

</body>

</html>
