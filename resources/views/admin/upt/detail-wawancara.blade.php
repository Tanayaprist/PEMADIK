<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Detail Wawancara | Admin UPT TIKP</title>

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
            --text: #20212b;
            --muted: #606477;
            --soft: #8992a5;
            --border: #dfe3ee;
            --bg: #f6f8fc;
            --green: #15803d;
            --orange: #c2410c;
            --red: #dc2626;
            --sidebar-w: 240px;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body.menu-open {
            overflow: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        .app {
            display: grid;
            grid-template-columns: var(--sidebar-w) minmax(0, 1fr);
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 22px 14px 26px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a5be0 0%, #0050cf 100%);
            color: white;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: 85px;
            right: -85px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            bottom: -85px;
            left: -75px;
            width: 310px;
            height: 310px;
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
            width: 48px;
            height: 68px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: 2px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 10px;
            line-height: 1.35;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            border: 0;
            border-radius: 10px;
            background: none;
            color: white;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            text-align: left;
            cursor: pointer;
        }

        .nav-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-link:focus-visible {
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

        .scrim {
            display: none;
        }

        /* ================= MAIN & TOPBAR ================= */
        .main {
            display: flex;
            flex-direction: column;
            min-width: 0;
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
            padding: 10px 28px;
            border-bottom: 1px solid var(--border);
            background: white;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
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
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-sub {
            margin: 2px 0 0;
            color: var(--soft);
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1.1px;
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
            color: #64748b;
            cursor: pointer;
        }

        .bell svg {
            width: 16px;
            height: 16px;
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
            color: var(--text);
        }

        .user-role {
            color: var(--soft);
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
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        /* ================= CONTENT ================= */
        .content {
            flex: 1;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 22px 28px 36px;
        }

        .heading-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 21px;
            font-weight: 800;
            color: var(--text);
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.55;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: #334155;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.15s;
        }

        .back svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .back:hover {
            border-color: var(--blue2);
            color: var(--blue2);
            background: #f8fbff;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(300px, 0.85fr);
            gap: 16px;
            align-items: start;
        }

        .stack {
            display: grid;
            gap: 16px;
        }

        .panel {
            padding: 20px 22px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
        }

        .panel h2 {
            margin: 0 0 14px;
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
        }

        .person {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f5;
        }

        .person-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border-radius: 12px;
            background: #e8f1ff;
            color: var(--blue2);
            font-size: 13px;
            font-weight: 800;
        }

        .person-name {
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
        }

        .person-sub {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 99px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px 20px;
            padding-top: 16px;
        }

        .info-grid .field-full {
            grid-column: 1 / -1;
        }

        .decision-form {
            display: grid;
            gap: 12px;
            margin-top: 14px;
        }

        .decision-field {
            display: grid;
            gap: 6px;
        }

        .decision-field label {
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
        }

        .decision-field select,
        .decision-field textarea {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            font: inherit;
            font-size: 11px;
        }

        .decision-field textarea {
            min-height: 82px;
            resize: vertical;
        }

        .decision-field select:focus-visible,
        .decision-field textarea:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 1px;
        }

        .decision-error {
            color: var(--red);
            font-size: 10px;
        }

        .decision-submit {
            justify-self: end;
            padding: 10px 15px;
            border: 0;
            border-radius: 8px;
            background: var(--blue2);
            color: #fff;
            font: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .decision-submit:hover {
            background: var(--blue-hover);
        }

        .field-label {
            margin-bottom: 4px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
        }

        .field-value {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .schedule-box {
            padding: 15px 16px;
            border: 1px solid #dbe6fa;
            border-radius: 10px;
            background: #f8fbff;
        }

        .schedule-date {
            color: var(--blue);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .schedule-time {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
        }

        .schedule-time svg {
            width: 13px;
            height: 13px;
            color: var(--blue2);
            flex-shrink: 0;
        }

        .doc-list {
            display: grid;
            gap: 9px;
        }

        .doc-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            padding: 11px 13px;
            border: 1px solid #edf0f5;
            border-radius: 9px;
            background: #fafbfe;
        }

        .doc-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .doc-date {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .doc-type {
            flex: 0 0 auto;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: var(--red);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .note {
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #f8fafc;
            color: #334155;
            font-size: 11px;
            line-height: 1.65;
            white-space: pre-line;
        }

        .alert-success {
            margin-bottom: 14px;
            padding: 11px 14px;
            border: 1px solid #b9e5c8;
            border-radius: 9px;
            background: #e8f6ed;
            color: var(--green);
            font-size: 11px;
            font-weight: 600;
        }

        .muted-empty {
            color: var(--soft);
            font-size: 10px;
            font-style: italic;
        }

        @media (max-width: 1100px) {
            :root {
                --sidebar-w: 224px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 900px) {
            .app {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 100;
                width: min(290px, 85vw);
                height: 100vh;
                height: 100dvh;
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
                padding: 16px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .heading-row {
                flex-direction: column;
            }

            h1 {
                font-size: 19px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 16px;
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
        'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'users'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1a6.5 6.5 0 0 1 13 0v1M16 5.5a3 3 0 0 1 0 5.5M18.5 20v-1a5 5 0 0 0-3-4.6"/>',
        'doc'        => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'badge'      => '<circle cx="12" cy="9" r="5"/><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"/>',
        'history'    => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
        'help'       => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"/><circle cx="12" cy="17" r=".5"/>',
        'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'bell'       => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'arrowleft'  => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
        'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $adminPetugas = $admin ?? auth('petugas')->user();
    $namaAdmin = $adminPetugas->nama ?? 'Admin UPT TIKP';
    $inisialAdmin = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $nama = $pengajuan->peserta->nama ?? '-';
    $inisial = collect(preg_split('/\s+/', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $tanggal = ($jadwal->tanggal ?? null)
        ? \Illuminate\Support\Carbon::parse($jadwal->tanggal)->locale('id')->translatedFormat('l, d F Y')
        : '-';
    $waktu = ($jadwal->waktu ?? null) ? substr((string) $jadwal->waktu, 0, 5) : '-';
@endphp

<div class="app">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img class="brand-logo"
                 src="{{ asset('images/logo.png') }}"
                 alt="Logo Dinas Pendidikan Jawa Timur"
                 onerror="this.style.display='none'">
            <div>
                <div class="brand-title">Dindik Jatim</div>
                <div class="brand-sub">UPT TIKP</div>
            </div>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('admin-upt.dashboard') }}" class="nav-link">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('admin-upt.wawancara') }}" class="nav-link active" aria-current="page">
                {!! $svg('users') !!} Seleksi Wawancara
            </a>
            <a href="{{ route('admin-upt.surat-penerimaan') }}" class="nav-link">
                {!! $svg('doc') !!} Hasil &amp; Surat
            </a>
            <a href="{{ route('admin-upt.sertifikat') }}" class="nav-link">
                {!! $svg('badge') !!} Penerbitan Sertifikat
            </a>
            <a href="{{ route('admin-upt.riwayat') }}" class="nav-link">
                {!! $svg('history') !!} Riwayat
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
                        <div class="user-name">{{ $namaAdmin }}</div>
                        <div class="user-role">{{ $adminPetugas->unit_kerja ?? 'Subbag Tata Usaha' }}</div>
                    </div>
                    <div class="avatar">{{ $inisialAdmin ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">
            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="heading-row">
                <div>
                    <div class="eyebrow">
                        <span>UPT TIKP</span>
                        <span>&bull;</span>
                        <span>Detail Wawancara</span>
                        <span>&bull;</span>
                        <span>ID Pengajuan: {{ $pengajuan->id_pengajuan }}</span>
                    </div>
                    <h1>Detail Jadwal Wawancara</h1>
                    <p class="subtitle">Informasi peserta dan jadwal wawancara yang telah diatur oleh Admin UPT TIKP.</p>
                </div>

                <a class="back" href="{{ route('admin-upt.wawancara') }}">
                    {!! $svg('arrowleft') !!}
                    Kembali ke Seleksi Wawancara
                </a>
            </div>

            <div class="grid">
                <div class="stack">
                    <section class="panel">
                        <h2>Informasi Peserta</h2>
                        <div class="person">
                            <div class="person-avatar">{{ $inisial ?: 'P' }}</div>
                            <div>
                                <div class="person-name">{{ $nama }}</div>
                                <div class="person-sub">{{ $pengajuan->peserta->nama_instansi ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="info-grid">
                            <div>
                                <div class="field-label">Nomor Induk</div>
                                <div class="field-value">{{ $pengajuan->peserta->nomor_induk ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Email</div>
                                <div class="field-value">{{ $pengajuan->peserta->email ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Jenjang Pendidikan</div>
                                <div class="field-value">{{ ($pengajuan->peserta->jenjang_pendidikan ?? '') === 'MAHASISWA' ? 'Mahasiswa S1' : ($pengajuan->peserta->jenjang_pendidikan ?? '-') }}</div>
                            </div>
                            <div>
                                <div class="field-label">Jurusan / Program Studi</div>
                                <div class="field-value">{{ $pengajuan->peserta->jurusan ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Nomor Telepon</div>
                                <div class="field-value">{{ $pengajuan->peserta->no_telepon ?? $pengajuan->peserta->telepon ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Tujuan Magang</div>
                                <div class="field-value">{{ $pengajuan->tujuan_magang ?? 'UPT TIKP' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Tanggal Pengajuan</div>
                                <div class="field-value">{{ $pengajuan->tanggal_pengajuan ? \Illuminate\Support\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y') : '-' }}</div>
                            </div>
                            <div>
                                <div class="field-label">Periode Magang</div>
                                <div class="field-value">{{ $pengajuan->periode->nama_periode ?? '-' }}</div>
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <h2>Dokumen Pengajuan</h2>
                        <div class="doc-list">
                            @forelse ($pengajuan->dokumen as $dokumen)
                                <div class="doc-item">
                                    <div>
                                        <div class="doc-name">{{ $dokumen->jenis_dokumen }}</div>
                                        <div class="doc-date">Diunggah: {{ $dokumen->tanggal_unggah ? \Illuminate\Support\Carbon::parse($dokumen->tanggal_unggah)->translatedFormat('d M Y') : '-' }}</div>
                                    </div>
                                    <span class="doc-type">DOKUMEN</span>
                                </div>
                            @empty
                                <div class="muted-empty">Belum ada dokumen pada pengajuan ini.</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="stack">
                    <section class="panel">
                        <h2>Jadwal Wawancara</h2>
                        <div class="schedule-box">
                            <div class="field-label">Hari dan Tanggal</div>
                            <div class="schedule-date">{{ $tanggal }}</div>
                            <div class="schedule-time">
                                {!! $svg('clock') !!}
                                <span>Pukul {{ $waktu }} WIB</span>
                            </div>
                        </div>
                        <div class="info-grid">
                            <div>
                                <div class="field-label">Status Pengajuan</div>
                                <div class="field-value"><span class="pill">Wawancara</span></div>
                            </div>
                            <div>
                                <div class="field-label">Status Pelaksanaan</div>
                                <div class="field-value">{{ $jadwal->status_pelaksanaan ?? '-' }}</div>
                            </div>
                            <div class="field-full">
                                <div class="field-label">Petugas Pengatur Jadwal</div>
                                <div class="field-value">{{ $jadwal->petugas->nama ?? $namaAdmin }}</div>
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <h2>Catatan / Instruksi Wawancara</h2>
                        @if (!empty($jadwal->catatan_instruksi))
                            <div class="note">{{ $jadwal->catatan_instruksi }}</div>
                        @else
                            <div class="muted-empty">Tidak ada catatan atau instruksi khusus.</div>
                        @endif
                    </section>

                    <section class="panel">
                        <h2>Penetapan Hasil Wawancara</h2>
                        <p class="subtitle">
                            Tetapkan hasil berdasarkan penilaian wawancara dan kesesuaian kualifikasi peserta.
                        </p>
                        <form
                            action="{{ route('admin-upt.wawancara.simpan-hasil', $pengajuan->id_pengajuan) }}"
                            method="POST"
                            class="decision-form"
                        >
                            @csrf
                            <div class="decision-field">
                                <label for="status">Hasil Seleksi</label>
                                <select id="status" name="status" required>
                                    <option value="">Pilih hasil seleksi</option>
                                    <option value="Diterima" @selected(old('status') === 'Diterima')>Diterima</option>
                                    <option value="Ditolak" @selected(old('status') === 'Ditolak')>Tidak Diterima</option>
                                </select>
                                @error('status')
                                    <span class="decision-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="decision-field">
                                <label for="catatan_disposisi">Catatan Hasil Seleksi (Opsional)</label>
                                <textarea
                                    id="catatan_disposisi"
                                    name="catatan_disposisi"
                                    maxlength="2000"
                                >{{ old('catatan_disposisi') }}</textarea>
                                @error('catatan_disposisi')
                                    <span class="decision-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="decision-submit">Simpan Hasil Seleksi</button>
                        </form>
                    </section>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    (function () {
        var body = document.body;
        var btn = document.getElementById('menu-btn');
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