<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Riwayat Penerbitan Dokumen Magang | Admin UPT TIKP</title>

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
        input,
        select {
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
            min-width: 0;
            margin: 0 auto;
            padding: 24px 28px 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            min-width: 0;
            max-width: 100%;
        }

        .page-heading-copy {
            flex: 1 1 320px;
            min-width: 0;
            max-width: 100%;
        }

        .archive-pill {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            max-width: 100%;
            margin-bottom: 8px;
            padding: 5px 11px;
            border-radius: 99px;
            border: 1px solid #d7e4ff;
            background: #f8fbff;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            line-height: 1.35;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .archive-pill .dot {
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--blue2);
        }

        .page-heading h1 {
            margin: 0 0 5px;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.25;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .page-heading p {
            margin: 0;
            max-width: 680px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .header-tools {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            min-width: 0;
            max-width: 100%;
        }

        .period-select-form {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            min-width: 0;
            max-width: 100%;
        }

        .select {
            height: 34px;
            min-width: 165px;
            max-width: 100%;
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
            font-weight: 600;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .select:focus,
        .search-box input:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 34px;
            max-width: 100%;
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

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            min-width: 0;
        }

        .summary-card {
            min-width: 0;
            padding: 16px 18px;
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
            margin-bottom: 10px;
        }

        .summary-label-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            min-width: 0;
        }

        .summary-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            line-height: 1.4;
        }

        .summary-tag {
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .summary-tag.blue {
            background: #eaf1ff;
            color: var(--blue2);
        }

        .summary-tag.green {
            background: #f0fdf4;
            color: var(--green);
        }

        .summary-tag.red {
            background: #fde8e8;
            color: var(--red);
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue2);
            flex-shrink: 0;
        }

        .summary-icon svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .summary-card.green .summary-icon {
            background: #f0fdf4;
            color: var(--green);
        }

        .summary-card.red .summary-icon {
            background: #fef2f2;
            color: var(--red);
        }

        .summary-metric {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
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

        .summary-note {
            color: var(--soft);
            font-size: 10px;
            line-height: 1.45;
        }

        /* PANEL */
        .panel {
            min-width: 0;
            max-width: 100%;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
            overflow: hidden;
        }

        .filter-area {
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            min-width: 0;
        }

        .search-box {
            position: relative;
            flex: 1 1 200px;
            min-width: 0;
            max-width: 100%;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            height: 34px;
            padding: 0 12px 0 34px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-size: 11px;
            color: var(--text);
            background: #fafbfe;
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

        .filter-form .select {
            min-width: 0;
            flex: 1 1 150px;
            font-weight: 500;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 960px;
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
            padding: 13px 14px;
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
            min-width: 200px;
        }

        .person-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
        }

        .person-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .person-sub {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
        }

        .person-sub svg {
            width: 11px;
            height: 11px;
            color: var(--soft);
            flex-shrink: 0;
        }

        .institution {
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .sub-text {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .doc-title {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 700;
        }

        .doc-title svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .doc-title.accepted {
            color: var(--blue2);
        }

        .doc-title.rejected {
            color: var(--red);
        }

        .doc-num {
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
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

        .action-doc {
            border: 1px solid #d7e4ff;
            background: #f1f5fb;
            color: var(--blue2);
        }

        .action-doc:hover {
            background: #e3ecfb;
        }

        .action-detail {
            border: 1px solid var(--border);
            background: white;
            color: #475569;
        }

        .action-detail:hover {
            background: #f5f7fb;
        }

        .action-muted {
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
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

        /* TABLE FOOTER */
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

        .footer-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 26px;
            padding: 0 6px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
        }

        .pagination a:hover {
            border-color: var(--blue2);
            color: var(--blue2);
        }

        .pagination .active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .pagination .disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .show-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 26px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: #334155;
            font-size: 10px;
            font-weight: 600;
        }

        .show-all-btn:hover {
            background: #f5f7fb;
            border-color: var(--blue2);
            color: var(--blue2);
        }

        /* RETENTION CARD */
        .retention {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
            padding: 16px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .retention-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #eaf1ff;
            color: var(--blue2);
        }

        .retention-icon svg {
            width: 14px;
            height: 14px;
        }

        .retention h3 {
            margin: 0 0 3px;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .retention p {
            margin: 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.55;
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
                padding: 16px;
            }

            .page-heading {
                align-items: stretch;
                flex-direction: column;
                gap: 10px;
            }

            .page-heading-copy {
                flex: 0 0 auto;
            }

            .header-tools {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 8px;
            }

            .period-select-form {
                width: 100%;
            }

            .header-tools .select {
                flex: 1 1 auto;
                width: 100%;
                min-width: 0;
            }

            .header-tools .btn {
                width: 100%;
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
                grid-template-columns: 1fr;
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

            .filter-area {
                padding: 12px 14px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .search-box {
                flex: 0 0 auto;
                width: 100%;
                min-width: 0;
            }

            .filter-form .select {
                flex: 0 0 auto;
                width: 100%;
                min-width: 0;
            }

            .filter-form .btn {
                width: 100%;
            }

            .table-footer {
                flex-direction: column;
                align-items: flex-start;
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

    $inisial = collect(preg_split('/\s+/', trim($admin->nama ?? 'Admin UPT TIKP')))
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
        'close'     => '<path d="M18 6 6 18M6 6l12 12"></path>',
        'search'    => '<circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>',
        'file'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path>',
        'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"></path>',
        'archive'   => '<rect x="3" y="4" width="18" height="4" rx="1"></rect><path d="M5 8v12h14V8M10 12h4"></path>',
        'check'     => '<path d="M20 6 9 17l-5-5"></path>',
        'xcircle'   => '<circle cx="12" cy="12" r="9"></circle><path d="m15 9-6 6M9 9l6 6"></path>',
        'building'  => '<rect x="5" y="3" width="14" height="18" rx="1.5"></rect><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2"></path>',
        'eye'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle>',
        'list'      => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $filterQuery = request()->query();
    $exportUrl = route('admin-upt.riwayat.export', $filterQuery);
    $showAllUrl = route('admin-upt.riwayat', array_merge($filterQuery, ['semua' => 1]));

    $periodeTerpilih = collect($daftarPeriode ?? [])
        ->firstWhere('id_periode', request('periode'));
    $labelPeriodeAktif = $periodeTerpilih->nama_periode ?? ($periodeAktif->nama_periode ?? 'Periode Jul – Des 2026');

    $formatJenjang = fn ($nilai) => match (strtoupper((string) $nilai)) {
        'MAHASISWA', 'S1' => 'S1 Sarjana',
        'SMK'             => 'SMK',
        default           => ($nilai ?: '-'),
    };

    $formatTanggal = fn ($tanggal) => $tanggal
        ? \Carbon\Carbon::parse($tanggal)->translatedFormat('j M Y')
        : '-';
@endphp

<div class="app">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="sidebar" id="sidebar" aria-label="Sidebar navigasi">
        <div class="brand">
            <img class="brand-logo"
                 src="{{ asset('images/logo.png') }}"
                 alt="Logo Dinas Pendidikan Jawa Timur"
                 onerror="this.style.display='none'">
            <div>
                <div class="brand-title">Dindik Jatim</div>
                <div class="brand-sub">UPT TIKP</div>
            </div>
            <button type="button" class="close-btn" id="close-btn" aria-label="Tutup menu">
                {!! $svg('close') !!}
            </button>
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
            <a href="{{ route('admin-upt.sertifikat') }}" class="nav-link">
                {!! $svg('badge') !!} Penerbitan Sertifikat
            </a>
            <a href="{{ route('admin-upt.riwayat') }}" class="nav-link active" aria-current="page">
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
                        <div class="user-name">{{ $admin->nama ?? 'Admin UPT TIKP' }}</div>
                        <div class="user-role">{{ $admin->unit_kerja ?? 'UPT TIKP' }}</div>
                    </div>
                    <div class="avatar">{{ $inisial ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            {{-- HEADER HALAMAN --}}
            <section class="page-heading">
                <div class="page-heading-copy">
                    <div class="archive-pill">
                        <span class="dot"></span>
                        <span>Arsip Dokumen Resmi &bull; {{ strtoupper($labelPeriodeAktif) }}</span>
                    </div>

                    <h1>Riwayat Penerbitan Dokumen Magang</h1>

                    <p>
                        Rekapitulasi arsip legalitas surat penetapan kelulusan dan penolakan pelamar magang UPT TIKP
                        Dinas Pendidikan Provinsi Jawa Timur.
                    </p>
                </div>

                <div class="header-tools">
                    <form action="{{ route('admin-upt.riwayat') }}" method="GET" class="period-select-form">
                        <select name="periode" class="select" aria-label="Pilih Periode Arsip" onchange="this.form.submit()">
                            <option value="">{{ $labelPeriodeAktif }}</option>
                            @foreach ($daftarPeriode as $periode)
                                <option value="{{ $periode->id_periode }}"
                                    {{ request('periode') == $periode->id_periode ? 'selected' : '' }}>
                                    {{ $periode->nama_periode }}
                                </option>
                            @endforeach
                        </select>

                        @foreach (['cari', 'jenis_dokumen', 'jenjang'] as $filter)
                            @if (request($filter))
                                <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                            @endif
                        @endforeach
                    </form>

                    <a href="{{ $exportUrl }}" class="btn btn-primary">
                        {!! $svg('download') !!}
                        Ekspor Arsip (CSV/Excel)
                    </a>
                </div>
            </section>

            {{-- STATISTIK --}}
            <section class="summary-grid">

                <article class="summary-card">
                    <div class="summary-top">
                        <div class="summary-label-group">
                            <span class="summary-label">Total Dokumen Diproses</span>
                        </div>
                        <span class="summary-icon">{!! $svg('archive') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalDokumenDiproses, 0, ',', '.') }}</span>
                        <span class="summary-unit">Surat Resmi</span>
                    </div>
                    <div class="summary-note">Arsip lengkap tahun ajaran aktif</div>
                </article>

                <article class="summary-card green">
                    <div class="summary-top">
                        <div class="summary-label-group">
                            <span class="summary-label">Surat Penerimaan Diterbitkan</span>
                            <span class="summary-tag green">{{ number_format($totalSuratDiterbitkan, 0, ',', '.') }} Surat</span>
                        </div>
                        <span class="summary-icon">{!! $svg('check') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalSuratDiterbitkan, 0, ',', '.') }}</span>
                        <span class="summary-unit">Kandidat Lolos</span>
                    </div>
                    <div class="summary-note">Telah diterbitkan Surat Penerimaan</div>
                </article>

                <article class="summary-card red">
                    <div class="summary-top">
                        <div class="summary-label-group">
                            <span class="summary-label">Pengajuan Ditolak</span>
                            <span class="summary-tag red">{{ number_format($totalPengajuanDitolak, 0, ',', '.') }} Pengajuan</span>
                        </div>
                        <span class="summary-icon">{!! $svg('xcircle') !!}</span>
                    </div>
                    <div class="summary-metric">
                        <span class="summary-value">{{ number_format($totalPengajuanDitolak, 0, ',', '.') }}</span>
                        <span class="summary-unit">Kandidat Belum Lolos</span>
                    </div>
                    <div class="summary-note">Status penolakan dikirim lewat email</div>
                </article>

            </section>

            {{-- TABEL ARSIP --}}
            <section class="panel">

                {{-- FILTER TABEL --}}
                <div class="filter-area">
                    <form action="{{ route('admin-upt.riwayat') }}" method="GET"
                          class="filter-form">

                        @if (request('periode'))
                            <input type="hidden" name="periode" value="{{ request('periode') }}">
                        @endif

                        <div class="search-box">
                            {!! $svg('search') !!}
                            <input
                                type="text"
                                name="cari"
                                value="{{ request('cari') }}"
                                placeholder="Cari nama kandidat, institusi sekolah/kampus, atau nomor registrasi..."
                            >
                        </div>

                        <select name="jenis_dokumen" class="select" aria-label="Filter Jenis Dokumen">
                            <option value="">Semua Jenis Dokumen</option>
                            <option value="Surat Penerimaan Magang"
                                {{ request('jenis_dokumen') === 'Surat Penerimaan Magang' ? 'selected' : '' }}>
                                Surat Penerimaan Magang
                            </option>
                            <option value="Keputusan Penolakan"
                                {{ request('jenis_dokumen') === 'Keputusan Penolakan' ? 'selected' : '' }}>
                                Pemberitahuan Penolakan
                            </option>
                        </select>

                        <select name="jenjang" class="select" aria-label="Filter Jenjang">
                            <option value="">Semua Jenjang</option>
                            <option value="MAHASISWA"
                                {{ request('jenjang') === 'MAHASISWA' ? 'selected' : '' }}>
                                S1 Sarjana
                            </option>
                            <option value="SMK"
                                {{ request('jenjang') === 'SMK' ? 'selected' : '' }}>
                                SMK
                            </option>
                        </select>

                        @if (request('cari') || request('jenis_dokumen') || request('jenjang') || request('periode'))
                            <a href="{{ route('admin-upt.riwayat') }}" class="btn btn-light">
                                &circlearrowleft; Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- TABEL --}}
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA KANDIDAT &amp; INSTITUSI</th>
                                <th>JENJANG &amp; JURUSAN</th>
                                <th>JENIS &amp; NOMOR DOKUMEN</th>
                                <th>TANGGAL TERBIT</th>
                                <th>STATUS DAN AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarArsip as $index => $arsip)
                                @php
                                    $inisialPeserta = collect(
                                        preg_split('/\s+/', trim($arsip['nama']))
                                    )
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                    ->implode('');

                                    $nomorUrut = method_exists($daftarArsip, 'firstItem')
                                        ? ($daftarArsip->firstItem() + $index)
                                        : ($index + 1);

                                    $isDiterima = ($arsip['status'] ?? '') === 'Diterima';
                                @endphp

                                <tr>
                                    <td class="row-no">
                                        {{ $nomorUrut }}
                                    </td>

                                    <td>
                                        <div class="person">
                                            <div class="person-avatar">
                                                {{ $inisialPeserta ?: 'P' }}
                                            </div>
                                            <div>
                                                <div class="person-name">
                                                    {{ $arsip['nama'] }}
                                                </div>
                                                <div class="person-sub">
                                                    {!! $svg('building') !!}
                                                    <span>{{ $arsip['instansi'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="institution">
                                            {{ $formatJenjang($arsip['jenjang']) }}
                                        </div>
                                        <div class="sub-text">
                                            {{ $arsip['jurusan'] }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($isDiterima)
                                            <div class="doc-title accepted">
                                                {!! $svg('check') !!}
                                                <span>{{ $arsip['jenis_dokumen'] }}</span>
                                            </div>
                                        @else
                                            <div class="doc-title rejected">
                                                {!! $svg('xcircle') !!}
                                                <span>{{ $arsip['jenis_dokumen'] ?: 'Pemberitahuan Penolakan' }}</span>
                                            </div>
                                        @endif
                                        <div class="doc-num">
                                            No. {{ $arsip['nomor_dokumen'] }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $formatTanggal($arsip['tanggal_terbit']) }}
                                    </td>

                                    <td>
                                        @if (!empty($arsip['file_path']))
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($arsip['file_path']) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="action-link action-doc">
                                                {!! $svg('eye') !!}
                                                Lihat Dokumen
                                            </a>
                                        @elseif (!$isDiterima && !empty($arsip['id_pengajuan']))
                                            <a href="{{ url('/admin-upt/riwayat/'.$arsip['id_pengajuan']) }}"
                                               class="action-link action-detail">
                                                {!! $svg('list') !!}
                                                Lihat Detail
                                            </a>
                                        @else
                                            <span class="action-muted">
                                                Belum ada file
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            {!! $svg('file') !!}
                                            <h3>Belum Ada Arsip Dokumen</h3>
                                            <p>
                                                Belum terdapat arsip dokumen UPT TIKP
                                                yang sesuai dengan periode atau filter yang dipilih.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER TABEL --}}
                <div class="table-footer">
                    <span>
                        @if (method_exists($daftarArsip, 'total') && $daftarArsip->total() > 0)
                            Menampilkan {{ $daftarArsip->firstItem() }}–{{ $daftarArsip->lastItem() }} dari {{ number_format($daftarArsip->total(), 0, ',', '.') }} data arsip dokumen
                        @else
                            Menampilkan {{ $daftarArsip->count() }} data arsip dokumen
                        @endif
                    </span>

                    <div class="footer-right">
                        @if (method_exists($daftarArsip, 'hasPages') && $daftarArsip->hasPages())
                            <div class="pagination">
                                @if ($daftarArsip->onFirstPage())
                                    <span class="disabled">&lsaquo;</span>
                                @else
                                    <a href="{{ $daftarArsip->appends($filterQuery)->previousPageUrl() }}">&lsaquo;</a>
                                @endif

                                @foreach ($daftarArsip->getUrlRange(
                                    max(1, $daftarArsip->currentPage() - 2),
                                    min($daftarArsip->lastPage(), $daftarArsip->currentPage() + 2)
                                ) as $page => $url)
                                    @if ($page == $daftarArsip->currentPage())
                                        <span class="active">{{ $page }}</span>
                                    @else
                                        <a href="{{ $daftarArsip->appends($filterQuery)->url($page) }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($daftarArsip->hasMorePages())
                                    <a href="{{ $daftarArsip->appends($filterQuery)->nextPageUrl() }}">&rsaquo;</a>
                                @else
                                    <span class="disabled">&rsaquo;</span>
                                @endif
                            </div>
                        @endif

                        @if (!request('semua'))
                            <a href="{{ $showAllUrl }}" class="show-all-btn">
                                {!! $svg('list') !!}
                                Lihat Semua
                            </a>
                        @endif
                    </div>
                </div>

            </section>

            {{-- RETENSI DAN LEGALITAS --}}
            <section class="retention">
                <div class="retention-icon">
                    {!! $svg('file') !!}
                </div>

                <div>
                    <h3>Retensi &amp; Legalitas Arsip Digital UPT TIKP</h3>
                    <p>
                        Seluruh berkas penetapan hasil seleksi magang dan surat resmi diterbitkan dengan Tanda Tangan Elektronik resmi (TTE BSrE) di bawah kewenangan Dinas Pendidikan Provinsi Jawa Timur
                        serta tersimpan aman selama <strong>5 tahun</strong> dalam repositori arsip digital terenkripsi.
                    </p>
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