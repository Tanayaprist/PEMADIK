<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Keputusan &amp; Surat | PEMADIK</title>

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

        .heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .heading h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .subtitle {
            max-width: 720px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .readonly {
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

        .readonly .r-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue2);
        }

        .notice {
            padding: 14px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            color: #4a4e63;
            font-size: 10px;
            line-height: 1.7;
        }

        .notice strong {
            color: var(--blue2);
        }

        /* ---------- Statistik ---------- */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .stat {
            min-width: 0;
            padding: 16px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .stat-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--orange);
        }

        .dot.blue {
            background: var(--blue2);
        }

        .dot.red {
            background: var(--red);
        }

        .stat-number {
            margin: 10px 0 6px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .stat-help {
            color: #64748b;
            font-size: 10px;
            line-height: 1.5;
        }

        /* ---------- Panel & tabel ---------- */
        .panel {
            position: relative;
            min-width: 0;
            max-width: 100%;
            padding: 20px 22px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 6px;
        }

        .panel-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .panel-meta {
            display: block;
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 10px;
        }

        .filter {
            margin: 0;
        }

        select {
            min-width: 170px;
            height: 34px;
            padding: 0 30px 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background-color: #fff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            color: #334155;
            font-size: 11px;
            font-weight: 500;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        th {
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

        td {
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

        .person-avatar {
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

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .status.green {
            background: #e3f5eb;
            color: #16834a;
        }

        .status.orange {
            background: #fef3c7;
            color: #b45309;
        }

        .status.red {
            background: #ffe8e8;
            color: #c52c2c;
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

            .heading {
                flex-direction: column;
                gap: 10px;
            }

            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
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

            .heading h1 {
                font-size: 19px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 16px;
            }

            .panel-head {
                align-items: stretch;
                flex-direction: column;
            }

            select {
                width: 100%;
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
    $namaKepala = auth('petugas')->user()->nama ?? 'Kepala Dinas';

    $inisial = collect(preg_split('/\s+/', trim($namaKepala)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'monitor' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M7 10h4M7 14h10"></path>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"></rect><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h4"></path>',
        'help' => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
        'close' => '<path d="M18 6 6 18M6 6l12 12"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $statusClass = fn ($status) => match ($status) {
        'Diterima' => 'green',
        'Ditolak' => 'red',
        default => 'orange',
    };

    // Nomor halaman yang ditampilkan: 1 2 3 ... terakhir
    $halamanSekarang = $daftarKeputusanSurat->currentPage();
    $halamanTerakhir = $daftarKeputusanSurat->lastPage();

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
            <a href="{{ route('kepala-dinas.dashboard') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.dashboard') ? 'active' : '' }}"
               @if (request()->routeIs('kepala-dinas.dashboard')) aria-current="page" @endif>
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('kepala-dinas.monitoring') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.monitoring') ? 'active' : '' }}"
               @if (request()->routeIs('kepala-dinas.monitoring')) aria-current="page" @endif>
                {!! $svg('monitor') !!} Monitoring Seleksi
            </a>
            <a href="{{ route('kepala-dinas.keputusan-surat') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.keputusan-surat') ? 'active' : '' }}"
               @if (request()->routeIs('kepala-dinas.keputusan-surat')) aria-current="page" @endif>
                {!! $svg('clipboard') !!} Keputusan &amp; Surat
            </a>
        </nav>

        <div class="nav-bottom">
            <a href="#" class="nav-link">{!! $svg('help') !!} Bantuan</a>
            <form action="{{ route('petugas.logout') }}" method="POST">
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
                    <div class="avatar">{{ $inisial ?: 'KD' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <section class="heading">
                <div>
                    <h1>Keputusan &amp; Surat</h1>
                    <div class="subtitle">
                        Keputusan seleksi, catatan disposisi, dan surat penerimaan setiap pendaftar.
                        Data dikelompokkan per periode 6 bulan.
                    </div>
                </div>

                <span class="readonly"><span class="r-dot"></span> Tanpa ubah data</span>
            </section>

            <section class="notice">
                <strong>Akses pimpinan</strong><br>
                Keputusan dan catatan disposisi dimasukkan oleh petugas berdasarkan proses seleksi.
                Anda hanya memantau dan tidak mengubah data di halaman ini.
            </section>

            {{-- STATISTIK --}}
            <section class="stats">

                <div class="stat">
                    <div class="stat-label"><span class="dot"></span> Menunggu Keputusan</div>
                    <div class="stat-number">{{ number_format($totalMenungguKeputusan, 0, ',', '.') }}</div>
                    <div class="stat-help">Sedang proses seleksi UPT TIKP</div>
                </div>

                <div class="stat">
                    <div class="stat-label"><span class="dot blue"></span> Diterima</div>
                    <div class="stat-number">{{ number_format($totalDiterima, 0, ',', '.') }}</div>
                    <div class="stat-help">Keputusan penerimaan telah ditetapkan</div>
                </div>

                <div class="stat">
                    <div class="stat-label"><span class="dot red"></span> Tidak Diterima</div>
                    <div class="stat-number">{{ number_format($totalDitolak, 0, ',', '.') }}</div>
                    <div class="stat-help">Tidak lolos seleksi UPT TIKP</div>
                </div>

            </section>

            {{-- DAFTAR KEPUTUSAN DAN SURAT --}}
            <section class="panel">

                <div class="panel-head">
                    <h2 class="panel-title">Daftar Keputusan dan Surat</h2>

                    <form action="{{ route('kepala-dinas.keputusan-surat') }}" method="GET" class="filter">
                        <select name="periode" onchange="this.form.submit()" aria-label="Filter periode">
                            @if ($daftarPeriode->isEmpty())
                                <option value="">Belum ada periode</option>
                            @else
                                @foreach ($daftarPeriode as $periode)
                                    <option value="{{ $periode->id_periode }}"
                                        @selected((string) $periodeTerpilih?->id_periode === (string) $periode->id_periode)>
                                        {{ $periode->nama_periode }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </form>
                </div>

                <span class="panel-meta">
                    {{ number_format($totalPesertaPeriode, 0, ',', '.') }} peserta UPT TIKP
                </span>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama &amp; institusi</th>
                                <th>Surat penerimaan</th>
                                <th>Keputusan</th>
                                <th>Catatan disposisi</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarKeputusanSurat as $pengajuan)

                                @php
                                    $peserta = $pengajuan->peserta;
                                    $hasil = $pengajuan->hasilSeleksi;
                                    $surat = $pengajuan->suratPenerimaan;

                                    $nama = $peserta?->nama ?? 'Peserta tidak tersedia';
                                    $institusi = $peserta?->nama_instansi ?? 'Institusi tidak tersedia';

                                    $inisialPeserta = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $keputusan = in_array($hasil?->status, ['Diterima', 'Ditolak'], true)
                                        ? $hasil->status
                                        : 'Menunggu keputusan';

                                    $tanggal = $hasil?->tanggal_penetapan ?? $pengajuan->tanggal_pengajuan;
                                @endphp

                                <tr>
                                    <td>
                                        <div class="person">
                                            <div class="person-avatar">{{ $inisialPeserta ?: '?' }}</div>
                                            <div>
                                                <div class="person-name">{{ $nama }}</div>
                                                <div class="person-inst">{{ $institusi }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $surat?->nomor_surat ?? 'Belum ada' }}</td>

                                    <td>
                                        <span class="status {{ $statusClass($keputusan) }}">{{ $keputusan }}</span>
                                    </td>

                                    <td>{{ $hasil?->catatan_disposisi ?: 'Belum ada catatan.' }}</td>

                                    <td>
                                        {{ $tanggal
                                            ? \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('j M Y')
                                            : '—' }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada data keputusan atau proses seleksi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div>
                        Menampilkan {{ $daftarKeputusanSurat->firstItem() ?? 0 }}&ndash;{{ $daftarKeputusanSurat->lastItem() ?? 0 }}
                        dari {{ $daftarKeputusanSurat->total() }} data
                    </div>

                    @if ($daftarKeputusanSurat->hasPages())
                        <div class="pagination">

                            @if ($daftarKeputusanSurat->onFirstPage())
                                <span class="disabled">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarKeputusanSurat->previousPageUrl() }}">&lsaquo;</a>
                            @endif

                            @php $sebelumnya = 0; @endphp

                            @foreach ($daftarHalaman as $halaman)
                                @if ($halaman - $sebelumnya > 1)
                                    <span class="dots">&hellip;</span>
                                @endif

                                @if ($halaman === $halamanSekarang)
                                    <span class="current">{{ $halaman }}</span>
                                @else
                                    <a href="{{ $daftarKeputusanSurat->url($halaman) }}">{{ $halaman }}</a>
                                @endif

                                @php $sebelumnya = $halaman; @endphp
                            @endforeach

                            @if ($daftarKeputusanSurat->hasMorePages())
                                <a href="{{ $daftarKeputusanSurat->nextPageUrl() }}">&rsaquo;</a>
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