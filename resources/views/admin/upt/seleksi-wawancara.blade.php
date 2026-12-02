<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Seleksi Wawancara | Dindik Jatim</title>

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
            --orange: #d97706;
            --red: #c52c2c;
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
        select,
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
        }

        .page-heading {
            margin-bottom: 14px;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            font-size: 22px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        /* INFO BOX */
        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 16px;
            margin-bottom: 16px;
            border: 1px solid #d7e4ff;
            border-radius: 12px;
            background: #f4f8ff;
            color: #24344f;
            font-size: 11px;
            line-height: 1.6;
        }

        .info-icon {
            display: inline-flex;
            flex-shrink: 0;
            margin-top: 1px;
            color: var(--blue2);
        }

        .info-icon svg {
            width: 16px;
            height: 16px;
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .summary-card {
            position: relative;
            min-height: 98px;
            padding: 16px 18px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .summary-label {
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .summary-value {
            display: flex;
            align-items: baseline;
            gap: 7px;
        }

        .summary-value strong {
            font-size: 26px;
            font-weight: 800;
            line-height: 1;
            color: #263445;
        }

        .summary-value span {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .summary-note {
            margin-top: 8px;
            color: var(--soft);
            font-size: 10px;
        }

        .summary-icon {
            position: absolute;
            top: 22px;
            right: 18px;
            display: inline-flex;
            color: var(--blue2);
        }

        .summary-icon svg {
            width: 18px;
            height: 18px;
        }

        .summary-card.warning .summary-label,
        .summary-card.warning .summary-note {
            color: var(--red);
            font-weight: 600;
        }

        .summary-card.primary {
            border-color: var(--blue2);
            background: linear-gradient(125deg, #0b3d9e 0%, #0a56d6 65%, #1968eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(10, 86, 214, 0.18);
        }

        .summary-card.primary .summary-label,
        .summary-card.primary .summary-value strong,
        .summary-card.primary .summary-value span,
        .summary-card.primary .summary-note,
        .summary-card.primary .summary-icon {
            color: white;
        }

        /* CATEGORY TABS */
        .category-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .category-tab {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border: 0;
            border-radius: 99px;
            background: transparent;
            color: #475569;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .category-tab:hover {
            background: #eef2ff;
            color: var(--blue2);
        }

        .category-tab.active {
            background: var(--blue2);
            color: white;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(10, 86, 214, 0.2);
        }

        .category-count {
            margin-left: auto;
            color: var(--soft);
            font-size: 10px;
            font-weight: 500;
        }

        /* FILTERS */
        .filter-row {
            display: grid;
            grid-template-columns: 155px 135px minmax(200px, 1fr);
            gap: 10px;
            margin-bottom: 14px;
        }

        .filter-control {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: #334155;
            font-family: inherit;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
        }

        .filter-control svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            color: var(--muted);
        }

        select.filter-control {
            justify-content: flex-start;
            padding-right: 28px;
            outline: none;
            background-color: #fafbfe;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            appearance: none;
            -webkit-appearance: none;
        }

        select.filter-control:focus,
        input.filter-control:focus {
            outline: none;
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap input {
            justify-content: flex-start;
            padding-left: 34px;
            cursor: text;
        }

        .search-icon {
            position: absolute;
            top: 50%;
            left: 11px;
            transform: translateY(-50%);
            display: inline-flex;
            color: var(--soft);
            pointer-events: none;
        }

        .search-icon svg {
            width: 14px;
            height: 14px;
        }

        .advanced-box {
            display: none;
            padding: 12px 14px;
            margin: -4px 0 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
        }

        .advanced-box.show {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .advanced-box label {
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
        }

        .advanced-box select.filter-control {
            width: auto;
            min-width: 200px;
        }

        /* TABLE */
        .table-panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #f9fafc;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            padding: 13px 14px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        td {
            padding: 13px 14px;
            border-top: 1px solid #edf0f5;
            color: #334155;
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafbff;
        }

        .number-cell {
            width: 52px;
            text-align: center;
            color: var(--soft);
            font-weight: 600;
        }

        .candidate {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 190px;
        }

        .candidate-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 800;
        }

        .candidate-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .candidate-institution {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .candidate-code {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .level-badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #d7e4ff;
            border-radius: 6px;
            background: #f4f8ff;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 700;
        }

        .major {
            margin-top: 5px;
            color: #334155;
            font-size: 10px;
            font-weight: 500;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge i {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            display: inline-block;
        }

        .status-waiting {
            background: #fff3df;
            color: var(--orange);
        }

        .status-scheduled {
            background: #eaf1ff;
            color: var(--blue2);
        }

        .status-confirmed {
            background: #e9f8ef;
            color: var(--green);
        }

        .schedule-detail {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 5px;
            color: var(--muted);
            font-size: 9px;
        }

        .schedule-detail svg {
            width: 11px;
            height: 11px;
            flex-shrink: 0;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 30px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: #334155;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .action-button svg {
            width: 13px;
            height: 13px;
        }

        .action-button:hover {
            background: #f5f7fb;
        }

        .action-button.primary {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .action-button.primary:hover {
            background: var(--blue-hover);
        }

        .empty-state {
            padding: 36px 16px;
            color: var(--soft);
            text-align: center;
            font-size: 11px;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 16px;
            border-top: 1px solid #edf0f5;
            color: var(--muted);
            font-size: 10px;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 8px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: #334155;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination-links a:hover {
            background: #f5f7fb;
        }

        .pagination-links .current {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        /* ================= LAYAR SEDANG ================= */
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

            .summary-grid {
                grid-template-columns: 1fr 1fr;
            }

            .summary-card.primary {
                grid-column: span 2;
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

            .content {
                padding: 16px 14px 30px;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .summary-card.primary {
                grid-column: auto;
            }

            .filter-row {
                grid-template-columns: 1fr 1fr;
            }

            .search-wrap {
                grid-column: span 2;
            }

            .category-count {
                width: 100%;
                margin-left: 0;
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
        'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'users'     => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20v-1a6.5 6.5 0 0 1 13 0v1"></path><path d="M16 5.5a3 3 0 0 1 0 5.5M18.5 20v-1a5 5 0 0 0-3-4.6"></path>',
        'doc'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
        'badge'     => '<circle cx="12" cy="9" r="5"></circle><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"></path>',
        'history'   => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5M12 7v5l3 2"></path>',
        'help'      => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell'      => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
        'info'      => '<circle cx="12" cy="12" r="9"></circle><path d="M12 16v-4M12 8h.01"></path>',
        'user'      => '<circle cx="12" cy="8" r="3.5"></circle><path d="M5 20v-1a7 7 0 0 1 14 0v1"></path>',
        'clock'     => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
        'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M3 10h18M8 3v4M16 3v4"></path>',
        'filter'    => '<path d="M3 5h18M6 12h12M10 19h4"></path>',
        'search'    => '<circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path>',
        'eye'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="2.5"></circle>',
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

    $jumlahSemua = (int) $totalSiapWawancara;
    $jumlahSmkTab = isset($jumlahSmk) ? (int) $jumlahSmk : null;
    $jumlahMahasiswaTab = isset($jumlahMahasiswa) ? (int) $jumlahMahasiswa : null;

    $urlFilter = function (array $tambahan = []) {
        return route('admin-upt.wawancara', array_merge(
            request()->query(),
            $tambahan
        ));
    };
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
                        <div class="user-role">{{ $admin->unit_kerja ?? 'UPT TIKP' }}</div>
                    </div>
                    <div class="avatar">{{ $inisial ?: 'TU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <section class="page-heading">
                <h1>Seleksi Wawancara - UPT TIKP</h1>
                <p>Kelola jadwal wawancara tatap muka/offline kandidat yang telah lolos verifikasi administrasi penempatan UPT TIKP.</p>
            </section>

            <section class="info-box">
                <span class="info-icon">{!! $svg('info') !!}</span>
                <div>
                    <strong>Ketentuan Wawancara UPT TIKP:</strong>
                    Wawancara diselenggarakan secara tatap muka (offline) di Kantor UPT TIKP,
                    Jl. Jagir Wonokromo No. 350, Surabaya. Ruang wawancara akan ditentukan
                    saat melapor ke petugas resepsionis di lokasi.
                </div>
            </section>

            <section class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">TOTAL SIAP WAWANCARA</div>
                    <div class="summary-value">
                        <strong>{{ $totalSiapWawancara }}</strong>
                        <span>Kandidat</span>
                    </div>
                    <div class="summary-note">Lolos verifikasi berkas UPT TIKP</div>
                    <div class="summary-icon">{!! $svg('user') !!}</div>
                </div>

                <div class="summary-card warning">
                    <div class="summary-label">BELUM DIJADWALKAN</div>
                    <div class="summary-value">
                        <strong>{{ $belumDijadwalkan }}</strong>
                        <span>Kandidat</span>
                    </div>
                    <div class="summary-note">&bull; Butuh tindakan segera</div>
                    <div class="summary-icon">{!! $svg('clock') !!}</div>
                </div>

                <div class="summary-card primary">
                    <div class="summary-label">JADWAL TERKONFIRMASI</div>
                    <div class="summary-value">
                        <strong>{{ $jadwalTerkonfirmasi }}</strong>
                        <span>Kandidat</span>
                    </div>
                    <div class="summary-note">Terjadwal pekan ini</div>
                    <div class="summary-icon">{!! $svg('calendar') !!}</div>
                </div>
            </section>

            <nav class="category-row" aria-label="Kategori kandidat">
                <a href="{{ $urlFilter(['jenjang' => 'SEMUA']) }}"
                   class="category-tab {{ ($jenjang ?? 'SEMUA') === 'SEMUA' ? 'active' : '' }}">
                    Semua Kandidat ({{ $jumlahSemua }})
                </a>

                <a href="{{ $urlFilter(['jenjang' => 'SMK']) }}"
                   class="category-tab {{ ($jenjang ?? '') === 'SMK' ? 'active' : '' }}">
                    Siswa SMK / Vokasi{{ !is_null($jumlahSmkTab) ? ' (' . $jumlahSmkTab . ')' : '' }}
                </a>

                <a href="{{ $urlFilter(['jenjang' => 'MAHASISWA']) }}"
                   class="category-tab {{ ($jenjang ?? '') === 'MAHASISWA' ? 'active' : '' }}">
                    Mahasiswa Perguruan Tinggi{{ !is_null($jumlahMahasiswaTab) ? ' (' . $jumlahMahasiswaTab . ')' : '' }}
                </a>

                <span class="category-count">
                    Menampilkan {{ $daftarPeserta->total() }} Kandidat
                </span>
            </nav>

            <form action="{{ route('admin-upt.wawancara') }}" method="GET">
                <input type="hidden" name="jenjang" value="{{ $jenjang ?? 'SEMUA' }}">

                <div class="filter-row">
                    <select name="status" class="filter-control" onchange="this.form.submit()">
                        <option value="SEMUA" @selected(($status ?? 'SEMUA') === 'SEMUA')>
                            Semua Status
                        </option>
                        <option value="MENUNGGU_JADWAL" @selected(($status ?? '') === 'MENUNGGU_JADWAL')>
                            Menunggu Jadwal
                        </option>
                        <option value="SUDAH_TERJADWAL" @selected(($status ?? '') === 'SUDAH_TERJADWAL')>
                            Sudah Terjadwal
                        </option>
                    </select>

                    <button
                        type="button"
                        class="filter-control"
                        onclick="document.getElementById('advanced-filter').classList.toggle('show')"
                    >
                        {!! $svg('filter') !!} Filter Lanjutan
                    </button>

                    <div class="search-wrap">
                        <span class="search-icon">{!! $svg('search') !!}</span>
                        <input type="search"
                               name="cari"
                               value="{{ $cari ?? '' }}"
                               class="filter-control"
                               placeholder="Cari nama atau asal sekolah/kampus...">
                    </div>
                </div>

                <div id="advanced-filter" class="advanced-box">
                    <label for="periode_filter">Periode Magang:</label>
                    <select name="periode" id="periode_filter" class="filter-control" onchange="this.form.submit()">
                        <option value="SEMUA" @selected($periodeId === null)>
                            Semua Periode
                        </option>
                        @foreach ($daftarPeriode as $periode)
                            <option value="{{ $periode->id_periode }}"
                                @selected($periodeId !== null && (int) $periodeId === (int) $periode->id_periode)>
                                {{ $periode->nama_periode }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            <section class="table-panel">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th class="number-cell">NO</th>
                                <th>NAMA KANDIDAT &amp; INSTITUSI</th>
                                <th>JENJANG &amp; JURUSAN</th>
                                <th>TANGGAL &amp; STATUS WAWANCARA</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPeserta as $index => $pengajuan)
                                @php
                                    $peserta = $pengajuan->peserta;
                                    $jadwal = $pengajuan->jadwalWawancara->first();

                                    $nama = $peserta->nama ?? '-';
                                    $inisialPeserta = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $jenjangRaw = strtoupper((string) ($peserta->jenjang_pendidikan ?? ''));
                                    $jenjangLabel = match ($jenjangRaw) {
                                        'MAHASISWA' => 'Strata 1 (S1)',
                                        'SMK'       => 'SMK / Vokasi',
                                        default     => $peserta->jenjang_pendidikan ?? 'SMK / Vokasi',
                                    };

                                    $waktuFormatted = $jadwal?->waktu
                                        ? substr((string) $jadwal->waktu, 0, 5) . ' WIB'
                                        : '-';
                                @endphp

                                <tr>
                                    <td class="number-cell">
                                        {{ $daftarPeserta->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="candidate">
                                            <div class="candidate-avatar">{{ $inisialPeserta ?: 'P' }}</div>
                                            <div>
                                                <div class="candidate-name">{{ $nama }}</div>
                                                <div class="candidate-institution">
                                                    {{ $peserta->nama_instansi ?? '-' }}
                                                </div>
                                                <div class="candidate-code">
                                                    {{ $peserta->nomor_induk ?? '' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="level-badge">{{ $jenjangLabel }}</span>
                                        <div class="major">{{ $peserta->jurusan ?? '-' }}</div>
                                    </td>

                                    <td>
                                        @if ($jadwal)
                                            @if ($jadwal->status_kehadiran === 'Terkonfirmasi')
                                                <span class="status-badge status-confirmed">
                                                    <i></i> Sudah Terkonfirmasi
                                                </span>
                                            @else
                                                <span class="status-badge status-scheduled">
                                                    <i></i> Sudah Terjadwal
                                                </span>
                                            @endif

                                            <div class="schedule-detail">
                                                {!! $svg('clock') !!}
                                                {{ $jadwal->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }},
                                                {{ $waktuFormatted }}
                                            </div>
                                        @else
                                            <span class="status-badge status-waiting">
                                                <i></i> Menunggu Jadwal
                                            </span>
                                            <div class="schedule-detail">Belum dialokasikan jadwal</div>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($jadwal)
                                            <a href="{{ route('admin-upt.wawancara.detail', $pengajuan->id_pengajuan) }}"
                                               class="action-button">
                                                {!! $svg('eye') !!} Lihat Detail
                                            </a>
                                        @else
                                            <a href="{{ route('admin-upt.wawancara.atur-jadwal', $pengajuan->id_pengajuan) }}"
                                               class="action-button primary">
                                                {!! $svg('calendar') !!} Atur Jadwal
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            Belum ada kandidat yang sesuai dengan filter.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($daftarPeserta->hasPages())
                    <div class="pagination">
                        <span>
                            Menampilkan {{ $daftarPeserta->firstItem() ?? 0 }} &ndash; {{ $daftarPeserta->lastItem() ?? 0 }}
                            dari {{ $daftarPeserta->total() }} data wawancara UPT TIKP
                        </span>

                        <div class="pagination-links">
                            @if ($daftarPeserta->onFirstPage())
                                <span>&lsaquo;</span>
                            @else
                                <a href="{{ $daftarPeserta->previousPageUrl() }}">&lsaquo;</a>
                            @endif

                            <span class="current">{{ $daftarPeserta->currentPage() }}</span>

                            @if ($daftarPeserta->hasMorePages())
                                <a href="{{ $daftarPeserta->nextPageUrl() }}">&rsaquo;</a>
                            @else
                                <span>&rsaquo;</span>
                            @endif
                        </div>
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

    // Submit otomatis pencarian saat Enter atau ubah nilai
    document.querySelectorAll('.filter-row input[type="search"]').forEach(function (input) {
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                input.form.submit();
            }
        });
        input.addEventListener('change', function () {
            input.form.submit();
        });
    });
</script>
</body>
</html>