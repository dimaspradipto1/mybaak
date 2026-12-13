<div class="row">
    <div class="col-xl-7">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">
                        Dibagikan ke Saya
                        @if ($tagBelumDibaca > 0)
                            <span class="dash-pill dash-pill--akademik ml-1">{{ $tagBelumDibaca }} baru</span>
                        @endif
                    </h5>
                    <p class="dash-card__sub">Dokumen yang men-tag akun Anda</p>
                </div>
                <a href="{{ route('arsiputama.shared') }}" class="dash-link">Lihat semua <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            @if ($dokumenUntukSaya->isEmpty())
                <div class="dash-empty my-auto">
                    <i class="fas fa-user-tag"></i>
                    <h6>Belum ada dokumen yang dibagikan</h6>
                    <p>Saat rekan men-tag Anda pada sebuah arsip, dokumennya muncul di sini.</p>
                </div>
            @else
                <div class="dash-list">
                    @foreach ($dokumenUntukSaya as $doc)
                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener" class="dash-list__item">
                            <div class="dash-list__icon {{ $doc['unread'] ? 'tone-blue' : 'tone-slate' }}">
                                <i class="fas fa-file-lines"></i>
                            </div>
                            <div class="dash-list__main">
                                <div class="dash-list__title" title="{{ $doc['judul'] }}">{{ $doc['judul'] }}</div>
                                <div class="dash-small">{{ $doc['modul'] }} · dari {{ $doc['oleh'] }}</div>
                            </div>
                            <div class="dash-list__end">
                                <div class="dash-small">{{ $doc['created_at']?->locale('id')->diffForHumans() }}</div>
                                @if ($doc['unread'])
                                    <span class="dash-unread" title="Belum dibuka"></span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-5">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Cari Dokumen Arsip</h5>
                    <p class="dash-card__sub">Pencarian semantik: cukup tulis apa yang Anda cari</p>
                </div>
            </div>
            <div class="dash-card__body">
                <form action="{{ route('semantic.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="contoh: SK panitia wisuda 2025"
                            style="border-radius: 10px 0 0 10px; font-size: 14px; height: 44px;" required>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="submit" style="border-radius: 0 10px 10px 0; padding: 0 18px; height: 44px;">
                                <i class="fas fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                </form>
                <div class="dash-small mt-3">
                    <i class="fas fa-lightbulb mr-1" style="color: #f59e0b;"></i>
                    Pencarian mencocokkan makna, bukan hanya kata yang sama persis.
                </div>
            </div>
        </div>
    </div>
</div>
