<nav class="navbar header-navbar pcoded-header">
    <div class="navbar-wrapper">
        <div class="navbar-logo">
            <a class="mobile-menu waves-effect waves-light" id="mobile-collapse" href="javascript:void(0)">
                <i class="ti-menu"></i>
            </a>
            <div class="mobile-search waves-effect waves-light">
                <div class="header-search">
                    <div class="main-search morphsearch-search">
                        <div class="input-group">
                            <span class="input-group-prepend search-close"><i
                                    class="ti-close input-group-text"></i></span>
                            <input type="text" class="form-control" placeholder="Enter Keyword">
                            <span class="input-group-append search-btn"><i
                                    class="ti-search input-group-text"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="d-inline-flex align-items-center text-decoration-none uis-brand-link">
                <span class="uis-logo-badge d-inline-flex align-items-center justify-content-center mr-2">
                    <img class="img-fluid" src="{{ asset('assets/images/logouis.png') }}" style="width: 32px; height: 32px; object-fit: contain;"
                        alt="UIS Logo" />
                </span>
                <span class="d-flex flex-column text-left" style="line-height: 1.2;">
                    <span style="font-size: 11.5px; font-weight: 500; color: rgba(255,255,255,0.9); letter-spacing: 0.3px;">MYBAAK</span>
                    <span style="font-size: 15.5px; font-weight: 700; color: #ffffff; letter-spacing: -0.2px;">Universitas Ibnu Sina</span>
                </span>
            </a>
            <a class="mobile-options waves-effect waves-light">
                <i class="ti-more"></i>
            </a>
        </div>
        <div class="navbar-container container-fluid">
            <ul class="nav-left">
                <li>
                    <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a>
                    </div>
                </li>
            </ul>
            <ul class="nav-right">
                <li class="d-none d-lg-inline-flex align-items-center">
                    <a href="{{ route('semantic.index') }}" class="waves-effect waves-light" title="Pencarian Arsip UIS" style="padding: 0 10px;">
                        <i class="fa-solid fa-house" style="font-size: 16px; color: #ffffff;"></i>
                    </a>
                </li>
                <li class="d-none d-lg-inline-flex align-items-center">
                    <a href="{{ route('userGuide.index') }}" class="waves-effect waves-light" title="Panduan Pengguna" style="padding: 0 10px;">
                        <i class="fa-solid fa-circle-question" style="font-size: 16px; color: #ffffff;"></i>
                    </a>
                </li>
                <li class="header-notification">
                    <a href="javascript:void(0)" class="waves-effect waves-light" style="display: inline-flex; align-items: center; justify-content: center;">
                        <div style="position: relative; display: inline-block; padding: 4px 8px 0 0;">
                            <i class="ti-bell" style="font-size: 20px; line-height: 20px;"></i>
                            @if ($totalPending > 0)
                                <span class="badge badge-danger" style="
                                    position: absolute;
                                    top: 6px;
                                    right: 2px;
                                    font-size: 9px;
                                    min-width: 16px;
                                    height: 16px;
                                    line-height: 16px;
                                    padding: 0 4px;
                                    border-radius: 50%;
                                    text-align: center;
                                    font-weight: bold;
                                    pointer-events: none;
                                    background-color: #ff5252 !important;
                                    color: white !important;
                                ">{{ $totalPending }}</span>
                            @endif
                        </div>
                    </a>
                    <ul class="show-notification" style="top: 100%; z-index: 1050;">
                        <li>
                            <h6>Notifikasi</h6>
                            @if ($totalPending > 0)
                                <label class="label label-danger">New</label>
                            @endif
                        </li>

                        {{-- Notifikasi Dokumen Ditag ke Saya --}}
                        @if (Auth::check() && isset($unreadTaggedDocsCount) && $unreadTaggedDocsCount > 0)
                            <li class="waves-effect waves-light">
                                <h6 class="p-2 bg-light small font-weight-bold d-flex justify-content-between align-items-center mb-0">
                                    <span><i class="fa-solid fa-user-tag text-success mr-1"></i> Dokumen Ditag ke Anda ({{ $unreadTaggedDocsCount }})</span>
                                    <a href="{{ route('arsiputama.index') }}" class="text-primary small">Lihat Arsip</a>
                                </h6>
                            </li>
                            @foreach ($recentTaggedDocs as $tagNotif)
                                @php
                                    $docTitleNotif = strip_tags((string) ($tagNotif->taggable->nama_arsip ?? $tagNotif->taggable->nama_dokumen ?? 'Dokumen'));
                                @endphp
                                <li class="waves-effect waves-light">
                                    <div class="media">
                                        <div class="media-body">
                                            <h5 class="notification-user">{{ \Illuminate\Support\Str::limit($docTitleNotif, 45) }}</h5>
                                            <p class="notification-msg">
                                                Ditag oleh <strong>{{ $tagNotif->tagger?->name ?? 'Pengguna' }}</strong> &bull; {{ $tagNotif->created_at?->diffForHumans() }}
                                            </p>
                                            <a href="{{ route('arsiputama.tags.open', $tagNotif->id) }}" target="_blank" class="text-success small font-weight-bold">
                                                Buka Dokumen <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        @endif

                        {{-- Notifikasi Surat Aktif --}}
                        @if ($pendingSuratAktifCount > 0)
                            <li class="waves-effect waves-light">
                                <div class="media">
                                    <div class="media-body">
                                        <h5 class="notification-user">Surat Aktif</h5>
                                        <p class="notification-msg">Ada {{ $pendingSuratAktifCount }} pengajuan surat
                                            aktif pending.</p>
                                        @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_staffbaak))
                                            <a href="{{ route('suratAktif.index') }}" class="text-primary small">Lihat
                                                Detail</a>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endif

                        {{-- Notifikasi Surat Akademik --}}
                        @if ($pendingSuratAkademikCount > 0)
                            <li class="waves-effect waves-light">
                                <div class="media">
                                    <div class="media-body">
                                        <h5 class="notification-user">Surat Akademik</h5>
                                        <p class="notification-msg">Ada {{ $pendingSuratAkademikCount }} pengajuan surat
                                            akademik pending.</p>
                                        @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_staffbaak))
                                            <a href="{{ route('suratAkademik.index') }}"
                                                class="text-primary small">Lihat Detail</a>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endif

                        {{-- Data Arsip Terbaru --}}
                        @if (Auth::check() && (Auth::user()->is_admin || Auth::user()->is_superadmin || Auth::user()->is_tata_usaha || Auth::user()->is_operator || Auth::user()->is_staffbaak))
                            <li class="waves-effect waves-light">
                                <h6 class="p-2 bg-light small font-weight-bold">Arsip Terbaru</h6>
                            </li>
                            @forelse($recentArsip as $arsip)
                                <li class="waves-effect waves-light">
                                    <div class="media">
                                        <div class="media-body">
                                            <h5 class="notification-user">
                                                {{ str_replace(['SkKepanitiaan', 'LpjKepanitiaan'], ['SK Kepanitiaan', 'LPJ Kepanitiaan'], $arsip->jenis_arsip) }}
                                            </h5>
                                            <p class="notification-msg">Data arsip baru ditambahkan pada
                                                {{ $arsip->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="waves-effect waves-light text-center p-2">
                                    <small class="text-muted">Tidak ada arsip terbaru</small>
                                </li>
                            @endforelse
                        @endif
                    </ul>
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
