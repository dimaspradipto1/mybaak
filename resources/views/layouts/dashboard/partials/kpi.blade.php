@php
    $kpis = [];

    if (!empty($canSurat)) {
        $s = $suratStats;

        $kpis[] = [
            'label' => 'Menunggu Proses',
            'value' => $s['status']['pending'],
            'icon' => 'fa-hourglass-half',
            'tone' => $s['nearDeadline'] > 0 ? 'red' : 'amber',
            'meta' => $s['nearDeadline'] > 0
                ? '<span class="text-down">' . $s['nearDeadline'] . ' auto-disetujui &lt; 24 jam</span>'
                : ($s['status']['pending'] > 0 ? 'Masih dalam batas ' . $autoApproveDays . ' hari' : 'Antrian kosong'),
            'url' => '#antrian',
        ];

        if ($s['growth'] === null) {
            $growth = $s['lastMonth'] === 0 && $s['thisMonth'] > 0 ? 'Bulan lalu belum ada pengajuan' : 'Sama dengan bulan lalu';
        } else {
            $growth = '<span class="' . ($s['growth'] >= 0 ? 'text-up' : 'text-down') . '">'
                . '<i class="fas fa-arrow-' . ($s['growth'] >= 0 ? 'up' : 'down') . ' mr-1"></i>' . abs($s['growth']) . '%</span> vs bulan lalu';
        }

        $kpis[] = [
            'label' => 'Pengajuan Bulan Ini',
            'value' => $s['thisMonth'],
            'icon' => 'fa-paper-plane',
            'tone' => 'blue',
            'meta' => $growth . ' · ' . $s['today'] . ' hari ini',
            'url' => $canAktif ? route('suratAktif.index') : route('suratAkademik.index'),
        ];

        $kpis[] = [
            'label' => 'Tingkat Persetujuan',
            'value' => $s['approvalRate'] === null ? '–' : $s['approvalRate'] . '<small>%</small>',
            'icon' => 'fa-circle-check',
            'tone' => 'green',
            'meta' => number_format($s['status']['diterima']) . ' diterima · ' . number_format($s['status']['ditolak']) . ' ditolak',
            'url' => null,
        ];
    }

    if ($arsipModules->isNotEmpty()) {
        if ($isAdmin) {
            $kpis[] = [
                'label' => 'Total Dokumen Arsip',
                'value' => number_format($arsipTotal),
                'icon' => 'fa-folder-open',
                'tone' => 'violet',
                'meta' => ($arsipBaruBulanIni > 0 ? '<span class="text-up">+' . $arsipBaruBulanIni . '</span>' : 'Belum ada') . ' ditambahkan bulan ini',
                'url' => '#arsip',
            ];
        } else {
            $kpis[] = [
                'label' => 'Dibagikan ke Saya',
                'value' => $tagTotal,
                'icon' => 'fa-user-tag',
                'tone' => $tagBelumDibaca > 0 ? 'blue' : 'slate',
                'meta' => $tagBelumDibaca > 0 ? '<span class="text-down">' . $tagBelumDibaca . ' belum dibuka</span>' : 'Semua sudah dibuka',
                'url' => route('arsiputama.shared'),
            ];
            $kpis[] = [
                'label' => 'Arsip Unggahan Saya',
                'value' => number_format($arsipMilikSaya),
                'icon' => 'fa-cloud-arrow-up',
                'tone' => 'green',
                'meta' => 'Dari ' . $arsipModules->count() . ' modul yang dapat Anda akses',
                'url' => '#arsip',
            ];
            $kpis[] = [
                'label' => 'Arsip Baru Bulan Ini',
                'value' => number_format($arsipBaruBulanIni),
                'icon' => 'fa-folder-plus',
                'tone' => 'violet',
                'meta' => 'Total ' . number_format($arsipTotal) . ' dokumen dapat diakses',
                'url' => '#arsip',
            ];
        }
    }

    $kpis = array_slice($kpis, 0, 4);
    $kpiCol = match (count($kpis)) {
        1 => 'col-12',
        2 => 'col-md-6',
        3 => 'col-md-4',
        default => 'col-xl-3 col-md-6',
    };
@endphp

@if ($kpis)
    <div class="row">
        @foreach ($kpis as $kpi)
            <div class="{{ $kpiCol }}">
                <div class="dash-card dash-kpi">
                    <div class="dash-kpi__icon tone-{{ $kpi['tone'] }}"><i class="fas {{ $kpi['icon'] }}"></i></div>
                    <div style="flex: 1; min-width: 0;">
                        <div class="dash-kpi__label">{{ $kpi['label'] }}</div>
                        <div class="dash-kpi__value">{!! $kpi['value'] !!}</div>
                        <div class="dash-kpi__meta">{!! $kpi['meta'] !!}</div>
                    </div>
                    @if ($kpi['url'])
                        <a href="{{ $kpi['url'] }}" class="stretched-link" aria-label="{{ $kpi['label'] }}"></a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
