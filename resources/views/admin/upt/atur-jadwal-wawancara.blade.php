<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Atur Jadwal Wawancara | Dindik Jatim</title>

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

        .avatar-admin {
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
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 18px;
            color: var(--blue2);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link svg {
            width: 15px;
            height: 15px;
        }

        .back-link:hover {
            color: var(--blue-hover);
        }

        .page-heading {
            margin-bottom: 18px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* TWO COLUMN */
        .schedule-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: start;
            gap: 20px;
        }

        .left-column,
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .panel {
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.06);
        }

        /* PARTICIPANT */
        .participant-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .participant-photo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 17px;
            font-weight: 800;
        }

        .participant-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .participant-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 6px;
        }

        .participant-name {
            font-size: 17px;
            font-weight: 800;
        }

        .verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 99px;
            background: #e5f5eb;
            color: var(--green);
            font-size: 9px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .verified svg {
            width: 11px;
            height: 11px;
            flex-shrink: 0;
        }

        .participant-contact {
            display: flex;
            flex-direction: column;
            gap: 4px;
            color: var(--muted);
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .contact-line {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .contact-line svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
            color: var(--soft);
        }

        .information-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .information-item {
            position: relative;
            min-width: 0;
            padding: 13px 14px;
            border-radius: 10px;
            background: #f6f7fb;
            border: 1px solid #edf0f6;
        }

        .information-item.full {
            grid-column: 1 / -1;
        }

        .information-label {
            margin-bottom: 5px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .information-value {
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .information-value.highlight {
            color: var(--blue2);
            font-size: 16px;
            font-weight: 800;
        }

        .period-icon {
            position: absolute;
            top: 13px;
            right: 14px;
            display: inline-flex;
            color: var(--soft);
        }

        .period-icon svg {
            width: 15px;
            height: 15px;
        }

        /* DOCUMENTS */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .section-heading h2 svg {
            width: 16px;
            height: 16px;
            color: var(--blue2);
        }

        .document-count {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .document-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .document-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f6f7fb;
            border: 1px solid #edf0f6;
        }

        .document-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .document-icon {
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

        .document-icon svg {
            width: 15px;
            height: 15px;
        }

        .document-name {
            font-size: 11px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .document-file {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
            overflow-wrap: anywhere;
        }

        .document-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            padding: 4px 9px;
            border-radius: 99px;
            background: #e5f5eb;
            color: var(--green);
            font-size: 9px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .document-status svg {
            width: 10px;
            height: 10px;
            flex-shrink: 0;
        }

        .no-document {
            padding: 18px;
            border-radius: 10px;
            background: #f6f7fb;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        .verification-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 12px;
            padding: 11px 13px;
            border-radius: 10px;
            background: #f4f8ff;
            border: 1px solid #dce6fa;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.55;
        }

        .verification-note svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            margin-top: 1px;
            color: var(--blue2);
        }

        /* FORM */
        .form-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
        }

        .form-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eaf1ff;
            color: var(--blue2);
        }

        .form-heading-icon svg {
            width: 18px;
            height: 18px;
        }

        .form-heading h2 {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 700;
        }

        .form-heading p {
            margin: 0;
            color: var(--soft);
            font-size: 10px;
        }

        .info-box {
            display: flex;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 18px;
            border-radius: 11px;
            background: #f4f8ff;
            border: 1px solid #d7e4ff;
            color: #334155;
            font-size: 10px;
            line-height: 1.65;
        }

        .info-box svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
            color: var(--blue2);
        }

        .info-box strong {
            display: block;
            margin-bottom: 2px;
            color: var(--text);
            font-size: 11px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .required {
            color: var(--red);
        }

        .form-control {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            background: #fafbfe;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
        }

        .form-control:focus {
            border-color: var(--blue2);
            background: white;
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .quick-title {
            margin: 0 0 8px;
            color: var(--soft);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .quick-options {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 16px;
        }

        .quick-button {
            padding: 6px 11px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: #f8fafc;
            color: #475569;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s;
        }

        .quick-button:hover {
            border-color: #bfd4fa;
            background: #f0f6ff;
            color: var(--blue2);
        }

        .quick-button.selected {
            border-color: var(--blue2);
            background: #eaf1ff;
            color: var(--blue2);
            font-weight: 700;
        }

        .note-box {
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #fafbfe;
        }

        .note-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .note-title svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .note-description {
            margin: 0 0 10px;
            color: var(--soft);
            font-size: 9px;
        }

        .note-box textarea {
            width: 100%;
            min-height: 115px;
            padding: 11px 12px;
            resize: vertical;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            background: white;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            line-height: 1.6;
        }

        .note-box textarea:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #edf0f5;
        }

        .form-actions-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: white;
            color: #475569;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .button svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .button:hover {
            background: #f5f7fb;
        }

        .button-primary {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .button-primary:hover {
            background: var(--blue-hover);
        }

        .button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .error-message {
            margin-top: 5px;
            color: var(--red);
            font-size: 10px;
            font-weight: 500;
        }

        .alert-error {
            padding: 12px 15px;
            margin-bottom: 16px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 11px;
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

        @media (max-width: 1050px) {
            .schedule-grid {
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

            .panel {
                padding: 16px;
            }

            .participant-name {
                font-size: 15px;
            }

            .information-grid {
                grid-template-columns: 1fr;
            }

            .information-item.full {
                grid-column: auto;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-actions-right {
                flex-direction: column-reverse;
            }

            .form-actions .button {
                width: 100%;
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
        'arrowleft' => '<path d="M19 12H5M12 19l-7-7 7-7"></path>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path>',
        'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>',
        'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h3"></path>',
        'folder'    => '<path d="M3 7h7l2 2h9v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><path d="M3 7V5a2 2 0 0 1 2-2h5l2 2"></path>',
        'info'      => '<circle cx="12" cy="12" r="9"></circle><path d="M12 11v5M12 8h.01"></path>',
        'check'     => '<path d="M20 6 9 17l-5-5"></path>',
        'send'      => '<path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path>',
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

    $peserta = $pengajuan->peserta;
    $namaPeserta = $peserta->nama ?? '-';

    $inisialPeserta = collect(preg_split('/\s+/', trim($namaPeserta)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $jenjangRaw = strtoupper((string) ($peserta->jenjang_pendidikan ?? ''));
    $jenjangLabel = $jenjangRaw === 'MAHASISWA'
        ? 'S1'
        : 'SMK / Vokasi';

    $programStudi = $peserta->jurusan ?? '-';
    $institusi = $peserta->nama_instansi ?? '-';

    $tanggalMulai = $pengajuan->tanggal_mulai
        ? \Carbon\Carbon::parse($pengajuan->tanggal_mulai)
        : null;

    $tanggalSelesai = $pengajuan->tanggal_selesai
        ? \Carbon\Carbon::parse($pengajuan->tanggal_selesai)
        : null;

    $durasiMagang = ($tanggalMulai && $tanggalSelesai)
        ? $tanggalMulai->diffInMonths($tanggalSelesai) . ' Bulan'
        : '-';

    $dokumen = collect($pengajuan->dokumen ?? []);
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
                    <div class="avatar-admin">{{ $inisialAdmin ?: 'TU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <a href="{{ route('admin-upt.wawancara') }}" class="back-link">
                {!! $svg('arrowleft') !!}
                Kembali ke Daftar Seleksi Wawancara
            </a>

            <section class="page-heading">
                <h1>Atur Jadwal Wawancara Tatap Muka</h1>
                <p>
                    Tentukan jadwal wawancara langsung (offline) dan ruangan
                    di Kantor UPT TIKP Surabaya untuk kandidat terpilih.
                </p>
            </section>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Jadwal belum dapat disimpan.</strong>
                    <ul style="margin:6px 0 0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="schedule-grid">

                {{-- KOLOM KIRI --}}
                <div class="left-column">

                    {{-- IDENTITAS PESERTA --}}
                    <section class="panel">
                        <div class="participant-header">
                            <div class="participant-photo">
                                @if (!empty($peserta->foto_profil))
                                    <img
                                        src="{{ asset('storage/' . $peserta->foto_profil) }}"
                                        alt="Foto {{ $namaPeserta }}"
                                        onerror="this.style.display='none';this.parentElement.textContent='{{ $inisialPeserta ?: 'P' }}'"
                                    >
                                @else
                                    {{ $inisialPeserta ?: 'P' }}
                                @endif
                            </div>

                            <div>
                                <div class="participant-name-row">
                                    <span class="participant-name">{{ $namaPeserta }}</span>
                                    <span class="verified">
                                        {!! $svg('check') !!} Lolos Seleksi Berkas
                                    </span>
                                </div>

                                <div class="participant-contact">
                                    <span class="contact-line">
                                        {!! $svg('mail') !!} {{ $peserta->email ?? '-' }}
                                    </span>
                                    <span class="contact-line">
                                        {!! $svg('phone') !!} {{ $peserta->no_telepon ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="information-grid">
                            <div class="information-item">
                                <div class="information-label">Universitas / Institusi</div>
                                <div class="information-value">{{ $institusi }}</div>
                            </div>

                            <div class="information-item">
                                <div class="information-label">Program Studi / Jenjang</div>
                                <div class="information-value">{{ $programStudi }}</div>
                            </div>

                            <div class="information-item">
                                <div class="information-label">Jenjang</div>
                                <div class="information-value highlight">{{ $jenjangLabel }}</div>
                            </div>

                            <div class="information-item">
                                <div class="information-label">Tujuan Magang</div>
                                <div class="information-value highlight" style="font-size:14px;">
                                    {{ $pengajuan->tujuan_magang ?? 'UPT TIKP' }}
                                </div>
                            </div>

                            <div class="information-item full">
                                <span class="period-icon">{!! $svg('calendar') !!}</span>
                                <div class="information-label">Periode &amp; Durasi Magang</div>
                                <div class="information-value">
                                    {{ $durasiMagang }}
                                    @if ($tanggalMulai && $tanggalSelesai)
                                        &bull;
                                        {{ $tanggalMulai->translatedFormat('d F Y') }}
                                        &mdash;
                                        {{ $tanggalSelesai->translatedFormat('d F Y') }}
                                    @else
                                        &bull; Periode belum tersedia
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- DOKUMEN TERLAMPIR --}}
                    <section class="panel">
                        <div class="section-heading">
                            <h2>
                                {!! $svg('folder') !!} Dokumen Terlampir
                            </h2>

                            <span class="document-count">
                                {{ $dokumen->count() }} Dokumen Lengkap
                            </span>
                        </div>

                        @if ($dokumen->isNotEmpty())
                            <div class="document-list">
                                @foreach ($dokumen as $item)
                                    <div class="document-item">
                                        <div class="document-left">
                                            <div class="document-icon">
                                                {!! $svg('doc') !!}
                                            </div>

                                            <div>
                                                <div class="document-name">
                                                    {{ $item->jenis_dokumen }}
                                                </div>

                                                <div class="document-file">
                                                    {{ strtoupper(pathinfo($item->file_path ?? '', PATHINFO_EXTENSION) ?: 'PDF') }} &bull; Terverifikasi
                                                </div>
                                            </div>
                                        </div>

                                        <span class="document-status">
                                            {!! $svg('check') !!} Lengkap
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="no-document">
                                Belum ada dokumen yang dilampirkan.
                            </div>
                        @endif

                        <div class="verification-note">
                            {!! $svg('info') !!}
                            <span>
                                Seluruh berkas pendaftaran telah dinyatakan Valid &amp; Memenuhi Syarat
                                pada tahap seleksi administratif penempatan UPT TIKP.
                            </span>
                        </div>
                    </section>

                </div>

                {{-- KOLOM KANAN --}}
                <div class="right-column">

                    <section class="panel">
                        <div class="form-heading">
                            <div class="form-heading-icon">
                                {!! $svg('calendar') !!}
                            </div>

                            <div>
                                <h2>Formulir Jadwal Wawancara</h2>
                                <p>Atur jadwal seleksi tahap akhir untuk pelamar ini.</p>
                            </div>
                        </div>

                        <div class="info-box">
                            {!! $svg('info') !!}

                            <div>
                                <strong>Ketentuan Wawancara Tatap Muka</strong>
                                Wawancara dilaksanakan secara langsung di Kantor UPT TIKP
                                Dinas Pendidikan Provinsi Jawa Timur,
                                Jl. Jagir Wonokromo No. 350, Surabaya.
                            </div>
                        </div>

                        <form
                            action="{{ route('admin-upt.wawancara.simpan-jadwal', $pengajuan->id_pengajuan) }}"
                            method="POST"
                            id="schedule-form"
                        >
                            @csrf

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="tanggal">
                                        TANGGAL WAWANCARA
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="tanggal"
                                        name="tanggal"
                                        class="form-control"
                                        min="{{ now()->format('Y-m-d') }}"
                                        value="{{ old('tanggal') }}"
                                        required
                                    >

                                    @error('tanggal')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="waktu">
                                        WAKTU SESI (WIB)
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        type="time"
                                        id="waktu"
                                        name="waktu"
                                        class="form-control"
                                        value="{{ old('waktu') }}"
                                        required
                                    >

                                    @error('waktu')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- PILIHAN CEPAT TANGGAL --}}
                            <div class="quick-title">PILIH CEPAT</div>

                            <div class="quick-options" id="date-options">
                                @for ($i = 1; $i <= 4; $i++)
                                    @php
                                        $quickDate = now()->addDays($i);
                                    @endphp

                                    <button
                                        type="button"
                                        class="quick-button date-option"
                                        data-date="{{ $quickDate->format('Y-m-d') }}"
                                    >
                                        {{ $quickDate->locale('id')->translatedFormat('l d/m') }}
                                    </button>
                                @endfor
                            </div>

                            {{-- PILIHAN CEPAT WAKTU --}}
                            <div class="quick-options" id="time-options">
                                @foreach (['09:00', '10:30', '13:00', '14:30'] as $jam)
                                    <button
                                        type="button"
                                        class="quick-button time-option"
                                        data-time="{{ $jam }}"
                                    >
                                        {{ $jam }} WIB
                                    </button>
                                @endforeach
                            </div>

                            {{-- CATATAN --}}
                            <div class="note-box">
                                <div class="note-title">
                                    {!! $svg('doc') !!}
                                    CATATAN KHUSUS &amp; INSTRUKSI KEHADIRAN
                                </div>

                                <p class="note-description">
                                    Akan dikirim via email &amp; tampil di portal peserta.
                                </p>

                                <textarea
                                    name="catatan_instruksi"
                                    id="catatan_instruksi"
                                    maxlength="1000"
                                    placeholder="Tuliskan instruksi kehadiran, seperti membawa dokumen asli, hadir 15 menit sebelum wawancara, atau ketentuan lainnya..."
                                >{{ old('catatan_instruksi') }}</textarea>

                                @error('catatan_instruksi')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-actions">
                                <button
                                    type="button"
                                    class="button"
                                    id="reset-form-btn"
                                >
                                    Reset Form
                                </button>

                                <div class="form-actions-right">
                                    <a
                                        href="{{ route('admin-upt.wawancara') }}"
                                        class="button"
                                    >
                                        Batal
                                    </a>

                                    <button
                                        type="submit"
                                        class="button button-primary"
                                        id="submit-button"
                                    >
                                        {!! $svg('send') !!}
                                        Simpan Jadwal Wawancara
                                    </button>
                                </div>
                            </div>

                        </form>
                    </section>

                </div>

            </div>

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

    // Pilihan cepat tanggal
    document.querySelectorAll('.date-option').forEach(function (button) {
        button.addEventListener('click', function () {
            var tanggalInput = document.getElementById('tanggal');
            if (tanggalInput) {
                tanggalInput.value = this.dataset.date;
            }

            document.querySelectorAll('.date-option').forEach(function (item) {
                item.classList.remove('selected');
            });

            this.classList.add('selected');
        });
    });

    // Pilihan cepat waktu
    document.querySelectorAll('.time-option').forEach(function (button) {
        button.addEventListener('click', function () {
            var waktuInput = document.getElementById('waktu');
            if (waktuInput) {
                waktuInput.value = this.dataset.time;
            }

            document.querySelectorAll('.time-option').forEach(function (item) {
                item.classList.remove('selected');
            });

            this.classList.add('selected');
        });
    });

    // Reset seluruh field form jadwal & catatan
    document.getElementById('reset-form-btn')?.addEventListener('click', function () {
        var tanggalInput = document.getElementById('tanggal');
        var waktuInput = document.getElementById('waktu');
        var catatanInput = document.getElementById('catatan_instruksi');
        if (tanggalInput) tanggalInput.value = '';
        if (waktuInput) waktuInput.value = '';
        if (catatanInput) catatanInput.value = '';

        document.querySelectorAll('.quick-button.selected').forEach(function (item) {
            item.classList.remove('selected');
        });
    });

    // Mencegah tombol diklik berulang saat form dikirim
    document.getElementById('schedule-form')?.addEventListener('submit', function () {
        var button = document.getElementById('submit-button');
        if (button) {
            button.disabled = true;
            button.textContent = 'Menyimpan...';
        }
    });
</script>

</body>
</html>