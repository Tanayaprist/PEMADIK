<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Surat Keterangan - Dispendik Jatim</title>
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

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input {
            font-family: inherit;
        }

        .app {
            display: grid;
            grid-template-columns: var(--sidebar-w) minmax(0, 1fr);
            min-height: 100vh;
        }

        /* ================= SIDEBAR (Sama dengan Dashboard) ================= */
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

        /* ================= TOPBAR (Sama dengan Dashboard) ================= */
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
            padding: 28px 28px 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Notifikasi Flash Sukses (Tengah atas layar untuk desktop & mobile) */
        .flash-success {
            position: fixed;
            top: 85px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: max-content;
            max-width: calc(100vw - 32px);
            padding: 14px 20px;
            border: 1px solid #a7e3c0;
            border-radius: 10px;
            background: #e9f9ef;
            color: #166534;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            font-size: 12px;
            font-weight: 600;
            animation: toast-in 0.3s ease;
        }

        @keyframes toast-in {
            from {
                opacity: 0;
                transform: translate(-50%, -10px);
            }
            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .page-description {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .status-summary {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .status-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #e4eafb;
            color: var(--blue2);
            flex-shrink: 0;
        }

        .status-summary-icon svg {
            width: 18px;
            height: 18px;
        }

        .status-summary strong {
            display: block;
            font-size: 11px;
            letter-spacing: 0.4px;
            color: var(--text);
        }

        .status-summary small {
            color: var(--muted);
            font-size: 11px;
            display: block;
            margin-top: 2px;
        }

        .grid-top {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.08);
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .panel-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #e4eafb;
            color: var(--blue2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .panel-icon svg {
            width: 17px;
            height: 17px;
        }

        .panel-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .panel-subtitle {
            margin: 0 0 14px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
        }

        .stage-label {
            font-size: 10px;
            color: var(--blue2);
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .document-box {
            min-height: 136px;
            background: #f4f5f9;
            border: 1px solid #e6e8f2;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 18px;
            margin-bottom: 12px;
        }

        .document-box.available {
            background: #f1f7ff;
            border-color: #cfe0fc;
        }

        .document-icon {
            width: 40px;
            height: 40px;
            background: #fff;
            color: var(--muted);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(25, 35, 70, 0.06);
        }

        .document-box.available .document-icon {
            color: var(--blue2);
        }

        .document-icon svg {
            width: 18px;
            height: 18px;
        }

        .document-state {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .document-hint {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.6;
            margin-top: 4px;
            max-width: 300px;
        }

        .requirement {
            background: #f6f7fb;
            border-radius: 9px;
            padding: 12px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: auto;
        }

        .requirement svg {
            width: 16px;
            height: 16px;
            color: var(--blue2);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .requirement strong {
            display: block;
            font-size: 10px;
            letter-spacing: 0.3px;
            margin-bottom: 3px;
        }

        .requirement p {
            margin: 0;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.55;
        }

        .panel-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #eceef6;
        }

        .footer-note {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .btn:hover {
            background: #f1f3fb;
        }

        .btn:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .btn-primary {
            color: #fff;
            background: var(--blue2);
            border-color: var(--blue2);
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .btn svg {
            width: 14px;
            height: 14px;
        }

        .upload-input {
            display: none;
        }

        .upload-drop {
            background: #f6f7fb;
            border: 1.5px dashed #cbd4e3;
            border-radius: 10px;
            min-height: 145px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 12px;
        }

        .upload-drop svg {
            width: 24px;
            height: 24px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .upload-drop strong {
            font-size: 13px;
        }

        .upload-drop p {
            font-size: 11px;
            color: var(--muted);
            margin: 5px 0 0;
            line-height: 1.6;
        }

        .file-name {
            color: var(--blue2);
            font-weight: 700;
            font-size: 11px;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .upload-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .certificate-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 4px;
        }

        .certificate-preview {
            min-height: 170px;
            background: #f4f5f9;
            border: 1px solid #e6e8f2;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 18px;
        }

        .certificate-preview.available {
            background: #f1f7ff;
            border-color: #cfe0fc;
        }

        .certificate-details {
            background: #f6f7fb;
            border-radius: 10px;
            padding: 14px 16px;
        }

        .certificate-details h4 {
            margin: 0 0 10px;
            font-size: 11px;
            letter-spacing: 0.3px;
            color: var(--text);
        }

        .detail-line {
            padding: 8px 0;
            border-bottom: 1px solid #e4e8ef;
        }

        .detail-line:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .detail-line small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 3px;
        }

        .detail-line strong {
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-error {
            background: #fdeceb;
            border: 1px solid #f4b8b4;
            color: #b42318;
        }

        .alert-validation {
            background: #fff8e8;
            border: 1px solid #f3dfad;
            color: #946200;
        }

        .file-meta {
            font-size: 10px;
            color: var(--muted);
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .optional-label {
            margin-left: auto;
            font-size: 10px;
            font-weight: 700;
            color: #b45309;
            background: #fff6e5;
            border: 1px solid #fbd9a0;
            padding: 3px 9px;
            border-radius: 99px;
            white-space: nowrap;
        }

        /* ================= LAYAR SEDANG (laptop kecil) ================= */
        @media (max-width: 1100px) {
            :root {
                --sidebar-w: 232px;
            }

            .content {
                padding: 24px 20px 36px;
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
                padding: 18px 16px 32px;
                gap: 16px;
            }

            .grid-top {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .panel {
                padding: 18px 16px;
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

            .flash-success {
                top: 72px;
                width: calc(100vw - 24px);
                max-width: 380px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .status-summary {
                width: 100%;
            }

            .page-title {
                font-size: 20px;
            }

            .certificate-grid {
                grid-template-columns: 1fr;
            }

            .panel-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .panel-footer .btn {
                width: 100%;
            }

            .upload-actions {
                justify-content: stretch;
            }

            .upload-actions .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .scrim,
            .flash-success {
                transition: none;
                animation: none;
            }
        }
    </style>
</head>
<body>
@php
    $user = $peserta ?? auth('peserta')->user();
    $namaPeserta = $user?->nama ?? 'Peserta Magang';
    $jenjang = $user?->jenjang_pendidikan ?? null;
    $labelJenjang = $jenjang === 'SMK' ? 'Siswa SMK Terdaftar' : ($jenjang === 'MAHASISWA' ? 'Mahasiswa Terdaftar' : 'Peserta Magang');

    $rute = fn (string $nama, string $cadangan = '#') =>
        \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : $cadangan;

    $urlBeranda = $rute('peserta.dashboard', url('/dashboard/pendaftar'));
    $urlDokumen = $rute('peserta.dokumen.index', '#');
    $urlSurat   = $rute('peserta.surat-keterangan', '#');
    $urlProfil  = $rute('peserta.profil', '#');
    $urlLogout  = $rute('logout', '#');

    $icons = [
        'home'   => '<path d="m3 10 9-7 9 7"></path><path d="M5 9v12h14V9"></path><path d="M9 21v-7h6v7"></path>',
        'doc'    => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
        'badge'  => '<circle cx="12" cy="9" r="5"></circle><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"></path>',
        'user'   => '<circle cx="12" cy="8" r="3.5"></circle><path d="M5 20v-1.5a7 7 0 0 1 14 0V20z"></path>',
        'help'   => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell'   => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
    ];
    $svg = fn ($name) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';

    $statusDiterima = $pengajuan->status_pengajuan === 'Diterima';

    $surat = $pengajuan->suratPenerimaan;
    $logbook = $pengajuan->logbook;
    $laporan = $pengajuan->laporanAkhir;
    $sertifikat = $pengajuan->sertifikatMagang;

    $jumlahDokumen = collect([
        $surat,
        $logbook,
        $laporan,
        $sertifikat,
    ])->filter()->count();

    $tanggalSelesai = $pengajuan->tanggal_selesai;
    $bolehUploadLaporan = $statusDiterima
        && $tanggalSelesai
        && now()->toDateString() >= $tanggalSelesai->toDateString();

    $formatUkuran = function ($ukuran) {
        if (!$ukuran) {
            return '-';
        }

        return $ukuran >= 1048576
            ? number_format($ukuran / 1048576, 2) . ' MB'
            : number_format($ukuran / 1024, 0) . ' KB';
    };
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
            <a href="{{ $urlBeranda }}" class="nav-link">{!! $svg('home') !!} Beranda</a>
            <a href="{{ $urlDokumen }}" class="nav-link">{!! $svg('doc') !!} Dokumen Magang</a>
            <a href="{{ $urlSurat }}" class="nav-link active" aria-current="page">{!! $svg('badge') !!} Surat Keterangan</a>
            <a href="{{ $urlProfil }}" class="nav-link">{!! $svg('user') !!} Profil</a>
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

        <main class="content">

            @if (session('success'))
                <div class="flash-success" id="success-toast">
                    <span>&#10003;</span>
                    {{ session('success') }}
                </div>
            @endif

            <div class="page-heading">
                <div>
                    <h1 class="page-title">Surat Keterangan</h1>
                    <p class="page-description">
                        Unduh surat penerimaan, unggah logbook (opsional) dan laporan akhir di akhir masa magang,
                        lalu unduh sertifikat dari UPT TIKP.
                    </p>
                </div>

                <div class="status-summary">
                    <div class="status-summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                            <path d="M9 8h6M9 12h6M9 16h3"></path>
                        </svg>
                    </div>
                    <div>
                        <strong>STATUS DOKUMEN</strong>
                        <small>{{ $jumlahDokumen }} dari 4 dokumen tersedia</small>
                    </div>
                </div>
            </div>

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-validation" role="alert">
                    <strong>Periksa kembali berkas yang diunggah:</strong>
                    <ul style="padding-left:18px; margin:6px 0 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- BARIS ATAS: SURAT PENERIMAAN DAN LOGBOOK --}}
            <div class="grid-top">

                {{-- SURAT PENERIMAAN --}}
                <section class="panel">
                    <div class="stage-label">Tahap Awal</div>

                    <div class="panel-heading">
                        <div class="panel-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <path d="M14 2v6h6"></path>
                                <path d="M8 13h8M8 17h8"></path>
                            </svg>
                        </div>
                        <h2 class="panel-title">Surat Keterangan Penerimaan Magang</h2>
                    </div>

                    <p class="panel-subtitle">
                        Dokumen legalitas sebagai bukti peserta telah lulus seleksi dan memperoleh
                        persetujuan untuk melaksanakan kegiatan magang.
                    </p>

                    @if ($surat && $surat->file_path)
                        <div class="document-box available">
                            <div class="document-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <path d="M14 2v6h6"></path>
                                </svg>
                            </div>
                            <div class="document-state">Surat Penerimaan Tersedia</div>
                            <div class="document-hint">
                                Nomor surat: {{ $surat->nomor_surat ?? '-' }}<br>
                                Diterbitkan:
                                {{ $surat->tanggal_terbit?->translatedFormat('d F Y') ?? '-' }}
                            </div>
                        </div>
                    @else
                        <div class="document-box">
                            <div class="document-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="11" width="16" height="11" rx="2"></rect>
                                    <path d="M8 11V7a4 4 0 1 1 8 0v4"></path>
                                </svg>
                            </div>
                            <div class="document-state">Dokumen Belum Tersedia</div>
                            <div class="document-hint">
                                Surat penerimaan akan tersedia setelah diterbitkan oleh Admin UPT TIKP.
                            </div>
                        </div>
                    @endif

                    <div class="requirement">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5M12 8h.01"></path>
                        </svg>
                        <div>
                            <strong>PERSYARATAN PENERBITAN</strong>
                            <p>
                                Surat diterbitkan setelah pihak UPT TIKP menyetujui
                                peserta dan menyelesaikan tahapan administrasi.
                            </p>
                        </div>
                    </div>

                    <div class="panel-footer">
                        <span class="footer-note">Dokumen resmi dari UPT TIKP</span>

                        @if ($surat && $surat->file_path)
                            <a href="{{ route('peserta.surat-keterangan.lihat', 'surat-penerimaan') }}"
                               class="btn btn-primary">
                                Unduh PDF
                            </a>
                        @else
                            <button type="button" class="btn" disabled>
                                Unduh PDF
                            </button>
                        @endif
                    </div>
                </section>

                {{-- LOGBOOK --}}
                <section class="panel">
                    <div class="stage-label">Tahap Akhir - Opsional</div>

                    <div class="panel-heading">
                        <div class="panel-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16H6a2 2 0 0 1-2-2z"></path>
                                <path d="M8 7h8M8 11h8M8 15h5"></path>
                            </svg>
                        </div>
                        <h2 class="panel-title">Unggah Logbook Magang</h2>
                        <span class="optional-label">Opsional</span>
                    </div>

                    <p class="panel-subtitle">
                        Unggah sebuah file PDF berisi rekap seluruh kegiatan magang per minggu.
                        Dikumpulkan di akhir magang sebelum laporan akhir (opsional).
                    </p>

                    @if ($logbook && $logbook->file_path)
                        <div class="document-box available">
                            <div class="document-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12l4 4L19 6"></path>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                            </div>
                            <div class="document-state">Logbook Sudah Diunggah</div>
                            <div class="document-hint">
                                {{ $logbook->nama_berkas }}<br>
                                {{ $logbook->tanggal_unggah?->translatedFormat('d F Y, H:i') ?? '-' }}
                            </div>
                            <div class="file-meta">
                                Ukuran: {{ $formatUkuran($logbook->ukuran_berkas) }}
                            </div>
                        </div>
                    @else
                        <div class="document-box">
                            <div class="document-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="11" width="16" height="11" rx="2"></rect>
                                    <path d="M8 11V7a4 4 0 1 1 8 0v4"></path>
                                </svg>
                            </div>
                            <div class="document-state">Belum Dapat Diunggah</div>
                            <div class="document-hint">
                                @if ($statusDiterima)
                                    Silakan unggah rekap logbook kegiatan magang Anda.
                                @else
                                    Logbook dapat diunggah setelah peserta diterima oleh UPT TIKP.
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="requirement">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5M12 8h.01"></path>
                        </svg>
                        <div>
                            <strong>KETENTUAN LOGBOOK</strong>
                            <p>
                                Logbook diunggah satu kali dalam bentuk PDF berisi rekap
                                seluruh kegiatan mingguan selama magang.
                            </p>
                        </div>
                    </div>

                    <div class="panel-footer">
                        <span class="footer-note">Opsional, tidak wajib</span>

                        @if ($logbook && $logbook->file_path)
                            <a href="{{ route('peserta.surat-keterangan.lihat', 'logbook') }}"
                               class="btn">
                                Lihat Logbook
                            </a>
                        @endif
                    </div>

                    @if ($statusDiterima)
                        <form action="{{ route('peserta.surat-keterangan.logbook') }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf

                            <input
                                type="file"
                                name="file"
                                id="logbookFile"
                                class="upload-input"
                                accept=".pdf,application/pdf"
                            >

                            <div class="upload-actions">
                                <button type="button" class="btn btn-primary"
                                        onclick="document.getElementById('logbookFile').click()">
                                    Pilih / Ganti Logbook
                                </button>
                                <button type="submit" class="btn btn-primary"
                                        id="submitLogbook" style="display:none;">
                                    Simpan Logbook
                                </button>
                            </div>

                            <div class="file-name" id="logbookFileName"></div>
                        </form>
                    @endif
                </section>
            </div>

            {{-- LAPORAN AKHIR --}}
            <section class="panel">
                <div class="stage-label">Tahap Akhir - Langkah 1</div>

                <div class="panel-heading">
                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="M8 13h8M8 17h8"></path>
                        </svg>
                    </div>
                    <h2 class="panel-title">Unggah Laporan Akhir Magang</h2>
                </div>

                <p class="panel-subtitle">
                    Unggah laporan akhir kegiatan magang Anda. Laporan wajib diunggah
                    agar UPT TIKP dapat menerbitkan sertifikat.
                </p>

                @if ($laporan && $laporan->file_path)
                    <div class="document-box available">
                        <div class="document-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12l4 4L19 6"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </div>
                        <div class="document-state">Laporan Akhir Sudah Diunggah</div>
                        <div class="document-hint">
                            {{ $laporan->nama_berkas }}<br>
                            {{ $laporan->tanggal_unggah?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </div>
                        <div class="file-meta">
                            Ukuran: {{ $formatUkuran($laporan->ukuran_berkas) }}
                        </div>
                    </div>
                @else
                    <div class="upload-drop">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="11" rx="2"></rect>
                            <path d="M8 11V7a4 4 0 1 1 8 0v4"></path>
                        </svg>
                        <strong>
                            {{ $bolehUploadLaporan ? 'Silakan Unggah Laporan Akhir' : 'Belum Dapat Diunggah' }}
                        </strong>
                        <p>
                            @if (!$statusDiterima)
                                Laporan akhir dapat diunggah setelah peserta dinyatakan diterima.
                            @elseif (!$bolehUploadLaporan)
                                Laporan akhir dapat diunggah setelah masa magang selesai.
                            @else
                                Pilih file PDF laporan akhir dari perangkat Anda.
                            @endif
                        </p>
                    </div>
                @endif

                <div class="requirement">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 11v5M12 8h.01"></path>
                    </svg>
                    <div>
                        <strong>KETENTUAN UNGGAH</strong>
                        <p>
                            Laporan akhir diunggah satu kali dalam format PDF.
                            UPT TIKP dapat menilai laporan Anda sebelum menerbitkan sertifikat.
                        </p>
                    </div>
                </div>

                @if ($bolehUploadLaporan)
                    <form action="{{ route('peserta.surat-keterangan.laporan') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf

                        <input
                            type="file"
                            name="file"
                            id="laporanFile"
                            class="upload-input"
                            accept=".pdf,application/pdf"
                        >

                        <div class="upload-actions">
                            <button type="button" class="btn btn-primary"
                                    onclick="document.getElementById('laporanFile').click()">
                                Pilih Laporan
                            </button>
                            <button type="submit" class="btn btn-primary"
                                    id="submitLaporan" style="display:none;">
                                Simpan Laporan Akhir
                            </button>
                        </div>

                        <div class="file-name" id="laporanFileName"></div>
                    </form>
                @endif

                @if ($laporan && $laporan->file_path)
                    <div class="panel-footer">
                        <span class="footer-note">Laporan akhir tersimpan</span>
                        <a href="{{ route('peserta.surat-keterangan.lihat', 'laporan-akhir') }}"
                           class="btn">
                            Unduh Laporan
                        </a>
                    </div>
                @endif
            </section>

            {{-- SURAT KETERANGAN SELESAI DAN SERTIFIKAT --}}
            <section class="panel">
                <div class="stage-label">Tahap Akhir - Langkah 2</div>

                <div class="panel-heading">
                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="6"></circle>
                            <path d="m8 13-1 9 5-3 5 3-1-9"></path>
                        </svg>
                    </div>
                    <h2 class="panel-title">Surat Keterangan Selesai &amp; Sertifikat</h2>
                    @if ($sertifikat && $sertifikat->file_path)
                        <span class="optional-label" style="color:#15803d;background:#e9f9ef;border-color:#a7e3c0;">
                            Tersedia
                        </span>
                    @endif
                </div>

                <div class="certificate-grid">
                    <div class="certificate-preview {{ $sertifikat && $sertifikat->file_path ? 'available' : '' }}">
                        <div class="document-icon">
                            @if ($sertifikat && $sertifikat->file_path)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6"></path>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="11" width="16" height="11" rx="2"></rect>
                                    <path d="M8 11V7a4 4 0 1 1 8 0v4"></path>
                                </svg>
                            @endif
                        </div>

                        <div class="document-state">
                            {{ $sertifikat && $sertifikat->file_path ? 'Sertifikat Tersedia' : 'Sertifikat Terkunci' }}
                        </div>

                        <div class="document-hint">
                            @if ($sertifikat && $sertifikat->file_path)
                                Sertifikat magang Anda telah diterbitkan.
                            @else
                                Sertifikat akan tersedia setelah proses penilaian dan penerbitan oleh UPT TIKP.
                            @endif
                        </div>
                    </div>

                    <div class="certificate-details">
                        <h4>SYARAT SERTIFIKAT TERBIT</h4>

                        <div class="detail-line">
                            <small>Laporan akhir</small>
                            <strong>
                                {{ $laporan && $laporan->file_path ? 'Sudah diunggah' : 'Belum diunggah' }}
                            </strong>
                        </div>

                        <div class="detail-line">
                            <small>Nilai akhir</small>
                            <strong>
                                {{ $pengajuan->penilaian ? 'Penilaian tersedia' : 'Menunggu penilaian UPT TIKP' }}
                            </strong>
                        </div>

                        <div class="detail-line">
                            <small>Nomor sertifikat</small>
                            <strong>{{ $sertifikat->nomor_sertifikat ?? 'Belum diterbitkan' }}</strong>
                        </div>

                        <div class="detail-line">
                            <small>Tanggal terbit</small>
                            <strong>
                                {{ $sertifikat?->tanggal_terbit?->translatedFormat('d F Y') ?? '-' }}
                            </strong>
                        </div>

                        @if ($sertifikat?->pejabat_penandatangan)
                            <div class="detail-line">
                                <small>Pejabat penandatangan</small>
                                <strong>{{ $sertifikat->pejabat_penandatangan }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="panel-footer">
                    <span class="footer-note">
                        Sertifikat diterbitkan oleh Admin UPT TIKP.
                    </span>

                    @if ($sertifikat && $sertifikat->file_path)
                        <a href="{{ route('peserta.surat-keterangan.lihat', 'sertifikat') }}"
                           class="btn btn-primary">
                            Unduh Sertifikat
                        </a>
                    @else
                        <button type="button" class="btn" disabled>
                            Unduh Sertifikat
                        </button>
                    @endif
                </div>
            </section>

        </main>
    </div>
</div>

<script>
    // Notifikasi sukses hilang otomatis setelah 4 detik
    (function () {
        var toast = document.getElementById('success-toast');
        if (!toast) return;

        setTimeout(function () {
            toast.style.transition = 'opacity 0.4s ease';
            toast.style.opacity = '0';
            setTimeout(function () { toast.remove(); }, 400);
        }, 4000);
    })();

    // Menu geser untuk HP / tablet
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

    // Preview nama file & tampilkan tombol simpan saat file dipilih
    function aturInputFile(inputId, nameId, submitId) {
        const input = document.getElementById(inputId);
        const name = document.getElementById(nameId);
        const submit = document.getElementById(submitId);

        if (!input || !name || !submit) return;

        input.addEventListener('change', function () {
            if (this.files.length > 0) {
                name.textContent = 'File dipilih: ' + this.files[0].name;
                submit.style.display = 'inline-flex';
            } else {
                name.textContent = '';
                submit.style.display = 'none';
            }
        });
    }

    aturInputFile('logbookFile', 'logbookFileName', 'submitLogbook');
    aturInputFile('laporanFile', 'laporanFileName', 'submitLaporan');
</script>

</body>
</html>