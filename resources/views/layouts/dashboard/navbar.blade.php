<nav class="navbar header-navbar pcoded-header">
    <div class="navbar-wrapper">
        <div class="navbar-logo">
            <a href="{{ route('dashboard') }}" class="d-inline-flex align-items-center text-decoration-none uis-brand-link" style="white-space: nowrap;">
                <span class="uis-logo-badge d-inline-flex align-items-center justify-content-center mr-2">
                    <img class="img-fluid" src="{{ asset('assets/images/logouis.png') }}" style="width: 32px; height: 32px; object-fit: contain;"
                        alt="UIS Logo" />
                </span>
                <span class="d-flex flex-column text-left" style="line-height: 1.15; white-space: nowrap;">
                    <span style="font-size: 16.5px; font-weight: 800; color: #ffffff; letter-spacing: 0.4px; white-space: nowrap;">MYBAAK</span>
                    <span style="font-size: 11px; font-weight: 500; color: rgba(255,255,255,0.9); letter-spacing: 0.2px; white-space: nowrap;">Universitas Ibnu Sina</span>
                </span>
            </a>
        </div>
        <div class="navbar-container container-fluid">
            <ul class="nav-left">
                <li class="d-lg-none">
                    <a class="mobile-menu waves-effect waves-light" id="mobile-collapse" href="javascript:void(0)" title="Menu">
                        <i class="ti-menu"></i>
                    </a>
                </li>
                <li class="d-none">
                    <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a>
                    </div>
                </li>
            </ul>
            <ul class="nav-right">
                <li class="header-notification">
                    <a href="javascript:void(0)" title="Notifikasi" style="display: inline-flex; align-items: center; justify-content: center; padding: 10px 14px 10px 10px; overflow: visible !important;">
                        <div style="position: relative; display: inline-flex; align-items: center; justify-content: center; overflow: visible;">
                            <i class="fa-solid fa-bell" style="font-size: 17px; color: #ffffff;"></i>
                            @if ($totalPending > 0)
                                <span class="badge badge-danger" style="
                                    position: absolute;
                                    top: -8px;
                                    right: -12px;
                                    font-size: 9px;
                                    min-width: 18px;
                                    height: 17px;
                                    line-height: 17px;
                                    padding: 0 5px;
                                    border-radius: 999px;
                                    text-align: center;
                                    font-weight: 700;
                                    pointer-events: none;
                                    background-color: #ef4444 !important;
                                    color: #ffffff !important;
                                    box-shadow: 0 1px 3px rgba(0,0,0,0.28);
                                ">{{ $totalPending > 99 ? '99+' : $totalPending }}</span>
                            @endif
                        </div>
                    </a>
                    <ul class="show-notification uis-notif-dropdown" style="z-index: 1080;">
                        <li class="uis-notif-header">
                            <span class="font-weight-bold text-dark" style="font-size: 13.5px;">
                                <i class="fa-solid fa-bell text-success mr-1"></i> Notifikasi
                            </span>
                            @if ($totalPending > 0)
                                <span class="badge badge-danger badge-pill px-2 py-1" style="font-size: 10px;">{{ $totalPending }} Baru</span>
                            @endif
                        </li>

                        {{-- Notifikasi Dokumen Ditag ke Saya --}}
                        @if (Auth::check() && isset($unreadTaggedDocsCount) && $unreadTaggedDocsCount > 0)
                            <li class="uis-notif-section">
                                <span><i class="fa-solid fa-user-tag text-success mr-1"></i> Dokumen Ditag ({{ $unreadTaggedDocsCount }})</span>
                                <a href="{{ route('arsiputama.index') }}" class="text-success font-weight-bold">Lihat Arsip</a>
                            </li>
                            @foreach ($recentTaggedDocs as $tagNotif)
                                @php
                                    $tDoc = $tagNotif->taggable;
                                    $rawNotifTitle = $tDoc->nama_arsip
                                        ?? $tDoc->nama_dokumen
                                        ?? $tDoc->nama_sk
                                        ?? $tDoc->nama_lpj
                                        ?? $tDoc->nama_kurikulum
                                        ?? $tDoc->nama_pedoman
                                        ?? $tDoc->nama_sop
                                        ?? $tDoc->nama_wasdalbin
                                        ?? $tDoc->judul
                                        ?? 'Dokumen';
                                    $docTitleNotif = html_entity_decode(strip_tags((string) $rawNotifTitle), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $docTitleNotif = trim(preg_replace('/[\x{00A0}\s]+/u', ' ', $docTitleNotif));
                                @endphp
                                <li class="uis-notif-item">
                                    <div class="uis-notif-icon bg-soft-green text-success">
                                        <i class="fa-solid fa-file-lines"></i>
                                    </div>
                                    <div class="uis-notif-content">
                                        <div class="uis-notif-title">{{ \Illuminate\Support\Str::limit($docTitleNotif, 55) }}</div>
                                        <div class="uis-notif-desc">
                                            Ditag oleh <strong>{{ $tagNotif->tagger?->name ?? 'Pengguna' }}</strong> &bull; {{ $tagNotif->created_at?->diffForHumans() }}
                                        </div>
                                        <a href="{{ route('arsiputama.tags.open', $tagNotif->id) }}" target="_blank" class="uis-notif-link text-success">
                                            Buka Dokumen <i class="fa-solid fa-arrow-up-right-from-square ml-1" style="font-size: 10px;"></i>
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        @endif

                        {{-- Notifikasi Surat Aktif --}}
                        @if ($pendingSuratAktifCount > 0)
                            <li class="uis-notif-item">
                                <div class="uis-notif-icon" style="background: #fef3c7; color: #d97706;">
                                    <i class="fa-solid fa-file-signature"></i>
                                </div>
                                <div class="uis-notif-content">
                                    <div class="uis-notif-title">Surat Keterangan Aktif</div>
                                    <div class="uis-notif-desc">Ada <strong>{{ $pendingSuratAktifCount }}</strong> pengajuan surat aktif pending.</div>
                                    @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_staffbaak))
                                        <a href="{{ route('suratAktif.index') }}" class="uis-notif-link text-primary">Lihat Detail &rarr;</a>
                                    @endif
                                </div>
                            </li>
                        @endif

                        {{-- Notifikasi Surat Akademik --}}
                        @if ($pendingSuratAkademikCount > 0)
                            <li class="uis-notif-item">
                                <div class="uis-notif-icon" style="background: #dbeafe; color: #2563eb;">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <div class="uis-notif-content">
                                    <div class="uis-notif-title">Surat Layanan Akademik</div>
                                    <div class="uis-notif-desc">Ada <strong>{{ $pendingSuratAkademikCount }}</strong> pengajuan surat akademik pending.</div>
                                    @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_staffbaak))
                                        <a href="{{ route('suratAkademik.index') }}" class="uis-notif-link text-primary">Lihat Detail &rarr;</a>
                                    @endif
                                </div>
                            </li>
                        @endif

                        {{-- Data Arsip Terbaru --}}
                        @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_tata_usaha || Auth::user()->is_operator || Auth::user()->is_staffbaak))
                            <li class="uis-notif-section">
                                <span><i class="fa-solid fa-clock-rotate-left text-muted mr-1"></i> Arsip Terbaru</span>
                            </li>
                            @forelse($recentArsip as $arsip)
                                <li class="uis-notif-item">
                                    <div class="uis-notif-icon" style="background: #f1f5f9; color: #475569;">
                                        <i class="fa-solid fa-folder"></i>
                                    </div>
                                    <div class="uis-notif-content">
                                        <div class="uis-notif-title">
                                            {{ str_replace(['SkKepanitiaan', 'LpjKepanitiaan'], ['SK Kepanitiaan', 'LPJ Kepanitiaan'], $arsip->jenis_arsip) }}
                                        </div>
                                        <div class="uis-notif-desc">Ditambahkan pada {{ $arsip->created_at->format('d M Y') }}</div>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center py-3">
                                    <small class="text-muted">Tidak ada arsip terbaru</small>
                                </li>
                            @endforelse
                        @endif
                    </ul>
                </li>
                <li class="d-inline-flex align-items-center">
                    <a href="{{ route('semantic.index') }}" class="waves-effect waves-light" title="Pencarian Arsip UIS" style="padding: 0 10px;">
                        <i class="fa-solid fa-house" style="font-size: 16px; color: #ffffff;"></i>
                    </a>
                </li>
                <li class="d-inline-flex align-items-center">
                    <a href="{{ route('userGuide.index') }}" class="waves-effect waves-light" title="Panduan Pengguna" style="padding: 0 10px;">
                        <i class="fa-solid fa-circle-question" style="font-size: 16px; color: #ffffff;"></i>
                    </a>
                </li>
                <li class="user-profile header-notification">
                    @auth
                    <a href="javascript:void(0)" class="waves-effect waves-light uis-header-user-btn"
                       style="display: inline-flex; align-items: center; gap: 10px; line-height: 1.25; padding: 6px 10px;">
                        <img src="{{ Auth::user()->profile && Auth::user()->profile->foto ? asset('storage/' . Auth::user()->profile->foto) : asset('assets/images/user.png') }}"
                            class="img-radius" alt="User-Profile-Image"
                            style="width: 34px; height: 34px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255,255,255,0.45);">
                        <span class="d-none d-sm-flex flex-column text-left" style="max-width: 190px;">
                            <span style="font-size: 13px; font-weight: 600; color: #ffffff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Auth::user()->name }}
                            </span>
                            <span style="font-size: 11px; font-weight: 400; color: rgba(255,255,255,0.85); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Auth::user()->role?->nama_role ?? 'Pengguna' }}
                            </span>
                        </span>
                        <i class="ti-angle-down text-white" style="font-size: 10px; opacity: 0.9;"></i>
                    </a>
                    <ul class="show-notification profile-notification" style="top: 100%; z-index: 1050;">
                        <li class="waves-effect waves-light">
                            <a href="{{ route('semantic.index') }}">
                                <i class="ti-settings"></i> Search Engine
                            </a>
                        </li>
                        <li class="waves-effect waves-light">
                            <a href="{{ route('settings.index') }}">
                                <i class="ti-settings"></i> Settings
                            </a>
                        </li>
                        <li class="waves-effect waves-light">
                            <a href="{{ route('profile.index') }}">
                                <i class="ti-user"></i> Profile
                            </a>
                        </li>
                        <li class="waves-effect waves-light">
                            <a href="{{ route('userGuide.index') }}">
                                <i class="fa-regular fa-file-lines"></i> User Guide
                            </a>
                        </li>
                        <li class="waves-effect waves-light">
                            <a href="https://docs.google.com/spreadsheets/d/1BMulYA5yhLsgtMXJ4fMs55jG2d-CT86kSI43tGqMSQE/edit?usp=sharing" target="_blank">
                                <i class="ti-user"></i> Feedback
                            </a>
                        </li>
                        <li class="waves-effect waves-light">
                            <a href="{{ route('logout') }}">
                                <i class="ti-layout-sidebar-left"></i> Logout
                            </a>
                        </li>
                    </ul>
                    @else
                    <a href="{{ route('login') }}" class="waves-effect waves-light btn btn-primary btn-sm text-white px-3 mt-2" style="border-radius: 20px;">
                        <i class="fa-solid fa-right-to-bracket mr-1"></i> Login
                    </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
