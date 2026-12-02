<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Simulasi Penerimaan Magang | Admin UPT TIKP</title>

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
            --blue-soft: #eaf1ff;
            --text: #20212b;
            --muted: #606477;
            --soft: #8992a5;
            --border: #d9dce8;
            --bg: #f7f6ff;
            --green: #15803d;
            --orange: #c2410c;
            --red: #dc2626;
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

        /* ================= SIDEBAR ================= */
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
            gap: 10px;
            padding: 0 6px;
            margin-bottom: 26px;
        }

        .brand-logo {
            width: 52px;
            height: 76px;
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
            color: var(--text);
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
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        /* ================= CONTENT ================= */
        .content {
            flex: 1;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px 28px 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            align-self: flex-start;
            height: 28px;
            padding: 0 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            transition: 0.15s;
        }

        .back-link:hover {
            border-color: #bfd4fa;
            background: #f4f8ff;
            color: var(--blue2);
        }

        .back-link svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .page-heading-copy {
            flex: 1 1 420px;
            min-width: 0;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
        }

        .page-heading p {
            margin: 0;
            max-width: 720px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.15s;
        }

        .btn svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--blue2);
            border-color: var(--blue2);
            color: white;
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn-light {
            border-color: var(--border);
            background: white;
            color: #334155;
        }

        .btn-light:hover {
            background: #f5f7fb;
        }

        /* SIM GRID */
        .sim-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr);
            gap: 16px;
            align-items: start;
        }

        .sim-col {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .card {
            min-width: 0;
            padding: 18px 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .card-title-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-bar {
            width: 3px;
            height: 15px;
            border-radius: 99px;
            background: var(--blue2);
            flex-shrink: 0;
        }

        .card-title {
            margin: 0;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.3;
        }

        .card-sub {
            margin: 3px 0 0;
            color: var(--soft);
            font-size: 9px;
            line-height: 1.45;
        }

        .mode-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 99px;
            border: 1px solid #d7e4ff;
            background: #f4f8ff;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .mode-pill .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue2);
        }

        .status-caption {
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
        }

        .status-caption strong {
            color: var(--green);
            font-weight: 700;
        }

        /* PARAMETER ROWS */
        .param-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .param-item {
            padding-bottom: 16px;
            border-bottom: 1px solid #edf0f5;
        }

        .param-item:last-of-type {
            padding-bottom: 4px;
            border-bottom: 0;
        }

        .param-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .param-label {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .param-desc {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
            line-height: 1.45;
        }

        .param-readout {
            text-align: right;
            flex-shrink: 0;
        }

        .param-num {
            color: var(--blue2);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.1;
        }

        .param-unit {
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
        }

        .param-subnum {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
        }

        .slider {
            width: 100%;
            height: 5px;
            margin: 4px 0 6px;
            border-radius: 99px;
            background: #e2e8f0;
            accent-color: var(--blue2);
            cursor: pointer;
        }

        .range-bounds {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--soft);
            font-size: 9px;
        }

        .quick-adjust {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 8px;
        }

        .quick-label {
            margin-right: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .step-btn {
            height: 22px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 5px;
            background: #f9fafc;
            color: #475569;
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }

        .step-btn:hover {
            border-color: #bfd4fa;
            background: #f0f6ff;
            color: var(--blue2);
        }

        .recalc-btn {
            width: 100%;
            height: 36px;
            margin-top: 14px;
        }

        /* OUTPUT METRICS */
        .output-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .metric-box {
            padding: 12px 14px;
            border: 1px solid #e6ebf4;
            border-radius: 10px;
            background: #fafbfe;
        }

        .metric-kicker {
            color: var(--soft);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .metric-main {
            display: flex;
            align-items: baseline;
            gap: 5px;
            margin-top: 6px;
        }

        .metric-big {
            color: var(--blue2);
            font-size: 18px;
            font-weight: 800;
            line-height: 1.1;
        }

        .metric-big.dark {
            color: var(--text);
        }

        .metric-small {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .metric-foot {
            margin-top: 4px;
            color: var(--soft);
            font-size: 9px;
        }

        /* FUNNEL */
        .section-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .section-kicker {
            color: var(--soft);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .section-pill {
            padding: 2px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 8px;
            font-weight: 700;
        }

        .funnel-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 14px;
        }

        .funnel-step {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .funnel-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            border-radius: 6px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 700;
        }

        .funnel-badge.done {
            background: var(--blue2);
            color: white;
        }

        .funnel-body {
            flex: 1;
            min-width: 0;
        }

        .funnel-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .funnel-name {
            color: #334155;
            font-weight: 600;
        }

        .funnel-count {
            color: var(--text);
            font-weight: 700;
            white-space: nowrap;
        }

        .funnel-count.accent {
            color: var(--blue2);
        }

        .bar-track {
            width: 100%;
            height: 6px;
            border-radius: 99px;
            background: #eef2f7;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 99px;
            background: var(--blue2);
            transition: width 0.2s ease;
        }

        .bar-fill.soft {
            background: #7aa6f5;
        }

        /* RECOMMENDATION */
        .rec-box {
            padding: 12px 14px;
            border: 1px solid #d7e4ff;
            border-radius: 10px;
            background: #f5f9ff;
        }

        .rec-head {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .rec-head svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .rec-text {
            margin: 0;
            color: #475569;
            font-size: 10px;
            line-height: 1.55;
        }

        /* SEKSI ALLOCATION */
        .seksi-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .seksi-item {
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f3f8;
        }

        .seksi-item:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .seksi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
        }

        .seksi-name {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .seksi-desc {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .seksi-right {
            text-align: right;
            flex-shrink: 0;
        }

        .seksi-quota {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .seksi-proj {
            margin-top: 2px;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 600;
        }

        /* KOMPOSISI JENJANG */
        .comp-legend {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 10px;
            font-weight: 600;
            color: #334155;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .legend-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .legend-dot.blue {
            background: var(--blue2);
        }

        .legend-dot.slate {
            background: #94a3b8;
        }

        .comp-bar {
            display: flex;
            width: 100%;
            height: 8px;
            border-radius: 99px;
            overflow: hidden;
            background: #e2e8f0;
            margin-bottom: 14px;
        }

        .comp-seg-blue {
            background: var(--blue2);
            transition: width 0.2s ease;
        }

        .comp-seg-slate {
            background: #94a3b8;
            transition: width 0.2s ease;
        }

        .comp-notes {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .comp-note-title {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .comp-note-text {
            color: var(--soft);
            font-size: 9px;
            line-height: 1.5;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1120px) {
            .sim-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1100px) {
            :root {
                --sidebar-w: 232px;
            }

            .content {
                padding: 22px 20px 36px;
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
                padding: 18px 16px 32px;
            }
        }

        @media (max-width: 640px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .output-metrics,
            .comp-notes {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 15px 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .scrim,
            .bar-fill,
            .comp-seg-blue,
            .comp-seg-slate {
                transition: none;
            }
        }
    </style>
</head>

<body>
@php
    $admin = auth('petugas')->user();

    $namaAdmin = $admin->nama ?? 'Admin UPT TIKP';
    $inisial = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $icons = [
        'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'users'     => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20v-1a6.5 6.5 0 0 1 13 0v1"></path><path d="M16 5.5a3 3 0 0 1 0 5.5M18.5 20v-1a5 5 0 0 0-3-4.6"></path>',
        'doc'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
        'badge'     => '<circle cx="12" cy="9" r="5"></circle><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"></path>',
        'history'   => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5M12 7v5l3 2"></path>',
        'help'      => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell'      => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
        'arrowleft' => '<path d="M19 12H5M12 19l-7-7 7-7"></path>',
        'reset'     => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5"></path>',
        'sparkles'  => '<path d="m12 3 1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3Z"></path>',
        'bulb'      => '<path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.7.5 1.2 1.3 1.4 2.3h5.2c.2-1 .7-1.8 1.4-2.3A7 7 0 0 0 12 2Z"></path>',
        'layers'    => '<path d="m12 2 9 5-9 5-9-5 9-5Z"></path><path d="m3 12 9 5 9-5"></path><path d="m3 17 9 5 9-5"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $initPendaftar = (int) ($totalPendaftarAwal ?? 0);
    $initKuota = (int) ($kuotaAwal ?? 30);
    $initTingkat = (int) ($tingkatDiterimaAwal ?? 0);
    $initPersenMhs = (int) ($persenMahasiswaAwal ?? 60);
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
            <a href="{{ route('admin-upt.dashboard') }}" class="nav-link active" aria-current="page">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('admin-upt.wawancara') }}" class="nav-link">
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
                        <div class="user-role">{{ $admin->unit_kerja ?? 'Subbag Tata Usaha' }}</div>
                    </div>
                    <div class="avatar">{{ $inisial ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <a href="{{ route('admin-upt.dashboard') }}" class="back-link">
                {!! $svg('arrowleft') !!} Kembali ke Beranda / Dashboard
            </a>

            <section class="page-heading">
                <div class="page-heading-copy">
                    <h1>Simulasi Penerimaan Magang &ndash; UPT TIKP</h1>
                    <p>
                        Eksplorasi dinamis proyeksi daya tampung 3 seksi internal UPT TIKP, kelulusan bertahap, dan rasio
                        keketatan tanpa mengubah data riil basis data produksi.
                    </p>
                </div>

                <button type="button" class="btn btn-light" id="btn-reset-all">
                    {!! $svg('reset') !!} Reset Parameter
                </button>
            </section>

            <section class="sim-grid">

                {{-- KOLOM KIRI: PARAMETER WHAT-IF & ALOKASI SEKSI --}}
                <div class="sim-col">

                    <article class="card">
                        <div class="card-head">
                            <div class="card-title-group">
                                <span class="card-bar"></span>
                                <h3 class="card-title">Parameter Model What-If</h3>
                            </div>
                            <span class="mode-pill">
                                <span class="dot"></span>
                                Mode Interaktif Aktif
                            </span>
                        </div>

                        <div class="param-list">

                            {{-- 1. TOTAL PENDAFTAR LOLOS PUSAT --}}
                            <div class="param-item">
                                <div class="param-top">
                                    <div>
                                        <div class="param-label">1. Total Pendaftar Lolos Pusat</div>
                                        <div class="param-desc">Kandidat lolos seleksi berkas dari Dinas Pendidikan Provinsi</div>
                                    </div>
                                    <div class="param-readout">
                                        <div class="param-num" id="val-pendaftar">{{ $initPendaftar }}</div>
                                        <div class="param-unit">Kandidat</div>
                                    </div>
                                </div>

                                <input type="range"
                                       class="slider"
                                       id="slider-pendaftar"
                                       min="0"
                                       max="120"
                                       step="1"
                                       value="{{ $initPendaftar }}"
                                       aria-label="Total Pendaftar Lolos Pusat">

                                <div class="range-bounds">
                                    <span>Min: 0</span>
                                    <span>Max: 120</span>
                                </div>

                                <div class="quick-adjust">
                                    <span class="quick-label">Penyesuaian Cepat:</span>
                                    <button type="button" class="step-btn" data-target="pendaftar" data-delta="-5">-5</button>
                                    <button type="button" class="step-btn" data-target="pendaftar" data-delta="-1">-1</button>
                                    <button type="button" class="step-btn" data-target="pendaftar" data-delta="1">+1</button>
                                    <button type="button" class="step-btn" data-target="pendaftar" data-delta="5">+5</button>
                                </div>
                            </div>

                            {{-- 2. KUOTA PENERIMAAN PERIODE UPT TIKP --}}
                            <div class="param-item">
                                <div class="param-top">
                                    <div>
                                        <div class="param-label">2. Kuota Penerimaan Periode UPT TIKP</div>
                                        <div class="param-desc">Total kuota 3 bagian dan seksi UPT TIKP</div>
                                    </div>
                                    <div class="param-readout">
                                        <div class="param-num" id="val-kuota">{{ $initKuota }}</div>
                                        <div class="param-unit">Kursi</div>
                                    </div>
                                </div>

                                <input type="range"
                                       class="slider"
                                       id="slider-kuota"
                                       min="0"
                                       max="75"
                                       step="1"
                                       value="{{ $initKuota }}"
                                       aria-label="Kuota Penerimaan Periode UPT TIKP">

                                <div class="range-bounds">
                                    <span>Min: 0</span>
                                    <span>Max: 75</span>
                                </div>

                                <div class="quick-adjust">
                                    <span class="quick-label">Penyesuaian Cepat:</span>
                                    <button type="button" class="step-btn" data-target="kuota" data-delta="-1">-1</button>
                                    <button type="button" class="step-btn" data-target="kuota" data-delta="1">+1</button>
                                </div>
                            </div>

                            {{-- 3. TINGKAT DITERIMA SETELAH WAWANCARA --}}
                            <div class="param-item">
                                <div class="param-top">
                                    <div>
                                        <div class="param-label">3. Tingkat Diterima setelah Wawancara</div>
                                        <div class="param-desc">Perkiraan persentase peserta yang diterima setelah wawancara tatap muka</div>
                                    </div>
                                    <div class="param-readout">
                                        <div class="param-num" id="val-tingkat">{{ $initTingkat }}%</div>
                                        <div class="param-subnum" id="sub-tingkat">(0 Peserta)</div>
                                    </div>
                                </div>

                                <input type="range"
                                       class="slider"
                                       id="slider-tingkat"
                                       min="0"
                                       max="100"
                                       step="1"
                                       value="{{ $initTingkat }}"
                                       aria-label="Tingkat Diterima setelah Wawancara">

                                <div class="range-bounds">
                                    <span>Min: 0%</span>
                                    <span>Max: 100%</span>
                                </div>

                                <div class="quick-adjust">
                                    <span class="quick-label">Penyesuaian Cepat:</span>
                                    <button type="button" class="step-btn" data-target="tingkat" data-delta="-5">-5%</button>
                                    <button type="button" class="step-btn" data-target="tingkat" data-delta="-1">-1%</button>
                                    <button type="button" class="step-btn" data-target="tingkat" data-delta="1">+1%</button>
                                    <button type="button" class="step-btn" data-target="tingkat" data-delta="5">+5%</button>
                                </div>
                            </div>

                        </div>

                        <button type="button" class="btn btn-primary recalc-btn" id="btn-recalc">
                            {!! $svg('sparkles') !!} Hitung Ulang Skenario
                        </button>
                    </article>

                    {{-- ALOKASI FORMASI PER SEKSI INTERNAL --}}
                    <article class="card">
                        <div class="card-head">
                            <div class="card-title-group">
                                <span class="card-bar"></span>
                                <div>
                                    <h3 class="card-title">Alokasi Formasi per Seksi Internal UPT TIKP</h3>
                                </div>
                            </div>
                            <span class="section-kicker">PROPORSI DAYA TAMPUNG</span>
                        </div>

                        <div class="seksi-list">
                            <div class="seksi-item">
                                <div class="seksi-top">
                                    <div>
                                        <div class="seksi-name">Subbag Tata Usaha</div>
                                        <div class="seksi-desc">Administrasi, Persuratan &amp; Tata Kelola</div>
                                    </div>
                                    <div class="seksi-right">
                                        <div class="seksi-quota" id="seksi-tu-kuota">6 Kursi</div>
                                        <div class="seksi-proj" id="seksi-tu-proj">Proyeksi Diterima 0 (0%)</div>
                                    </div>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill soft" id="bar-tu" style="width: 0%;"></div>
                                </div>
                            </div>

                            <div class="seksi-item">
                                <div class="seksi-top">
                                    <div>
                                        <div class="seksi-name">Seksi Pembelajaran Digital dan Produksi</div>
                                        <div class="seksi-desc">Multimedia, Video &amp; Konten Pembelajaran</div>
                                    </div>
                                    <div class="seksi-right">
                                        <div class="seksi-quota" id="seksi-prod-kuota">15 Kursi</div>
                                        <div class="seksi-proj" id="seksi-prod-proj">Proyeksi Diterima 0 (0%)</div>
                                    </div>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill soft" id="bar-prod" style="width: 0%;"></div>
                                </div>
                            </div>

                            <div class="seksi-item">
                                <div class="seksi-top">
                                    <div>
                                        <div class="seksi-name">Seksi Pelayanan dan Pemanfaatan Media Pendidikan</div>
                                        <div class="seksi-desc">Layanan Media Pendidikan &amp; Sarana Pembelajaran</div>
                                    </div>
                                    <div class="seksi-right">
                                        <div class="seksi-quota" id="seksi-lay-kuota">9 Kursi</div>
                                        <div class="seksi-proj" id="seksi-lay-proj">Proyeksi Diterima 0 (0%)</div>
                                    </div>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill soft" id="bar-lay" style="width: 0%;"></div>
                                </div>
                            </div>
                        </div>
                    </article>

                </div>

                {{-- KOLOM KANAN: HASIL PROYEKSI & KOMPOSISI JENJANG --}}
                <div class="sim-col">

                    <article class="card">
                        <div class="card-head">
                            <div>
                                <div class="card-title-group">
                                    <span class="card-bar"></span>
                                    <h3 class="card-title">HASIL PROYEKSI SKENARIO (OUTPUT WHAT-IF)</h3>
                                </div>
                                <p class="card-sub">Status: Skenario Terkendali &amp; Optimal</p>
                            </div>
                            <span class="status-caption">Perhitungan <strong>Real-Time</strong></span>
                        </div>

                        <div class="output-metrics">
                            <div class="metric-box">
                                <div class="metric-kicker">PROYEKSI DITERIMA</div>
                                <div class="metric-main">
                                    <span class="metric-big" id="out-diterima">0</span>
                                    <span class="metric-small" id="out-kuota-label">/ 30 Kuota</span>
                                </div>
                                <div class="metric-foot" id="out-sisa-label">0% Terisi &bull; Sisa 30 Kursi</div>
                            </div>

                            <div class="metric-box">
                                <div class="metric-kicker">RASIO KEKETATAN SELEKSI</div>
                                <div class="metric-main">
                                    <span class="metric-big dark" id="out-rasio">1 : 0</span>
                                </div>
                                <div class="metric-foot" id="out-rasio-ket">1 Kursi : 0 Pelamar (Belum Ada Pelamar)</div>
                            </div>
                        </div>

                        <div class="section-label-row">
                            <span class="section-kicker">CORONG SELEKSI BERTAHAP (FUNNEL PIPELINE)</span>
                            <span class="section-pill">3 Tahap Seleksi</span>
                        </div>

                        <div class="funnel-list">
                            <div class="funnel-step">
                                <span class="funnel-badge">1</span>
                                <div class="funnel-body">
                                    <div class="funnel-row">
                                        <span class="funnel-name">Tahap 1: Berkas Pendaftar Masuk dari Pusat</span>
                                        <span class="funnel-count" id="funnel-t1">0 Orang</span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" id="bar-t1" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="funnel-step">
                                <span class="funnel-badge">2</span>
                                <div class="funnel-body">
                                    <div class="funnel-row">
                                        <span class="funnel-name">Tahap 2: Lolos Wawancara Tatap Muka UPT TIKP</span>
                                        <span class="funnel-count" id="funnel-t2">0 Peserta</span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" id="bar-t2" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="funnel-step">
                                <span class="funnel-badge done">3</span>
                                <div class="funnel-body">
                                    <div class="funnel-row">
                                        <span class="funnel-name">Tahap 3: Diterima Final (Surat Penerimaan Terbit)</span>
                                        <span class="funnel-count accent" id="funnel-t3">0 Orang (0% dari kuota)</span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" id="bar-t3" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rec-box">
                            <div class="rec-head">
                                {!! $svg('bulb') !!}
                                <span>Rekomendasi Kebijakan Hasil What-If</span>
                            </div>
                            <p class="rec-text" id="rec-text">
                                Dengan 0 pendaftar dan tingkat diterima 0%, diproyeksikan 0 peserta diterima (0% dari
                                kuota 30 kursi). Kuota masih mencukupi, tersisa 30 kursi.
                            </p>
                        </div>
                    </article>

                    {{-- KOMPOSISI JENJANG PENDIDIKAN --}}
                    <article class="card">
                        <div class="card-head">
                            <div class="card-title-group">
                                <span class="card-bar"></span>
                                <h3 class="card-title">Komposisi Jenjang Pendidikan</h3>
                            </div>
                            <span class="section-kicker">D3/D4/S1 VS SMK VOKASI</span>
                        </div>

                        <div class="comp-legend">
                            <span class="legend-item">
                                <span class="legend-dot blue"></span>
                                <span id="legend-mhs">Mahasiswa (D3/S1): 60% (0 orang)</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-dot slate"></span>
                                <span id="legend-smk">Siswa SMK Vokasi: 40% (0 orang)</span>
                            </span>
                        </div>

                        <div class="comp-bar">
                            <div class="comp-seg-blue" id="comp-bar-mhs" style="width: 60%;"></div>
                            <div class="comp-seg-slate" id="comp-bar-smk" style="width: 40%;"></div>
                        </div>

                        <div class="comp-notes">
                            <div>
                                <div class="comp-note-title">Fokus Jalur Mahasiswa (D3/S1):</div>
                                <div class="comp-note-text">Penempatan bagian ditentukan UPT TIKP di luar sistem.</div>
                            </div>
                            <div>
                                <div class="comp-note-title">Fokus Siswa SMK Vokasi:</div>
                                <div class="comp-note-text">Penempatan bagian ditentukan UPT TIKP di luar sistem.</div>
                            </div>
                        </div>
                    </article>

                </div>

            </section>

        </main>
    </div>
</div>

<script>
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

    // Logika simulasi penerimaan what-if
    (function () {
        var defaults = {
            pendaftar: {{ $initPendaftar }},
            kuota: {{ $initKuota }},
            tingkat: {{ $initTingkat }},
            persenMhs: {{ $initPersenMhs }}
        };

        var sliderPendaftar = document.getElementById('slider-pendaftar');
        var sliderKuota = document.getElementById('slider-kuota');
        var sliderTingkat = document.getElementById('slider-tingkat');

        var valPendaftar = document.getElementById('val-pendaftar');
        var valKuota = document.getElementById('val-kuota');
        var valTingkat = document.getElementById('val-tingkat');
        var subTingkat = document.getElementById('sub-tingkat');

        var outDiterima = document.getElementById('out-diterima');
        var outKuotaLabel = document.getElementById('out-kuota-label');
        var outSisaLabel = document.getElementById('out-sisa-label');
        var outRasio = document.getElementById('out-rasio');
        var outRasioKet = document.getElementById('out-rasio-ket');

        var funnelT1 = document.getElementById('funnel-t1');
        var funnelT2 = document.getElementById('funnel-t2');
        var funnelT3 = document.getElementById('funnel-t3');
        var barT1 = document.getElementById('bar-t1');
        var barT2 = document.getElementById('bar-t2');
        var barT3 = document.getElementById('bar-t3');
        var recText = document.getElementById('rec-text');

        var legendMhs = document.getElementById('legend-mhs');
        var legendSmk = document.getElementById('legend-smk');
        var compBarMhs = document.getElementById('comp-bar-mhs');
        var compBarSmk = document.getElementById('comp-bar-smk');

        var recalcBtn = document.getElementById('btn-recalc');
        var statusCaption = document.querySelector('.status-caption');
        var recalcTimer = null;

        function clamp(num, min, max) {
            return Math.min(max, Math.max(min, num));
        }

        function distributeByWeight(total, weights) {
            if (total <= 0) {
                return weights.map(function () { return 0; });
            }

            var sumWeight = weights.reduce(function (acc, w) { return acc + w; }, 0);
            var items = weights.map(function (w, idx) {
                var exact = (total * w) / sumWeight;
                var floorVal = Math.floor(exact);
                return {
                    idx: idx,
                    val: floorVal,
                    rem: exact - floorVal
                };
            });

            var remainder = total - items.reduce(function (acc, it) { return acc + it.val; }, 0);
            items.sort(function (a, b) { return b.rem - a.rem; });
            for (var i = 0; i < remainder; i++) {
                items[i % items.length].val += 1;
            }

            items.sort(function (a, b) { return a.idx - b.idx; });
            return items.map(function (it) { return it.val; });
        }

        function allocateSeksi(totalKuota, totalDiterima) {
            var kuotaBagian = distributeByWeight(totalKuota, [0.2, 0.5, 0.3]);
            var tuKuota = kuotaBagian[0];
            var prodKuota = kuotaBagian[1];
            var layKuota = kuotaBagian[2];

            var porsiDiterima = totalKuota > 0
                ? [tuKuota / totalKuota, prodKuota / totalKuota, layKuota / totalKuota]
                : [0.2, 0.5, 0.3];
            var projBagian = distributeByWeight(totalDiterima, porsiDiterima);
            var tuProj = projBagian[0];
            var prodProj = projBagian[1];
            var layProj = projBagian[2];

            var tuPct = tuKuota > 0 ? Math.min(100, Math.round((tuProj / tuKuota) * 100)) : 0;
            var prodPct = prodKuota > 0 ? Math.min(100, Math.round((prodProj / prodKuota) * 100)) : 0;
            var layPct = layKuota > 0 ? Math.min(100, Math.round((layProj / layKuota) * 100)) : 0;

            document.getElementById('seksi-tu-kuota').textContent = tuKuota + ' Kursi';
            document.getElementById('seksi-tu-proj').textContent = 'Proyeksi Diterima ' + tuProj + ' (' + tuPct + '%)';
            document.getElementById('bar-tu').style.width = tuPct + '%';

            document.getElementById('seksi-prod-kuota').textContent = prodKuota + ' Kursi';
            document.getElementById('seksi-prod-proj').textContent = 'Proyeksi Diterima ' + prodProj + ' (' + prodPct + '%)';
            document.getElementById('bar-prod').style.width = prodPct + '%';

            document.getElementById('seksi-lay-kuota').textContent = layKuota + ' Kursi';
            document.getElementById('seksi-lay-proj').textContent = 'Proyeksi Diterima ' + layProj + ' (' + layPct + '%)';
            document.getElementById('bar-lay').style.width = layPct + '%';
        }

        function renderSimulation(fromManualRecalc) {
            var parsedPendaftar = parseInt(sliderPendaftar.value, 10);
            var parsedKuota = parseInt(sliderKuota.value, 10);
            var parsedTingkat = parseInt(sliderTingkat.value, 10);

            var pendaftar = isNaN(parsedPendaftar) ? defaults.pendaftar : parsedPendaftar;
            var kuota = isNaN(parsedKuota) ? defaults.kuota : parsedKuota;
            var tingkat = isNaN(parsedTingkat) ? defaults.tingkat : parsedTingkat;

            var diterima = Math.round(pendaftar * (tingkat / 100));
            var persenTerisi = kuota > 0 ? Math.round((diterima / kuota) * 100) : 0;
            var sisaKursi = kuota - diterima;

            var rasioVal = kuota > 0 ? (pendaftar / kuota) : 0;
            var rasioStr = rasioVal.toFixed(1).replace(/\.0$/, '');
            var statusKeketatan = pendaftar === 0
                ? 'Belum Ada Pelamar'
                : (rasioVal > 2.2 ? 'Ketat' : (rasioVal >= 1.0 ? 'Sehat' : 'Longgar'));

            valPendaftar.textContent = pendaftar;
            valKuota.textContent = kuota;
            valTingkat.textContent = tingkat + '%';
            subTingkat.textContent = '(' + diterima + ' Peserta)';

            outDiterima.textContent = diterima;
            outKuotaLabel.textContent = '/ ' + kuota + ' Kuota';

            if (sisaKursi >= 0) {
                outSisaLabel.textContent = persenTerisi + '% Terisi \u2022 Sisa ' + sisaKursi + ' Kursi';
            } else {
                outSisaLabel.textContent = persenTerisi + '% Terisi \u2022 Kelebihan ' + Math.abs(sisaKursi) + ' Peserta';
            }

            outRasio.textContent = '1 : ' + rasioStr;
            outRasioKet.textContent = '1 Kursi : ' + rasioStr + ' Pelamar (' + statusKeketatan + ')';

            funnelT1.textContent = pendaftar + ' Orang';
            funnelT2.textContent = diterima + ' Peserta';
            funnelT3.textContent = diterima + ' Orang (' + persenTerisi + '% dari kuota)';

            barT1.style.width = pendaftar > 0 ? '100%' : '0%';
            barT2.style.width = clamp(tingkat, 0, 100) + '%';
            barT3.style.width = clamp(persenTerisi, 0, 100) + '%';

            if (sisaKursi >= 0) {
                recText.textContent = 'Dengan ' + pendaftar + ' pendaftar dan tingkat diterima ' + tingkat +
                    '%, diproyeksikan ' + diterima + ' peserta diterima (' + persenTerisi + '% dari kuota ' +
                    kuota + ' kursi). Kuota masih mencukupi, tersisa ' + sisaKursi + ' kursi.';
            } else {
                recText.textContent = 'Dengan ' + pendaftar + ' pendaftar dan tingkat diterima ' + tingkat +
                    '%, diproyeksikan ' + diterima + ' peserta diterima (' + persenTerisi + '% dari kuota ' +
                    kuota + ' kursi). Proyeksi melampaui kuota sebanyak ' + Math.abs(sisaKursi) +
                    ' kursi; perlu seleksi lebih ketat atau penambahan kuota.';
            }

            var jumlahMhs = Math.round(pendaftar * (defaults.persenMhs / 100));
            var jumlahSmk = Math.max(0, pendaftar - jumlahMhs);
            var persenSmk = 100 - defaults.persenMhs;

            legendMhs.textContent = 'Mahasiswa (D3/S1): ' + defaults.persenMhs + '% (' + jumlahMhs + ' orang)';
            legendSmk.textContent = 'Siswa SMK Vokasi: ' + persenSmk + '% (' + jumlahSmk + ' orang)';
            compBarMhs.style.width = defaults.persenMhs + '%';
            compBarSmk.style.width = persenSmk + '%';

            allocateSeksi(kuota, diterima);

            if (fromManualRecalc && statusCaption) {
                statusCaption.innerHTML = 'Skala direset ke <strong>0</strong>';
            }
        }

        function adjustParam(target, delta) {
            var slider = target === 'pendaftar' ? sliderPendaftar : (target === 'kuota' ? sliderKuota : sliderTingkat);
            var min = parseInt(slider.min, 10);
            var max = parseInt(slider.max, 10);
            var current = parseInt(slider.value, 10);
            var base = isNaN(current) ? min : current;
            var next = clamp(base + delta, min, max);
            slider.value = next;
            renderSimulation(false);
        }

        [sliderPendaftar, sliderKuota, sliderTingkat].forEach(function (el) {
            el.addEventListener('input', function () { renderSimulation(false); });
            el.addEventListener('change', function () { renderSimulation(false); });
        });

        document.querySelectorAll('.step-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                adjustParam(btn.getAttribute('data-target'), parseInt(btn.getAttribute('data-delta'), 10));
            });
        });

        if (recalcBtn) {
            recalcBtn.addEventListener('click', function () {
                sliderPendaftar.value = 0;
                sliderTingkat.value = 0;
                renderSimulation(true);
                recalcBtn.style.opacity = '0.85';
                clearTimeout(recalcTimer);
                recalcTimer = setTimeout(function () {
                    recalcBtn.style.opacity = '';
                }, 180);
            });
        }

        document.getElementById('btn-reset-all').addEventListener('click', function () {
            sliderPendaftar.value = defaults.pendaftar;
            sliderKuota.value = defaults.kuota;
            sliderTingkat.value = defaults.tingkat;
            renderSimulation(false);
            if (statusCaption) {
                statusCaption.innerHTML = 'Perhitungan <strong>Real-Time</strong>';
            }
        });

        renderSimulation(false);
    })();
</script>

</body>
</html>