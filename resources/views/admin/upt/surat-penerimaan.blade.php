<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Penetapan Hasil &amp; Surat Penerimaan | Admin UPT TIKP</title>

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
            --orange: #ea580c;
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
            line-height: 1.35;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            color: var(--muted);
            font-size: 10px;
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
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .flash-success {
            padding: 11px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 11px;
            font-weight: 600;
        }

        .flash-warning {
            padding: 11px 14px;
            border: 1px solid #fcd9a6;
            border-radius: 8px;
            background: #fff7e6;
            color: #854d0e;
            font-size: 11px;
            font-weight: 600;
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .summary-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.05);
        }

        .summary-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .summary-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.35;
        }

        .summary-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .summary-icon svg {
            width: 16px;
            height: 16px;
        }

        .summary-card.green .summary-icon {
            color: var(--green);
        }

        .summary-card.red .summary-icon {
            color: var(--red);
        }

        .summary-metric {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 6px;
            margin: 10px 0 8px;
        }

        .summary-value {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--text);
        }

        .summary-unit {
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
        }

        .summary-submetric {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: 4px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
        }

        .summary-submetric span {
            font-size: 10px;
            font-weight: 500;
            color: var(--soft);
        }

        .summary-note {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.4;
            color: var(--blue2);
        }

        .summary-note svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .summary-card.green .summary-note {
            color: var(--green);
        }

        .summary-card.red .summary-note {
            color: var(--red);
        }

        .summary-card.orange .summary-note {
            color: var(--orange);
        }

        /* FILTER BAR */
        .filter-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .filter-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pills {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 30px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: white;
            color: #475569;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.15s;
        }

        .pill:hover {
            border-color: #bfd4fa;
            background: #f4f8ff;
            color: var(--blue2);
        }

        .pill.active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
            font-weight: 700;
        }

        .pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #16a34a;
            flex-shrink: 0;
        }

        .pill.active .pill-dot {
            background: #bbf7d0;
        }

        .filter-hint {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--soft);
            font-size: 10px;
            font-weight: 500;
        }

        .filter-hint svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .filter-controls {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 230px auto;
            gap: 10px;
            align-items: center;
        }

        .search-box {
            position: relative;
            min-width: 0;
        }

        .search-box input {
            width: 100%;
            height: 38px;
            padding: 0 14px 0 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: white;
            color: var(--text);
            font-size: 11px;
        }

        .search-box input::placeholder {
            color: var(--soft);
        }

        .search-box input:focus,
        .select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .search-box svg {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            color: var(--soft);
            pointer-events: none;
        }

        .select {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 11px;
            cursor: pointer;
        }

        .filter-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 38px;
            padding: 0 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--blue2);
            color: white;
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn-light {
            border-color: var(--border);
            background: white;
            color: #475569;
        }

        .btn-light:hover {
            background: #f5f7fb;
        }

        /* TABLE PANEL */
        .panel {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.05);
            overflow: hidden;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 960px;
            border-collapse: collapse;
        }

        thead {
            background: #f8faff;
        }

        th {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            color: var(--soft);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.45px;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            border-top: 1px solid #edf0f5;
            color: #475569;
            font-size: 10px;
            line-height: 1.5;
            vertical-align: middle;
        }

        tbody tr:first-child td {
            border-top: 0;
        }

        tbody tr:hover {
            background: #fbfcff;
        }

        .col-no {
            color: var(--soft);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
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
            background: #eef2f7;
            color: #475569;
            font-size: 10px;
            font-weight: 700;
        }

        .person-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .person-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .choice-tag {
            display: inline-flex;
            align-items: center;
            padding: 1px 6px;
            border-radius: 4px;
            border: 1px solid #d7e4ff;
            background: #f4f8ff;
            color: var(--blue2);
            font-size: 8px;
            font-weight: 700;
        }

        .person-inst {
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .person-reg {
            margin-top: 2px;
            color: #2563eb;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .jenjang-title {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .jenjang-sub {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
            line-height: 1.4;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.2px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .badge svg {
            width: 10px;
            height: 10px;
            flex-shrink: 0;
        }

        .badge-green {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #15803d;
        }

        .badge-red {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #dc2626;
        }

        .badge-orange {
            border: 1px solid #fed7aa;
            background: #fff7ed;
            color: #c2410c;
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

        .periode-main {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .periode-note {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
            font-style: italic;
            line-height: 1.45;
            max-width: 215px;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 28px;
            padding: 0 11px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.15s;
        }

        .action-link svg {
            width: 11px;
            height: 11px;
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
            border-color: #bfd4fa;
            background: #f8faff;
            color: var(--blue2);
        }

        .empty-state {
            padding: 46px 20px;
            color: var(--soft);
            text-align: center;
        }

        .empty-state svg {
            width: 34px;
            height: 34px;
            margin-bottom: 10px;
            color: #aab4c5;
        }

        .empty-state h3 {
            margin: 0 0 5px;
            color: #475569;
            font-size: 12px;
        }

        .empty-state p {
            margin: 0;
            font-size: 10px;
            line-height: 1.6;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 13px 18px;
            border-top: 1px solid #edf0f5;
            background: white;
            color: var(--soft);
            font-size: 10px;
        }

        .pagination {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 26px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: #475569;
            font-size: 10px;
            font-weight: 600;
        }

        .page-btn:hover:not(.disabled):not(.active) {
            border-color: #bfd4fa;
            color: var(--blue2);
        }

        .page-btn.active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
            font-weight: 700;
        }

        .page-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* ================= LAYAR SEDANG ================= */
        @media (max-width: 1150px) {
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
        @media (max-width: 680px) {
            .filter-controls {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                justify-content: flex-end;
            }
        }

        @media (max-width: 640px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .summary-value {
                font-size: 22px;
            }

            .page-heading h1 {
                font-size: 19px;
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
        'check'       => '<path d="m5 12 4 4L19 6"/>',
        'x'           => '<path d="m18 6-12 12M6 6l12 12"/>',
        'file'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
        'calendar'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'info'        => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'eye'         => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'arrow-right' => '<path d="M5 12h14M13 5l7 7-7 7"/>',
        'chev-left'   => '<path d="m15 18-6-6 6-6"/>',
        'chev-right'  => '<path d="m9 18 6-6-6-6"/>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $namaAdmin = $admin->nama ?? 'Admin UPT TIKP';
    $inisialAdmin = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $kategoriAktif = request('kategori', 'SEMUA');
    $jenjangAktif = request('jenjang', 'SEMUA');

    $linkKategori = fn (string $nilai) => route('admin-upt.surat-penerimaan', array_filter([
        'kategori' => $nilai === 'SEMUA' ? null : $nilai,
        'jenjang'  => $jenjangAktif !== 'SEMUA' ? $jenjangAktif : null,
        'cari'     => request('cari') ?: null,
    ]));

    $formatJenjang = fn (?string $nilai) => match (strtoupper((string) $nilai)) {
        'MAHASISWA', 'S1' => 'S1 Sarjana',
        'SMK'             => 'SMK',
        default           => ($nilai ?: '-'),
    };

    $jumlahAntre = isset($totalAntreSurat)
        ? (int) $totalAntreSurat
        : max(0, (int) $totalDisetujui - (int) $totalDokumenAktif);

    $labelPeriodeRingkasan = $periodeAktifLabel ?? ($daftarPeserta->first()?->periode->nama_periode ?? 'Periode Aktif');

    $isPaginator = method_exists($daftarPeserta, 'currentPage');
    $totalDataTampil = $isPaginator ? $daftarPeserta->total() : $daftarPeserta->count();
    $fromData = $isPaginator
        ? ($daftarPeserta->firstItem() ?? 0)
        : ($daftarPeserta->count() > 0 ? 1 : 0);
    $toData = $isPaginator
        ? ($daftarPeserta->lastItem() ?? 0)
        : $daftarPeserta->count();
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
            <a href="{{ route('admin-upt.surat-penerimaan') }}" class="nav-link active" aria-current="page">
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
                    <div class="avatar">{{ $inisialAdmin ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            {{-- JUDUL HALAMAN --}}
            <section class="page-heading">
                <h1>Penetapan Hasil &amp; Surat Penerimaan</h1>
                <p>
                    Kelola penerbitan surat penerimaan resmi bagi peserta magang yang dinyatakan diterima.
                </p>
            </section>

            @if (session('success'))
                <div class="flash-success" role="status" aria-live="polite">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="flash-warning" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            {{-- 4 KARTU RINGKASAN --}}
            <section class="summary-grid">

                <article class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Total Diproses Pimpinan</span>
                        <span class="summary-icon">{!! $svg('users') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalDiprosesPimpinan, 0, ',', '.') }}</span>
                        <span class="summary-unit">Kandidat</span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('calendar') !!} {{ $labelPeriodeRingkasan }}
                    </div>
                </article>

                <article class="summary-card green">
                    <div class="summary-top">
                        <span class="summary-label">Disetujui / ACC Kepala Dinas</span>
                        <span class="summary-icon">{!! $svg('check') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalDisetujui, 0, ',', '.') }}</span>
                        <span class="summary-unit">Kandidat</span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('check') !!} Siap Diterbitkan Surat
                    </div>
                </article>

                <article class="summary-card red">
                    <div class="summary-top">
                        <span class="summary-label">Ditolak Pimpinan</span>
                        <span class="summary-icon">{!! $svg('x') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalDitolak, 0, ',', '.') }}</span>
                        <span class="summary-unit">Kandidat</span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('x') !!} Kuota Penuh / Diskualifikasi
                    </div>
                </article>

                <article class="summary-card orange">
                    <div class="summary-top">
                        <span class="summary-label">Dokumen Penerbitan Aktif</span>
                        <span class="summary-icon">{!! $svg('file') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalDokumenAktif, 0, ',', '.') }}</span>
                        <span class="summary-unit">Terbit</span>
                        <span class="summary-submetric">
                            {{ number_format($jumlahAntre, 0, ',', '.') }} <span>Antre</span>
                        </span>
                    </div>
                    <div class="summary-note">
                        {!! $svg('info') !!} {{ number_format($totalPerluSurat, 0, ',', '.') }} Menunggu Surat
                    </div>
                </article>

            </section>

            {{-- PILL FILTER & SEARCH --}}
            <section class="filter-section">
                <div class="filter-top-row">
                    <div class="pills" role="tablist" aria-label="Filter kategori surat penerimaan">
                        <a href="{{ $linkKategori('SEMUA') }}"
                           class="pill {{ $kategoriAktif === 'SEMUA' ? 'active' : '' }}">
                            Semua ({{ $totalDiprosesPimpinan }})
                        </a>

                        <a href="{{ $linkKategori('DISETUJUI') }}"
                           class="pill {{ $kategoriAktif === 'DISETUJUI' ? 'active' : '' }}">
                            Disetujui / ACC ({{ $totalDisetujui }})
                        </a>

                        <a href="{{ $linkKategori('PERLU_SURAT') }}"
                           class="pill {{ $kategoriAktif === 'PERLU_SURAT' ? 'active' : '' }}">
                            <i class="pill-dot" aria-hidden="true"></i>
                            Perlu Surat Segera ({{ $totalPerluSurat }})
                        </a>

                        <a href="{{ $linkKategori('DITOLAK') }}"
                           class="pill {{ $kategoriAktif === 'DITOLAK' ? 'active' : '' }}">
                            Ditolak ({{ $totalDitolak }})
                        </a>
                    </div>

                    <div class="filter-hint">
                        {!! $svg('info') !!}
                        <span>Pilih Kelola Dokumen untuk menerbitkan surat penerimaan</span>
                    </div>
                </div>

                <form action="{{ route('admin-upt.surat-penerimaan') }}"
                      method="GET"
                      class="filter-controls">
                    @if ($kategoriAktif !== 'SEMUA')
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif

                    <div class="search-box">
                        {!! $svg('search') !!}
                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Cari nama kandidat, institusi, atau nomor registrasi..."
                            aria-label="Cari nama kandidat, institusi, atau nomor registrasi"
                        >
                    </div>

                    <select name="jenjang" class="select" aria-label="Filter Jenjang Pendidikan">
                        <option value="SEMUA" {{ $jenjangAktif === 'SEMUA' ? 'selected' : '' }}>
                            Semua Jenjang Pendidikan
                        </option>
                        <option value="MAHASISWA" {{ $jenjangAktif === 'MAHASISWA' ? 'selected' : '' }}>
                            S1 Sarjana
                        </option>
                        <option value="SMK" {{ $jenjangAktif === 'SMK' ? 'selected' : '' }}>
                            SMK
                        </option>
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            {!! $svg('search') !!} Cari
                        </button>

                        @if (request('cari') || $jenjangAktif !== 'SEMUA' || $kategoriAktif !== 'SEMUA')
                            <a href="{{ route('admin-upt.surat-penerimaan') }}" class="btn btn-light">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- TABEL DAFTAR KANDIDAT --}}
            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>KANDIDAT &amp; INSTITUSI</th>
                                <th>JENJANG &amp; JURUSAN</th>
                                <th>HASIL SELEKSI</th>
                                <th>PERIODE MAGANG / KETERANGAN</th>
                                <th>STATUS DOKUMEN</th>
                                <th>AKSI ADMINISTRASI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPeserta as $index => $pengajuan)
                                @php
                                    $peserta = $pengajuan->peserta;
                                    $hasil = $pengajuan->hasilSeleksi;
                                    $surat = $pengajuan->suratPenerimaan;

                                    $nama = $peserta->nama ?? 'Nama tidak tersedia';
                                    $inisialPeserta = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $diterima = $hasil?->status === 'Diterima';
                                    $ditolak = $hasil?->status === 'Ditolak';
                                    $hasilDiterima = $diterima;

                                    $jadwalTerjadwal = collect($pengajuan->jadwalWawancara)
                                        ->contains(fn ($jadwal) => $jadwal->status_pelaksanaan === 'Dijadwalkan');

                                    $noUrut = $isPaginator
                                        ? ($daftarPeserta->firstItem() + $index)
                                        : ($index + 1);

                                    $kodeRegistrasi = $pengajuan->nomor_registrasi
                                        ?? $pengajuan->kode_registrasi
                                        ?? ('REG-' . str_pad((string) ($pengajuan->id_pengajuan ?? $noUrut), 4, '0', STR_PAD_LEFT));

                                    $pilihanKe = $pengajuan->pilihan_ke ?? $pengajuan->urutan_pilihan ?? null;

                                    $mulai = $pengajuan->tanggal_mulai ?? ($pengajuan->periode->tanggal_mulai ?? null);
                                    $selesai = $pengajuan->tanggal_selesai ?? ($pengajuan->periode->tanggal_selesai ?? null);

                                    $teksPeriode = $pengajuan->periode->nama_periode ?? '-';
                                    if ($mulai && $selesai) {
                                        $cMulai = \Carbon\Carbon::parse($mulai);
                                        $cSelesai = \Carbon\Carbon::parse($selesai);
                                        $bulan = max(1, (int) round($cMulai->floatDiffInMonths($cSelesai)));
                                        $teksPeriode = $cMulai->translatedFormat('M Y') . ' - ' . $cSelesai->translatedFormat('M Y') . ' (' . $bulan . ' Bulan)';
                                    }

                                    $catatanHasil = $hasil->catatan
                                        ?? $hasil->keterangan
                                        ?? ($diterima
                                            ? ($surat ? 'Surat penerimaan sudah terbit.' : 'Siap terbitkan surat penerimaan.')
                                            : ($ditolak ? 'Penetapan tidak diterima pada periode ini.' : 'Menunggu penetapan hasil seleksi.'));
                                @endphp

                                <tr>
                                    <td class="col-no">{{ str_pad((string) $noUrut, 2, '0', STR_PAD_LEFT) }}</td>

                                    <td>
                                        <div class="person">
                                            <div class="person-avatar">{{ $inisialPeserta ?: 'P' }}</div>
                                            <div>
                                                <div class="person-name-row">
                                                    <span class="person-name">{{ $nama }}</span>
                                                    @if ($pilihanKe)
                                                        <span class="choice-tag">Pilihan {{ $pilihanKe }}</span>
                                                    @endif
                                                </div>
                                                <div class="person-inst">
                                                    {{ $peserta->nama_instansi ?? 'Instansi tidak tersedia' }}
                                                </div>
                                                <div class="person-reg">{{ $kodeRegistrasi }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="jenjang-title">
                                            {{ $formatJenjang($peserta->jenjang_pendidikan ?? '-') }}
                                        </div>
                                        <div class="jenjang-sub">
                                            {{ $peserta->jurusan ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($diterima)
                                            <span class="badge badge-green">
                                                {!! $svg('check') !!} DITERIMA
                                            </span>
                                        @elseif ($ditolak)
                                            <span class="badge badge-red">
                                                {!! $svg('x') !!} DITOLAK
                                            </span>
                                        @else
                                            <span class="badge badge-orange">
                                                MENUNGGU PENETAPAN
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="periode-main">{{ $teksPeriode }}</div>
                                        <div class="periode-note">&ldquo;{{ $catatanHasil }}&rdquo;</div>
                                    </td>

                                    <td>
                                        @if ($surat)
                                            <span class="badge badge-blue">Surat Penerimaan Terbit</span>
                                        @elseif ($diterima)
                                            <span class="badge badge-orange">Belum Diterbitkan</span>
                                        @elseif ($ditolak)
                                            <span class="badge badge-gray">Tidak Diperlukan</span>
                                        @else
                                            <span class="badge badge-gray">Menunggu Keputusan</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($hasilDiterima)
                                            @if ($surat)
                                                <a href="{{ route('admin-upt.surat-penerimaan.create', $pengajuan->id_pengajuan) }}"
                                                   class="action-link action-outline">
                                                    {!! $svg('eye') !!} Lihat Dokumen
                                                </a>
                                            @else
                                                <a href="{{ route('admin-upt.surat-penerimaan.create', $pengajuan->id_pengajuan) }}"
                                                   class="action-link action-primary">
                                                    Kelola Dokumen {!! $svg('arrow-right') !!}
                                                </a>
                                            @endif
                                        @elseif ($ditolak)
                                            <a href="{{ route('admin-upt.surat-penerimaan.create', $pengajuan->id_pengajuan) }}"
                                               class="action-link action-outline">
                                                {!! $svg('info') !!} Detail Catatan
                                            </a>
                                        @elseif ($jadwalTerjadwal)
                                                <a href="{{ route('admin-upt.surat-penerimaan.create', $pengajuan->id_pengajuan) }}"
                                                   class="action-link action-primary">
                                                    Kelola Dokumen {!! $svg('arrow-right') !!}
                                                </a>
                                        @else
                                            <span class="badge badge-gray">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            {!! $svg('file') !!}
                                            <h3>Belum Ada Data Surat Penerimaan</h3>
                                            <p>
                                                Belum terdapat pengajuan UPT TIKP yang sesuai dengan kategori
                                                atau filter yang dipilih.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER & PAGINATION --}}
                <div class="table-footer">
                    <span>
                        Menampilkan {{ $fromData }}&ndash;{{ $toData }} dari {{ number_format($totalDataTampil, 0, ',', '.') }} surat penerimaan
                    </span>

                    @if ($isPaginator && $daftarPeserta->hasPages())
                        @php
                            $current = $daftarPeserta->currentPage();
                            $last = $daftarPeserta->lastPage();
                        @endphp
                        <nav class="pagination" aria-label="Navigasi halaman">
                            <a href="{{ $daftarPeserta->previousPageUrl() ?: '#' }}"
                               class="page-btn {{ $daftarPeserta->onFirstPage() ? 'disabled' : '' }}"
                               aria-label="Halaman sebelumnya">
                                {!! $svg('chev-left') !!}
                            </a>

                            @for ($p = 1; $p <= $last; $p++)
                                @if ($p === 1 || $p === $last || ($p >= $current - 1 && $p <= $current + 1))
                                    <a href="{{ $daftarPeserta->url($p) }}"
                                       class="page-btn {{ $p === $current ? 'active' : '' }}">
                                        {{ $p }}
                                    </a>
                                @elseif ($p === $current - 2 || $p === $current + 2)
                                    <span class="page-btn disabled">&hellip;</span>
                                @endif
                            @endfor

                            <a href="{{ $daftarPeserta->nextPageUrl() ?: '#' }}"
                               class="page-btn {{ !$daftarPeserta->hasMorePages() ? 'disabled' : '' }}"
                               aria-label="Halaman berikutnya">
                                {!! $svg('chev-right') !!}
                            </a>
                        </nav>
                    @endif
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
</script>

</body>
</html>