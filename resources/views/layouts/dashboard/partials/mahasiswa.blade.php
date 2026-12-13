@php
    $statusMeta = [
        'pending' => ['label' => 'Diproses', 'pill' => 'warning', 'icon' => 'fa-clock'],
        'diterima' => ['label' => 'Diterima', 'pill' => 'success', 'icon' => 'fa-circle-check'],
        'ditolak' => ['label' => 'Ditolak', 'pill' => 'danger', 'icon' => 'fa-circle-xmark'],
    ];
    $last = $pengajuanTerakhir;
@endphp

<div class="row">
    {{-- Status pengajuan terakhir --}}
    <div class="col-xl-8">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Status Pengajuan Terakhir</h5>
                    <p class="dash-card__sub">Pantau perkembangan surat yang Anda ajukan</p>
                </div>
                @if ($last)
                    @php $meta = $statusMeta[$last['status']] ?? $statusMeta['pending']; @endphp
                    <span class="dash-pill dash-pill--{{ $meta['pill'] }}"><i class="fas {{ $meta['icon'] }}"></i> {{ $meta['label'] }}</span>
                @endif
            </div>

            @if ($last)
                <div class="dash-card__body">
                    <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                        <div class="dash-list__icon tone-green"><i class="fas {{ $last['icon'] }}"></i></div>
                        <div>
                            <div class="dash-person">{{ $last['jenis'] }}</div>
                            <div class="dash-small">{{ $last['detail'] }} · diajukan {{ $last['created_at']?->locale('id')->translatedFormat('d F Y, H:i') }}</div>
                        </div>
                    </div>

                    @php
                        $steps = [
                            ['label' => 'Diajukan', 'icon' => 'fa-paper-plane'],
                            ['label' => 'Diverifikasi BAAK', 'icon' => 'fa-user-check'],
                            ['label' => $last['status'] === 'ditolak' ? 'Ditolak' : 'Surat Terbit', 'icon' => $last['status'] === 'ditolak' ? 'fa-xmark' : 'fa-file-circle-check'],
                        ];
                        $stepState = match ($last['status']) {
                            'diterima' => ['is-done', 'is-done', 'is-done'],
                            'ditolak' => ['is-done', 'is-done', 'is-rejected'],
                            default => ['is-done', 'is-current', ''],
                        };
                    @endphp
                    <div class="dash-tracker">
                        @foreach ($steps as $i => $step)
                            <div class="dash-step {{ $stepState[$i] }}">
                                <div class="dash-step__dot"><i class="fas {{ $stepState[$i] === 'is-done' ? 'fa-check' : $step['icon'] }}"></i></div>
                                {{ $step['label'] }}
                            </div>
                        @endforeach
                    </div>

                    @if ($last['status'] === 'pending')
                        <div class="p-3" style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; font-size: 13px;">
                            <i class="fas fa-circle-info mr-1" style="color: #d97706;"></i>
                            Pengajuan sedang diverifikasi. Perkiraan selesai paling lambat
                            <strong>{{ $last['estimasi']?->translatedFormat('l, d F Y') }}</strong>
                            ({{ $autoApproveDays }} hari setelah pengajuan).
                        </div>
                    @elseif ($last['status'] === 'diterima')
                        <div class="d-flex align-items-center justify-content-between flex-wrap p-3"
                            style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; gap: 10px;">
                            <div style="font-size: 13px;">
                                <i class="fas fa-circle-check mr-1" style="color: #16a34a;"></i>
                                Surat Anda sudah terbit dan dapat dicetak atau diunduh.
                            </div>
                            <a href="{{ $last['show_url'] }}" target="_blank" class="btn btn-success btn-sm" style="border-radius: 8px;">
                                <i class="fas fa-print mr-1"></i> Lihat &amp; Cetak
                            </a>
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-between flex-wrap p-3"
                            style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; gap: 10px;">
                            <div style="font-size: 13px;">
                                <i class="fas fa-circle-exclamation mr-1" style="color: #dc2626;"></i>
                                Pengajuan ditolak. Periksa kembali data Anda lalu ajukan ulang.
                            </div>
                            <a href="{{ $last['index_url'] }}" class="btn btn-outline-danger btn-sm" style="border-radius: 8px;">Lihat Detail</a>
                        </div>
                    @endif
                </div>
            @else
                <div class="dash-empty my-auto">
                    <i class="fas fa-inbox"></i>
                    <h6>Belum ada pengajuan surat</h6>
                    <p>Pilih layanan di bawah untuk mengajukan surat pertama Anda.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Profil akademik --}}
    <div class="col-xl-4">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Data Akademik</h5>
                    <p class="dash-card__sub">Dipakai otomatis saat mengajukan surat</p>
                </div>
            </div>
            <div class="dash-card__body">
                @if ($profil)
                    <dl class="dash-profile mb-0">
                        <dt>NPM</dt>
                        <dd>{{ $profil->npm ?: '-' }}</dd>
                        <dt>Program Studi</dt>
                        <dd>{{ $profil->programStudi?->program_studi ?? '-' }}@if ($profil->jenjang_pendidikan) <span class="dash-small">({{ $profil->jenjang_pendidikan }})</span>@endif</dd>
                        <dt>Fakultas</dt>
                        <dd>{{ $profil->fakultas ?: '-' }}</dd>
                        <dt>Semester · Status Cuti</dt>
                        <dd class="mb-0">{{ $profil->semester ?: '-' }} · {{ $profil->status_cuti ?: '-' }}</dd>
                    </dl>
                @else
                    <div class="dash-empty py-3">
                        <i class="fas fa-id-card"></i>
                        <p>Data akademik Anda belum tercatat. Hubungi BAAK agar data dapat dilengkapi.</p>
                    </div>
                @endif
            </div>
            <div class="dash-card__foot">
                <a href="{{ route('profile.index') }}" class="dash-link"><i class="fas fa-user-pen mr-1"></i> Kelola profil</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Layanan --}}
    <div class="col-xl-5">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Ajukan Layanan</h5>
                    <p class="dash-card__sub">Proses maksimal {{ $autoApproveDays }} hari kerja</p>
                </div>
            </div>
            <div class="dash-card__body pb-0">
                <a href="{{ route('suratAktif.create') }}" class="dash-service">
                    <div class="dash-list__icon tone-green"><i class="fas fa-id-card"></i></div>
                    <div>
                        <div class="dash-person">Surat Keterangan Aktif Kuliah</div>
                        <div class="dash-small">Untuk beasiswa, BPJS, tunjangan orang tua, dan keperluan administrasi lain.</div>
                    </div>
                </a>
                <a href="{{ route('suratAkademik.create') }}" class="dash-service">
                    <div class="dash-list__icon tone-blue"><i class="fas fa-file-signature"></i></div>
                    <div>
                        <div class="dash-person">Surat Layanan Akademik</div>
                        <div class="dash-small">Permohonan cuti, pindah kelas, atau pindah/keluar.</div>
                    </div>
                </a>
            </div>
            <div class="dash-card__foot">
                <a href="{{ route('userGuidePenggunaMahasiswa') }}" class="dash-link"><i class="fas fa-book-open mr-1"></i> Panduan pengajuan</a>
            </div>
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="col-xl-7">
        <div class="dash-card dash-card--fill">
            <div class="dash-card__head">
                <div>
                    <h5 class="dash-card__title">Riwayat Pengajuan</h5>
                    <p class="dash-card__sub">
                        {{ $ringkasanPengajuan['total'] }} pengajuan ·
                        {{ $ringkasanPengajuan['diterima'] }} diterima ·
                        {{ $ringkasanPengajuan['pending'] }} diproses ·
                        {{ $ringkasanPengajuan['ditolak'] }} ditolak
                    </p>
                </div>
                <a href="{{ route('suratAktif.index') }}" class="dash-link">Lihat semua <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            @if ($riwayatPengajuan->isEmpty())
                <div class="dash-empty my-auto">
                    <i class="fas fa-clock-rotate-left"></i>
                    <p>Riwayat pengajuan Anda akan tampil di sini.</p>
                </div>
            @else
                <div class="dash-list">
                    @foreach ($riwayatPengajuan as $r)
                        @php $meta = $statusMeta[$r['status']] ?? $statusMeta['pending']; @endphp
                        <a href="{{ $r['status'] === 'diterima' ? $r['show_url'] : $r['index_url'] }}" class="dash-list__item"
                            @if ($r['status'] === 'diterima') target="_blank" @endif>
                            <div class="dash-list__icon tone-slate"><i class="fas {{ $r['icon'] }}"></i></div>
                            <div class="dash-list__main">
                                <div class="dash-list__title">{{ $r['jenis'] }}</div>
                                <div class="dash-small">{{ $r['detail'] }} · {{ $r['created_at']?->locale('id')->translatedFormat('d M Y') }}</div>
                            </div>
                            <div class="dash-list__end">
                                <span class="dash-pill dash-pill--{{ $meta['pill'] }}"><i class="fas {{ $meta['icon'] }}"></i> {{ $meta['label'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
