<div class="row" id="arsip">
    {{-- Ringkasan per modul --}}
    <div class="col-xl-7">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">{{ $isAdmin ? 'Ringkasan Arsip' : 'Modul Arsip Anda' }}</h5>
                    <p class="dash-card__sub">
                        {{ number_format($arsipTotal) }} dokumen di {{ $arsipModules->count() }} modul
                        @if (!$isAdmin) · {{ number_format($arsipMilikSaya) }} unggahan Anda @endif
                    </p>
                </div>
                @can('rekapitulasi_arsip_view')
                    <a href="{{ route('rekapitulasiarsip.index') }}" class="dash-link">Rekapitulasi <i class="fas fa-arrow-right ml-1"></i></a>
                @endcan
            </div>
            <div class="dash-card__body pb-0">
                <div class="row">
                    @foreach ($arsipModules as $m)
                        <div class="col-sm-6">
                            <div class="dash-module" style="position: relative;">
                                <div class="dash-list__icon" style="background: {{ $m['color'] }}1a; color: {{ $m['color'] }};">
                                    <i class="fas {{ $m['icon'] }}"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div class="dash-module__count">{{ number_format($m['total']) }}</div>
                                    <div class="dash-module__label">{{ $m['label'] }}</div>
                                    @if ($m['baru'] > 0)
                                        <div class="dash-module__new">+{{ $m['baru'] }} bulan ini</div>
                                    @endif
                                </div>
                                <a href="{{ route($m['route'] . '.index') }}" class="stretched-link" aria-label="Buka {{ $m['label'] }}"></a>
                                @if ($m['can_create'])
                                    <a href="{{ route($m['route'] . '.create') }}" class="dash-icon-btn" style="position: relative; z-index: 2;"
                                        title="Unggah {{ $m['label'] }}">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Aktivitas terbaru --}}
    <div class="col-xl-5">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">{{ $isAdmin ? 'Arsip Terbaru' : 'Unggahan Terakhir Saya' }}</h5>
                    <p class="dash-card__sub">{{ $isAdmin ? 'Dokumen yang baru ditambahkan ke sistem' : 'Dokumen yang terakhir Anda unggah' }}</p>
                </div>
            </div>
            @if ($arsipTerbaru->isEmpty())
                <div class="dash-empty my-auto">
                    <i class="fas fa-folder-open"></i>
                    <h6>Belum ada dokumen</h6>
                    <p>Dokumen yang diunggah akan tampil di sini.</p>
                </div>
            @else
                <div class="dash-list">
                    @foreach ($arsipTerbaru as $doc)
                        <a href="{{ $doc['url'] }}" class="dash-list__item">
                            <div class="dash-list__icon" style="background: {{ $doc['color'] }}1a; color: {{ $doc['color'] }};">
                                <i class="fas {{ $doc['icon'] }}"></i>
                            </div>
                            <div class="dash-list__main">
                                <div class="dash-list__title" title="{{ $doc['judul'] }}">{{ $doc['judul'] }}</div>
                                <div class="dash-small">
                                    {{ $doc['modul'] }}@if ($isAdmin) · {{ $doc['pengunggah'] }}@endif
                                </div>
                            </div>
                            <div class="dash-list__end dash-small">{{ $doc['created_at']?->locale('id')->diffForHumans() }}</div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
