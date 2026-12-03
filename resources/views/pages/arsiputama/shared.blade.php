@extends('layouts.dashboard.template')

@section('title', 'Dibagikan ke Saya')
@section('subtitle', 'Daftar seluruh dokumen yang men-tag akun Anda (Akses Lihat / Read-Only)')

@section('content')
<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; overflow: hidden; border-top: 5px solid #046B26 !important;">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <div class="row align-items-center">
            <div class="col-md-7 mb-2 mb-md-0">
                <div class="d-flex align-items-center">
                    <div class="d-flex mr-3">
                        <div style="width: 4px; height: 26px; background: #046B26; border-radius: 2px;"></div>
                        <div style="width: 4px; height: 26px; background: #046B26; border-radius: 2px; margin-left: 3px; opacity: 0.5;"></div>
                    </div>
                    <div>
                        <h5 class="m-0 font-weight-bold text-dark">
                            Dokumen Dibagikan ke Saya
                            @if($unreadCount > 0)
                                <span class="badge badge-danger badge-pill ml-2" style="font-size: 11px;">{{ $unreadCount }} Baru</span>
                            @endif
                        </h5>
                        <p class="text-muted mb-0" style="font-size: 12px;">Dokumen yang ditag oleh pengguna/unit lain otomatis tampil di sini</p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-right">
                @if($unreadCount > 0)
                    <form action="{{ route('arsiputama.tags.mark-all-read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 font-weight-bold" style="font-size: 11px;">
                            <i class="fas fa-check-double mr-1"></i> Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
                @can('arsip_utama_view')
                    <a href="{{ route('arsiputama.index') }}" class="btn btn-sm btn-success rounded-pill px-3 font-weight-bold ml-1" style="background-color: #046B26; border-color: #046B26; font-size: 11px;">
                        <i class="fas fa-folder-open mr-1"></i> Ke Arsip Utama
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        {{-- Filter & Search Bar --}}
        <form action="{{ route('arsiputama.shared') }}" method="GET" class="row mb-4 align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" name="q" value="{{ $search }}" class="form-control border-left-0" placeholder="Cari nama dokumen, tahun, atau nama pengirim...">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-success font-weight-bold" style="background-color: #046B26; border-color: #046B26;">Cari</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-right">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('arsiputama.shared', ['q' => $search]) }}" class="btn {{ $statusFilter === '' ? 'btn-success text-white' : 'btn-outline-secondary' }}">Semua</a>
                    <a href="{{ route('arsiputama.shared', ['q' => $search, 'status' => 'unread']) }}" class="btn {{ $statusFilter === 'unread' ? 'btn-success text-white' : 'btn-outline-secondary' }}">Belum Dibaca</a>
                    <a href="{{ route('arsiputama.shared', ['q' => $search, 'status' => 'read']) }}" class="btn {{ $statusFilter === 'read' ? 'btn-success text-white' : 'btn-outline-secondary' }}">Sudah Dibaca</a>
                </div>
            </div>
        </form>

        @if($tags->isEmpty())
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-user-tag text-muted" style="font-size: 48px; opacity: 0.35;"></i>
                </div>
                <h6 class="font-weight-bold text-secondary">Belum ada dokumen yang dibagikan ke Anda</h6>
                <p class="text-muted small mb-0">Ketika pengguna atau unit lain men-tag akun Anda pada sebuah dokumen, dokumen tersebut akan otomatis muncul di halaman ini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 45px;" class="text-center">No</th>
                            <th>Nama Dokumen</th>
                            <th style="width: 150px;">Kategori / Tahun</th>
                            <th style="width: 210px;">Ditag Oleh</th>
                            <th style="width: 140px;" class="text-center">Tanggal Tag</th>
                            <th style="width: 150px;" class="text-center">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tags as $index => $tag)
                            @php
                                $doc = $tag->taggable;
                                $isUnread = is_null($tag->read_at);
                                $docTitle = strip_tags((string) ($doc->nama_arsip ?? $doc->nama_dokumen ?? 'Dokumen'));
                                $kategori = $doc->kategoriArsip?->kategori_arsip ?? class_basename($tag->taggable_type);
                                $tahun = $doc->tahun_arsip ?? $doc->tahun ?? '-';
                                $taggerUnit = $tag->tagger?->role?->unitKerja?->nama_unit ?? $tag->tagger?->role?->nama_role;
                            @endphp
                            <tr class="{{ $isUnread ? 'table-success' : '' }}" style="{{ $isUnread ? 'background-color: #f0fdf4;' : '' }}">
                                <td class="text-center font-weight-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-start">
                                        <div>
                                            @if($isUnread)
                                                <span class="badge badge-danger mr-1" style="font-size: 9px;">BARU</span>
                                            @endif
                                            <span class="font-weight-bold text-dark">{{ \Illuminate\Support\Str::limit($docTitle, 110) }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light border text-dark">{{ $kategori }}</span>
                                    <div class="small text-muted mt-1">Tahun: {{ $tahun }}</div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $tag->tagger?->name ?? '-' }}</div>
                                    @if($taggerUnit)
                                        <small class="text-muted">{{ $taggerUnit }}</small>
                                    @endif
                                </td>
                                <td class="text-center small text-muted">
                                    {{ $tag->created_at ? $tag->created_at->format('d M Y, H:i') : '-' }}
                                    @if(!$isUnread)
                                        <div class="text-success" style="font-size: 10px;"><i class="fas fa-check-double"></i> Dibaca</div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(!empty($doc->file_arsip))
                                        <a href="{{ route('arsiputama.tags.open', $tag->id) }}" target="_blank" class="btn btn-sm btn-success text-white px-3 rounded">
                                            <i class="fa-solid fa-eye mr-1"></i> Lihat Dokumen
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada file</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
