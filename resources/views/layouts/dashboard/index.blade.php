@extends('layouts.dashboard.template')

@section('title', 'Dashboard')
@section('subtitle', 'Sistem Informasi MYBAAK Universitas Ibnu Sina')

@section('content')
    @php
        $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->before(',')->trim();
    @endphp

    <div class="dash">
        {{-- Sapaan & konteks --}}
        <div class="dash-hero">
            <div class="dash-hero__text">
                <div class="dash-hero__date">
                    <i class="far fa-calendar mr-1"></i> {{ $today->translatedFormat('l, d F Y') }}
                    @if ($tahunAkademikAktif)
                        <span class="dash-dot"></span> TA {{ $tahunAkademikAktif }}
                    @endif
                </div>
                <h2 class="dash-hero__title">{{ $greeting }}, {{ $firstName }}</h2>
                <p class="dash-hero__summary">
                    @if ($isMahasiswa)
                        @if ($pengajuanTerakhir && $pengajuanTerakhir['status'] === 'pending')
                            Pengajuan <strong>{{ $pengajuanTerakhir['jenis'] }}</strong> Anda sedang diproses.
                        @elseif ($pengajuanTerakhir && $pengajuanTerakhir['status'] === 'diterima')
                            <strong>{{ $pengajuanTerakhir['jenis'] }}</strong> Anda sudah terbit dan siap dicetak.
                        @else
                            Ajukan surat keterangan atau layanan akademik secara online, tanpa antre.
                        @endif
                    @else
                        @php $ringkas = []; @endphp
                        @if (!empty($canSurat))
                            @php $ringkas[] = $suratStats['status']['pending'] > 0
                                ? '<strong>' . $suratStats['status']['pending'] . ' pengajuan surat</strong> menunggu diproses'
                                : 'tidak ada pengajuan surat yang menunggu'; @endphp
                        @endif
                        @if ($tagBelumDibaca > 0)
                            @php $ringkas[] = '<strong>' . $tagBelumDibaca . ' dokumen baru</strong> dibagikan ke Anda'; @endphp
                        @endif
                        @if ($arsipModules->isNotEmpty() && $arsipBaruBulanIni > 0)
                            @php $ringkas[] = $arsipBaruBulanIni . ' arsip ditambahkan bulan ini'; @endphp
                        @endif
                        {!! $ringkas ? \Illuminate\Support\Str::ucfirst(implode(', ', $ringkas)) . '.' : 'Berikut ringkasan pekerjaan Anda hari ini.' !!}
                    @endif
                </p>
            </div>
            <div class="dash-hero__actions">
                @if ($isMahasiswa)
                    <a href="{{ route('suratAktif.create') }}" class="btn dash-btn dash-btn--primary">
                        <i class="fas fa-plus mr-1"></i> Ajukan Surat Aktif
                    </a>
                    <a href="{{ route('suratAkademik.create') }}" class="btn dash-btn dash-btn--ghost">
                        <i class="fas fa-plus mr-1"></i> Surat Akademik
                    </a>
                @else
                    @if (!empty($canSurat) && $suratStats['status']['pending'] > 0)
                        <a href="#antrian" class="btn dash-btn dash-btn--primary">
                            <i class="fas fa-inbox mr-1"></i> Proses Antrian
                        </a>
                    @endif
                    @if ($arsipModules->isNotEmpty())
                        <a href="{{ route('semantic.index') }}" class="btn dash-btn dash-btn--ghost">
                            <i class="fas fa-magnifying-glass mr-1"></i> Cari Arsip
                        </a>
                    @endif
                @endif
            </div>
        </div>

        @if ($isMahasiswa)
            @include('layouts.dashboard.partials.mahasiswa')
        @else
            @include('layouts.dashboard.partials.kpi')

            {{-- Pengelola arsip: dokumen yang dibagikan ditampilkan lebih dulu --}}
            @if (!$isAdmin && $arsipModules->isNotEmpty())
                @include('layouts.dashboard.partials.dokumen-saya')
            @endif

            @if (!empty($canSurat))
                @include('layouts.dashboard.partials.surat')
            @endif

            @if ($arsipModules->isNotEmpty())
                @include('layouts.dashboard.partials.arsip')
            @endif

            @if ($isAdmin)
                @if ($tagTotal > 0)
                    @include('layouts.dashboard.partials.dokumen-saya')
                @endif
                @include('layouts.dashboard.partials.admin')
            @endif

            @if (empty($canSurat) && $arsipModules->isEmpty())
                <div class="dash-card dash-empty">
                    <i class="fas fa-compass"></i>
                    <h6>Belum ada modul yang aktif untuk akun Anda</h6>
                    <p>Hubungi admin BAAK bila Anda memerlukan akses ke layanan surat atau arsip.</p>
                </div>
            @endif
        @endif
    </div>
