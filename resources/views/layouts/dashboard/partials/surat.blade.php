@php
    $st = $suratStats['status'];
    $stTotal = max(1, $suratStats['total']);
    $statusRows = [
        ['label' => 'Diterima', 'value' => $st['diterima'], 'color' => '#00A551'],
        ['label' => 'Menunggu', 'value' => $st['pending'], 'color' => '#f59e0b'],
        ['label' => 'Ditolak', 'value' => $st['ditolak'], 'color' => '#ef4444'],
    ];
@endphp

<div class="row">
    {{-- Antrian perlu tindakan --}}
    <div class="col-xl-8" id="antrian">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Antrian Perlu Tindakan</h5>
                    <p class="dash-card__sub">Pengajuan menunggu, paling lama di atas. Otomatis disetujui setelah {{ $autoApproveDays }} hari.</p>
                </div>
                <div class="d-flex" style="gap: 12px;">
                    @if ($canAktif)
                        <a href="{{ route('suratAktif.index') }}" class="dash-link">Surat Aktif <i class="fas fa-arrow-right ml-1"></i></a>
                    @endif
                    @if ($canAkademik)
                        <a href="{{ route('suratAkademik.index') }}" class="dash-link">Surat Akademik <i class="fas fa-arrow-right ml-1"></i></a>
                    @endif
                </div>
            </div>

            @if ($antrianSurat->isEmpty())
                <div class="dash-empty my-auto">
                    <i class="fas fa-circle-check" style="color: #86efac;"></i>
                    <h6>Tidak ada pengajuan yang menunggu</h6>
                    <p>Semua pengajuan surat sudah diproses.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Pemohon</th>
                                <th>Layanan</th>
                                <th class="dash-hide-sm">Diajukan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($antrianSurat as $item)
                                @php $canProcess = $item['jenis'] === 'aktif' ? $canProcessAktif : $canProcessAkademik; @endphp
                                <tr>
                                    <td>
                                        <div class="dash-person">{{ $item['nama'] }}</div>
                                        <div class="dash-small">{{ $item['npm'] ?: '-' }}@if ($item['prodi']) · {{ $item['prodi'] }}@endif</div>
                                    </td>
                                    <td>
                                        <span class="dash-pill dash-pill--{{ $item['jenis'] }}">{{ $item['label'] }}</span>
                                        <div class="dash-small mt-1">{{ \Illuminate\Support\Str::limit($item['detail'], 40) }}</div>
                                    </td>
                                    <td class="dash-hide-sm">
                                        <span class="dash-pill dash-pill--{{ $item['sla'] }}"
                                            title="{{ $item['created_at']?->translatedFormat('d M Y H:i') }}">
                                            <i class="far fa-clock"></i> {{ $item['age_label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dash-actions">
                                            <a href="{{ $item['show_url'] }}" class="dash-icon-btn" title="Lihat detail"><i class="fas fa-eye"></i></a>
                                            @if ($canProcess)
                                                <button type="button" class="dash-icon-btn dash-icon-btn--ok js-quick-status"
                                                    data-url="{{ $item['status_url'] }}" data-status="diterima"
                                                    data-name="{{ $item['nama'] }}" data-label="{{ $item['label'] }}" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="dash-icon-btn dash-icon-btn--no js-quick-status"
                                                    data-url="{{ $item['status_url'] }}" data-status="ditolak"
                                                    data-name="{{ $item['nama'] }}" data-label="{{ $item['label'] }}" title="Tolak">
                                                    <i class="fas fa-xmark"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($st['pending'] > $antrianSurat->count())
                    <div class="dash-card__foot">
                        Menampilkan {{ $antrianSurat->count() }} dari {{ $st['pending'] }} pengajuan menunggu.
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Komposisi status --}}
    <div class="col-xl-4">
        <div class="dash-card">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Status Seluruh Pengajuan</h5>
                    <p class="dash-card__sub">{{ number_format($suratStats['total']) }} pengajuan tercatat</p>
                </div>
            </div>
            <div class="dash-card__body">
                <div class="dash-stack">
                    @foreach ($statusRows as $row)
                        @if ($row['value'] > 0)
                            <span style="width: {{ $row['value'] / $stTotal * 100 }}%; background: {{ $row['color'] }};"></span>
                        @endif
                    @endforeach
                </div>
                <ul class="dash-legend">
                    @foreach ($statusRows as $row)
                        <li>
                            <span><span class="dash-swatch" style="background: {{ $row['color'] }};"></span>{{ $row['label'] }}</span>
                            <span>
                                <strong>{{ number_format($row['value']) }}</strong>
                                <span class="dash-small ml-1">{{ round($row['value'] / $stTotal * 100) }}%</span>
                            </span>
                        </li>
                    @endforeach
                </ul>

                @php
                    $quickCreateAktif = $canAktif && Gate::check('surat_aktif_create');
                    $quickCreateAkademik = $canAkademik && Gate::check('surat_akademik_create');
                    $quickRekap = Gate::check('rekapitulasi_surat_aktif_view');
                @endphp
                @if ($quickCreateAktif || $quickCreateAkademik || $quickRekap)
                <div class="mt-3 pt-3" style="border-top: 1px solid var(--dash-line);">
                    <div class="dash-small mb-2 font-weight-bold text-uppercase" style="letter-spacing: .04em;">Aksi cepat</div>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        @if ($quickCreateAktif)
                            <a href="{{ route('suratAktif.create') }}" class="btn btn-sm btn-outline-success" style="border-radius: 8px;">
                                <i class="fas fa-plus mr-1"></i> Surat Aktif
                            </a>
                        @endif
                        @if ($quickCreateAkademik)
                            <a href="{{ route('suratAkademik.create') }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                <i class="fas fa-plus mr-1"></i> Surat Akademik
                            </a>
                        @endif
                        @if ($quickRekap)
                            <a href="{{ route('rekapitulasisurataktif.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                                <i class="fas fa-table mr-1"></i> Rekapitulasi
                            </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Prodi teratas --}}
        <div class="dash-card">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Program Studi Teratas</h5>
                    <p class="dash-card__sub">Pengajuan terbanyak, 12 bulan terakhir</p>
                </div>
            </div>
            <div class="dash-card__body">
                @forelse ($topProdi as $prodi)
                    <div class="dash-hbar">
                        <div class="dash-hbar__top">
                            <span class="dash-hbar__name" title="{{ $prodi['nama'] }}">{{ $prodi['nama'] }}</span>
                            <strong>{{ number_format($prodi['total']) }}</strong>
                        </div>
                        <div class="dash-hbar__track"><div class="dash-hbar__fill" style="width: {{ $prodi['persen'] }}%;"></div></div>
                    </div>
                @empty
                    <div class="dash-empty">
                        <i class="fas fa-chart-bar"></i>
                        <p>Belum ada pengajuan dalam 12 bulan terakhir.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Tren 12 bulan --}}
