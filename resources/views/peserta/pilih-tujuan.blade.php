<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Pilih Tujuan Magang - Dispendik Jatim</title>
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
            --border: #d9dce8;
            --bg: #f7f6ff;
            --sidebar-w: 260px;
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

        .app {
            display: grid;
            grid-template-columns: var(--sidebar-w) minmax(0, 1fr);
            min-height: 100vh;
        }

        /* ================= SIDEBAR (Konsisten dengan Dashboard) ================= */
        .sidebar {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 24px 14px 32px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a5be0 0%, #0050cf 100%);
            color: white;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: 90px;
            right: -80px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            bottom: -70px;
            left: -70px;
            width: 330px;
            height: 330px;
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
            gap: 8px;
            padding: 0 4px;
            margin-bottom: 26px;
        }

        .brand-logo {
            width: 52px;
            height: 76px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-tag {
            display: inline-block;
            margin-bottom: 5px;
            padding: 2px 8px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.25);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 9px;
            line-height: 1.45;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 0;
            border-radius: 10px;
            background: none;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
        }

        .nav-link svg {
            width: 18px;
            height: 18px;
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

        .nav-link.is-disabled,
        .nav-link.is-disabled:hover {
            background: none;
            color: rgba(255, 255, 255, 0.55);
            cursor: not-allowed;
        }

        .nav-bottom {
            display: flex;
            flex-direction: column;
            gap: 8px;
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

        /* ================= TOPBAR (Konsisten dengan Dashboard) ================= */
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
            min-height: 66px;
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
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-sub {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 18px;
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
            width: 18px;
            height: 18px;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            text-align: right;
            line-height: 1.4;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            color: var(--muted);
            font-size: 11px;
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
        }

        .avatar svg {
            width: 16px;
            height: 16px;
        }

        /* ================= KONTEN ================= */
        .content {
            flex: 1;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 28px 28px 36px;
            display: flex;
            flex-direction: column;
        }

        .page-head {
            margin-bottom: 22px;
        }

        .page-title {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--text);
        }

        .page-desc {
            max-width: 620px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .form-error {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #f4b8b4;
            border-radius: 10px;
            background: #fdeceb;
            color: #b42318;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-error ul {
            margin: 0;
            padding-left: 18px;
        }

        /* ================= KARTU LOKASI ================= */
        .lokasi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        .lokasi-card {
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 24px 22px 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.08);
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
        }

        .lokasi-card:hover {
            border-color: #aab4d6;
        }

        .lokasi-card.selected {
            border-color: var(--blue2);
            box-shadow: 0 0 0 2px rgba(10, 86, 214, 0.18), 0 4px 12px rgba(25, 35, 70, 0.08);
        }

        .lokasi-card.is-disabled {
            background: #f1f2f7;
            border-color: #dcdde6;
            box-shadow: none;
            color: #858895;
            cursor: not-allowed;
            opacity: 0.82;
        }

        .lokasi-card.is-disabled h3,
        .lokasi-card.is-disabled .lokasi-alamat,
        .lokasi-card.is-disabled .lokasi-desc,
        .lokasi-card.is-disabled .bidang-label {
            color: #858895;
        }

        .lokasi-card.is-disabled .lokasi-icon {
            background: #e4e6ef;
            color: #9295a1;
        }

        .lokasi-card.is-disabled .lokasi-radio,
        .lokasi-card.is-disabled .btn-pilih,
        .lokasi-card.is-disabled .chip {
            cursor: not-allowed;
        }

        .lokasi-card.is-disabled .btn-pilih {
            border-color: #d0d1d8;
            background: #e3e4e9;
            color: #858895;
        }

        /* ---------- Kondisi kuota penuh ---------- */
        .alert-kuota {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #f4b8b4;
            border-radius: 10px;
            background: #fdeceb;
            color: #b42318;
            font-size: 12px;
            line-height: 1.6;
        }

        .lokasi-card.kuota-habis,
        .lokasi-card.kuota-habis .lokasi-radio {
            cursor: not-allowed;
        }

        .lokasi-card.kuota-habis:hover {
            border-color: var(--border);
        }

        .lokasi-card.kuota-habis .lokasi-radio {
            opacity: 0.6;
        }

        .btn-pilih.btn-kuota-penuh,
        .btn-pilih.btn-kuota-penuh:hover {
            border-color: #b42318;
            background: #fff;
            color: #b42318;
            cursor: not-allowed;
        }

        .lokasi-radio {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 16px;
            height: 16px;
            margin: 0;
            border: 1.5px solid #c4c8d8;
            border-radius: 50%;
            background: #fff;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .lokasi-radio:checked {
            border-color: var(--blue2);
            background: radial-gradient(circle, var(--blue2) 0 4px, #fff 5px);
        }

        .lokasi-radio:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .lokasi-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin: 0 0 18px;
            border-radius: 10px;
            background: #e4eafb;
            color: var(--blue2);
        }

        .lokasi-icon svg {
            width: 20px;
            height: 20px;
        }

        .lokasi-card h3 {
            margin: 0 0 8px;
            color: var(--text);
            font-size: 17px;
            font-weight: 700;
            line-height: 1.3;
        }

        .lokasi-alamat {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin: 0 0 14px;
            color: #3a3f55;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.5;
        }

        .lokasi-alamat svg {
            width: 13px;
            height: 13px;
            margin-top: 1px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .lokasi-card.is-disabled .lokasi-alamat svg {
            color: #9295a1;
        }

        .lokasi-desc {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .bidang-label {
            margin: 0 0 8px;
            font-size: 11px;
            font-weight: 700;
            color: var(--text);
        }

        .bidang-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 18px;
        }

        .chip {
            position: relative;
        }

        .chip input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .chip span {
            display: inline-block;
            padding: 4px 11px;
            border: 1px solid #c4c8d8;
            border-radius: 99px;
            background: #fff;
            color: #3a3f55;
            font-size: 10.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .chip input:checked + span {
            border-color: var(--blue2);
            background: #e4eafb;
            color: var(--blue2);
            font-weight: 600;
        }

        .chip input:focus-visible + span {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .btn-pilih {
            margin-top: auto;
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #b9bfd3;
            border-radius: 8px;
            background: #fff;
            color: var(--blue2);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .btn-pilih:hover {
            background: #f1f3fb;
        }

        .lokasi-card.selected .btn-pilih {
            border-color: var(--blue2);
            background: var(--blue2);
            color: #fff;
        }

        /* ================= PERIODE ================= */
        .periode {
            padding: 22px 24px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.08);
        }

        .periode-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #e4eafb;
            color: var(--blue2);
        }

        .icon-box svg {
            width: 17px;
            height: 17px;
        }

        .periode h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .periode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #3a3f55;
            font-size: 12px;
            font-weight: 700;
        }

        .field input[type="date"] {
            display: block;
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
        }

        .field input:focus {
            outline: none;
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.14);
        }

        .periode-hint {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 14px 0 0;
            padding: 10px 12px;
            border-radius: 8px;
            background: #f8f9fe;
            color: var(--muted);
            font-size: 11.5px;
            line-height: 1.5;
        }

        .periode-hint svg {
            width: 15px;
            height: 15px;
            margin-top: 1px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .periode-hint.error {
            background: #fdeceb;
            color: #b42318;
        }

        .periode-hint.error svg {
            color: #b42318;
        }

        /* ================= FOOTER AKSI ================= */
        .action-bar {
            position: sticky;
            bottom: 0;
            z-index: 4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 28px;
            border-top: 1px solid var(--border);
            background: #fff;
            box-shadow: 0 -2px 8px rgba(25, 35, 70, 0.04);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--blue2);
        }

        .btn-outline:hover {
            background: #f1f3fb;
        }

        .btn-primary {
            border: 0;
            background: var(--blue2);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn-primary:disabled {
            background: #9db0d9;
            cursor: not-allowed;
        }

        /* ================= LAYAR SEDANG (laptop kecil) ================= */
        @media (max-width: 1180px) {
            :root {
                --sidebar-w: 232px;
            }

            .content {
                padding: 24px 20px 32px;
            }

            .lokasi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
                padding: 20px 16px 28px;
            }

            .lokasi-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .periode {
                padding: 18px 16px;
            }

            .periode-grid {
                grid-template-columns: 1fr;
            }

            .action-bar {
                padding: 12px 16px;
            }
        }

        /* ================= HP ================= */
        @media (max-width: 640px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .page-title {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .action-bar .btn {
                flex: 1;
                padding: 11px 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .scrim,
            .lokasi-card,
            .btn {
                transition: none;
            }
        }
    </style>
</head>

<body>
    @php
        $peserta = auth('peserta')->user();
        $namaPeserta = $peserta?->nama ?? 'Peserta';
        $jenjang = $peserta?->jenjang_pendidikan;
        $labelJenjang = $jenjang === 'SMK' ? 'Siswa SMK Terdaftar' : ($jenjang === 'MAHASISWA' ? 'Mahasiswa Terdaftar' : 'Peserta Magang');

        // Menu Dokumen Magang hanya aktif setelah peserta memilih tujuan magang
        $sudahPilihTujuan = !empty($peserta?->tujuan_magang);

        // Link aman sesuai struktur Dashboard
        $rute = fn (string $nama, string $cadangan = '#') =>
            \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : $cadangan;

        $urlBeranda         = $rute('peserta.dashboard', url('/dashboard/pendaftar'));
        $urlDokumen         = $rute('peserta.dokumen.index', '#');
        $urlSuratKeterangan = $rute('peserta.surat-keterangan', '#');
        $urlProfil          = $rute('peserta.profil', '#');
        $urlLogout          = $rute('logout', '#');

        // Kuota tetap 40 peserta diterima untuk setiap periode penerimaan.
        $kuotaMaksimal = 40;
        $kuotaTerpakai = (int) ($kuotaTerpakai ?? 0);
        $kuotaPenuh = $kuotaTerpakai >= $kuotaMaksimal;

        $subUnitDinas = [
            'Sekretariat',
            'Bidang SMA',
            'Bidang SMK',
            'Bidang PK-PLK',
            'Bidang GTK',
        ];

        $icons = [
            'home'     => '<path d="m3 10 9-7 9 7"></path><path d="M5 9v12h14V9"></path><path d="M9 21v-7h6v7"></path>',
            'doc'      => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
            'badge'    => '<circle cx="12" cy="9" r="5"></circle><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"></path>',
            'user'     => '<circle cx="12" cy="8" r="3.5"></circle><path d="M5 20v-1.5a7 7 0 0 1 14 0V20z"></path>',
            'help'     => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
            'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
            'bell'     => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
            'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
            'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"></path>',
            'pin'      => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"></path><circle cx="12" cy="10" r="2.5"></circle>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M3 10h18M8 3v4M16 3v4"></path>',
            'info'     => '<circle cx="12" cy="12" r="9"></circle><path d="M12 8h.01M11 12h1v5h1"></path>',
            'gedung'   => '<rect x="4" y="3" width="16" height="18" rx="1.5"></rect><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2"></path>',
            'laptop'   => '<rect x="4" y="5" width="16" height="11" rx="1.5"></rect><path d="M2 20h20"></path>',
            'orang'    => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20v-1a6.5 6.5 0 0 1 11-4.6"></path><circle cx="18" cy="16" r="2"></circle><path d="M18 11.5v1.2M18 19.3v1.2M13.5 16h1.2M21.3 16h1.2M14.8 12.8l.9.9M20.3 18.3l.9.9M21.2 12.8l-.9.9M15.7 18.3l-.9.9"></path>',
        ];
        $svg = fn ($name) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';
    @endphp

    <div class="app">
        {{-- ============ SIDEBAR (di HP/tablet menjadi menu geser) ============ --}}
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <img class="brand-logo"
                     src="{{ asset('images/logo.png') }}"
                     alt="Logo Dinas Pendidikan Jawa Timur"
                     onerror="this.style.display='none'">
                <div>
                    <span class="brand-tag">DINDIK JATIM</span>
                    <div class="brand-title">Student Portal</div>
                    <div class="brand-sub">Dinas Pendidikan<br>Provinsi Jawa Timur</div>
                </div>
            </div>

            <nav class="nav" aria-label="Menu utama">
                <a href="{{ $urlBeranda }}" class="nav-link active" aria-current="page">
                    {!! $svg('home') !!} Beranda
                </a>

                @if ($sudahPilihTujuan)
                    <a href="{{ $urlDokumen }}" class="nav-link">
                        {!! $svg('doc') !!} Dokumen Magang
                    </a>
                @else
                    <span class="nav-link is-disabled" aria-disabled="true" title="Pilih tujuan magang terlebih dahulu">
                        {!! $svg('doc') !!} Dokumen Magang
                    </span>
                @endif

                <a href="{{ $urlSuratKeterangan }}" class="nav-link">
                    {!! $svg('badge') !!} Surat Keterangan
                </a>
                <a href="{{ $urlProfil }}" class="nav-link">
                    {!! $svg('user') !!} Profil
                </a>
            </nav>

            <div class="nav-bottom">
                <a href="#" class="nav-link">{!! $svg('help') !!} Bantuan</a>
                <form action="{{ $urlLogout }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link">{!! $svg('logout') !!} Keluar</button>
                </form>
            </div>
        </aside>

        {{-- Latar gelap saat menu terbuka di HP --}}
        <div class="scrim" id="scrim" aria-hidden="true"></div>

        {{-- ============ KONTEN ============ --}}
        <div class="main">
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
                            <div class="user-name">Hai, {{ $namaPeserta }}</div>
                            <div class="user-role">Selamat datang kembali</div>
                        </div>
                        <div class="avatar" title="{{ $labelJenjang }}">{!! $svg('user') !!}</div>
                    </div>
                </div>
            </header>

            <form id="tujuanForm" method="POST" action="{{ url('/pengajuan') }}" style="display:contents;">
                @csrf

                <main class="content">
                    <div class="page-head">
                        <h1 class="page-title">Pilih Tujuan Magang</h1>
                        <p class="page-desc">
                            @if ($kuotaPenuh)
                                Saat ini pendaftaran melalui sistem dibuka untuk UPT TIKP. Lokasi lain belum tersedia dan dapat diaktifkan pada tahap pengembangan berikutnya.
                            @else
                                Silakan pilih lokasi instansi yang menjadi tujuan magang Anda. Pastikan Anda telah membaca persyaratan khusus untuk masing-masing lokasi.
                            @endif
                        </p>
                    </div>

                    @if ($kuotaPenuh)
                        <div class="alert-kuota" role="alert">
                            Kuota UPT TIKP sudah penuh, sehingga pengajuan belum dapat dikirim. Pendaftaran akan dibuka kembali ketika kuota periode berikutnya ditetapkan Admin UPT TIKP.
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="form-error" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="lokasi-grid">
                        {{-- DINAS PENDIDIKAN PUSAT --}}
                        <div class="lokasi-card is-disabled" data-card data-disabled="true" aria-disabled="true">
                            <input class="lokasi-radio" type="radio" name="tujuan_magang"
                                   value="Dinas Pusat" aria-label="Dinas Pendidikan Pusat belum tersedia"
                                   disabled>

                            <div class="lokasi-icon">{!! $svg('gedung') !!}</div>

                            <h3>Dinas Pendidikan Pusat</h3>
                            <p class="lokasi-alamat">
                                {!! $svg('pin') !!}
                                Jl. Gentengkali No.33, Surabaya
                            </p>
                            <p class="lokasi-desc">Penempatan di kantor pusat Dinas Pendidikan Provinsi Jawa Timur. Cocok untuk mahasiswa dengan latar belakang Administrasi Publik, Hukum, atau Manajemen Pemerintahan.</p>

                            <p class="bidang-label">Pilih Bidang/Sub-Bagian:</p>
                            <div class="bidang-list">
                                @foreach ($subUnitDinas as $subUnit)
                                    <label class="chip">
                                        <input type="radio" name="sub_unit_tujuan" value="{{ $subUnit }}"
                                               @checked(old('sub_unit_tujuan') === $subUnit) disabled>
                                        <span>{{ $subUnit }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <button type="button" class="btn-pilih" disabled>Belum Tersedia</button>
                        </div>

                        {{-- UPT TIKP --}}
                        <div class="lokasi-card {{ $kuotaPenuh ? 'kuota-habis' : (old('tujuan_magang') === 'UPT TIKP' ? 'selected' : '') }}"
                             data-card data-disabled="{{ $kuotaPenuh ? 'true' : 'false' }}"
                             aria-disabled="{{ $kuotaPenuh ? 'true' : 'false' }}">
                            <input class="lokasi-radio" type="radio" name="tujuan_magang"
                                   value="UPT TIKP" aria-label="Pilih UPT TIKP"
                                   @checked(!$kuotaPenuh && old('tujuan_magang') === 'UPT TIKP')
                                   {{ $kuotaPenuh ? 'disabled' : 'required' }}>

                            <div class="lokasi-icon">{!! $svg('laptop') !!}</div>

                            <h3>UPT TIKP (Cabang)</h3>
                            <p class="lokasi-alamat">
                                {!! $svg('pin') !!}
                                Jl. Jagir Wonokromo No.356, Surabaya
                            </p>
                            <p class="lokasi-desc">Unit Pelaksana Teknis Teknologi Informasi dan Komunikasi Pendidikan. Disarankan bagi mahasiswa Teknik Informatika, Sistem Informasi, atau Desain Komunikasi Visual.</p>

                            <button type="button" class="btn-pilih {{ $kuotaPenuh ? 'btn-kuota-penuh' : '' }}" {{ $kuotaPenuh ? 'disabled' : '' }}>
                                {{ $kuotaPenuh ? 'Kuota Penuh' : (old('tujuan_magang') === 'UPT TIKP' ? 'Terpilih' : 'Pilih Lokasi') }}
                            </button>
                        </div>

                        {{-- UPT PTKK --}}
                        <div class="lokasi-card is-disabled" data-card data-disabled="true" aria-disabled="true">
                            <input class="lokasi-radio" type="radio" name="tujuan_magang"
                                   value="UPT PTKK" aria-label="UPT PTKK belum tersedia"
                                   disabled>

                            <div class="lokasi-icon">{!! $svg('orang') !!}</div>

                            <h3>UPT PTKK</h3>
                            <p class="lokasi-alamat">
                                {!! $svg('pin') !!}
                                Surabaya
                            </p>
                            <p class="lokasi-desc">UPT Pengembangan Teknis Dan Keterampilan Kejuruan sebagai salah satu Unit Pelaksana Teknis dari Dinas Pendidikan Provinsi Jawa Timur. Bertugas dalam kegiatan pengembangan teknis dan keterampilan kejuruan, ketatausahaan, dan pelayanan masyarakat.</p>
                            <button type="button" class="btn-pilih" disabled>Belum Tersedia</button>
                        </div>
                    </div>

                    {{-- PERIODE MAGANG --}}
                    <section class="periode">
                        <div class="periode-head">
                            <div class="icon-box">{!! $svg('calendar') !!}</div>
                            <h3>Periode Magang</h3>
                        </div>

                        <div class="periode-grid">
                            <div class="field">
                                <label for="tanggal_mulai">Tanggal Mulai</label>
                                <input id="tanggal_mulai" name="tanggal_mulai" type="date"
                                       value="{{ old('tanggal_mulai') }}" required>
                            </div>

                            <div class="field">
                                <label for="tanggal_selesai">Tanggal Selesai</label>
                                <input id="tanggal_selesai" name="tanggal_selesai" type="date"
                                       value="{{ old('tanggal_selesai') }}" required>
                            </div>
                        </div>

                        <p class="periode-hint" id="periodeHint">
                            {!! $svg('info') !!}
                            <span id="periodeHintText">Durasi magang minimal 2 bulan dan maksimal 6 bulan. Periode penerimaan enam bulanan ditentukan sistem berdasarkan tanggal mulai magang.</span>
                        </p>
                    </section>
                </main>

                <div class="action-bar">
                    <a href="{{ $urlBeranda }}" class="btn btn-outline">Kembali</a>

                    <button type="submit" class="btn btn-primary" id="btnLanjut"
                            data-kuota-penuh="{{ $kuotaPenuh ? 'true' : 'false' }}"
                            {{ $kuotaPenuh ? 'disabled' : '' }}>
                        Lanjut ke Dokumen
                        {!! $svg('arrow') !!}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Menu geser untuk HP / tablet (Konsisten dengan Dashboard)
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

        // Interaksi kartu lokasi & validasi periode magang
        (function () {
            var cards = document.querySelectorAll('[data-card]');

            function sync() {
                cards.forEach(function (card) {
                    var radio = card.querySelector('.lokasi-radio');
                    if (card.dataset.disabled === 'true') return;

                    card.classList.toggle('selected', radio.checked);
                    card.querySelector('.btn-pilih').textContent = radio.checked ? 'Terpilih' : 'Pilih Lokasi';

                    if (!radio.checked) {
                        card.querySelectorAll('.chip input').forEach(function (c) { c.checked = false; });
                    }
                });
            }

            cards.forEach(function (card) {
                var radio = card.querySelector('.lokasi-radio');

                card.addEventListener('click', function (e) {
                    if (card.dataset.disabled === 'true' || radio.disabled) return;
                    if (e.target === radio) { sync(); return; }
                    radio.checked = true;
                    sync();
                });

                card.querySelectorAll('.chip input').forEach(function (chip) {
                    chip.addEventListener('change', function () {
                        if (chip.disabled) return;
                        radio.checked = true;
                        sync();
                        chip.checked = true;
                    });
                });
            });

            var kuotaPenuh = document.getElementById('btnLanjut').dataset.kuotaPenuh === 'true';

            document.getElementById('tujuanForm').addEventListener('submit', function (e) {
                if (kuotaPenuh) {
                    e.preventDefault();
                    return;
                }
                var selected = document.querySelector('.lokasi-radio:checked');
                if (!selected || selected.value !== 'UPT TIKP') {
                    e.preventDefault();
                    alert('Silakan pilih UPT TIKP sebagai tujuan magang.');
                }
            });

            sync();

            // Validasi periode: min 2 bulan, maks 6 bulan
            var mulai = document.getElementById('tanggal_mulai');
            var selesai = document.getElementById('tanggal_selesai');
            var hint = document.getElementById('periodeHint');
            var hintText = document.getElementById('periodeHintText');
            var btn = document.getElementById('btnLanjut');
            var defaultText = hintText.textContent;

            function iso(d) {
                var m = String(d.getMonth() + 1).padStart(2, '0');
                var day = String(d.getDate()).padStart(2, '0');
                return d.getFullYear() + '-' + m + '-' + day;
            }

            function addMonths(dateStr, n) {
                var d = new Date(dateStr + 'T00:00:00');
                d.setMonth(d.getMonth() + n);
                return d;
            }

            mulai.min = iso(new Date());

            function validate() {
                hint.classList.remove('error');
                hintText.textContent = defaultText;
                btn.disabled = kuotaPenuh;

                if (!mulai.value) {
                    selesai.removeAttribute('min');
                    selesai.removeAttribute('max');
                    return;
                }

                var min = iso(addMonths(mulai.value, 2));
                var max = iso(addMonths(mulai.value, 6));
                selesai.min = min;
                selesai.max = max;

                if (selesai.value && (selesai.value < min || selesai.value > max)) {
                    hint.classList.add('error');
                    hintText.textContent = 'Tanggal selesai harus antara ' + min + ' dan ' + max + ' (2 sampai 6 bulan).';
                    btn.disabled = true;
                }
            }

            mulai.addEventListener('change', validate);
            selesai.addEventListener('change', validate);
            validate();
        })();
    </script>
</body>
</html>