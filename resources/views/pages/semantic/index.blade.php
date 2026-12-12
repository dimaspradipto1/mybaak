<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logouis.png') }}" type="image/x-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fff;
            color: #202124;
            margin: 0;
            padding: 0;
        }

        .no-focus:focus {
            box-shadow: none;
            outline: none;
        }

        .shadow-hover:hover {
            box-shadow: 0 1px 6px rgba(32, 33, 36, .28) !important;
        }

        .transition {
            transition: all 0.2s ease-in-out;
        }

        .hover-underline:hover {
            text-decoration: underline !important;
        }

        /* Landing Style */
        .landing-page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-height: 100dvh;
        }

        .landing-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 30px;
        }

        .landing-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #046B26 !important;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-decoration: none !important;
        }

        .landing-brand img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        .landing-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .landing-header .user-avatar {
            width: 38px;
            height: 38px;
            padding: 0;
            border: 0;
            font-size: 16px;
        }

        .landing-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 0 48px;
        }

        .google-logo {
            font-size: 90px;
            font-weight: 500;
            letter-spacing: -4px;
            line-height: 1.15;
        }

        .landing-tagline {
            color: #5f6368;
            font-size: 15px;
            line-height: 1.5;
            margin: 6px 0 30px;
            padding: 0 24px;
            text-align: center;
            text-wrap: balance;
        }

        .landing-cta {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 24px;
        }

        .landing-cta .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 24px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
        }

        .landing-cta .btn-search {
            background: #f8f9fa;
            border: 1px solid #dadce0;
            color: #202124;
        }

        .landing-cta .btn-search:hover {
            background: #f1f3f4;
        }

        .landing-cta .btn-main {
            background: #046B26;
            border: 1px solid #046B26;
            color: #fff;
        }

        .landing-cta .btn-main:hover {
            background: #03541e;
        }

        .landing-shortcuts {
            display: flex;
            justify-content: center;
            gap: 12px;
            width: 100%;
            max-width: 584px;
            margin-top: 32px;
            padding: 0 12px;
        }

        .search-wrapper {
            width: 100%;
            max-width: 584px;
            margin: 0 auto;
        }

        .search-bar-landing {
            border: 1px solid #dfe1e5;
            border-radius: 24px;
            display: flex;
            align-items: center;
            padding: 5px 15px;
            background: #fff;
            transition: box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-bar-landing:hover,
        .search-bar-landing:focus-within {
            box-shadow: 0 1px 6px rgba(32, 33, 36, .28);
            border-color: rgba(223, 225, 229, 0);
        }

        /* Clean Input Styles */
        input {
            background-color: transparent !important;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #202124 !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Results Style */
        .results-header {
            border-bottom: 1px solid #ebebeb;
            padding: 20px 30px;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 100;
        }

        .results-logo {
            font-size: 24px;
            font-weight: 700;
            text-decoration: none !important;
        }

        .search-bar-results {
            border: 1px solid #dfe1e5;
            border-radius: 24px;
            display: flex;
            align-items: center;
            padding: 2px 15px;
            width: 100%;
            max-width: 692px;
            background: #fff;
            transition: box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-bar-results:focus-within {
            box-shadow: 0 1px 6px rgba(32, 33, 36, .28);
            border-color: rgba(223, 225, 229, 0);
        }

        .nav-link-google {
            color: #70757a;
            font-size: 14px;
            padding: 10px 0;
            margin-right: 20px;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            text-decoration: none !important;
        }

        .nav-link-google:hover {
            color: #202124;
        }

        .nav-link-google.active {
            color: #1a73e8;
            border-bottom: 3px solid #1a73e8;
        }

        .btn-uis-primary {
            background-color: #046B26;
            color: #ffffff !important;
            border-radius: 999px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none !important;
            border: 1.5px solid #046B26;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(4, 107, 38, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-uis-primary:hover {
            background-color: #03541e;
            border-color: #03541e;
            color: #ffffff !important;
        }

        .btn-uis-outline {
            background-color: #ffffff;
            color: #046B26 !important;
            border-radius: 999px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none !important;
            border: 1.5px solid #046B26;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-uis-outline:hover {
            background-color: #ecfdf5;
            color: #03541e !important;
        }

        .shortcut-item {
            display: flex;
            flex: 1 1 0;
            flex-direction: column;
            align-items: center;
            min-width: 0;
            max-width: 110px;
            padding: 12px 4px;
            border-radius: 12px;
            color: #3c4043 !important;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.35;
            text-align: center;
            text-decoration: none !important;
            transition: background 0.2s ease;
        }

        .shortcut-item:hover {
            background: #f1f5f9;
        }

        .shortcut-item .icon-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            margin-bottom: 8px;
            border-radius: 50%;
            font-size: 18px;
        }

        .btn-google-login {
            background-color: #046B26;
            color: #fff;
            border-radius: 999px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none !important;
        }

        .btn-google-login:hover {
            color: #fff;
            background-color: #03541e;
        }

        .result-item {
            margin-bottom: 30px;
            max-width: 652px;
        }

        .result-item cite {
            font-style: normal;
            color: #202124;
            font-size: 14px;
        }

        .result-item h3 {
            color: #1a0dab;
            font-size: 20px;
            font-weight: 400;
            margin-top: 4px;
        }

        .result-item .snippet {
            color: #4d5156;
            font-size: 14px;
            line-height: 1.58;
        }

        .footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px 20px;
            background: #f8f9fa;
            padding: 15px 30px;
            border-top: 1px solid #e5e7eb;
            color: #5f6368;
            font-size: 13px;
        }

        .footer a {
            color: #5f6368;
        }

        /* Account Avatar Style */
        .user-avatar {
            width: 32px;
            height: 32px;
            background-color: #0d9488;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }

        .user-avatar:hover {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .google-apps-icon {
            font-size: 18px;
            color: #5f6368;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.2s;
        }

        .google-apps-icon:hover {
            background: rgba(60, 64, 67, 0.08);
        }

        /* Gallery Grid Style (Google Images Layout) */
        .google-images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 4px;
        }

        .google-image-card {
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            cursor: pointer;
            transition: opacity 0.15s;
        }

        .google-image-card:hover {
            opacity: 0.92;
        }

        .google-image-thumb {
            display: block;
            width: 100%;
            height: 170px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            overflow: hidden;
        }

        .google-image-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
        }

        .google-image-info {
            padding: 6px 4px 10px;
        }

        .google-image-title {
            font-size: 12px;
            color: #202124;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .google-image-source {
            font-size: 11px;
            color: #70757a;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .xsmall {
            font-size: 11px;
        }

        /* Mobile Adjustments */
        /* Layout & Divider - Vertical Line Force */
        .results-right-sidebar {
            position: relative;
            padding-left: 45px !important;
        }

        .results-right-sidebar::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 1px;
            background-color: #dadce0;
            height: 100%;
        }

        /* Knowledge Panel Style Re-addition */
        .kp-clean-box {
            background: #fff;
            margin-bottom: 30px;
        }

        .kp-img-header {
            width: 100%;
            height: 200px;
            background: #f8f9fa;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .kp-img-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kp-title-text {
            font-size: 26px;
            color: #202124;
            letter-spacing: -0.5px;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .kp-type-text {
            font-size: 14px;
            color: #70757a;
            margin-bottom: 20px;
        }

        .kp-btn-group {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin-bottom: 20px !important;
        }

        .google-pill-btn-final {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 8px 16px !important;
            border: 1px solid #dadce0 !important;
            border-radius: 100px !important;
            background: #fff !important;
            text-decoration: none !important;
            color: #1a73e8 !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            min-height: 38px;
        }

        .google-pill-btn-final:hover {
            background: #f8f9fa !important;
            box-shadow: 0 1px 2px rgba(60, 64, 67, 0.3) !important;
        }

        .kp-divider {
            border-top: 1px solid #ebebeb;
            margin: 20px 0;
        }

        .kp-field {
            font-size: 13px;
            color: #202124;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        /* Tablet Adjustments (768px - 1024px) */
        @media (min-width: 768px) and (max-width: 1024px) {
            .results-right-sidebar {
                padding-left: 20px !important;
            }

            .kp-title-text {
                font-size: 22px;
            }

            .google-pill-btn-final {
                padding: 6px 12px !important;
                font-size: 12px !important;
                min-height: 34px;
            }
        }

        /* Mobile Adjustments */
        @media (max-width: 767px) {
            .landing-header {
                padding: 12px 16px;
            }

            .landing-header .btn-uis-primary,
            .landing-header .btn-uis-outline {
                padding: 7px 14px;
                font-size: 13px;
            }

            .landing-container {
                padding: 16px 0 32px;
            }

            .google-logo {
                font-size: 56px;
                letter-spacing: -2px;
            }

            .landing-tagline {
                font-size: 14px;
                margin-bottom: 24px;
            }

            .landing-cta {
                gap: 10px;
                margin-top: 16px;
            }

            .landing-cta .btn {
                flex: 1 1 0;
                padding: 0 8px;
                font-size: 14px;
                white-space: nowrap;
            }

            .landing-shortcuts {
                gap: 4px;
                margin-top: 24px;
            }

            .footer {
                justify-content: center;
                padding: 14px 16px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @if (!$query)
        @php
            $user = Auth::user();

            // Pintasan mengikuti hak akses menu di sidebar dashboard
            $shortcuts = $user
                ? array_filter([
                    ['show' => $user->is_mahasiswa || Gate::check('surat_aktif_view'), 'url' => route('suratAktif.index'), 'label' => 'Surat Aktif', 'icon' => 'fa-file-lines', 'bg' => '#fee2e2', 'color' => '#dc2626'],
                    ['show' => $user->is_mahasiswa || Gate::check('surat_akademik_view'), 'url' => route('suratAkademik.index'), 'label' => 'Surat Akademik', 'icon' => 'fa-file-signature', 'bg' => '#fef3c7', 'color' => '#b45309'],
                    ['show' => Gate::check('arsip_utama_view'), 'url' => route('arsiputama.index'), 'label' => 'Arsip Utama', 'icon' => 'fa-folder-open', 'bg' => '#dbeafe', 'color' => '#2563eb'],
                    ['show' => true, 'url' => route('profile.index'), 'label' => 'Profil Saya', 'icon' => 'fa-user', 'bg' => '#dcfce7', 'color' => '#046B26'],
                ], fn ($item) => $item['show'])
                : [
                    ['url' => route('register'), 'label' => 'Daftar Akun', 'icon' => 'fa-user-plus', 'bg' => '#dcfce7', 'color' => '#046B26'],
                    ['url' => route('login'), 'label' => 'Masuk', 'icon' => 'fa-right-to-bracket', 'bg' => '#dbeafe', 'color' => '#2563eb'],
                    ['url' => route('suratAktif.create'), 'label' => 'Surat Aktif', 'icon' => 'fa-file-lines', 'bg' => '#fee2e2', 'color' => '#dc2626'],
                    ['url' => route('suratAkademik.create'), 'label' => 'Surat Akademik', 'icon' => 'fa-file-signature', 'bg' => '#fef3c7', 'color' => '#b45309'],
                ];
        @endphp

        <div class="landing-page">
            <header class="landing-header">
                <a href="{{ route('semantic.index') }}" class="landing-brand">
                    <img src="{{ asset('assets/images/logouis.png') }}" alt="Logo Universitas Ibnu Sina">
                    <span>MYBAAK</span>
                </a>

                <div class="landing-actions">
                    @auth
                        <div class="dropdown">
                            <button type="button" class="user-avatar" id="userMenu" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" aria-label="Menu akun">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 p-3 text-center"
                                aria-labelledby="userMenu" style="width: 280px; border-radius: 12px;">
                                <h6 class="mb-0 font-weight-bold">{{ $user->name }}</h6>
                                <p class="small text-muted mb-3 text-break">{{ $user->email }}</p>
                                <a href="{{ route('dashboard') }}"
                                    class="btn-uis-primary w-100 justify-content-center mb-2">Buka Dashboard</a>
                                <a href="{{ route('logout') }}"
                                    class="btn btn-light btn-block btn-sm border rounded-pill py-2">Keluar</a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('register') }}" class="btn-uis-outline">
                            <span>Daftar<span class="d-none d-sm-inline"> Mahasiswa</span></span>
                        </a>
                        <a href="{{ route('login') }}" class="btn-uis-primary">Masuk</a>
                    @endauth
                </div>
            </header>

            <main class="landing-container">
                <div class="google-logo text-center">
                    <span style="color: #4285F4;">A</span><span style="color: #EA4335;">r</span><span
                        style="color: #FBBC05;">s</span><span style="color: #34A853;">i</span><span
                        style="color: #EA4335;">p</span>
                    <span style="color: #4285F4;">U</span><span style="color: #34A853;">I</span><span
                        style="color: #FBBC05;">S</span>
                </div>
                <p class="landing-tagline">Portal Arsip Digital &amp; Layanan Akademik Universitas Ibnu Sina</p>

                <div class="search-wrapper px-3">
                    <form action="{{ route('semantic.index') }}" method="GET">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        <div class="search-bar-landing">
                            <i class="fa-solid fa-magnifying-glass text-muted mr-2"></i>
                            <input type="text" name="q" class="form-control border-0 no-focus py-4 px-1"
                                placeholder="{{ $tab == 'gambar' ? 'Cari gambar arsip...' : 'Cari SK, LPJ, atau pedoman...' }}"
                                aria-label="Cari arsip" autofocus autocomplete="off">
                        </div>
                        <div class="landing-cta">
                            <button type="submit" class="btn btn-search">
                                <i class="fa-solid fa-magnifying-glass text-muted"></i> Cari Arsip
                            </button>
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-main">
                                    <i class="fa-solid fa-gauge-high"></i> Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-main">
                                    <i class="fa-solid fa-user-plus"></i> Daftar Mahasiswa
                                </a>
                            @endauth
                        </div>
                    </form>
                </div>

                @if (count($shortcuts) > 1)
                    <nav class="landing-shortcuts" aria-label="Pintasan layanan">
                        @foreach ($shortcuts as $item)
                            <a href="{{ $item['url'] }}" class="shortcut-item">
                                <span class="icon-circle"
                                    style="background: {{ $item['bg'] }}; color: {{ $item['color'] }};">
                                    <i class="fa-solid {{ $item['icon'] }}"></i>
                                </span>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                @endif
            </main>

            <footer class="footer">
                <span>&copy; {{ date('Y') }} <strong>MYBAAK</strong> &mdash; Universitas Ibnu Sina (UIS)</span>
            </footer>
        </div>
    @else
        <div class="results-header pt-2 pb-0 px-3 px-md-4">
            {{-- Tablet/Mobile Two-Row Header Layout --}}
            <div class="d-flex d-lg-none flex-column align-items-center w-100">
                {{-- Row 1: Utilities + Logo + Account --}}
                <div class="d-flex align-items-center justify-content-between w-100 mb-2">
                    <div class="col-auto px-0">
                        {{-- Mobile Icon (Flask/Lab icon style) --}}
                        <div class="d-md-none" style="color: #70757a; font-size: 20px;">
                            <i class="fa-solid fa-flask"></i>
                        </div>
                    </div>

                    <div class="col text-center">
                        <a href="{{ route('semantic.index') }}" class="results-logo" style="font-size: 22px;">
                            <span style="color: #4285F4;">A</span><span style="color: #EA4335;">r</span><span
                                style="color: #FBBC05;">s</span><span style="color: #4285F4;">i</span><span
                                style="color: #34A853;">p</span>
                            <span style="color: #4285F4;">U</span><span style="color: #34A853;">I</span><span
                                style="color: #FBBC05;">S</span>
                        </a>
                    </div>

                    <div class="col-auto px-0">
                        @auth
                            <div class="dropdown">
                                <div class="user-avatar" id="userMenuMobile" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false" style="width: 32px; height: 32px; font-size: 14px;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                {{-- Dropdown menu same as before --}}
                                <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 p-3 text-center"
                                    style="width: 280px; border-radius: 12px;">
                                    <div class="user-avatar mx-auto mb-2"
                                        style="width: 60px; height: 60px; font-size: 24px;">
                                        {{ substr(Auth::user()->name, 0, 1) }}</div>
                                    <h6 class="mb-0 font-weight-bold">{{ Auth::user()->name }}</h6>
                                    <p class="small text-muted mb-3">{{ Auth::user()->email }}</p>
                                    <hr>
                                    <a href="{{ route('dashboard') }}"
                                        class="btn btn-outline-secondary btn-block btn-sm mb-2 rounded-pill">Kelola Akun
                                        Dashbord</a>
                                    <a href="{{ route('logout') }}"
                                        class="btn btn-light btn-block btn-sm border rounded-pill">Keluar</a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn-google-login px-3 py-1"
                                style="font-size: 12px;">Sign in</a>
                        @endauth
                    </div>
                </div>

                {{-- Row 2: Full Width Search Bar --}}
                <div class="w-100 mb-2">
                    <div class="search-bar-results" style="max-width: 100%;">
                        <input type="text" name="q" class="form-control border-0 no-focus py-2"
                            value="{{ $query }}" form="searchForm" style="font-size: 14px;"
                            onkeydown="if(event.key === 'Enter') document.getElementById('searchForm').submit();">
                        <i class="fa-solid fa-magnifying-glass text-primary ml-auto cursor-pointer"
                            onclick="document.getElementById('searchForm').submit();"></i>
                    </div>
                </div>
            </div>

            {{-- Desktop Layout (Full Featured) --}}
            <div class="d-none d-lg-flex align-items-center w-100 py-2">
                <a href="{{ route('semantic.index') }}" class="results-logo mr-5">
                    <span style="color: #4285F4;">A</span><span style="color: #EA4335;">r</span><span
                        style="color: #FBBC05;">s</span><span style="color: #4285F4;">i</span><span
                        style="color: #34A853;">p</span>
                    <span style="color: #4285F4;">U</span><span style="color: #34A853;">I</span><span
                        style="color: #FBBC05;">S</span>
                </a>
                <div class="search-bar-results flex-grow-1" style="max-width: 692px;">
                    <input type="text" name="q" class="form-control border-0 no-focus py-2"
                        value="{{ $query }}" form="searchForm"
                        onkeydown="if(event.key === 'Enter') document.getElementById('searchForm').submit();">
                    <i class="fa-solid fa-magnifying-glass text-primary ml-auto cursor-pointer"
                        onclick="document.getElementById('searchForm').submit();"></i>
                </div>

                {{-- Desktop Right Nav: Gmail, Gambar, Grid, Account --}}
                <div class="d-flex align-items-center ml-auto">
                    <a href="https://mail.google.com" target="_blank"
                        class="mr-3 text-muted small text-decoration-none hover-underline">Gmail</a>
                    <a href="{{ route('semantic.index', ['tab' => 'gambar']) }}"
                        class="mr-3 text-muted small text-decoration-none hover-underline">Gambar</a>

                    <div class="google-apps-icon mr-3" title="Google Apps">
                        <i class="fa-solid fa-grip" style="font-size: 20px;"></i>
                    </div>

                    @auth
                        <div class="dropdown">
                            <div class="user-avatar" id="userMenuDesktop" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 p-3 text-center"
                                style="width: 280px; border-radius: 12px;">
                                <div class="user-avatar mx-auto mb-2" style="width: 60px; height: 60px; font-size: 24px;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <h6 class="mb-0 font-weight-bold">{{ Auth::user()->name }}</h6>
                                <p class="small text-muted mb-3">{{ Auth::user()->email }}</p>
                                <hr>
                                <a href="{{ route('dashboard') }}"
                                    class="btn btn-outline-secondary btn-block btn-sm mb-2 rounded-pill">Kelola Akun
                                    Dashbord</a>
                                <a href="{{ route('logout') }}"
                                    class="btn btn-light btn-block btn-sm border rounded-pill">Keluar</a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-google-login">Sign in</a>
                    @endauth
                </div>

                <form id="searchForm" action="{{ route('semantic.index') }}" method="GET" class="d-none">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                </form>
            </div>
            <div class="d-flex overflow-auto mt-2">
                <div class="ml-0 ml-md-5 pl-0 pl-md-5 d-flex">
                    <a href="{{ route('semantic.index', ['q' => $query, 'tab' => 'semua']) }}"
                        class="nav-link-google {{ $tab == 'semua' ? 'active' : '' }}"><i
                            class="fa-solid fa-magnifying-glass mr-2"></i>Semua</a>
                    <a href="{{ route('semantic.index', ['q' => $query, 'tab' => 'gambar']) }}"
                        class="nav-link-google {{ $tab == 'gambar' ? 'active' : '' }}"><i
                            class="fa-solid fa-image mr-2"></i>Gambar</a>
                    <a href="{{ route('semantic.index', ['q' => $query, 'tab' => 'video']) }}"
                        class="nav-link-google {{ $tab == 'video' ? 'active' : '' }}"><i
                            class="fa-solid fa-play mr-2"></i>Video</a>
                    <a href="{{ route('semantic.index', ['q' => $query, 'tab' => 'berita']) }}"
                        class="nav-link-google {{ $tab == 'berita' ? 'active' : '' }}"><i
                            class="fa-solid fa-newspaper mr-2"></i>Berita</a>
                    <a href="{{ route('semantic.index', ['q' => $query, 'tab' => 'terbaru']) }}"
                        class="nav-link-google {{ $tab == 'terbaru' ? 'active' : '' }}"><i
                            class="fa-solid fa-calendar mr-2"></i>Terbaru</a>
                </div>
            </div>
        </div>

        @php
            $showRightSidebar = ($tab !== 'gambar') && $top_result && ($top_result->type === 'Artikel');
        @endphp
        <div class="container-fluid py-4 pl-3 pr-5">
            <div class="row ml-md-5 pl-md-5">
                <div class="{{ $tab == 'gambar' ? 'col-12' : ($showRightSidebar ? 'col-md-7' : 'col-md-9 col-lg-8') }}">
                    <p class="text-muted small mb-4">Ditemukan {{ $results->count() }} hasil
                        ({{ round(microtime(true) - LARAVEL_START, 2) }} detik)</p>

                    @if ($results->isEmpty())
                        <div class="py-4">
                            <p>Penelusuran Anda - <b>{{ $query }}</b> - tidak cocok dengan dokumen apa pun.</p>
                        </div>
                    @else
                        @if ($tab == 'gambar')
                            <div class="google-images-grid">
                                @foreach ($results as $item)
                                    <div class="google-image-card">
                                        <a href="{{ $item->link }}" target="_blank" class="google-image-thumb">
                                            @if ($item->thumbnail)
                                                <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}"
                                                    onerror="this.parentElement.innerHTML='<i class=\'fa-solid {{ $item->icon }} {{ $item->color }}\' style=\'font-size: 60px;\'></i>'">
                                            @else
                                                <i class="fa-solid {{ $item->icon }} {{ $item->color }}"
                                                    style="font-size: 60px;"></i>
                                            @endif
                                        </a>
                                        <div class="google-image-info">
                                            <div class="google-image-title" title="{{ $item->title }}">{{ $item->title }}</div>
                                            <div class="google-image-source">{{ $item->type }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <!-- List View -->
                            @foreach ($results as $item)
                                <div class="search-result-item mb-4">
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="mr-2"
                                            style="width: 28px; height: 28px; background: #f1f3f4; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            @if (isset($item->is_youtube) && $item->is_youtube)
                                                <i class="fa-brands fa-youtube text-danger"
                                                    style="font-size: 14px;"></i>
                                            @elseif(isset($item->is_facebook) && $item->is_facebook)
                                                <i class="fa-brands fa-facebook text-primary"
                                                    style="font-size: 16px;"></i>
                                            @else
                                                <i class="fa-solid {{ $item->icon }} {{ $item->color }}"
                                                    style="font-size: 14px;"></i>
                                            @endif
                                        </div>
                                        <cite class="text-truncate"
                                            style="max-width: 80%; font-size: 14px; color: #202124;">
                                            @if (isset($item->is_youtube) && $item->is_youtube)
                                                YouTube · {{ $item->title }}
                                            @elseif(isset($item->is_facebook) && $item->is_facebook)
                                                Facebook · Universitas Ibnu Sina <br>
                                                <span class="text-muted small">2,2 rb+ pengikut</span>
                                            @else
                                                {{ request()->root() . ' › ' . Str::slug($item->type) }}
                                            @endif
                                        </cite>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <div class="d-flex flex-grow-1">
                                            @if (isset($item->is_youtube) && $item->is_youtube && $item->thumbnail)
                                                <div class="mr-3 position-relative"
                                                    style="min-width: 150px; max-width: 150px;">
                                                    <a href="{{ $item->link }}" target="_blank"
                                                        class="text-decoration-none">
                                                        <img src="{{ $item->thumbnail }}" class="img-fluid rounded"
                                                            style="width: 150px; height: 84px; object-fit: cover; border: 1px solid #dfe1e5;">
                                                        <div
                                                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 30px; height: 30px; background: rgba(0,0,0,0.6); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fa fa-play text-white"
                                                                style="font-size: 12px; margin-left: 2px;"></i>
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ $item->link }}" target="_blank"
                                                    class="text-decoration-none">
                                                    <h3 class="mb-1" style="font-size: 20px; color: #1a0dab;">
                                                        {{ $item->title }}</h3>
                                                </a>
                                                <div class="snippet"
                                                    style="font-size: 14px; color: #4d5156; line-height: 1.58;">
                                                    <span
                                                        class="text-muted">{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</span>
                                                    —
                                                    {{ $item->description ?: 'Informasi terdaftar dalam kategori ' . ($item->kategori_label ?? $item->type) . '.' }}
                                                </div>
                                                <div class="xsmall text-muted mt-1">
                                                    {{ $item->kategori ?? $item->type }}</div>
                                            </div>
                                        </div>

                                        @if (isset($item->is_facebook) && $item->is_facebook && $item->thumbnail)
                                            <div class="ml-3" style="min-width: 100px; max-width: 100px;">
                                                <a href="{{ $item->link }}" target="_blank"
                                                    class="text-decoration-none">
                                                    <img src="{{ $item->thumbnail }}" class="img-fluid rounded"
                                                        style="width: 100px; height: 100px; object-fit: cover; border: 1px solid #dfe1e5;">
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            {{-- Hasil Lainnya Button --}}
                            {{-- Box Pagination (Centered within content column) --}}
                            <div class="footer-pagination-area" style="padding: 40px 0; margin-top: 400px;">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="google-pagination text-center">
                                        <div class="pagination-wrapper d-inline-block">
                                            <div class="google-logo-pagination d-flex align-items-end justify-content-center mb-1"
                                                style="font-family: 'Outfit', Arial, sans-serif; font-size: 32px; font-weight: 500; letter-spacing: -1px;">
                                                <span style="color: #4285f4;">A</span>
                                                <span style="color: #ea4335;">r</span>
                                                <span style="color: #fbbc05;">s</span>
                                                @php
                                                    $total_pages = $results->lastPage();
                                                    $current_page = $results->currentPage();
                                                    $start = max(1, $current_page - 5);
                                                    $end = min($total_pages, $start + 9);
                                                    if ($end - $start < 9) {
                                                        $start = max(1, $end - 9);
                                                    }
                                                    $start = max(1, $start);
                                                @endphp

                                                @for ($i = $start; $i <= $end; $i++)
                                                    @if ($i == $start && $total_pages == 1)
                                                        <span style="color: #4285f4;">i</span>
                                                    @else
                                                        <span
                                                            style="color: {{ $i % 2 == 0 ? '#34a853' : '#4285f4' }};">i</span>
                                                    @endif
                                                @endfor

                                                <span style="color: #ea4335;">p</span>
                                                <span style="margin-left: 8px; color: #4285f4;">U</span>
                                                <span style="color: #ea4335;">I</span>
                                                <span style="color: #fbbc05;">S</span>

                                                @if ($results->hasMorePages())
                                                    <a href="{{ $results->nextPageUrl() }}" class="ml-2"
                                                        style="color: #4285f4; font-size: 24px; text-decoration: none;">
                                                        <i class="fas fa-chevron-right" style="font-size: 18px;"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="pagination-numbers d-flex justify-content-center"
                                                style="font-size: 13px;">
                                                @if (!$results->onFirstPage())
                                                    <a href="{{ $results->previousPageUrl() }}" class="mr-4"
                                                        style="color: #4285f4; text-decoration: none;">Sebelumnya</a>
                                                @endif

                                                @for ($i = $start; $i <= $end; $i++)
                                                    <div class="page-num-item" style="width: 20px;">
                                                        @if ($i == $current_page)
                                                            <div style="color: #202124;">{{ $i }}</div>
                                                        @else
                                                            <a href="{{ $results->url($i) }}"
                                                                style="color: #4285f4; text-decoration: none;">{{ $i }}</a>
                                                        @endif
                                                    </div>
                                                @endfor

                                                @if ($results->hasMorePages())
                                                    <a href="{{ $results->nextPageUrl() }}" class="ml-4"
                                                        style="color: #4285f4; text-decoration: none;">Berikutnya</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                @if ($showRightSidebar)
                <div class="col-md-4 results-right-sidebar d-none d-md-block">
                    @if ($top_result)
                        <div class="kp-clean-box" style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
                            @if ($top_result->thumbnail)
                                <div class="kp-img-header mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e9eef5; background: #f8fafc;">
                                    <a href="{{ $top_result->link }}" target="_blank" title="Buka Dokumen">
                                        <img src="{{ $top_result->thumbnail }}" alt="{{ $top_result->title }}" style="width: 100%; max-height: 220px; object-fit: cover; object-position: top;">
                                    </a>
                                </div>
                            @endif

                            {{-- Badge Jenis & Kategori Dokumen --}}
                            <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 6px;">
                                <span class="badge badge-pill px-3 py-1 text-white" style="background: #00A551; font-size: 11px; font-weight: 600;">
                                    <i class="fa-solid {{ $top_result->icon ?? 'fa-file-pdf' }} mr-1"></i> {{ $top_result->type }}
                                </span>
                                @if (!empty($top_result->kategori_label) && $top_result->kategori_label !== $top_result->type)
                                    <span class="badge badge-pill badge-light border text-dark px-2 py-1" style="font-size: 11px;">
                                        {{ $top_result->kategori_label }}
                                    </span>
                                @endif
                            </div>

                            {{-- Judul Dokumen Bersih --}}
                            <div class="kp-title-text mb-2"
                                style="font-size: 17px; font-weight: 600; line-height: 1.4; color: #1e293b;">
                                {{ $top_result->title }}
                            </div>

                            {{-- Tombol Aksi Dokumen --}}
                            <div class="d-flex flex-wrap mt-3 mb-3" style="gap: 8px;">
                                @if (!empty($top_result->link))
                                    <a href="{{ $top_result->link }}" target="_blank"
                                        class="btn btn-sm text-white font-weight-bold px-3 py-2"
                                        style="background: linear-gradient(135deg, #00A551 0%, #046B26 100%); border: none; border-radius: 20px; font-size: 12.5px;">
                                        <i class="fa-solid fa-eye mr-1"></i> Buka Dokumen
                                    </a>
                                    <button type="button"
                                        onclick="navigator.clipboard.writeText('{{ addslashes($top_result->link) }}'); this.innerHTML='<i class=\'fa-solid fa-check mr-1\'></i> Tautan Disalin'; setTimeout(() => { this.innerHTML='<i class=\'fa-solid fa-link mr-1\'></i> Salin Tautan'; }, 2000);"
                                        class="btn btn-sm btn-light border font-weight-bold px-3 py-2"
                                        style="border-radius: 20px; font-size: 12.5px; color: #334155;">
                                        <i class="fa-solid fa-link mr-1"></i> Salin Tautan
                                    </button>
                                @endif
                            </div>

                            {{-- Ringkasan Dokumen --}}
                            @if (!empty($top_result->description))
                                <div class="kp-desc-text"
                                    style="padding-top: 12px; border-top: 1px solid #e9eef5; font-size: 13px; line-height: 1.6; color: #475569; margin-bottom: 14px;">
                                    {{ $top_result->description }}
                                </div>
                            @endif

                            {{-- Metadata Dokumen Asli --}}
                            <div style="border-top: 1px solid #e9eef5; padding-top: 12px; font-size: 13px; color: #334155;">
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Sumber Arsip</span>
                                    <span class="font-weight-bold text-right">{{ $top_result->type }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Kategori</span>
                                    <span class="font-weight-bold text-right" style="max-width: 62%;">{{ $top_result->kategori_label ?? '-' }}</span>
                                </div>
                                @if (!empty($top_result->nomor_label))
                                    <div class="d-flex justify-content-between py-1">
                                        <span class="text-muted">Nomor Dokumen</span>
                                        <span class="font-weight-bold text-right">{{ $top_result->nomor_label }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Tahun Arsip</span>
                                    <span class="font-weight-bold text-right">{{ $top_result->tahun_label ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Tanggal Diunggah</span>
                                    <span class="font-weight-bold text-right">{{ $top_result->created_at ? $top_result->created_at->format('d M Y') : '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Pengunggah</span>
                                    <span class="font-weight-bold text-right" style="max-width: 62%;">{{ $top_result->pengaju_label ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Unit / Institusi</span>
                                    <span class="font-weight-bold text-right" style="max-width: 62%;">{{ $top_result->unit_label ?? 'Universitas Ibnu Sina' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-1">
                                    <span class="text-muted">Status Dokumen</span>
                                    <span class="badge badge-pill px-2 py-1 text-white" style="background: #00A551; font-size: 10.5px;">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Terverifikasi
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card border shadow-sm p-3">
                            <h6 class="font-weight-bold mb-3">About Mybaak UIS</h6>
                            <p class="small text-muted">Sistem Pencarian Semantik Mybaak UIS terintegrasi dengan
                                Google Drive API untuk memudahkan staf dan mahasiswa dalam menemukan dokumen
                                akreditasi dan administrasi secara cepat.</p>
                            <hr>
                            <span class="badge badge-light p-2 mb-2 text-left w-100">Status: Online</span>
                            <span class="badge badge-light p-2 text-left w-100">Security: TLS 1.3</span>
                        </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- Final Global Footer --}}
        <div class="global-footer"
            style="background: #f2f2f2; border-top: 1px solid #dadce0; color: #70757a; font-size: 14px; font-family: arial, sans-serif;">
            <div class="container-fluid" style="padding-left: 5%; padding-right: 5%;">
                <div class="py-3" style="border-bottom: 1px solid #dadce0; font-size: 13px;">
                    Hasil dipersonalisasi - <a href="#" style="color: #1a0dab; text-decoration: none;">Coba
                        tanpa personalisasi</a>
                </div>
                <div class="py-3 d-flex align-items-center flex-wrap" style="font-size: 14px;">
                    <span class="mr-3 border-right pr-3">Indonesia</span>
                    <span class="d-flex align-items-center">
                        <i class="fas fa-circle mr-2" style="font-size: 8px; color: #70757a;"></i>
                        <b>Kec. Batu Aji, Kota Batam, Kepulauan Riau</b>
                        <span class="mx-2">-</span>
                        <span>Berdasarkan aktivitas Anda sebelumnya</span>
                        <span class="mx-2">-</span>
                        <a href="#" style="color: #1a0dab; text-decoration: none;">Perbarui lokasi</a>
                    </span>
                </div>
                <div class="py-2 d-flex flex-wrap" style="gap: 25px; font-size: 14px; padding-bottom: 25px;">
                    <a href="#" style="color: #70757a; text-decoration: none;">Bantuan</a>
                    <a href="#" style="color: #70757a; text-decoration: none;">Kirim masukan</a>
                    <a href="#" style="color: #70757a; text-decoration: none;">Privasi</a>
                    <a href="#" style="color: #70757a; text-decoration: none;">Persyaratan</a>
                </div>
            </div>
        </div>
    @endif

    <style>
        /* Knowledge Panel & Divider Adjustments */
        .results-right-sidebar {
            border-left: 2px solid #ebebeb;
            margin-left: -1px;
            padding-left: 45px;
        }

        @media (max-width: 768px) {
            .results-right-sidebar {
                border-left: none;
                padding-left: 15px;
            }

            .knowledge-panel {
                order: -1;
                margin: 0 15px 30px 15px;
            }

            .results-header {
                padding: 15px;
            }
        }
    </style>

    <!-- Scripts for Dropdown -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
