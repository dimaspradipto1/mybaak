<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Aktif</title>
    <style>
        @page {
            margin: 14mm 18mm 14mm 18mm;
            size: A4 portrait;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #111;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .kop-table td {
            vertical-align: middle;
        }
        .kop-logo {
            width: 82px;
            text-align: center;
        }
        .kop-logo img {
            width: 78px;
            height: auto;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text h1 {
            font-size: 12.5pt;
            font-weight: bold;
            margin: 0;
            color: #006600;
        }
        .kop-text h2 {
            font-size: 19pt;
            font-weight: bold;
            margin: 2px 0;
            color: #006600;
        }
        .kop-text p {
            font-size: 9.5pt;
            margin: 1px 0;
            color: #000;
        }
        .line-thick {
            border-top: 3px solid #006600;
            margin-top: 4px;
            margin-bottom: 2px;
        }
        .line-thin {
            border-top: 1px solid #006600;
            margin-bottom: 16px;
        }
        .title-section {
            text-align: center;
            margin-top: 8px;
            margin-bottom: 16px;
        }
        .title-section h3 {
            font-size: 13.5pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 3px 0;
        }
        .title-section p {
            font-size: 10.5pt;
            margin: 0;
        }
        .content {
            text-align: justify;
            margin-bottom: 10px;
            font-size: 10.5pt;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-left: 32px;
            margin-bottom: 12px;
            font-size: 10.5pt;
        }
        .details-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .details-table td.label {
            width: 150px;
        }
        .details-table td.colon {
            width: 14px;
            text-align: center;
        }
        .signature-table {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
        }
        .signature-table td {
            vertical-align: top;
            font-size: 10.5pt;
        }
        .qr-wrapper {
            margin: 8px 0 6px 0;
        }
        .qr-wrapper img {
            width: 82px;
            height: 82px;
        }
        .tembusan {
            margin-top: 22px;
            font-size: 10.5pt;
        }
        .tembusan p {
            margin: 0;
        }
        .catatan {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8.5pt;
            font-style: italic;
            color: #444;
        }
        .catatan p {
            margin: 2px 0;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('assets/images/logouis.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
        }

        $tahun = $suratAktif->created_at ? $suratAktif->created_at->format('Y') : date('Y');
        $validationUrl = route('suratAktif.validasi', $suratAktif);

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

        $qrImgSrc = '';
        try {
            $dns2d = new \Milon\Barcode\DNS2D();
            $qrPng = $dns2d->getBarcodePNG($validationUrl, 'QRCODE', 4, 4);
            if (!empty($qrPng)) {
                $qrImgSrc = 'data:image/png;base64,' . $qrPng;
            }
        } catch (\Throwable $e) {
            try {
                $dns2d = new \Milon\Barcode\DNS2D();
                $qrSvg = $dns2d->getBarcodeSVG($validationUrl, 'QRCODE', 2.5, 2.5);
                if (!empty($qrSvg)) {
                    $qrImgSrc = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
                }
            } catch (\Throwable $e2) {
                $qrImgSrc = '';
            }
        }
    @endphp

    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo UIS">
                @endif
            </td>
            <td class="kop-text">
                <h1>YAYASAN PENDIDIKAN IBNU SINA BATAM (YAPISTA)</h1>
                <h2>UNIVERSITAS IBNU SINA (UIS)</h2>
                <p>Jalan Teuku Umar, Lubuk Baja Kota Batam Indonesia Telp. 0778 425391</p>
                <p>Email: info@uis.ac.id/ibnusina@gmail.com | Website: uis.ac.id</p>
            </td>
        </tr>
    </table>
    <div class="line-thick"></div>
    <div class="line-thin"></div>

    <div class="title-section">
        <h3>{{ $tpl->judul_surat ?: 'SURAT KETERANGAN' }}</h3>
        <p>No: {{ str_pad($no_surat, 3, '0', STR_PAD_LEFT) }}/{{ $kodeNomor }}/{{ $bulanRomawi }}/{{ $tahun }}</p>
    </div>

    <div class="content">
        {{ $tpl->teks_pembuka ?: 'Yang bertanda tangan di bawah ini:' }}
    </div>

    <table class="details-table">
        <tr>
            <td class="label">Nama</td>
            <td class="colon">:</td>
            <td>{{ $pegawai->nama_staff ?? 'Kepala BAAK' }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="colon">:</td>
            <td>{{ $tpl->jabatan_penandatangan ?: 'Kepala Biro Administrasi Akademik Kemahasiswaan' }}</td>
        </tr>
    </table>

    <div class="content">
        {{ $tpl->teks_sub_pembuka ?: 'Dengan ini menerangkan bahwa:' }}
    </div>

    <table class="details-table">
        <tr>
            <td class="label">Nama Mahasiswa</td>
            <td class="colon">:</td>
            <td>{{ $suratAktif->users->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tempat/Tgl Lahir</td>
            <td class="colon">:</td>
            <td>{{ $suratAktif->tempat_lahir ?? '-' }}, {{ $suratAktif->tgl_lahir ? \Carbon\Carbon::parse($suratAktif->tgl_lahir)->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="label">NPM</td>
            <td class="colon">:</td>
            <td>{{ $suratAktif->npm }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi</td>
            <td class="colon">:</td>
            <td>{{ $program_studi }}</td>
        </tr>
        <tr>
            <td class="label">Jenjang Pendidikan</td>
            <td class="colon">:</td>
            <td>{{ $suratAktif->jenjang_pendidikan ?? 'S-1' }}</td>
        </tr>
    </table>

    <div class="content">
        {!! nl2br(e($isiSurat)) !!}
    </div>

    @if(!empty($tpl->teks_penutup))
        <div class="content">
            {!! nl2br(e($tpl->teks_penutup)) !!}
        </div>
    @endif

    <table class="signature-table">
        <tr>
            <td style="width: 58%;"></td>
            <td style="width: 42%; text-align: left;">
                {{ $kotaSurat }}, {{ \Carbon\Carbon::parse($suratAktif->created_at ?? now())->translatedFormat('d F Y') }}<br>
                Universitas Ibnu Sina<br>
                {{ $tpl->label_penandatangan ?: 'Kepala BAAK' }}<br>

                <div class="qr-wrapper">
                    @if($qrImgSrc)
                        <img src="{{ $qrImgSrc }}" alt="QR Validasi">
                    @else
                        <br><br><br>
                    @endif
                </div>

                <strong><u>{{ $pegawai->nama_staff ?? 'Kepala BAAK' }}</u></strong><br>
                NUP. {{ $pegawai->nup ?? ($pegawai->nip ?? ($pegawai->nidn ?? '-')) }}
            </td>
        </tr>
    </table>

    @if(!empty($tembusanItems))
        <div class="tembusan">
            <p>Tembusan:</p>
            @foreach($tembusanItems as $tItem)
                <p style="margin-left: 18px;">{{ $tItem }}</p>
            @endforeach
        </div>
    @endif

    @if(!empty($tpl->catatan_kaki))
        <div class="catatan">
            <p>{!! nl2br(e($tpl->catatan_kaki)) !!}</p>
        </div>
    @endif
</body>
</html>