@endsection

@push('style')
    <style>
        .dash {
            --dash-green: #00A551;
            --dash-green-dark: #007a3d;
            --dash-ink: #1e293b;
            --dash-muted: #64748b;
            --dash-line: #e9eef3;
            --dash-soft: #f6f8fa;
            --dash-amber: #d97706;
            --dash-red: #dc2626;
            --dash-blue: #2563eb;
            color: var(--dash-ink);
        }

        .dash .row { margin-left: -10px; margin-right: -10px; }
        .dash .row > [class*="col-"] { padding-left: 10px; padding-right: 10px; }

        /* Card */
        .dash-card {
            background: #fff;
            border: 1px solid var(--dash-line);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .dash-card--fill { height: calc(100% - 20px); display: flex; flex-direction: column; }
        .dash-card__head {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 16px 20px; border-bottom: 1px solid var(--dash-line);
        }
        .dash-card__title { font-size: 15px; font-weight: 600; margin: 0; color: var(--dash-ink); }
        .dash-card__sub { font-size: 12px; color: var(--dash-muted); margin: 2px 0 0; }
        .dash-card__body { padding: 16px 20px; flex: 1; }
        .dash-card__foot { padding: 12px 20px; border-top: 1px solid var(--dash-line); background: var(--dash-soft); font-size: 13px; }
        .dash-link { font-size: 13px; font-weight: 500; color: var(--dash-green); white-space: nowrap; }
        .dash-link:hover { color: var(--dash-green-dark); text-decoration: none; }

        /* Hero */
        .dash-hero {
            display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;
            background: linear-gradient(120deg, #00843f 0%, #00A551 60%, #22b866 100%);
            color: #fff; border-radius: 16px; padding: 22px 26px; margin-bottom: 20px;
            position: relative; overflow: hidden;
        }
        .dash-hero::after {
            content: ""; position: absolute; right: -60px; top: -80px; width: 260px; height: 260px;
            border-radius: 50%; background: rgba(255, 255, 255, .08);
        }
        .dash-hero__text, .dash-hero__actions { position: relative; z-index: 1; }
        .dash-hero__date { font-size: 12px; opacity: .85; display: flex; align-items: center; flex-wrap: wrap; }
        .dash-hero__title { color: #fff; font-size: 22px; font-weight: 700; margin: 6px 0 4px; }
        .dash-hero__summary { margin: 0; font-size: 14px; opacity: .95; }
        .dash-hero__summary strong { font-weight: 600; }
        .dash-hero__actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .dash-dot { width: 4px; height: 4px; border-radius: 50%; background: currentColor; display: inline-block; margin: 0 8px; }

        .dash-btn { border-radius: 10px; font-size: 13px; font-weight: 600; padding: 9px 16px; border: 1px solid transparent; }
        .dash-btn--primary { background: #fff; color: var(--dash-green-dark); }
        .dash-btn--primary:hover { background: #f0fdf4; color: var(--dash-green-dark); }
        .dash-btn--ghost { background: rgba(255, 255, 255, .12); border-color: rgba(255, 255, 255, .45); color: #fff; }
        .dash-btn--ghost:hover { background: rgba(255, 255, 255, .22); color: #fff; }

        /* KPI */
        .dash-kpi { padding: 18px 20px; display: flex; gap: 14px; align-items: flex-start; height: calc(100% - 20px); }
        .dash-kpi__icon {
            width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 17px;
        }
        .dash-kpi__label { font-size: 12px; font-weight: 500; color: var(--dash-muted); text-transform: uppercase; letter-spacing: .04em; }
        .dash-kpi__value { font-size: 26px; font-weight: 700; line-height: 1.15; margin: 4px 0 2px; color: var(--dash-ink); }
        .dash-kpi__value small { font-size: 14px; font-weight: 600; color: var(--dash-muted); }
        .dash-kpi__meta { font-size: 12px; color: var(--dash-muted); }
        .dash .stretched-link::after { content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: 1; }
        .dash-kpi { position: relative; transition: border-color .15s, box-shadow .15s; }
        .dash-kpi:hover { border-color: #cbd5e1; box-shadow: 0 4px 14px rgba(15, 23, 42, .06); }

        .tone-green { background: #e8f7ef; color: #00843f; }
        .tone-amber { background: #fef3c7; color: #b45309; }
        .tone-red { background: #fee2e2; color: #b91c1c; }
        .tone-blue { background: #dbeafe; color: #1d4ed8; }
        .tone-violet { background: #ede9fe; color: #6d28d9; }
        .tone-slate { background: #f1f5f9; color: #334155; }
        .text-up { color: #059669; font-weight: 600; }
        .text-down { color: var(--dash-red); font-weight: 600; }

        /* Tabel antrian */
        .dash-table { width: 100%; margin: 0; font-size: 13px; }
        .dash-table th {
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em;
            color: var(--dash-muted); background: var(--dash-soft); padding: 10px 20px; border-bottom: 1px solid var(--dash-line);
            white-space: nowrap;
        }
        .dash-table td { padding: 12px 20px; border-top: 1px solid var(--dash-line); vertical-align: middle; }
        .dash-table tbody tr:first-child td { border-top: 0; }
        .dash-table tbody tr:hover { background: #fafcfb; }
        .dash-person { font-weight: 600; color: var(--dash-ink); }
        .dash-small { font-size: 12px; color: var(--dash-muted); }

        .dash-pill {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600;
            padding: 3px 9px; border-radius: 999px; white-space: nowrap;
        }
        .dash-pill--normal { background: #f1f5f9; color: #475569; }
        .dash-pill--warning { background: #fef3c7; color: #92400e; }
        .dash-pill--danger { background: #fee2e2; color: #991b1b; }
        .dash-pill--success { background: #dcfce7; color: #166534; }
        .dash-pill--aktif { background: #e8f7ef; color: #00843f; }
        .dash-pill--akademik { background: #dbeafe; color: #1d4ed8; }

        .dash-actions { display: flex; gap: 6px; justify-content: flex-end; }
        .dash-icon-btn {
            width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--dash-line); background: #fff;
            display: inline-flex; align-items: center; justify-content: center; color: var(--dash-muted);
            font-size: 13px; transition: all .15s; cursor: pointer;
        }
        .dash-icon-btn:hover { text-decoration: none; color: var(--dash-ink); border-color: #cbd5e1; }
        .dash-icon-btn--ok:hover { background: #dcfce7; border-color: #86efac; color: #166534; }
        .dash-icon-btn--no:hover { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }
        .dash-icon-btn:disabled { opacity: .5; cursor: wait; }

        /* Komposisi status */
        .dash-stack { display: flex; height: 10px; border-radius: 999px; overflow: hidden; background: #f1f5f9; margin: 6px 0 16px; }
        .dash-stack span { display: block; height: 100%; }
        .dash-legend { list-style: none; margin: 0; padding: 0; }
        .dash-legend li { display: flex; align-items: center; justify-content: space-between; padding: 7px 0; font-size: 13px; }
        .dash-legend li + li { border-top: 1px dashed var(--dash-line); }
        .dash-swatch { width: 10px; height: 10px; border-radius: 3px; display: inline-block; margin-right: 8px; }

        /* Bar horizontal (prodi) */
        .dash-hbar { margin-bottom: 14px; }
        .dash-hbar:last-child { margin-bottom: 0; }
        .dash-hbar__top { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; gap: 10px; }
        .dash-hbar__name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .dash-hbar__track { height: 8px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
        .dash-hbar__fill { height: 100%; background: var(--dash-green); border-radius: 999px; }

        /* Daftar umum */
        .dash-list { list-style: none; margin: 0; padding: 0; }
        .dash-list__item {
            display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-top: 1px solid var(--dash-line);
            color: inherit;
        }
        .dash-list__item:first-child { border-top: 0; }
        a.dash-list__item:hover { background: #fafcfb; text-decoration: none; color: inherit; }
        .dash-list__icon {
            width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 14px;
        }
        .dash-list__main { min-width: 0; flex: 1; }
        .dash-list__title { font-size: 13px; font-weight: 600; color: var(--dash-ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .dash-list__end { text-align: right; flex-shrink: 0; }
        .dash-unread { width: 8px; height: 8px; border-radius: 50%; background: var(--dash-blue); display: inline-block; }

        /* Modul arsip */
        .dash-module {
            display: flex; align-items: center; gap: 12px; padding: 14px; border: 1px solid var(--dash-line);
            border-radius: 12px; height: calc(100% - 14px); margin-bottom: 14px; color: inherit; transition: all .15s;
        }
        .dash-module:hover { border-color: #cbd5e1; box-shadow: 0 4px 14px rgba(15, 23, 42, .05); text-decoration: none; color: inherit; }
        .dash-module__count { font-size: 20px; font-weight: 700; line-height: 1; }
        .dash-module__label { font-size: 12px; color: var(--dash-muted); margin-top: 4px; }
        .dash-module__new { font-size: 11px; font-weight: 600; color: #059669; }

        /* Master data */
        .dash-mini { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1px solid var(--dash-line); border-radius: 12px; color: inherit; margin-bottom: 14px; }
        .dash-mini:hover { border-color: #cbd5e1; text-decoration: none; color: inherit; }
        .dash-mini__value { font-size: 18px; font-weight: 700; line-height: 1.1; }

        /* Rekap */
        .dash-rekap th, .dash-rekap td { text-align: center; }
        .dash-rekap td:first-child, .dash-rekap th:first-child { text-align: left; }
        .dash-num { font-weight: 600; }
        .dash-num--zero { color: #cbd5e1; font-weight: 500; }

        /* Kosong */
        .dash-empty { text-align: center; padding: 36px 20px; color: var(--dash-muted); }
        .dash-empty i { font-size: 28px; color: #cbd5e1; margin-bottom: 10px; display: block; }
        .dash-empty h6 { color: var(--dash-ink); font-weight: 600; margin-bottom: 4px; }
        .dash-empty p { font-size: 13px; margin: 0; }

        /* Mahasiswa */
        .dash-tracker { display: flex; margin: 8px 0 18px; }
        .dash-step { flex: 1; text-align: center; position: relative; font-size: 12px; color: var(--dash-muted); }
        .dash-step::before {
            content: ""; position: absolute; top: 15px; left: -50%; width: 100%; height: 3px; background: #e2e8f0; z-index: 0;
        }
        .dash-step:first-child::before { display: none; }
        .dash-step__dot {
            width: 32px; height: 32px; border-radius: 50%; background: #e2e8f0; color: #94a3b8; position: relative; z-index: 1;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 6px; font-size: 13px;
        }
        .dash-step.is-done::before, .dash-step.is-current::before { background: var(--dash-green); }
        .dash-step.is-done .dash-step__dot { background: var(--dash-green); color: #fff; }
        .dash-step.is-current .dash-step__dot { background: #fff; color: var(--dash-green); box-shadow: 0 0 0 3px var(--dash-green) inset; }
        .dash-step.is-rejected .dash-step__dot { background: var(--dash-red); color: #fff; }
        .dash-step.is-rejected::before { background: var(--dash-red); }
        .dash-step.is-done, .dash-step.is-current { color: var(--dash-ink); font-weight: 600; }

        .dash-service {
            display: flex; gap: 14px; align-items: flex-start; padding: 16px; border: 1px solid var(--dash-line);
            border-radius: 12px; color: inherit; margin-bottom: 14px; transition: all .15s;
        }
        .dash-service:hover { border-color: var(--dash-green); box-shadow: 0 4px 14px rgba(0, 165, 81, .08); text-decoration: none; color: inherit; }
        .dash-profile dt { font-size: 11px; font-weight: 500; color: var(--dash-muted); text-transform: uppercase; letter-spacing: .04em; }
        .dash-profile dd { font-size: 14px; font-weight: 600; margin-bottom: 12px; }

        @media (max-width: 767.98px) {
            .dash-hero { padding: 18px; }
            .dash-hero__title { font-size: 19px; }
            .dash-table th, .dash-table td { padding-left: 14px; padding-right: 14px; }
            .dash-hide-sm { display: none; }
        }
    </style>
@endpush
