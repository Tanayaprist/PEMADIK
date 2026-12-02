<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Detail Berkas | Admin Pusat</title>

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
        input,
        select,
        textarea {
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
            gap: 18px;
        }

        /* PAGE HEADING */
        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 9px;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .breadcrumb .sep {
            color: #cbd5e1;
        }

        .application-id {
            padding: 4px 9px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #f8fafc;
            color: #64748b;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        .page-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.05);
        }

        .btn-back svg {
            width: 14px;
            height: 14px;
        }

        .btn-back:hover {
            border-color: var(--blue2);
            background: #f3f7ff;
        }

        /* GRID */
        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.38fr) minmax(320px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .left-column,
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        .card {
            min-width: 0;
            padding: 20px 22px 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        .card-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 11px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #edf0f5;
        }

        .card-heading-left {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 0;
        }

        .card-heading-left > svg {
            width: 16px;
            height: 16px;
            margin-top: 1px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .card-heading h3 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .card-heading p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        /* PARTICIPANT */
        .participant-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .participant-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .participant-avatar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e8eef9;
            color: var(--blue2);
            font-size: 15px;
            font-weight: 700;
        }

        .participant-avatar i {
            position: absolute;
            right: 0;
            bottom: 1px;
            width: 11px;
            height: 11px;
            border: 2px solid white;
            border-radius: 50%;
            background: #94a3b8;
        }

        .participant-avatar i.dot-pending { background: #f5b400; }
        .participant-avatar i.dot-verified { background: var(--blue2); }
        .participant-avatar i.dot-rejected { background: var(--red); }

        .participant-name {
            margin-bottom: 5px;
            font-size: 16px;
            font-weight: 800;
        }

        .participant-program {
            color: var(--blue2);
            font-size: 11px;
            font-weight: 500;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pill .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.7;
        }

        .status-pending {
            background: #f1f3f5;
            color: #64748b;
        }

        .status-verified {
            background: #e5efff;
            color: var(--blue2);
        }

        .status-rejected {
            background: #fdecec;
            color: var(--red);
        }

        .status-other {
            background: #fff4df;
            color: #b45309;
        }

        .participant-data {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 24px;
            padding-top: 18px;
        }

        .data-label {
            margin-bottom: 6px;
            color: var(--soft);
            font-size: 10px;
        }

        .data-value {
            font-size: 11px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .data-value.large {
            font-size: 13px;
            font-weight: 700;
        }

        .placement-value {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .placement-value i {
            flex-shrink: 0;
            width: 6px;
            height: 6px;
            margin-top: 6px;
            border-radius: 50%;
            background: var(--blue2);
        }

        /* DOKUMEN */
        .document-count {
            flex-shrink: 0;
            padding: 7px 11px;
            border-radius: 7px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            line-height: 1.4;
        }

        .document-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .document-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fbfcfe;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
        }

        .document-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border: 1px solid #fee2e2;
            border-radius: 8px;
            background: #fff1f1;
            color: #dc2626;
            font-size: 9px;
            font-weight: 700;
        }

        .file-icon.empty {
            border-color: var(--border);
            background: #f1f3f5;
            color: #94a3b8;
        }

        .document-name {
            margin-bottom: 4px;
            font-size: 11px;
            font-weight: 700;
        }

        .document-meta {
            color: #94a3b8;
            font-size: 10px;
        }

        .btn-document {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: #334155;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-document svg {
            width: 13px;
            height: 13px;
        }

        .btn-document:hover {
            border-color: var(--blue2);
            background: #f3f7ff;
        }

        .document-missing {
            color: var(--red);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* CHECKLIST SIMPEL */
        .destination-box {
            padding: 11px 13px;
            margin-bottom: 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #f8fafc;
            font-size: 11px;
        }

        .destination-box i {
            display: inline-block;
            width: 6px;
            height: 6px;
            margin-right: 8px;
            border-radius: 50%;
            background: var(--blue2);
        }

        .checklist {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .check-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 13px;
            border: 1px solid #edf0f5;
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
            cursor: pointer;
        }

        .check-item:hover {
            border-color: #d7e4ff;
            background: #fafcff;
        }

        .check-box {
            width: 16px;
            height: 16px;
            margin: 1px 0 0;
            flex-shrink: 0;
            accent-color: var(--blue2);
            cursor: pointer;
        }

        .check-title {
            font-size: 10px;
            font-weight: 700;
            line-height: 1.5;
        }

        .check-description {
            margin-top: 3px;
            color: #64748b;
            font-size: 10px;
            line-height: 1.5;
        }

        .check-description.warning {
            color: var(--red);
        }

        /* FORM STATUS VERIFIKASI */
        .verification-form {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .field-group {
            margin: 0;
        }

        .verification-form label {
            display: block;
            margin-bottom: 7px;
            color: #374456;
            font-size: 11px;
            font-weight: 700;
        }

        .status-select {
            width: 100%;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #dfe5ed;
            border-radius: 9px;
            background: #f9fafb;
            color: #20212b;
            font-size: 11px;
            font-weight: 600;
        }

        .status-select:focus,
        .verification-form textarea:focus {
            outline: none;
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
            background: #fff;
        }

        .verification-form textarea {
            width: 100%;
            min-height: 96px;
            padding: 11px 12px;
            resize: vertical;
            border: 1px solid #dfe5ed;
            border-radius: 9px;
            background: #f9fafb;
            color: #344054;
            font-size: 11px;
            line-height: 1.6;
        }

        .quick-notes {
            margin-top: 8px;
        }

        .quick-notes-label {
            display: block;
            margin-bottom: 6px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
        }

        .quick-notes-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .quick-note-btn {
            padding: 5px 10px;
            border: 1px solid #dbe4f5;
            border-radius: 99px;
            background: #f4f8ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .quick-note-btn:hover {
            background: #e6efff;
            border-color: var(--blue2);
        }

        .verification-help {
            margin: 0;
            color: #8292aa;
            font-size: 10px;
            line-height: 1.5;
        }

        .verification-actions {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .verification-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 39px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 9px;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .verification-actions button svg {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
        }

        .btn-verify {
            background: var(--blue2);
            box-shadow: 0 2px 5px rgba(10, 86, 214, 0.17);
        }

        .btn-verify:hover {
            background: var(--blue-hover);
        }

        .btn-reject {
            background: #dc2626;
        }

        .btn-reject:hover {
            background: #b91c1c;
        }

        .verification-locked {
            padding: 12px 13px;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            background: #f8fafc;
            color: #64748b;
            font-size: 10px;
            line-height: 1.6;
        }

        /* ================= MODAL KONFIRMASI UI ================= */
        .ui-modal-backdrop[hidden] {
            display: none;
        }

        .ui-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.45);
        }

        .ui-modal-card {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
        }

        .ui-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .ui-modal-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        .ui-modal-close {
            border: 0;
            background: transparent;
            font-size: 20px;
            line-height: 1;
            color: var(--muted);
            cursor: pointer;
        }

        .ui-modal-message {
            margin: 0 0 18px;
            font-size: 12px;
            line-height: 1.6;
            color: var(--muted);
        }

        .ui-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .ui-btn-cancel,
        .ui-btn-confirm {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .ui-btn-cancel {
            border-color: var(--border);
            background: #fff;
            color: #334155;
        }

        .ui-btn-confirm {
            background: var(--blue2);
            color: #fff;
        }

        .ui-btn-confirm.is-danger {
            background: #dc2626;
        }

        /* ================= LAYAR SEDANG ================= */
        @media (max-width: 1100px) {
            :root {
                --sidebar-w: 232px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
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
        @media (max-width: 650px) {
            .topbar-title {
                font-size: 13px;
            }

            .user-info {
                display: none;
            }

            .page-title {
                font-size: 19px;
            }

            .participant-header {
                flex-direction: column;
            }

            .participant-data {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .document-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-document {
                align-self: flex-end;
            }

            .card {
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
        'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'verify'     => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="m7.5 10 1.5 1.5L12 8.5M14 10h3M7.5 15l1.5 1.5L12 13.5M14 15h3"></path>',
        'history'    => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path><path d="M3 3v5h5M12 7v5l3 2"></path>',
        'help'       => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell'       => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
        'arrow-left' => '<path d="M19 12H5M12 19l-7-7 7-7"></path>',
        'eye'        => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle>',
        'check'      => '<path d="m5 12.5 4.5 4.5L19 7"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $petugas = auth('petugas')->user();
    $namaAdmin = $petugas->nama ?? 'Admin Pusat';

    $inisialAdmin = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $peserta = $pengajuan->peserta;

    $jenisDokumen = [
        'CV' => [
            'nama' => 'Curriculum Vitae (CV)',
            'deskripsi' => 'Riwayat pendidikan dan pengalaman peserta.',
            'cek' => 'Kelengkapan Curriculum Vitae (CV)',
            'kriteria' => 'Format standar & riwayat pendidikan valid.',
        ],
        'Surat Pengantar' => [
            'nama' => 'Surat Pengantar (Sekolah / Kampus)',
            'deskripsi' => 'Surat pengantar resmi dari institusi pendidikan.',
            'cek' => 'Format & Keabsahan Surat Pengantar',
            'kriteria' => 'Tanda tangan pimpinan sekolah/fakultas & stempel resmi.',
        ],
        'Proposal' => [
            'nama' => 'Proposal Magang & Rencana Kegiatan',
            'deskripsi' => 'Rencana kegiatan selama pelaksanaan magang.',
            'cek' => 'Proposal Magang & Rencana Kegiatan',
            'kriteria' => 'Kesesuaian durasi 2-6 bulan & tujuan di UPT TIKP.',
        ],
        'Transkrip Nilai / Rapor' => [
            'nama' => 'Transkrip Nilai / Rapor',
            'deskripsi' => 'Dokumen nilai akademik peserta.',
            'cek' => 'Transkrip Nilai / Rapor',
            'kriteria' => 'Nama dan institusi sesuai data pendaftaran.',
        ],
    ];

    // Ambil unggahan terbaru untuk setiap jenis dokumen.
    $dokumenTersedia = $pengajuan->dokumen
        ->sortByDesc('id_dokumen')
        ->sortByDesc('tanggal_unggah')
        ->unique('jenis_dokumen')
        ->keyBy('jenis_dokumen');

    $jumlahDokumen = collect(array_keys($jenisDokumen))
        ->filter(fn ($jenis) => $dokumenTersedia->has($jenis))
        ->count();

    $statusClass = match ($pengajuan->status_pengajuan) {
        'Diajukan'      => 'status-pending',
        'Terverifikasi' => 'status-verified',
        'Ditolak'       => 'status-rejected',
        default         => 'status-other',
    };

    $dotClass = match ($pengajuan->status_pengajuan) {
        'Diajukan'      => 'dot-pending',
        'Terverifikasi' => 'dot-verified',
        'Ditolak'       => 'dot-rejected',
        default         => '',
    };

    $statusLabel = match ($pengajuan->status_pengajuan) {
        'Diajukan'      => 'Menunggu Verifikasi',
        'Terverifikasi' => 'Lolos Verifikasi',
        'Ditolak'       => 'Ditolak',
        default         => $pengajuan->status_pengajuan,
    };

    $namaPeserta = $peserta->nama ?? 'Peserta Magang';

    $inisial = collect(preg_split('/\s+/', trim($namaPeserta)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $catatanCepat = [
        'Berkas Lengkap & Valid',
        'Perlu Konfirmasi Jadwal',
        'Format Surat Sesuai',
        'Dokumen Belum Lengkap',
    ];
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
                <div class="brand-title">Dindik Jatim</div>
                <div class="brand-sub">Dinas Pusat</div>
            </div>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('admin-pusat.dashboard') }}" class="nav-link">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('admin-pusat.verifikasi-berkas') }}" class="nav-link active" aria-current="page">
                {!! $svg('verify') !!} Verifikasi Berkas
            </a>
            <a href="{{ route('admin-pusat.riwayat') }}" class="nav-link">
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
                        <div class="user-name">{{ $namaAdmin }}</div>
                        <div class="user-role">Sekretariat</div>
                    </div>
                    <div class="avatar">{{ $inisialAdmin ?: 'AP' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            @if (session('success'))
                <div role="alert" style="padding:12px 15px;border:1px solid #b9e5cc;border-radius:9px;background:#e7f7ed;color:#16834a;font-size:12px;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" style="padding:12px 15px;border:1px solid #fecaca;border-radius:9px;background:#fef2f2;color:#b91c1c;font-size:12px;">
                    <strong>Periksa kembali:</strong>
                    <ul style="margin:6px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- JUDUL HALAMAN --}}
            <section class="page-heading">

                <div>
                    <div class="breadcrumb">
                        <span>SEKRETARIAT JATIM</span>
                        <span class="sep">&bull;</span>
                        <span>MODUL VERIFIKASI</span>
                        <span class="application-id">ID: {{ $pengajuan->id_pengajuan }}</span>
                    </div>

                    <h1 class="page-title">Detail Berkas &amp; Kelayakan Dokumen</h1>
                </div>

                <a href="{{ route('admin-pusat.verifikasi-berkas') }}" class="btn-back">
                    {!! $svg('arrow-left') !!}
                    Kembali ke Daftar Berkas
                </a>

            </section>

            {{-- DUA KOLOM --}}
            <div class="detail-grid">

                {{-- KOLOM KIRI --}}
                <div class="left-column">

                    {{-- DATA PESERTA --}}
                    <div class="card">

                        <div class="participant-header">

                            <div class="participant-profile">

                                <div class="participant-avatar">
                                    {{ $inisial ?: 'PM' }}
                                    <i class="{{ $dotClass }}"></i>
                                </div>

                                <div>
                                    <div class="participant-name">{{ $namaPeserta }}</div>
                                    <div class="participant-program">Pelamar Program Magang Mandiri</div>
                                </div>

                            </div>

                            <span class="status-pill {{ $statusClass }}">
                                <span class="dot"></span>
                                {{ $statusLabel }}
                            </span>

                        </div>

                        <div class="participant-data">

                            <div>
                                <div class="data-label">Institusi / Asal Sekolah / Kampus</div>
                                <div class="data-value large">{{ $peserta->nama_instansi ?? '-' }}</div>
                            </div>

                            <div>
                                <div class="data-label">Jenjang &amp; Jurusan</div>
                                <div class="data-value">
                                    {{ $peserta->jenjang_pendidikan ?? '-' }}
                                    {{ $peserta->jurusan ?? '' }}
                                </div>
                            </div>

                            <div>
                                <div class="data-label">Unit Tujuan Penempatan</div>
                                <div class="data-value placement-value">
                                    <i></i>
                                    <span>{{ $pengajuan->sub_unit_penempatan ?: $pengajuan->tujuan_magang }}</span>
                                </div>
                            </div>

                            <div>
                                <div class="data-label">Tanggal Submit Berkas</div>
                                <div class="data-value">
                                    {{ $pengajuan->tanggal_pengajuan
                                        ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d M Y, H:i') . ' WIB'
                                        : '-' }}
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- DOKUMEN PENDUKUNG --}}
                    <div class="card">

                        <div class="card-heading">

                            <div class="card-heading-left">
                                <div>
                                    <h3>Dokumen Pendukung</h3>
                                    <p>
                                        Klik 'Buka Dokumen' untuk memverifikasi
                                        keabsahan berkas yang dilampirkan.
                                    </p>
                                </div>
                            </div>

                            <div class="document-count">
                                {{ $jumlahDokumen }} dari 4 Berkas<br>Dilampirkan
                            </div>

                        </div>

                        <div class="document-list">

                            @foreach ($jenisDokumen as $jenis => $detail)

                                @php
                                    $dokumen = $dokumenTersedia->get($jenis);
                                    $ekstensi = $dokumen
                                        ? strtoupper(pathinfo($dokumen->file_path, PATHINFO_EXTENSION) ?: 'FILE')
                                        : null;
                                @endphp

                                <div class="document-item">

                                    <div class="document-info">

                                        <div class="file-icon {{ $dokumen ? '' : 'empty' }}">
                                            {{ $ekstensi ?? 'FILE' }}
                                        </div>

                                        <div>
                                            <div class="document-name">{{ $detail['nama'] }}</div>

                                            <div class="document-meta">
                                                @if ($dokumen)
                                                    {{ $ekstensi }}
                                                    @if ($dokumen->tanggal_unggah)
                                                        &bull; Diunggah
                                                        {{ \Carbon\Carbon::parse($dokumen->tanggal_unggah)->translatedFormat('d M Y') }}
                                                    @endif
                                                @else
                                                    {{ $detail['deskripsi'] }}
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                    @if ($dokumen)
                                        <a
                                            href="{{ route('admin-pusat.verifikasi-berkas.dokumen', $dokumen->id_dokumen) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn-document"
                                        >
                                            {!! $svg('eye') !!}
                                            Buka Dokumen
                                        </a>
                                    @else
                                        <span class="document-missing">Belum diunggah</span>
                                    @endif

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

                {{-- KOLOM KANAN --}}
                <div class="right-column">

                    {{-- CHECKLIST SIMPEL --}}
                    <div class="card">

                        <div class="card-heading">

                            <div class="card-heading-left">
                                {!! $svg('check') !!}

                                <div>
                                    <h3>Checklist Kelengkapan &amp; Validitas</h3>
                                    <p>Kriteria verifikator Sekretariat Pusat</p>
                                </div>
                            </div>

                        </div>

                        <div class="destination-box">
                            <i></i>
                            <strong>Tujuan:</strong>
                            {{ $pengajuan->tujuan_magang }}
                        </div>

                        <div class="checklist">

                            @foreach ($jenisDokumen as $jenis => $detail)

                                @php
                                    $tersedia = $dokumenTersedia->has($jenis);
                                @endphp

                                <label class="check-item">

                                    <input
                                        type="checkbox"
                                        class="check-box"
                                        @checked($tersedia)
                                    >

                                    <div>
                                        <div class="check-title">{{ $detail['cek'] }}</div>

                                        <div class="check-description {{ $tersedia ? '' : 'warning' }}">
                                            {{ $tersedia
                                                ? $detail['kriteria']
                                                : 'Dokumen belum ditemukan pada pengajuan ini.' }}
                                        </div>
                                    </div>

                                </label>

                            @endforeach

                        </div>

                    </div>

                    {{-- STATUS VERIFIKASI --}}
                    <div class="card">

                        <div class="card-heading">
                            <div class="card-heading-left">
                                <div>
                                    <h3>Status Verifikasi</h3>
                                    <p>Keputusan hasil pemeriksaan berkas pengajuan</p>
                                </div>
                            </div>
                        </div>

                        @if ($pengajuan->status_pengajuan === 'Diajukan')
                            <form
                                class="verification-form"
                                id="verification-form"
                                method="POST"
                                action="{{ route('admin-pusat.verifikasi-berkas.verifikasi', $pengajuan->id_pengajuan) }}"
                            >
                                @csrf

                                <div class="field-group">
                                    <label for="status_keputusan">Pilih Status Akhir</label>
                                    <select id="status_keputusan" name="status_keputusan" class="status-select">
                                        <option value="lolos">Lolos Verifikasi (Diteruskan ke UPT TIKP)</option>
                                        <option value="tolak">Ditolak (Dokumen Tidak Sesuai)</option>
                                    </select>
                                </div>

                                <div class="field-group">
                                    <label for="catatan_verifikasi">Catatan Verifikator Sekretariat</label>
                                    <textarea
                                        id="catatan_verifikasi"
                                        name="catatan_verifikasi"
                                        required
                                        minlength="5"
                                        maxlength="2000"
                                        placeholder="Tuliskan hasil pemeriksaan atau alasan penolakan..."
                                    >{{ old('catatan_verifikasi') }}</textarea>

                                    <div class="quick-notes">
                                        <span class="quick-notes-label">Catatan cepat:</span>
                                        <div class="quick-notes-list">
                                            @foreach ($catatanCepat as $chip)
                                                <button
                                                    type="button"
                                                    class="quick-note-btn"
                                                    data-quick-note="{{ $chip }}"
                                                >
                                                    {{ $chip }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <p class="verification-help">
                                    Catatan ini akan disimpan pada data pengajuan dan menjadi informasi bagi peserta.
                                    Periksa isi dokumen terlebih dahulu sebelum memilih tindakan.
                                </p>

                                <div class="verification-actions">
                                    <button
                                        type="submit"
                                        class="btn-verify"
                                        data-confirm-action="{{ route('admin-pusat.verifikasi-berkas.verifikasi', $pengajuan->id_pengajuan) }}"
                                        data-confirm-title="Konfirmasi Verifikasi Berkas"
                                        data-confirm-message="Verifikasi berkas dan teruskan pengajuan ke Admin UPT TIKP?"
                                        data-confirm-btn="Ya, Verifikasi &amp; Teruskan"
                                        data-confirm-variant="primary"
                                    >
                                        {!! $svg('check') !!}
                                        Verifikasi &amp; Teruskan ke Unit
                                    </button>

                                    <button
                                        type="submit"
                                        class="btn-reject"
                                        data-confirm-action="{{ route('admin-pusat.verifikasi-berkas.tolak', $pengajuan->id_pengajuan) }}"
                                        data-confirm-title="Konfirmasi Penolakan Berkas"
                                        data-confirm-message="Tolak pengajuan ini? Pastikan alasan penolakan sudah ditulis pada catatan verifikator."
                                        data-confirm-btn="Ya, Tolak Berkas"
                                        data-confirm-variant="danger"
                                    >
                                        &#10005; Tolak Berkas
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="verification-locked">
                                Pengajuan ini sudah diproses. Tindakan verifikasi tidak dapat dilakukan kembali.
                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

{{-- MODAL KONFIRMASI UI --}}
<div id="confirm-modal" class="ui-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title" hidden>
    <div class="ui-modal-card">
        <div class="ui-modal-header">
            <h3 id="confirm-modal-title" class="ui-modal-title">Konfirmasi Tindakan</h3>
            <button type="button" class="ui-modal-close" id="confirm-modal-close" aria-label="Tutup">&times;</button>
        </div>
        <p id="confirm-modal-message" class="ui-modal-message"></p>
        <div class="ui-modal-footer">
            <button type="button" class="ui-btn-cancel" id="confirm-modal-cancel">Batal</button>
            <button type="button" class="ui-btn-confirm" id="confirm-modal-ok">Konfirmasi</button>
        </div>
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

    // Catatan cepat ke textarea
    (function () {
        var textarea = document.getElementById('catatan_verifikasi');
        if (!textarea) return;

        document.querySelectorAll('[data-quick-note]').forEach(function (chipBtn) {
            chipBtn.addEventListener('click', function () {
                var noteText = chipBtn.getAttribute('data-quick-note') || '';
                if (!noteText) return;

                var current = textarea.value.trim();
                if (!current) {
                    textarea.value = noteText;
                } else if (current.indexOf(noteText) === -1) {
                    textarea.value = current + '. ' + noteText;
                }
                textarea.focus();
            });
        });
    })();

    // Modal konfirmasi UI pengganti confirm() bawaan browser
    (function () {
        var form = document.getElementById('verification-form');
        var textarea = document.getElementById('catatan_verifikasi');
        var modal = document.getElementById('confirm-modal');
        var titleEl = document.getElementById('confirm-modal-title');
        var msgEl = document.getElementById('confirm-modal-message');
        var okBtn = document.getElementById('confirm-modal-ok');
        var cancelBtn = document.getElementById('confirm-modal-cancel');
        var closeBtn = document.getElementById('confirm-modal-close');

        if (!form || !modal || !okBtn) return;

        var pendingAction = null;

        function openModal(btn) {
            if (textarea && !textarea.checkValidity()) {
                textarea.reportValidity();
                return;
            }

            pendingAction = btn.getAttribute('data-confirm-action');
            titleEl.textContent = btn.getAttribute('data-confirm-title') || 'Konfirmasi';
            msgEl.textContent = btn.getAttribute('data-confirm-message') || 'Lanjutkan proses?';
            okBtn.textContent = btn.getAttribute('data-confirm-btn') || 'Konfirmasi';

            var isDanger = btn.getAttribute('data-confirm-variant') === 'danger';
            okBtn.classList.toggle('is-danger', isDanger);

            modal.hidden = false;
            okBtn.focus();
        }

        function closeModal() {
            modal.hidden = true;
            pendingAction = null;
        }

        form.querySelectorAll('[data-confirm-action]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                openModal(btn);
            });
        });

        okBtn.addEventListener('click', function () {
            if (!pendingAction) return;
            form.setAttribute('action', pendingAction);
            closeModal();
            form.submit();
        });

        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });
    })();
</script>
</body>
</html>