<div class="dash-card">
    <div class="dash-card__head">
        <div>
            <h5 class="dash-card__title">Tren Pengajuan Surat</h5>
            <p class="dash-card__sub">Jumlah pengajuan per bulan, 12 bulan terakhir</p>
        </div>
    </div>
    <div class="dash-card__body">
        <div style="position: relative; height: 280px;">
            <canvas id="dashTrendChart" aria-label="Grafik tren pengajuan surat 12 bulan terakhir" role="img"></canvas>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            var el = document.getElementById('dashTrendChart');
            if (!el || typeof Chart === 'undefined') return;

            var tren = @json($trenBulanan);
            var datasets = [];
            if (tren.aktif) {
                datasets.push({
                    label: 'Surat Keterangan Aktif', data: tren.aktif, backgroundColor: '#00A551',
                    borderRadius: 4, maxBarThickness: 22
                });
            }
            if (tren.akademik) {
                datasets.push({
                    label: 'Surat Akademik', data: tren.akademik, backgroundColor: '#3b82f6',
                    borderRadius: 4, maxBarThickness: 22
                });
            }

            new Chart(el, {
                type: 'bar',
                data: { labels: tren.labels, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { boxWidth: 10, boxHeight: 10, font: { family: 'Poppins', size: 12 } } },
                        tooltip: { padding: 10, titleFont: { family: 'Poppins' }, bodyFont: { family: 'Poppins' } }
                    },
                    scales: {
                        x: { stacked: true, grid: { display: false }, ticks: { font: { family: 'Poppins', size: 11 }, color: '#64748b' } },
                        y: {
                            stacked: true, beginAtZero: true, border: { display: false },
                            grid: { color: '#eef2f6' },
                            ticks: { precision: 0, font: { family: 'Poppins', size: 11 }, color: '#64748b' }
                        }
                    }
                }
            });
        })();

        // Setujui / tolak langsung dari antrian
        $(document).on('click', '.js-quick-status', function () {
            var $btn = $(this);
            var approve = $btn.data('status') === 'diterima';

            Swal.fire({
                title: approve ? 'Setujui pengajuan?' : 'Tolak pengajuan?',
                html: $('<div>').text($btn.data('label') + ' atas nama ' + $btn.data('name')).html(),
                icon: approve ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonText: approve ? 'Ya, setujui' : 'Ya, tolak',
                cancelButtonText: 'Batal',
                confirmButtonColor: approve ? '#00A551' : '#dc2626',
                reverseButtons: true
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $btn.closest('.dash-actions').find('button').prop('disabled', true);
                Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });

                $.ajax({
                    url: $btn.data('url'),
                    method: 'POST',
                    data: { _method: 'PATCH', _token: '{{ csrf_token() }}', status: $btn.data('status') }
                }).done(function (res) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                }).fail(function (xhr) {
                    $btn.closest('.dash-actions').find('button').prop('disabled', false);
                    Swal.fire({ icon: 'error', title: 'Gagal', text: (xhr.responseJSON && xhr.responseJSON.message) || 'Status tidak dapat diubah.' });
                });
            });
        });
    </script>
@endpush
