<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Monitoring Seleksi | PEMADIK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --blue: #0b3d9e;
            --blue2: #0a56d6;
            --blue-hover: #0847b5;
            --soft-blue: #6d9bf1;
            --text: #20212b;
            --muted: #606477;
            --soft: #8992a5;
            --border: #d9dce8;
            --bg: #f7f6ff;
            --green: #16a34a;
            --orange: #d97706;
            --red: #dc2626;
            --sidebar-w: 252px;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
            overflow-x: clip;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }

        body.menu-open {
            overflow: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        select,
        input {
            font-family: inherit;
        }

        .app {
            display: grid;
            grid-template-columns: var(--sidebar-w) minmax(0, 1fr);
            min-height: 100vh;
            max-width: 100%;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 20px 12px 24px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a5be0 0%, #0050cf 100%);
            color: white;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: 70px;
            right: -70px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar > * {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px;
            margin-bottom: 24px;
        }

        .brand-logo {
            width: 44px;
            height: 62px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 10px;
            line-height: 1.4;
        }

        .close-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            margin-left: auto;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            cursor: pointer;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .close-btn svg {
            width: 17px;
            height: 17px;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border: 0;
            border-radius: 10px;
            background: none;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
        }

        .nav-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-link:focus-visible,
        .close-btn:focus-visible,
        .menu-btn:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        .nav-link.active {
            background: white;
            color: var(--blue2);
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .nav-bottom {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: auto;
        }

        .nav-bottom form {
            margin: 0;
        }

        .nav-bottom .nav-link {
            width: 100%;
        }

        /* Overlay menu (hanya HP/tablet) */
        .scrim {
            display: none;
        }

        /* ================= TOPBAR ================= */
        .main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            max-width: 100%;
            min-height: 100vh;
        }

        .topbar {
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 64px;
            padding: 12px 28px;
            border-bottom: 2px solid var(--blue2);
            background: linear-gradient(90deg, #fff 0%, #fff 55%, #eaf1ff 100%);
            box-shadow: 0 2px 4px rgba(25, 35, 70, 0.05);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .topbar-left > div {
            min-width: 0;
        }

        .menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            padding: 0;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--blue2);
            cursor: pointer;
        }

        .menu-btn svg {
            width: 20px;
            height: 20px;
        }

        .topbar-title {
            margin: 0;
            overflow: hidden;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.25;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-sub {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 16px;
        }

        .bell {
            display: flex;
            padding: 4px;
            border: 0;
            background: none;
            color: #4a4e63;
            cursor: pointer;
        }

        .bell svg {
            width: 17px;
            height: 17px;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            text-align: right;
            line-height: 1.35;
        }

        .user-name {
            font-size: 11px;
            font-weight: 700;
        }

        .user-role {
            color: var(--muted);
            font-size: 9px;
            font-weight: 500;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue2);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
        }

        /* ================= KONTEN ================= */
        .content {
            flex: 1;
            width: 100%;
            max-width: 1140px;
            min-width: 0;
            margin: 0 auto;
            padding: 24px 28px 36px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .subtitle {
            max-width: 680px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .tag-light {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 99px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .tag-light .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue2);
        }

        /* ---------- Tab ---------- */
        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: #fff;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.15s;
        }

        .tab:hover {
            border-color: var(--blue2);
            background: #f8faff;
        }

        .tab .count {
            color: var(--soft);
            font-size: 10px;
            font-weight: 600;
        }

        .tab.active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: #fff;
            font-weight: 700;
        }

        .tab.active .count {
            color: rgba(255, 255, 255, 0.85);
        }

        /* ---------- Filter ---------- */
        .filter-panel {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(3, minmax(130px, 1fr));
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            top: 10px;
            left: 12px;
            width: 15px;
            height: 15px;
            color: #8992a5;
            pointer-events: none;
        }

        .filter-panel input,
        .filter-panel select {
            width: 100%;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background-color: #fff;
            color: #334155;
            font-size: 11px;
        }

        .filter-panel input {
            padding: 0 12px 0 36px;
            background-color: #f4f6fa;
            border-color: #f4f6fa;
        }

        .filter-panel select {
            padding: 0 30px 0 12px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        .filter-panel input:focus,
        .filter-panel select:focus {
            border-color: var(--blue2);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        /* ---------- Tabel ---------- */
        .table-card {
            position: relative;
            min-width: 0;
            max-width: 100%;
            padding: 20px 22px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .table-head h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .table-count {
            color: var(--muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        thead th {
            padding: 11px 10px;
            border-bottom: 1px solid var(--border);
            background: #fafbfe;
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody td {
            padding: 14px 10px;
            border-bottom: 1px solid #ebedf4;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:hover td {
            background: #f8faff;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 180px;
        }

        .initial {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #eef2f8;
            color: #3b4a66;
            font-size: 9px;
            font-weight: 700;
        }

        .person-name {
            font-size: 11px;
            font-weight: 700;
        }

        .person-inst {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .b-blue {
            background: #e4eefe;
            color: var(--blue2);
        }

        .b-green {
            background: #e3f5eb;
            color: #16834a;
        }

        .b-orange {
            background: #fef3c7;
            color: #b45309;
        }

        .b-red {
            background: #ffe8e8;
            color: #c52c2c;
        }

        .date {
            color: var(--muted);
            white-space: nowrap;
        }

        .empty {
            padding: 32px 12px !important;
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
        }

        /* ---------- Footer & pagination ---------- */
        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 14px;
            margin-top: 4px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: #596579;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination a:hover {
            border-color: var(--blue2);
            color: var(--blue2);
        }

        .pagination .current {
            border-color: var(--blue2);
            background: var(--blue2);
            color: #fff;
            font-weight: 700;
        }

        .pagination .disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        .pagination .dots {
            min-width: 18px;
            padding: 0;
            border-color: transparent;
        }

        .footer-note {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 10px;
            text-align: center;
        }

        /* ================= LAYAR SEDANG ================= */
        @media (max-width: 1000px) {
            .filter-panel {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .search-wrap {
                grid-column: 1 / -1;
            }
        }

        /* ================= TABLET & HP: SIDEBAR JADI MENU GESER ================= */
        @media (max-width: 900px) {
            .app {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 100;
                width: min(280px, 85vw);
                height: 100vh;
                height: 100dvh;
                padding: 20px 14px 28px;
                overflow-x: hidden;
                overflow-y: auto;
                transform: translateX(-100%);
                visibility: hidden;
                transition: transform 0.25s ease, visibility 0s linear 0.25s;
            }

            body.menu-open .sidebar {
                transform: none;
                visibility: visible;
                box-shadow: 0 0 40px rgba(0, 0, 0, 0.3);
                transition-delay: 0s;
            }

            .close-btn {
                display: inline-flex;
            }

            .scrim {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(15, 23, 42, 0.5);
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.25s ease, visibility 0s linear 0.25s;
            }

            body.menu-open .scrim {
                opacity: 1;
                visibility: visible;
                transition-delay: 0s;
            }

            .menu-btn {
                display: inline-flex;
            }

            .topbar {
                position: sticky;
                top: 0;
                z-index: 50;
                min-height: 60px;
                padding: 10px 16px;
            }

            .topbar-title {
                font-size: 14px;
            }

            .topbar-sub {
                font-size: 8px;
            }

            .content {
                gap: 14px;
                padding: 18px 16px 32px;
            }

            .page-heading {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* ================= HP ================= */
        @media (max-width: 560px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .filter-panel {
                grid-template-columns: 1fr;
            }

            .table-card {
                padding: 16px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .scrim {
                transition: none;
            }
        }
    </style>
</head>

<body>

@php
    $icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'monitor' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M7 10h4M7 14h10"></path>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"></rect><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h4"></path>',
        'help' => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'search' => '<circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
        'close' => '<path d="M18 6 6 18M6 6l12 12"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $userKepala = auth('petugas')->user();
    $namaKepala = $userKepala->nama ?? 'Kepala Dinas';

    $inisialKepala = collect(preg_split('/\s+/', trim($namaKepala)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    // Nomor halaman yang ditampilkan: 1 2 3 ... terakhir
    $halamanSekarang = $daftarPengajuan->currentPage();
    $halamanTerakhir = $daftarPengajuan->lastPage();

    $daftarHalaman = collect([
        1,
        $halamanTerakhir,
        $halamanSekarang - 1,
        $halamanSekarang,
        $halamanSekarang + 1,
        $halamanSekarang + 2,
    ])
        ->filter(fn ($p) => $p >= 1 && $p <= $halamanTerakhir)
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="app">

    {{-- ============ SIDEBAR (di HP/tablet menjadi menu geser) ============ --}}
    <aside class="sidebar" id="sidebar" aria-label="Sidebar navigasi">
        <div class="brand">
            <img class="brand-logo"
                 src="{{ asset('images/logo.png') }}"
                 alt="Logo Dinas Pendidikan Jawa Timur"
                 onerror="this.style.display='none'">
            <div>
                <div class="brand-title">Dindik Jatim</div>
                <div class="brand-sub">Pimpinan</div>
            </div>
            <button type="button" class="close-btn" id="close-btn" aria-label="Tutup menu">
                {!! $svg('close') !!}
            </button>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('kepala-dinas.dashboard') }}" class="nav-link">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('kepala-dinas.monitoring') }}" class="nav-link active" aria-current="page">
                {!! $svg('monitor') !!} Monitoring Seleksi
            </a>
            <a href="{{ route('kepala-dinas.keputusan-surat') }}" class="nav-link">
                {!! $svg('clipboard') !!} Keputusan &amp; Surat
            </a>
        </nav>

        <div class="nav-bottom">
            <a href="#" class="nav-link">{!! $svg('help') !!} Bantuan</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link">{!! $svg('logout') !!} Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Latar gelap saat menu terbuka di HP --}}
    <div class="scrim" id="scrim" aria-hidden="true"></div>

    {{-- ============ MAIN ============ --}}
    <div class="main">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-btn" id="menu-btn"
                        aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                    {!! $svg('menu') !!}
                </button>
                <div>
                    <h2 class="topbar-title">Portal Magang Dinas Pendidikan</h2>
                    <p class="topbar-sub">PROVINSI JAWA TIMUR</p>
                </div>
            </div>

            <div class="topbar-right">
                <button type="button" class="bell" aria-label="Notifikasi">{!! $svg('bell') !!}</button>

                <div class="user">
                    <div class="user-info">
                        <div class="user-name">{{ $namaKepala }}</div>
                        <div class="user-role">Pimpinan</div>
                    </div>
                    <div class="avatar">{{ $inisialKepala ?: 'KD' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <section class="page-heading">
                <div>
                    <h1>Monitoring Seleksi</h1>
                    <div class="subtitle">
                        Pantau tahap seleksi setiap pendaftar pada alur magang. Tidak ada aksi perubahan.
                    </div>
                </div>

                <span class="tag-light"><span class="dot"></span> Tanpa ubah data</span>
            </section>

            {{-- TAB --}}
            <nav class="tabs" aria-label="Filter tahap">
                <a class="tab {{ $tab === 'semua' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'semua']) }}">
                    Semua <span class="count">{{ $totalSemua }}</span>
                </a>

                <a class="tab {{ $tab === 'seleksi' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'seleksi']) }}">
                    Seleksi UPT TIKP <span class="count">{{ $totalSeleksi }}</span>
                </a>

                <a class="tab {{ $tab === 'selesai' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'selesai']) }}">
                    Selesai <span class="count">{{ $totalSelesai }}</span>
                </a>
            </nav>

            {{-- FILTER --}}
            <form class="filter-panel" method="GET" action="{{ route('kepala-dinas.monitoring') }}">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="kategori" value="{{ $kategoriFilter }}">

                <div class="search-wrap">
                    {!! $svg('search') !!}
                    <input type="search" name="cari" value="{{ $keyword }}"
                           placeholder="Cari nama pendaftar atau institusi...">
                </div>

                <select name="tujuan" aria-label="Filter tujuan" onchange="this.form.submit()">
                    <option value="semua" @selected($tujuanFilter === 'semua')>Semua tujuan</option>
                    <option value="UPT TIKP" @selected($tujuanFilter === 'UPT TIKP')>UPT TIKP</option>
                </select>

                <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $status)
                        <option value="{{ $status }}" @selected($statusFilter === $status)>{{ $status }}</option>
                    @endforeach
                </select>

                <select name="periode" aria-label="Filter periode" onchange="this.form.submit()">
                    @foreach ($daftarPeriode as $periode)
                        <option value="{{ $periode->id_periode }}"
                            @selected((string) ($periodeTerpilih?->id_periode) === (string) $periode->id_periode)>
                            {{ $periode->nama_periode }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" style="display:none">Terapkan</button>
            </form>

            {{-- TABEL --}}
            <section class="table-card">

                <div class="table-head">
                    <h2>Daftar Seleksi Pendaftar</h2>
                    <span class="table-count">{{ $daftarPengajuan->total() }} pendaftar</span>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:34%">Nama &amp; institusi</th>
                                <th>Tujuan</th>
                                <th>Tahap saat ini</th>
                                <th>Status</th>
                                <th>Tanggal daftar</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPengajuan as $pengajuan)

                                @php
                                    $peserta = $pengajuan->peserta;
                                    $nama = $peserta->nama ?? 'Peserta tidak ditemukan';

                                    $inisial = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $status = $pengajuan->status_pengajuan;

                                    $tahap = match ($status) {
                                        'Diajukan' => 'Verifikasi berkas',
                                        'Terverifikasi' => 'Penerusan ke UPT TIKP',
                                        'Wawancara' => 'Seleksi UPT TIKP',
                                        'Diterima' => 'Penerbitan dokumen',
                                        'Ditolak' => 'Seleksi selesai',
                                        default => 'Belum diketahui',
                                    };

                                    if ($status === 'Diajukan') {
                                        $labelStatus = 'Menunggu verifikasi';
                                        $badgeClass = 'b-orange';
                                    } elseif ($status === 'Terverifikasi') {
                                        $labelStatus = 'Terverifikasi';
                                        $badgeClass = 'b-green';
                                    } elseif ($status === 'Wawancara') {
                                        $labelStatus = 'Wawancara terjadwal';
                                        $badgeClass = 'b-blue';
                                    } elseif ($status === 'Diterima' && $pengajuan->suratPenerimaan) {
                                        $labelStatus = 'Surat terbit';
                                        $badgeClass = 'b-green';
                                    } elseif ($status === 'Diterima') {
                                        $labelStatus = 'Surat diproses';
                                        $badgeClass = 'b-orange';
                                    } elseif ($status === 'Ditolak') {
                                        $labelStatus = 'Ditolak';
                                        $badgeClass = 'b-red';
                                    } else {
                                        $labelStatus = $status ?: 'Tidak diketahui';
                                        $badgeClass = 'b-orange';
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        <div class="person">
                                            <div class="initial">{{ $inisial ?: 'P' }}</div>
                                            <div>
                                                <div class="person-name">{{ $nama }}</div>
                                                <div class="person-inst">{{ $peserta->nama_instansi ?? 'Institusi belum diisi' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $pengajuan->tujuan_magang ?? '-' }}</td>

                                    <td>{{ $tahap }}</td>

                                    <td><span class="badge {{ $badgeClass }}">{{ $labelStatus }}</span></td>

                                    <td class="date">
                                        {{ $pengajuan->tanggal_pengajuan
                                            ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('j M Y')
                                            : '-' }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada data pendaftar pada filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div>
                        Menampilkan {{ $daftarPengajuan->firstItem() ?? 0 }}&ndash;{{ $daftarPengajuan->lastItem() ?? 0 }}
                        dari {{ $daftarPengajuan->total() }} pendaftar
                    </div>

                    @if ($daftarPengajuan->hasPages())
                        <div class="pagination">

                            @if ($daftarPengajuan->onFirstPage())
                                <span class="disabled">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarPengajuan->previousPageUrl() }}">&lsaquo;</a>
                            @endif

                            @php $sebelumnya = 0; @endphp

                            @foreach ($daftarHalaman as $halaman)
                                @if ($halaman - $sebelumnya > 1)
                                    <span class="dots">&hellip;</span>
                                @endif

                                @if ($halaman === $halamanSekarang)
                                    <span class="current">{{ $halaman }}</span>
                                @else
                                    <a href="{{ $daftarPengajuan->url($halaman) }}">{{ $halaman }}</a>
                                @endif

                                @php $sebelumnya = $halaman; @endphp
                            @endforeach

                            @if ($daftarPengajuan->hasMorePages())
                                <a href="{{ $daftarPengajuan->nextPageUrl() }}">&rsaquo;</a>
                            @else
                                <span class="disabled">&rsaquo;</span>
                            @endif

                        </div>
                    @endif
                </div>

            </section>

            <p class="footer-note">
                Sistem Informasi Manajemen Magang &mdash; Dinas Pendidikan Provinsi Jawa Timur
            </p>

        </main>

    </div>

</div>

<script>
    // Menu geser untuk HP / tablet
    (function () {
        var body = document.body;
        var btn = document.getElementById('menu-btn');
        var closeBtn = document.getElementById('close-btn');
        var scrim = document.getElementById('scrim');
        var sidebar = document.getElementById('sidebar');
        if (!btn || !scrim || !sidebar) return;

        function setOpen(open) {
            body.classList.toggle('menu-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        }

        btn.addEventListener('click', function () {
            setOpen(!body.classList.contains('menu-open'));
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
                btn.focus();
            });
        }

        scrim.addEventListener('click', function () { setOpen(false); });

        sidebar.addEventListener('click', function (e) {
            if (e.target.closest('a[href]')) setOpen(false);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && body.classList.contains('menu-open')) {
                setOpen(false);
                btn.focus();
            }
        });

        var mq = window.matchMedia('(max-width: 900px)');
        var onChange = function (e) { if (!e.matches) setOpen(false); };
        if (mq.addEventListener) { mq.addEventListener('change', onChange); }
        else if (mq.addListener) { mq.addListener(onChange); }
    })();
</script>

</body>
</html>