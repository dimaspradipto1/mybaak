<div class="row">
    @foreach ($masterData as $md)
        <div class="col-xl-3 col-6">
            <a href="{{ route($md['route']) }}" class="dash-mini dash-card" style="margin-bottom: 20px;">
                <div class="dash-list__icon tone-slate"><i class="fas {{ $md['icon'] }}"></i></div>
                <div>
                    <div class="dash-mini__value">{{ number_format($md['value']) }}</div>
                    <div class="dash-small">{{ $md['label'] }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="dash-card">
    <div class="dash-card__head">
        <div>
            <h5 class="dash-card__title">Rekapitulasi Pengajuan per Semester</h5>
            <p class="dash-card__sub">Jumlah pengajuan menunggu dan diterima per tahun akademik</p>
        </div>
        <a href="#dashRekap" class="dash-link" data-toggle="collapse" role="button"
            aria-expanded="{{ request()->has('rekap_page') ? 'true' : 'false' }}" aria-controls="dashRekap">
            Tampilkan / sembunyikan <i class="fas fa-chevron-down ml-1"></i>
        </a>
    </div>
    <div class="collapse {{ request()->has('rekap_page') ? 'show' : '' }}" id="dashRekap">
        <div class="table-responsive">
            <table class="dash-table dash-rekap">
                <thead>
                    <tr>
                        <th rowspan="2" style="vertical-align: middle;">Tahun Akademik</th>
                        <th rowspan="2" style="vertical-align: middle;">Semester</th>
                        <th colspan="2" style="border-left: 1px solid var(--dash-line);">Surat Aktif</th>
                        <th colspan="2" style="border-left: 1px solid var(--dash-line);">Surat Akademik</th>
                    </tr>
                    <tr>
                        <th style="border-left: 1px solid var(--dash-line);">Menunggu</th>
                        <th>Diterima</th>
                        <th style="border-left: 1px solid var(--dash-line);">Menunggu</th>
                        <th>Diterima</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapSemester as $row)
                        <tr>
                            <td class="dash-person">{{ $loop->odd ? $row['tahun'] : '' }}</td>
                            <td>{{ $row['semester'] }}</td>
                            @foreach (['aktif_pending', 'aktif_diterima', 'akademik_pending', 'akademik_diterima'] as $col)
                                <td @if (str_ends_with($col, 'pending')) style="border-left: 1px solid var(--dash-line);" @endif>
                                    <span class="dash-num {{ $row[$col] === 0 ? 'dash-num--zero' : '' }}">{{ number_format($row[$col]) }}</span>
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center dash-small py-4">Belum ada data tahun akademik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($yearsPaginated->hasPages())
            <div class="dash-card__foot d-flex justify-content-center">
                {{ $yearsPaginated->appends(request()->except('rekap_page'))->fragment('dashRekap')->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>
