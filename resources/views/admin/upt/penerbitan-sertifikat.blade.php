<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Penerbitan Sertifikat | Admin UPT TIKP</title>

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

        /* Overlay menu (hanya HP/tablet) */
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
            padding: 24px 28px 36px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
        }

        .page-heading p {
            margin: 0;
            max-width: 680px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .summary-card {
            min-width: 0;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            line-height: 1.4;
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #eaf1ff;
            color: var(--blue2);
            flex-shrink: 0;
        }

        .summary-icon svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .summary-metric {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 8px;
        }

        .summary-value {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.1;
            color: #263445;
        }

        .summary-unit {
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
        }

        .summary-subsplit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            color: var(--muted);
        }

        .summary-subsplit strong {
            color: var(--text);
            font-weight: 700;
        }

        .summary-note {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--soft);
            font-size: 10px;
            line-height: 1.4;
            white-space: nowrap;
        }

        .summary-note svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .summary-note.green {
            color: var(--green);
            font-weight: 600;
        }

        .summary-note.red {
            color: var(--red);
            font-weight: 600;
        }

        .summary-card.green .summary-icon {
            background: #f0fdf4;
            color: var(--green);
        }

        .summary-card.orange .summary-icon {
            background: #fff7ed;
            color: var(--orange);
        }

        .summary-card.blue .summary-icon {
            background: #eaf1ff;
            color: var(--blue2);
        }

        /* TABS & HELPER ROW */
        .tabs-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tabs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: white;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.15s;
        }

        .tab:hover {
            border-color: #cbd5e1;
            color: var(--text);
        }

        .tab.active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .tab .dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .helper-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .helper-link svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .helper-link:hover {
            color: var(--blue2);
        }

        /* PANEL */
        .panel {
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
            overflow: hidden;
        }

        /* FILTER */
        .filter-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            flex: 1;
            min-width: 0;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 240px;
            max-width: 440px;
        }

        .search-box input {
            width: 100%;
            height: 34px;
            padding: 0 12px 0 34px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-size: 11px;
            color: var(--text);
            background: #fafbfe;
        }

        .search-box input:focus,
        .select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .search-box svg {
            position: absolute;
            top: 50%;
            left: 11px;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            color: var(--soft);
            pointer-events: none;
        }

        .select {
            height: 34px;
            min-width: 175px;
            padding: 0 28px 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background-color: #fafbfe;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            color: #263445;
            font-size: 11px;
            font-weight: 500;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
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

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 920px;
            border-collapse: collapse;
        }

        thead {
            background: #f9fafc;
        }

        th {
            padding: 11px 14px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-top: 1px solid #f1f3f8;
            color: var(--muted);
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .row-no {
            color: var(--soft);
            font-size: 10px;
            font-weight: 600;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 210px;
        }

        .person-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
        }

        .person-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .person-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .choice-tag {
            padding: 1px 6px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            font-size: 8px;
            font-weight: 600;
        }

        .person-sub {
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
        }

        .person-reg {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .institution {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .sub-text {
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.4;
        }

        .note-italic {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
            font-style: italic;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-green {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: var(--green);
        }

        .badge-red {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: var(--red);
        }

        .badge-orange {
            border: 1px solid #fed7aa;
            background: #fff7ed;
            color: var(--orange);
        }

        .badge-gray {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
        }

        .badge-blue {
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: var(--blue2);
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 28px;
            padding: 0 11px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.15s;
        }

        .action-link svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .action-primary {
            background: var(--blue2);
            color: white;
        }

        .action-primary:hover {
            background: var(--blue-hover);
        }

        .action-outline {
            border: 1px solid var(--border);
            background: white;
            color: #334155;
        }

        .action-outline:hover {
            background: #f5f7fb;
        }

        .action-muted {
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .action-muted svg {
            width: 11px;
            height: 11px;
            flex-shrink: 0;
        }

        .empty-state {
            padding: 44px 20px;
            color: var(--soft);
            text-align: center;
        }

        .empty-state svg {
            width: 32px;
            height: 32px;
            margin-bottom: 8px;
            color: #aab4c5;
        }

        .empty-state h3 {
            margin: 0 0 4px;
            color: #475569;
            font-size: 12px;
        }

        .empty-state p {
            margin: 0;
            font-size: 10px;
            line-height: 1.55;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 18px;
            border-top: 1px solid #edf0f5;
            color: var(--soft);
            font-size: 10px;
        }

        .pagination {
            padding: 10px 18px 14px;
            border-top: 1px solid #edf0f5;
            font-size: 10px;
        }

        .pagination nav p {
            margin: 0;
        }

        /* ================= LAYAR SEDANG ================= */
        @media (max-width: 1250px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-value {
                font-size: 22px;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .filter-form {
                align-items: stretch;
            }

            .search-box {
                min-width: 100%;
                max-width: none;
            }

            .select {
                flex: 1;
                min-width: 0;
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
    $admin = auth('petugas')->user();

    $icons = [
        'grid'        => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'users'       => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1a6.5 6.5 0 0 1 13 0v1M16 5.5a3 3 0 0 1 0 5.5M18.5 20v-1a5 5 0 0 0-3-4.6"/>',
        'doc'         => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'badge'       => '<circle cx="12" cy="9" r="5"/><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"/>',
        'history'     => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
        'help'        => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"/><circle cx="12" cy="17" r=".5"/>',
        'logout'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'bell'        => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'file'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
        'check'       => '<path d="M20 6 9 17l-5-5"/>',
        'x'           => '<path d="M18 6 6 18M6 6l12 12"/>',
        'clock'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'edit'        => '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/>',
        'eye'         => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'arrowright'  => '<path d="M5 12h14M13 5l7 7-7 7"/>',
        'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $namaAdmin = $admin->nama ?? 'Admin UPT TIKP';
    $inisial = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $kategoriAktif = $kategori ?? request('kategori', 'semua');
    $jenjangAktif = request('jenjang', '');

    $linkKategori = fn ($nilai) => route('admin-upt.sertifikat', array_filter([
        'kategori' => $nilai === 'semua' ? null : $nilai,
        'jenjang'  => $jenjangAktif ?: null,
        'cari'     => request('cari') ?: null,
    ]));

    $formatJenjang = fn ($nilai) => match (strtoupper((string) $nilai)) {
        'MAHASISWA', 'S1' => 'S1 Sarjana',
        'SMK'             => 'SMK',
        default           => ($nilai ?: '-'),
    };

    $totalSemua = $totalPesertaAktif;
    $totalSiap = max(0, $totalLaporanTerunggah - $totalSertifikatDiterbitkan);
    $totalAntreSertifikat = max(0, $totalPesertaAktif - $totalSertifikatDiterbitkan);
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
            <a href="{{ route('admin-upt.wawancara') }}" class="nav-link">
                {!! $svg('users') !!} Seleksi Wawancara
            </a>
            <a href="{{ route('admin-upt.surat-penerimaan') }}" class="nav-link">
                {!! $svg('doc') !!} Hasil &amp; Surat
            </a>
            <a href="{{ route('admin-upt.sertifikat') }}" class="nav-link active" aria-current="page">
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
                        <div class="user-role">{{ $admin->unit_kerja ?? 'UPT TIKP' }}</div>
                    </div>
                    <div class="avatar">{{ $inisial ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            {{-- JUDUL HALAMAN --}}
            <section class="page-heading">
                <h1>Penerbitan Sertifikat Magang</h1>
                <p>
                    Lihat laporan akhir peserta, lalu terbitkan sertifikat magang bagi peserta yang telah menyelesaikan magang.
                </p>
            </section>

            {{-- RINGKASAN --}}
            <section class="summary-grid">

                <article class="summary-card blue">
                    <div class="summary-top">
                        <span class="summary-label">Peserta Magang Aktif</span>
                        <span class="summary-icon">{!! $svg('users') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalPesertaAktif, 0, ',', '.') }}</span>
                        <span class="summary-unit">Peserta</span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('calendar') !!}
                        <span>Periode {{ $periodeAktif->nama_periode ?? 'Jul – Des 2026' }}</span>
                    </div>
                </article>

                <article class="summary-card green">
                    <div class="summary-top">
                        <span class="summary-label">Laporan Akhir Terunggah</span>
                        <span class="summary-icon">{!! $svg('check') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalLaporanTerunggah, 0, ',', '.') }}</span>
                        <span class="summary-unit">Peserta</span>
                    </div>
                    <div class="summary-note green">
                        {!! $svg('check') !!}
                        <span>{{ $totalSiap }} Siap Diterbitkan Sertifikat</span>
                    </div>
                </article>

                <article class="summary-card orange">
                    <div class="summary-top">
                        <span class="summary-label">Belum Mengunggah Laporan</span>
                        <span class="summary-icon">{!! $svg('x') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalBelumMengunggah, 0, ',', '.') }}</span>
                        <span class="summary-unit">Peserta</span>
                    </div>
                    <div class="summary-note red">
                        {!! $svg('x') !!}
                        <span>Sertifikat Belum Dapat Terbit</span>
                    </div>
                </article>

                <article class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Sertifikat Diterbitkan</span>
                        <span class="summary-icon">{!! $svg('badge') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalSertifikatDiterbitkan, 0, ',', '.') }}</span>
                        <span class="summary-unit">Terbit</span>
                        <span class="summary-subsplit">
                            | <strong>{{ number_format($totalAntreSertifikat, 0, ',', '.') }}</strong> Antre
                        </span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('clock') !!}
                        <span>{{ $totalAntreSertifikat }} Menunggu Terbit</span>
                    </div>
                </article>

            </section>

            {{-- TAB KATEGORI & TAUTAN BANTUAN --}}
            <div class="tabs-bar">
                <div class="tabs" role="tablist" aria-label="Filter status sertifikat">
                    <a href="{{ $linkKategori('semua') }}"
                       class="tab {{ $kategoriAktif === 'semua' ? 'active' : '' }}">
                        Semua ({{ $totalSemua }})
                    </a>

                    <a href="{{ $linkKategori('menunggu_laporan') }}"
                       class="tab {{ $kategoriAktif === 'menunggu_laporan' ? 'active' : '' }}">
                        Menunggu Laporan ({{ $totalBelumMengunggah }})
                    </a>

                    <a href="{{ $linkKategori('siap_diterbitkan') }}"
                       class="tab {{ $kategoriAktif === 'siap_diterbitkan' ? 'active' : '' }}">
                        @if ($kategoriAktif !== 'siap_diterbitkan')
                            <span class="dot"></span>
                        @endif
                        Siap Diterbitkan ({{ $totalSiap }})
                    </a>

                    <a href="{{ $linkKategori('sertifikat_terbit') }}"
                       class="tab {{ $kategoriAktif === 'sertifikat_terbit' ? 'active' : '' }}">
                        Sertifikat Terbit ({{ $totalSertifikatDiterbitkan }})
                    </a>
                </div>

                <a href="#tabel-sertifikat" class="helper-link">
                    {!! $svg('eye') !!}
                    Lihat laporan akhir sebelum menerbitkan sertifikat
                </a>
            </div>

            {{-- PANEL TABEL & FILTER --}}
            <section class="panel" id="tabel-sertifikat">

                <div class="filter-area">
                    <form action="{{ route('admin-upt.sertifikat') }}"
                          method="GET"
                          class="filter-form">

                        @if ($kategoriAktif !== 'semua')
                            <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                        @endif

                        <div class="search-box">
                            {!! $svg('search') !!}
                            <input
                                type="text"
                                name="cari"
                                value="{{ request('cari') }}"
                                placeholder="Cari nama peserta, institusi, atau nomor registrasi..."
                            >
                        </div>

                        <select name="jenjang" class="select" aria-label="Filter Jenjang Pendidikan">
                            <option value="">Semua Jenjang Pendidikan</option>
                            <option value="MAHASISWA" {{ $jenjangAktif === 'MAHASISWA' ? 'selected' : '' }}>
                                S1 Sarjana
                            </option>
                            <option value="SMK" {{ $jenjangAktif === 'SMK' ? 'selected' : '' }}>
                                SMK
                            </option>
                        </select>

                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>

                        @if (request('cari') || $jenjangAktif || $kategoriAktif !== 'semua')
                            <a href="{{ route('admin-upt.sertifikat') }}" class="btn btn-light">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>PESERTA &amp; INSTITUSI</th>
                                <th>JENJANG &amp; JURUSAN</th>
                                <th>LAPORAN AKHIR</th>
                                <th>PERIODE MAGANG / KETERANGAN</th>
                                <th>STATUS SERTIFIKAT</th>
                                <th>AKSI ADMINISTRASI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPengajuan as $index => $pengajuan)
                                @php
                                    $peserta = $pengajuan->peserta;
                                    $laporan = $pengajuan->laporanAkhir;
                                    $penilaian = $pengajuan->penilaian;
                                    $sertifikat = $pengajuan->sertifikatMagang;

                                    $nama = $peserta->nama ?? 'Nama tidak tersedia';
                                    $inisialPeserta = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $kodeRegistrasi = $pengajuan->nomor_registrasi
                                        ?? $pengajuan->kode_registrasi
                                        ?? ('REG-' . now()->year . '-' . str_pad((string) ($pengajuan->id_pengajuan ?? 0), 4, '0', STR_PAD_LEFT));

                                    $nomorUrut = method_exists($daftarPengajuan, 'firstItem')
                                        ? ($daftarPengajuan->firstItem() + $index)
                                        : ($index + 1);
                                @endphp

                                <tr>
                                    <td class="row-no">
                                        {{ str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td>
                                        <div class="person">
                                            <div class="person-avatar">
                                                {{ $inisialPeserta ?: 'P' }}
                                            </div>
                                            <div>
                                                <div class="person-name-row">
                                                    <span class="person-name">{{ $nama }}</span>
                                                    @if (!empty($pengajuan->pilihan_ke))
                                                        <span class="choice-tag">Pilihan {{ $pengajuan->pilihan_ke }}</span>
                                                    @endif
                                                </div>
                                                <div class="person-sub">
                                                    {{ $peserta->nama_instansi ?? 'Instansi tidak tersedia' }}
                                                </div>
                                                <div class="person-reg">
                                                    {{ $kodeRegistrasi }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="institution">
                                            {{ $formatJenjang($peserta->jenjang_pendidikan ?? '-') }}
                                        </div>
                                        <div class="sub-text">
                                            {{ $peserta->jurusan ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($laporan)
                                            <span class="badge badge-green">TERUNGGAH</span>
                                        @else
                                            <span class="badge badge-red">&times; BELUM DIUNGGAH</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="institution">
                                            {{ $pengajuan->periode->nama_periode ?? '-' }}
                                        </div>
                                        @if ($sertifikat)
                                            <div class="note-italic">
                                                "Sertifikat sudah terbit."
                                            </div>
                                        @elseif ($laporan && !empty($laporan->created_at))
                                            <div class="note-italic">
                                                "Laporan diunggah {{ \Carbon\Carbon::parse($laporan->created_at)->translatedFormat('j M Y') }}."
                                            </div>
                                        @else
                                            <div class="note-italic">
                                                "Menunggu peserta mengunggah laporan."
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sertifikat)
                                            <span class="badge badge-green">Sertifikat Terbit</span>
                                        @elseif (!$laporan)
                                            <span class="badge badge-gray">Menunggu Laporan</span>
                                        @else
                                            <span class="badge badge-orange">Belum Diterbitkan</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sertifikat)
                                            <a href="{{ url('/admin-upt/penerbitan-sertifikat/'.$pengajuan->id_pengajuan.'/lihat') }}"
                                               class="action-link action-outline">
                                                {!! $svg('eye') !!}
                                                Lihat Sertifikat
                                            </a>
                                        @elseif ($laporan)
                                            <a href="{{ url('/admin-upt/penerbitan-sertifikat/'.$pengajuan->id_pengajuan.'/kelola') }}"
                                               class="action-link action-primary">
                                                {!! $svg('edit') !!}
                                                Terbitkan Sertifikat
                                                {!! $svg('arrowright') !!}
                                            </a>
                                        @else
                                            <span class="action-muted">
                                                {!! $svg('clock') !!}
                                                Menunggu Laporan
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            {!! $svg('file') !!}
                                            <h3>Belum Ada Data Penerbitan Sertifikat</h3>
                                            <p>
                                                Belum terdapat pengajuan UPT TIKP yang sesuai dengan kategori atau filter yang dipilih.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span>
                        @if (method_exists($daftarPengajuan, 'total') && $daftarPengajuan->total() > 0)
                            Menampilkan {{ $daftarPengajuan->firstItem() }}–{{ $daftarPengajuan->lastItem() }} dari {{ number_format($daftarPengajuan->total(), 0, ',', '.') }} peserta
                        @else
                            Menampilkan {{ $daftarPengajuan->count() }} peserta
                        @endif
                    </span>
                    <span>Data Penerbitan Sertifikat UPT TIKP</span>
                </div>

                @if (method_exists($daftarPengajuan, 'hasPages') && $daftarPengajuan->hasPages())
                    <div class="pagination">
                        {{ $daftarPengajuan->appends(request()->query())->links() }}
                    </div>
                @endif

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
</script>

</body>
</html>