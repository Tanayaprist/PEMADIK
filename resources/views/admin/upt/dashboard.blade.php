<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Dashboard Admin UPT TIKP | Dindik Jatim</title>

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
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .panel {
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .welcome > div:first-child {
            min-width: 0;
            flex: 1 1 auto;
        }

        .tag-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .period-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 11px;
            border: 1px solid #d7e4ff;
            border-radius: 99px;
            background: #f8fbff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
        }

        .period-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue2);
        }

        .unit-tag {
            padding: 5px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #f3f4f6;
            color: #475569;
            font-size: 10px;
            font-weight: 600;
        }

        .welcome h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
        }

        .welcome p {
            margin: 0;
            max-width: 680px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .welcome-actions {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            flex-shrink: 0;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 34px;
            padding: 0 15px;
            border: 1px solid var(--blue2);
            border-radius: 99px;
            background: var(--blue2);
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .btn:hover {
            background: var(--blue-hover);
        }

        .btn-outline {
            border-color: var(--border);
            background: white;
            color: #334155;
        }

        .btn-outline:hover {
            background: #f5f7fb;
        }

        /* ================= FILTER ================= */
        .filter-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 18px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 0;
        }

        .filter-heading {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding-right: 12px;
            border-right: 1px solid var(--border);
            font-size: 11px;
            font-weight: 700;
            color: #334155;
        }

        .filter-heading svg {
            width: 14px;
            height: 14px;
            color: var(--blue2);
        }

        .filter-label {
            color: var(--soft);
            font-size: 10px;
        }

        .filter-select {
            min-width: 175px;
            height: 34px;
            padding: 0 28px 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background-color: #fafbfe;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            color: #263445;
            font-family: inherit;
            font-size: 11px;
            font-weight: 500;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .segmented {
            display: inline-flex;
            padding: 3px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #f4f5f9;
        }

        .segmented a {
            padding: 5px 11px;
            border-radius: 6px;
            color: #4a4e63;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .segmented a.active {
            background: #fff;
            color: var(--blue2);
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.12);
        }

        .sync-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 99px;
            background: #f8fafc;
            color: #475569;
            font-size: 10px;
            font-weight: 500;
        }

        .sync-pill i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue2);
            display: inline-block;
        }

        /* ================= STAT CARDS ================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            padding: 16px 16px 15px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .stat-title {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .stat-icon {
            display: inline-flex;
            color: var(--blue2);
        }

        .stat-icon svg {
            width: 15px;
            height: 15px;
        }

        .stat-number {
            margin-top: 14px;
            font-size: 24px;
            font-weight: 800;
            color: #263445;
        }

        .stat-description {
            margin-top: 6px;
            color: var(--soft);
            font-size: 10px;
        }

        .stat-card.alert .stat-description {
            display: inline-flex;
            padding: 3px 8px;
            border-radius: 6px;
            background: #fde8e8;
            color: var(--red);
            font-weight: 600;
        }

        .stat-card.primary {
            border-color: #c7dcff;
            box-shadow: 0 3px 10px rgba(10, 86, 214, 0.12);
        }

        .stat-card.primary .stat-title,
        .stat-card.primary .stat-number,
        .stat-card.primary .stat-description {
            color: var(--blue2);
        }

        /* ================= DASHBOARD GRID ================= */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(320px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .column {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .panel-body {
            padding: 20px 22px 22px;
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .panel-left {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }

        .panel-left > svg {
            width: 16px;
            height: 16px;
            margin-top: 1px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .panel-title svg {
            width: 15px;
            height: 15px;
            color: var(--blue2);
        }

        .panel-subtitle {
            margin-top: 4px;
            color: var(--soft);
            font-size: 10px;
            line-height: 1.5;
        }

        .panel-count {
            padding: 6px 11px;
            border-radius: 8px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .panel-link {
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Kartu Bagian / Seksi */
        .division-card {
            padding: 14px 15px;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            background: #fcfdff;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
        }

        .division-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .division-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }

        .icon-box {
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

        .icon-box svg {
            width: 14px;
            height: 14px;
        }

        .division-name {
            font-size: 11px;
            font-weight: 700;
        }

        .division-description {
            margin-top: 3px;
            color: var(--soft);
            font-size: 10px;
        }

        .division-total {
            text-align: right;
            white-space: nowrap;
            color: var(--muted);
            font-size: 10px;
        }

        .division-total strong {
            color: var(--blue2);
            font-size: 13px;
            font-weight: 800;
        }

        .division-share {
            margin-top: 2px;
            color: var(--blue2);
            font-size: 9px;
            font-weight: 600;
        }

        .progress {
            height: 6px;
            margin: 12px 0 9px;
            overflow: hidden;
            border-radius: 20px;
            background: #eef1f6;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            background: var(--blue2);
        }

        .progress-fill.gray {
            background: #94a3b8;
        }

        .division-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--soft);
            font-size: 10px;
        }

        .division-footer strong {
            color: var(--text);
        }

        /* Banner What-If Decision Support */
        .whatif-card {
            padding: 20px 22px;
            border-radius: 14px;
            background: linear-gradient(125deg, #0b3d9e 0%, #0a56d6 65%, #1968eb 100%);
            color: #fff;
            box-shadow: 0 6px 18px rgba(10, 86, 214, 0.22);
        }

        .whatif-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
        }

        .whatif-badge i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #7dd3fc;
        }

        .whatif-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .whatif-title {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .whatif-desc {
            margin: 0;
            max-width: 420px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 10px;
            line-height: 1.6;
        }

        .btn-whatif {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 15px;
            border-radius: 10px;
            background: #fff;
            color: var(--blue2);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-whatif:hover {
            background: #eff6ff;
        }

        /* Komposisi Jenjang */
        .education-item {
            margin-bottom: 14px;
        }

        .education-item:last-child {
            margin-bottom: 0;
        }

        .education-heading {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .education-heading strong {
            color: var(--blue2);
        }

        .education-item .progress {
            margin: 0;
        }

        .education-detail {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            color: #94a3b8;
            font-size: 9px;
        }

        /* Antrean Wawancara Prioritas */
        .queue-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .queue-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border: 1px solid #edf0f5;
            border-radius: 11px;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
        }

        .queue-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
        }

        .queue-info {
            flex: 1;
            min-width: 0;
        }

        .queue-name {
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .queue-name span {
            color: var(--soft);
            font-weight: 500;
            margin-left: 4px;
        }

        .queue-description {
            margin-top: 3px;
            color: #94a3b8;
            font-size: 9px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .queue-link {
            padding: 6px 11px;
            border-radius: 99px;
            background: #f1f5fb;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .queue-link:hover {
            background: #e3ecfb;
        }

        .queue-link.ghost {
            background: #f8fafc;
            color: #475569;
            border: 1px solid var(--border);
        }

        .empty-state {
            padding: 24px 12px;
            color: #8992a5;
            font-size: 11px;
            text-align: center;
        }

        /* ================= LAYAR SEDANG ================= */
        @media (max-width: 1250px) {
            .stats-grid {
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

        @media (max-width: 1000px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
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

            .welcome {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome-actions {
                flex-wrap: wrap;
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

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .welcome h1 {
                font-size: 19px;
            }

            .panel-body {
                padding: 16px;
            }

            .filter-select {
                min-width: 0;
                width: 100%;
            }

            .whatif-body {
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
        'sliders'   => '<path d="M4 6h8M20 6h-2M4 12h2M14 12h6M4 18h10M20 18h-2"></path><circle cx="16" cy="6" r="2"></circle><circle cx="10" cy="12" r="2"></circle><circle cx="16" cy="18" r="2"></circle>',
        'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"></path>',
        'chat'      => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.4A8 8 0 1 1 21 12z"></path>',
        'folder'    => '<path d="M3 8V6a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v2"></path><path d="M3 10h19l-2 8a2 2 0 0 1-2 1.5H5a2 2 0 0 1-2-2z"></path>',
        'usercheck' => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20v-1a6.5 6.5 0 0 1 13 0v1"></path><path d="m16 11 2 2 4-4"></path>',
        'xcircle'   => '<circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6M15 9l-6 6"></path>',
        'bars'      => '<path d="M5 20V10M12 20V4M19 20v-7" stroke-width="3"></path>',
        'building'  => '<rect x="5" y="3" width="14" height="18" rx="1.5"></rect><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2"></path>',
        'cap'       => '<path d="m2 9 10-5 10 5-10 5z"></path><path d="M6 11.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-4.5M22 9v6"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $sapaan = $sapaan ?? 'Pagi';
    $namaAdmin = $admin->nama ?? 'Admin UPT TIKP';

    $inisial = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $jumlahMahasiswa = (int) ($komposisiJenjang['MAHASISWA'] ?? 0);
    $jumlahSmk = (int) ($komposisiJenjang['SMK'] ?? 0);
    $jumlahSemua = $jumlahMahasiswa + $jumlahSmk;

    $totalPengajuan = (int) ($totalPengajuan ?? 0);
    $antreanWawancara = (int) ($antreanWawancara ?? 0);
    $pesertaDiterima = (int) ($pesertaDiterima ?? 0);
    $pesertaDitolak = (int) ($pesertaDitolak ?? 0);
    $persentaseDiterima = $persentaseDiterima ?? 0;

    $linkJenjang = fn (string $nilai) => route('admin-upt.dashboard', array_filter([
        'periode' => $periodeId ?? null,
        'jenjang' => $nilai,
    ]));

    $linkExport = route('admin-upt.dashboard.export', array_filter([
        'periode' => $periodeId ?? null,
        'jenjang' => $jenjang ?? null,
    ]));

    $tampilJumlah = ($jenjang ?? 'SEMUA') === 'SEMUA';
    $koleksiBidang = collect($distribusiBidang ?? []);
    $totalDistribusi = $koleksiBidang->sum('total_pendaftar');
    $koleksiAntrean = collect($jadwalTerdekat ?? []);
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
                        <div class="user-role">{{ $admin->unit_kerja ?? 'UPT TIKP' }}</div>
                    </div>
                    <div class="avatar">{{ $inisial ?: 'TU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            {{-- WELCOME --}}
            <section class="welcome">
                <div>
                    <div class="tag-row">
                        <span class="period-badge">
                            <span class="period-dot"></span>
                            Admin UPT TIKP
                            @if (!empty($periodeAktif))
                                &bull; Periode {{ $periodeAktif->nama_periode }}
                            @endif
                        </span>
                        <span class="unit-tag">UPT TIKP</span>
                    </div>

                    <h1>Selamat {{ $sapaan }}!</h1>

                    <p>
                        Dashboard operasional magang UPT TIKP: evaluasi berkas delegasi pusat,
                        seleksi wawancara mandiri, dan analitik kuota.
                    </p>
                </div>

                <div class="welcome-actions">
                    <a href="{{ $linkExport }}" class="btn btn-outline">
                        {!! $svg('download') !!} Ekspor Rekap UPT
                    </a>
                    <a href="{{ route('admin-upt.wawancara') }}" class="btn">
                        {!! $svg('chat') !!} Jadwalkan Wawancara ({{ $antreanWawancara }})
                    </a>
                </div>
            </section>

            {{-- FILTER --}}
            <section class="panel filter-card">
                <form action="{{ route('admin-upt.dashboard') }}" method="GET" class="filter-form">
                    <input type="hidden" name="jenjang" value="{{ $jenjang ?? 'SEMUA' }}">

                    <span class="filter-heading">
                        {!! $svg('sliders') !!} Filter UPT TIKP
                    </span>

                    <label for="periode" class="filter-label">Periode:</label>

                    <select name="periode" id="periode" class="filter-select" onchange="this.form.submit()">
                        @forelse ($daftarPeriode ?? [] as $periode)
                            <option
                                value="{{ $periode->id_periode }}"
                                @selected((int) ($periodeId ?? 0) === (int) $periode->id_periode)
                            >
                                {{ $periode->nama_periode }} ({{ mb_strtolower($periode->status_tampilan ?? 'aktif') }})
                            </option>
                        @empty
                            <option value="">Belum ada periode</option>
                        @endforelse
                    </select>

                    <span class="filter-label">Jenjang:</span>

                    <span class="segmented" role="group" aria-label="Filter jenjang">
                        <a href="{{ $linkJenjang('SEMUA') }}"
                           class="{{ ($jenjang ?? 'SEMUA') === 'SEMUA' ? 'active' : '' }}">
                            Semua{{ $tampilJumlah ? ' (' . $jumlahSemua . ')' : '' }}
                        </a>
                        <a href="{{ $linkJenjang('MAHASISWA') }}"
                           class="{{ ($jenjang ?? '') === 'MAHASISWA' ? 'active' : '' }}">
                            Mahasiswa{{ $tampilJumlah ? ' (' . $jumlahMahasiswa . ')' : '' }}
                        </a>
                        <a href="{{ $linkJenjang('SMK') }}"
                           class="{{ ($jenjang ?? '') === 'SMK' ? 'active' : '' }}">
                            SMK{{ $tampilJumlah ? ' (' . $jumlahSmk . ')' : '' }}
                        </a>
                    </span>
                </form>

                <span class="sync-pill">
                    <i></i> Sinkronisasi Real-Time Pusat Aktif
                </span>
            </section>

            {{-- STATISTIK --}}
            <section class="stats-grid">
                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">BERKAS MASUK PUSAT</span>
                        <span class="stat-icon">{!! $svg('folder') !!}</span>
                    </div>
                    <div class="stat-number">{{ number_format($totalPengajuan, 0, ',', '.') }}</div>
                    <div class="stat-description">Lolos verifikasi Admin Pusat</div>
                </article>

                <article class="stat-card alert">
                    <div class="stat-top">
                        <span class="stat-title">ANTREAN WAWANCARA</span>
                        <span class="stat-icon">{!! $svg('chat') !!}</span>
                    </div>
                    <div class="stat-number">{{ number_format($antreanWawancara, 0, ',', '.') }}</div>
                    <div class="stat-description">Menunggu wawancara tatap muka</div>
                </article>

                <article class="stat-card primary">
                    <div class="stat-top">
                        <span class="stat-title">PESERTA DITERIMA</span>
                        <span class="stat-icon">{!! $svg('usercheck') !!}</span>
                    </div>
                    <div class="stat-number">{{ number_format($pesertaDiterima, 0, ',', '.') }}</div>
                    <div class="stat-description">{{ $persentaseDiterima }}% dari kuota periode</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">DITOLAK / GUGUR</span>
                        <span class="stat-icon">{!! $svg('xcircle') !!}</span>
                    </div>
                    <div class="stat-number">{{ number_format($pesertaDitolak, 0, ',', '.') }}</div>
                    <div class="stat-description">Tidak diterima</div>
                </article>
            </section>

            {{-- GRID UTAMA --}}
            <section class="dashboard-grid">

                {{-- KOLOM KIRI --}}
                <div class="column">
                    <div class="panel panel-body" id="distribusi">
                        <div class="panel-header">
                            <div class="panel-left">
                                {!! $svg('bars') !!}
                                <div>
                                    <h2 class="panel-title">Pendaftar per Bagian dan Seksi UPT TIKP</h2>
                                    <div class="panel-subtitle">
                                        Sebaran peminat magang pada bagian dan seksi UPT TIKP
                                    </div>
                                </div>
                            </div>
                            <span class="panel-count">{{ $totalPengajuan }} Pendaftar</span>
                        </div>

                        <div class="list">
                            @forelse ($koleksiBidang as $bidang)
                                @php
                                    $jumlahPendaftar = (int) ($bidang->total_pendaftar ?? 0);
                                    $persentaseBidang = $totalDistribusi > 0
                                        ? round(($jumlahPendaftar / $totalDistribusi) * 100, 1)
                                        : 0;
                                    $kuota = $bidang->kuota ?? null;
                                    $terisi = (int) ($bidang->terisi ?? $bidang->total_diterima ?? 0);
                                @endphp

                                <div class="division-card">
                                    <div class="division-top">
                                        <div class="division-info">
                                            <div class="icon-box">{!! $svg('building') !!}</div>
                                            <div>
                                                <div class="division-name">{{ $bidang->nama_sub_unit ?? 'Sub-Unit' }}</div>
                                                <div class="division-description">
                                                    {{ $bidang->deskripsi ?? 'Sub-unit penempatan UPT TIKP' }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="division-total">
                                            <strong>{{ $jumlahPendaftar }}</strong> Pendaftar
                                            <div class="division-share">
                                                {{ str_replace('.', ',', (string) $persentaseBidang) }}% dari total
                                            </div>
                                        </div>
                                    </div>

                                    <div class="progress">
                                        <div class="progress-fill" style="width: {{ $persentaseBidang }}%"></div>
                                    </div>

                                    <div class="division-footer">
                                        @if (!is_null($kuota))
                                            <span>Kuota: <strong>{{ $kuota }} Kursi</strong></span>
                                            <span>
                                                <strong>{{ $terisi }} terisi</strong> &bull; sisa {{ max(0, (int) $kuota - $terisi) }}
                                            </span>
                                        @else
                                            <span>Jumlah pengajuan</span>
                                            <span>{{ $jumlahPendaftar }} pengajuan</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    Belum ada data distribusi penempatan.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="whatif-card">
                        <div class="whatif-badge">
                            <i></i> WHAT-IF DECISION SUPPORT
                        </div>
                        <div class="whatif-body">
                            <div>
                                <h2 class="whatif-title">
                                    Simulasi Penerimaan Magang (What-If Analysis)
                                </h2>
                                <p class="whatif-desc">
                                    Uji coba skenario kuota dan jumlah pendaftar UPT TIKP.
                                    Hanya simulasi, tidak mengubah data.
                                </p>
                            </div>
                            <a href="{{ route('admin-upt.simulasi') }}" class="btn-whatif">
                                Simulasikan sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN --}}
                <div class="column">
                    <div class="panel panel-body">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title">
                                    {!! $svg('cap') !!} Komposisi Jenjang Pendidikan
                                </h2>
                                <div class="panel-subtitle">Asal peserta UPT TIKP</div>
                            </div>
                            <span class="panel-link" style="font-weight:700;">{{ $jumlahSemua }} Peserta</span>
                        </div>

                        @php
                            $persenMahasiswa = $jumlahSemua > 0 ? round(($jumlahMahasiswa / $jumlahSemua) * 100) : 0;
                            $persenSmk = $jumlahSemua > 0 ? round(($jumlahSmk / $jumlahSemua) * 100) : 0;
                            $detailMhs = $komposisiDetail['MAHASISWA'] ?? null;
                            $detailSmk = $komposisiDetail['SMK'] ?? null;
                        @endphp

                        <div class="education-item">
                            <div class="education-heading">
                                <span>Perguruan Tinggi (S1)</span>
                                <strong>{{ $jumlahMahasiswa }} peserta ({{ $persenMahasiswa }}%)</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-fill" style="width: {{ $persenMahasiswa }}%"></div>
                            </div>
                            <div class="education-detail">
                                <span>Diterima: {{ $detailMhs['diterima'] ?? 0 }}</span>
                                <span>Sedang seleksi: {{ $detailMhs['seleksi'] ?? 0 }}</span>
                            </div>
                        </div>

                        <div class="education-item">
                            <div class="education-heading">
                                <span>SMK</span>
                                <strong style="color:#475569;">{{ $jumlahSmk }} peserta ({{ $persenSmk }}%)</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-fill gray" style="width: {{ $persenSmk }}%"></div>
                            </div>
                            <div class="education-detail">
                                <span>Diterima: {{ $detailSmk['diterima'] ?? 0 }}</span>
                                <span>Sedang seleksi: {{ $detailSmk['seleksi'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-body" id="antrean">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title">Antrean Wawancara Prioritas</h2>
                                <div class="panel-subtitle">
                                    {{ $antreanWawancara }} kandidat menunggu wawancara tatap muka
                                </div>
                            </div>
                            <a href="{{ route('admin-upt.wawancara') }}" class="panel-link">
                                Semua ({{ $antreanWawancara }}) &rarr;
                            </a>
                        </div>

                        <div class="queue-list">
                            @forelse ($koleksiAntrean as $item)
                                @php
                                    // Mendukung item berupa model JadwalWawancara maupun model Pengajuan
                                    $isJadwal = !empty($item->pengajuan);
                                    $pengajuan = $isJadwal ? $item->pengajuan : $item;
                                    $jadwal = $isJadwal ? $item : ($pengajuan->jadwalWawancara?->first() ?? null);

                                    $peserta = $pengajuan?->peserta;
                                    $namaPeserta = $peserta?->nama ?? 'Nama peserta tidak tersedia';

                                    $inisialPeserta = collect(preg_split('/\s+/', trim($namaPeserta)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $instansiPeserta = $peserta?->nama_instansi ?? '';
                                    $jurusanPeserta = $peserta?->jurusan ?? 'Magang';
                                    $adaJadwal = !empty($jadwal?->tanggal);

                                    $tanggalLabel = null;
                                    if ($adaJadwal) {
                                        $tanggalLabel = method_exists($jadwal->tanggal, 'translatedFormat')
                                            ? $jadwal->tanggal->locale('id')->translatedFormat('d M Y')
                                            : \Carbon\Carbon::parse($jadwal->tanggal)->locale('id')->translatedFormat('d M Y');
                                    }

                                    $waktuLabel = !empty($jadwal?->waktu)
                                        ? substr((string) $jadwal->waktu, 0, 5) . ' WIB'
                                        : null;
                                @endphp

                                <div class="queue-item">
                                    <div class="queue-avatar">{{ $inisialPeserta ?: 'P' }}</div>
                                    <div class="queue-info">
                                        <div class="queue-name">
                                            {{ $namaPeserta }}
                                            @if ($instansiPeserta)
                                                <span>{{ $instansiPeserta }}</span>
                                            @endif
                                        </div>
                                        <div class="queue-description">
                                            {{ $jurusanPeserta }}
                                            @if ($tanggalLabel)
                                                &bull; {{ $tanggalLabel }}{{ $waktuLabel ? ' ' . $waktuLabel : '' }}
                                            @else
                                                &bull; Menunggu penjadwalan
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('admin-upt.wawancara') }}"
                                       class="queue-link {{ $adaJadwal ? '' : 'ghost' }}">
                                        {{ $adaJadwal ? 'Lihat Berkas' : 'Atur Jadwal' }}
                                    </a>
                                </div>
                            @empty
                                <div class="empty-state">
                                    Belum ada kandidat dalam antrean wawancara.
                                </div>
                            @endforelse
                        </div>
                    </div>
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