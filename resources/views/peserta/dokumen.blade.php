<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a56d6">
    <title>Unggah Dokumen - Dispendik Jatim</title>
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

        body.menu-open,
        body.modal-open {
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
            padding: 28px 28px 40px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .panel {
            position: relative;
            overflow: hidden;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(25, 35, 70, 0.08);
        }

        /* Header tahapan */
        .stage-head {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 26px;
        }

        .stage-icon,
        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #e4eafb;
            color: var(--blue2);
        }

        .stage-icon {
            width: 44px;
            height: 44px;
        }

        .stage-icon svg {
            width: 21px;
            height: 21px;
        }

        .stage-label {
            margin: 0 0 3px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.6px;
        }

        .stage-title {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .stage-badge {
            padding: 3px 10px;
            border-radius: 99px;
            background: #e4eafb;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0;
        }

        /* Stepper (Konsisten dengan Dashboard) */
        .stepper-wrap {
            margin: -10px -10px 24px;
            padding: 10px 10px 0;
            overflow-x: auto;
        }

        .stepper {
            position: relative;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            min-width: 640px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .stepper::before,
        .stepper::after {
            content: "";
            position: absolute;
            top: 19px;
            left: 10%;
            height: 3px;
            border-radius: 99px;
        }

        .stepper::before {
            right: 10%;
            background: #e3e6f1;
        }

        .stepper::after {
            width: var(--progress-width, 20%);
            background: var(--blue);
        }

        .step {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 4px;
            text-align: center;
        }

        .step-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            min-width: 40px;
            min-height: 40px;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
            margin-bottom: 10px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: #eceef6;
            color: #9a9db0;
        }

        .step-circle svg {
            width: 18px;
            height: 18px;
        }

        .step-text {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 0;
        }

        .step.done .step-circle {
            background: var(--blue);
            color: #fff;
        }

        .step.current .step-circle {
            background: #5f8fe8;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(95, 143, 232, 0.22);
        }

        .step.fail .step-circle {
            background: #dc2626;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.18);
        }

        .step-no {
            color: #9a9db0;
            font-size: 10px;
            font-weight: 600;
        }

        .step-name {
            margin: 2px 0;
            color: #8a8da0;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
        }

        .step-sub {
            color: #b0b3c3;
            font-size: 10px;
        }

        .step.done .step-no,
        .step.current .step-no {
            color: var(--blue2);
            font-weight: 700;
        }

        .step.done .step-name,
        .step.current .step-name,
        .step.fail .step-name {
            color: var(--text);
            font-weight: 700;
        }

        .step.done .step-sub,
        .step.current .step-sub {
            color: #3a3f55;
        }

        .step.fail .step-no,
        .step.fail .step-sub {
            color: #dc2626;
            font-weight: 600;
        }

        /* Notifikasi Flash (Tengah atas layar untuk desktop & mobile) */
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

        .flash-error {
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #f4b8b4;
            border-radius: 10px;
            background: #fdeceb;
            color: #b42318;
            font-size: 12px;
        }

        /* Kartu Formulir */
        .form-card {
            padding: 20px 22px 24px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
        }

        .form-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e8eaf2;
        }

        .form-head-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
        }

        .icon-box svg {
            width: 18px;
            height: 18px;
        }

        .form-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .form-sub {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border: 1px solid #fbd9a0;
            border-radius: 99px;
            background: #fff6e5;
            color: #b45309;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #f59e0b;
        }

        .status-pill.is-complete {
            border-color: #a7e3c0;
            background: #e9f9ef;
            color: #15803d;
        }

        .status-pill.is-complete::before {
            background: #16a34a;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 14px;
            font-size: 14px;
            font-weight: 700;
        }

        .section-title svg {
            width: 16px;
            height: 16px;
            color: var(--blue2);
        }

        /* Baris dokumen */
        .doc-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .doc-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            transition: border-color 0.15s ease;
        }

        .doc-row:not(.is-uploaded) {
            background: #faf9ff;
            box-shadow: 0 2px 5px rgba(25, 35, 70, 0.05);
        }

        .doc-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #e4eafb;
            color: var(--blue2);
        }

        .doc-row:not(.is-uploaded) .doc-icon {
            background: #eceef6;
            color: var(--muted);
        }

        .doc-icon svg {
            width: 18px;
            height: 18px;
        }

        .doc-info {
            flex: 1;
            min-width: 0;
        }

        .doc-title {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .doc-badge {
            padding: 2px 9px;
            border: 1px solid;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 600;
        }

        .doc-badge.ok {
            border-color: #a7e3c0;
            background: #e9f9ef;
            color: #15803d;
        }

        .doc-badge.warn {
            border-color: #fbd9a0;
            background: #fff6e5;
            color: #b45309;
        }

        .doc-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
            word-break: break-all;
        }

        .doc-meta svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
            color: var(--blue2);
        }

        .doc-error {
            margin-top: 5px;
            color: #dc2626;
            font-size: 11px;
            font-weight: 500;
        }

        .doc-error:empty {
            display: none;
        }

        .doc-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .btn svg {
            width: 14px;
            height: 14px;
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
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

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .doc-upload-form {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .file-input {
            display: none;
        }

        /* ================= BARIS TOMBOL BAWAH (SESUAI FIGMA) ================= */
        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
        }

        .bottom-hint {
            margin: 0 auto 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .bottom-actions .btn {
            padding: 11px 22px;
            font-size: 13px;
        }

        /* ================= MODAL KONFIRMASI PENGIRIMAN ================= */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.55);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0s linear 0.2s;
        }

        .modal-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            transition-delay: 0s;
        }

        .modal-box {
            width: 100%;
            max-width: 430px;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.2);
            transform: translateY(8px);
            transition: transform 0.2s ease;
        }

        .modal-backdrop.is-open .modal-box {
            transform: translateY(0);
        }

        .modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            margin-bottom: 14px;
            border-radius: 10px;
            background: #fff6e5;
            color: #d97706;
        }

        .modal-icon svg {
            width: 22px;
            height: 22px;
        }

        .modal-title {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
        }

        .modal-desc {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .modal-actions .btn {
            padding: 10px 18px;
            font-size: 13px;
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

            .panel {
                padding: 18px 14px 20px;
            }

            .form-card {
                padding: 16px 14px 18px;
            }

            .form-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .doc-row {
                flex-wrap: wrap;
            }

            .doc-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .doc-upload-form {
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .bottom-actions {
                flex-wrap: wrap;
            }

            .bottom-hint {
                width: 100%;
            }
        }

        /* ================= STEPPER VERTIKAL DI LAYAR KECIL (Konsisten dengan Dashboard) ================= */
        @media (max-width: 760px) {
            .stepper-wrap {
                margin: 0 0 20px;
                padding: 0;
                overflow: visible;
            }

            .stepper {
                grid-template-columns: 1fr;
                min-width: 0;
            }

            .stepper::before,
            .stepper::after {
                display: none;
            }

            .step {
                flex-direction: row;
                align-items: flex-start;
                gap: 14px;
                padding: 0 0 22px;
                text-align: left;
            }

            .step:last-child {
                padding-bottom: 0;
            }

            .step-circle {
                margin-bottom: 0;
            }

            .step-text {
                align-items: flex-start;
                padding-top: 2px;
            }

            .step-name {
                font-size: 13px;
            }

            .step-sub {
                font-size: 11px;
            }

            .step:not(:last-child)::after {
                content: "";
                position: absolute;
                top: 36px;
                bottom: -4px;
                left: 18.5px;
                width: 3px;
                border-radius: 99px;
                background: #e3e6f1;
            }

            .step.linked:not(:last-child)::after {
                background: var(--blue);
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

            .bottom-actions .btn {
                flex: 1;
            }

            .modal-actions {
                flex-direction: column-reverse;
            }

            .modal-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 520px) {
            .stage-head {
                gap: 12px;
                margin-bottom: 20px;
            }

            .stage-icon {
                width: 40px;
                height: 40px;
            }

            .stage-title {
                gap: 8px;
                font-size: 17px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .scrim,
            .flash-success,
            .doc-row,
            .btn,
            .modal-backdrop,
            .modal-box {
                transition: none;
                animation: none;
            }
        }
    </style>
</head>
<body>
    @php
        /* Link aman (sama dengan dashboard): jika nama route belum ada, jatuh ke alamat cadangan */
        $rute = fn (string $nama, string $cadangan = '#') =>
            \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : $cadangan;

        $urlBeranda = $rute('peserta.dashboard', url('/dashboard/pendaftar'));
        $urlDokumen = $rute('peserta.dokumen.index', '#');
        $urlSurat   = $rute('peserta.surat-keterangan', '#');
        $urlProfil  = $rute('peserta.profil', '#');
        $urlLogout  = $rute('logout', '#');

        $user = $peserta ?? auth('peserta')->user();
        $namaPeserta = $user?->nama ?? 'Peserta';
        $jenjang = $user?->jenjang_pendidikan ?? null;
        $labelJenjang = $jenjang === 'SMK' ? 'Siswa SMK Terdaftar' : ($jenjang === 'MAHASISWA' ? 'Mahasiswa Terdaftar' : 'Peserta Magang');

        // Status pengajuan dan jadwal wawancara dari database.
        $statusPengajuan = $pengajuan?->status_pengajuan;
        $jadwalWawancara = $jadwalWawancara ?? null;
        $hasilSeleksi = $hasilSeleksi ?? $pengajuan?->hasilSeleksi;
        $statusKehadiran = $jadwalWawancara?->status_kehadiran;
        $kehadiranTerkonfirmasi = $statusKehadiran === 'Terkonfirmasi';

        // Bedakan penolakan saat verifikasi berkas dan penolakan hasil seleksi.
        $ditolakSaatVerifikasi = $statusPengajuan === 'Ditolak' && !$hasilSeleksi;
        $hasilSeleksiSudahKeluar = in_array($statusPengajuan, ['Diterima', 'Ditolak'], true)
            && (bool) $hasilSeleksi;

        // Menentukan tahapan berdasarkan status terbaru di tabel pengajuan.
        if (!$sudahDikirim) {
            $tahapAktif = 2;
        } elseif (in_array($statusPengajuan, ['Diajukan', 'Terverifikasi'], true)) {
            $tahapAktif = 3;
        } elseif ($statusPengajuan === 'Wawancara') {
            $tahapAktif = 4;
        } elseif ($statusPengajuan === 'Diterima' || $hasilSeleksiSudahKeluar) {
            $tahapAktif = 5;
        } elseif ($ditolakSaatVerifikasi) {
            $tahapAktif = 3;
        } else {
            $tahapAktif = 2;
        }

        $progressWidth = match ($tahapAktif) {
            2 => '20%',
            3 => '40%',
            4 => '60%',
            5 => '80%',
            default => '0%',
        };

        $icons = [
            'home'      => '<path d="m3 10 9-7 9 7"></path><path d="M5 9v12h14V9"></path><path d="M9 21v-7h6v7"></path>',
            'doc'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
            'badge'     => '<circle cx="12" cy="9" r="5"></circle><path d="m8.5 13.5-1.5 7.5 5-3 5 3-1.5-7.5"></path>',
            'user'      => '<circle cx="12" cy="8" r="3.5"></circle><path d="M5 20v-1.5a7 7 0 0 1 14 0V20z"></path>',
            'help'      => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
            'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
            'checklist' => '<rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="m8 9 1.5 1.5L12 8M14 9.5h3M8 15l1.5 1.5L12 14M14 15.5h3"></path>',
            'check'     => '<path d="m5 12 5 5 9-10"></path>',
            'bell'      => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
            'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"></path>',
            'folder'    => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>',
            'eye'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle>',
            'upload'    => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"></path>',
            'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"></path>',
            'warning'   => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line>',
        ];
        $svg = fn ($name) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';

        $docIcons = [
            'cv'        => '<rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="9" cy="11" r="2"></circle><path d="M5.5 17a3.5 3.5 0 0 1 7 0M15 9h3M15 12h3"></path>',
            'surat'     => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path>',
            'proposal'  => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path>',
            'transkrip' => '<path d="M22 9 12 4 2 9l10 5 10-5z"></path><path d="M6 11.5V16c0 1.2 2.7 3 6 3s6-1.8 6-3v-4.5"></path><path d="M22 9v6"></path>',
        ];

        $steps = [
            [
                'no' => 1,
                'nama' => 'Isi Data Diri & Tujuan',
                'sub' => 'Terverifikasi Sistem',
                'status' => 'done',
                'icon' => '<path d="m5 12 5 5 9-10"></path>',
            ],
            [
                'no' => 2,
                'nama' => 'Unggah Dokumen',
                'sub' => $sudahDikirim ? 'Berkas Lengkap' : 'Sedang Berlangsung',
                'status' => $sudahDikirim ? 'done' : 'current',
                'icon' => $sudahDikirim
                    ? '<path d="m5 12 5 5 9-10"></path>'
                    : '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5"></path>',
            ],
            [
                'no' => 3,
                'nama' => 'Verifikasi Berkas',
                'sub' => match ($statusPengajuan) {
                    'Diajukan' => 'Sedang Berlangsung',
                    'Terverifikasi', 'Wawancara', 'Diterima' => 'Lolos Seleksi Berkas',
                    'Ditolak' => 'Tidak Lolos Verifikasi',
                    default => 'Menunggu Seleksi Dokumen',
                },
                'status' => $ditolakSaatVerifikasi
                    ? 'fail'
                    : (in_array($statusPengajuan, ['Wawancara', 'Diterima'], true) || $hasilSeleksiSudahKeluar
                        ? 'done'
                        : ($tahapAktif === 3 ? 'current' : '')),
                'icon' => in_array($statusPengajuan, ['Wawancara', 'Diterima'], true)
                    ? '<path d="m5 12 5 5 9-10"></path>'
                    : '<path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z"></path><circle cx="12" cy="10" r="2"></circle><path d="M8.5 16a3.5 3.5 0 0 1 7 0"></path>',
            ],
            [
                'no' => 4,
                'nama' => 'Wawancara',
                'sub' => $kehadiranTerkonfirmasi
                    ? 'Kehadiran Terkonfirmasi'
                    : ($jadwalWawancara ? 'Menunggu Konfirmasi Kehadiran' : 'Jadwal Ditentukan'),
                'status' => ($kehadiranTerkonfirmasi || $hasilSeleksiSudahKeluar || $statusPengajuan === 'Diterima')
                    ? 'done'
                    : ($tahapAktif === 4 ? 'current' : ''),
                'icon' => $kehadiranTerkonfirmasi
                    ? '<path d="m5 12 5 5 9-10"></path>'
                    : '<circle cx="9" cy="8" r="3"></circle><path d="M3 20v-1a5 5 0 0 1 10 0v1M16 5.5a3 3 0 0 1 0 5M19 3a7 7 0 0 1 0 10"></path>',
            ],
            [
                'no' => 5,
                'nama' => 'Pengumuman Kelulusan',
                'sub' => match ($statusPengajuan) {
                    'Diterima' => 'Dinyatakan Diterima',
                    'Ditolak' => 'Dinyatakan Tidak Diterima',
                    default => 'Surat Keputusan Resmi',
                },
                'status' => ($hasilSeleksiSudahKeluar || $statusPengajuan === 'Diterima')
                    ? ($statusPengajuan === 'Ditolak' ? 'fail' : 'current')
                    : '',
                'icon' => '<path d="M3 11v3a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1z"></path><path d="M15 8.5a4.5 4.5 0 0 1 0 7M18 6a8 8 0 0 1 0 12"></path>',
            ],
        ];
    @endphp

    <div class="app">

        {{-- ============ SIDEBAR (di HP/tablet menjadi menu geser) ============ --}}
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="Logo Dinas Pendidikan Jawa Timur" onerror="this.style.display='none'">
                <div>
                    <span class="brand-tag">DINDIK JATIM</span>
                    <div class="brand-title">Student Portal</div>
                    <div class="brand-sub">Dinas Pendidikan<br>Provinsi Jawa Timur</div>
                </div>
            </div>

            <nav class="nav" aria-label="Menu utama">
                <a href="{{ $urlBeranda }}" class="nav-link">{!! $svg('home') !!} Beranda</a>
                <a href="{{ $urlDokumen }}" class="nav-link active" aria-current="page">{!! $svg('doc') !!} Dokumen Magang</a>
                <a href="{{ $urlSurat }}" class="nav-link">{!! $svg('badge') !!} Surat Keterangan</a>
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

                <section class="panel">
                    <div class="stage-head">
                        <div class="stage-icon" aria-hidden="true">{!! $svg('checklist') !!}</div>
                        <div>
                            <p class="stage-label">TAHAPAN BERJALAN</p>
                            <h1 class="stage-title">
                                {{ match ($tahapAktif) { 2 => 'Sedang Mengisi Berkas Pendaftaran', 3 => 'Sedang Menunggu Seleksi Dokumen', 4 => 'Tahap Wawancara', 5 => 'Pengumuman Kelulusan', default => 'Proses Pendaftaran' } }}
                                <span class="stage-badge">
                                    Tahap {{ $tahapAktif }} dari 5
                                </span>
                            </h1>
                        </div>
                    </div>

                    <div class="stepper-wrap">
                        <ol class="stepper" style="--progress-width:{{ $progressWidth }};">
                            @foreach ($steps as $i => $step)
                                @php
                                    $tersambung = ($i + 1) < $tahapAktif;
                                @endphp
                                <li class="step {{ $step['status'] }}{{ $tersambung ? ' linked' : '' }}">
                                    <div class="step-circle">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $step['icon'] !!}</svg>
                                    </div>
                                    <div class="step-text">
                                        <span class="step-no">Langkah {{ $step['no'] }}</span>
                                        <span class="step-name">{{ $step['nama'] }}</span>
                                        <span class="step-sub">{{ $step['sub'] }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    @if (session('error'))
                        <div class="flash-error" role="alert">{{ session('error') }}</div>
                    @endif

                    <div class="form-card">
                        <div class="form-head">
                            <div class="form-head-left">
                                <div class="icon-box" aria-hidden="true">{!! $svg('folder') !!}</div>
                                <div>
                                    <h2 class="form-title">Formulir Kelengkapan Magang</h2>
                                    <p class="form-sub">Pastikan seluruh informasi terisi akurat sesuai identitas resmi</p>
                                </div>
                            </div>
                            <span class="status-pill {{ $jumlahTerunggah === 4 ? 'is-complete' : '' }}">
                                {{ $jumlahTerunggah === 4 ? 'Dokumen Lengkap' : 'Proses Pengisian' }}
                            </span>
                        </div>

                        <h3 class="section-title">
                            {!! $svg('doc') !!}
                            Unggah Berkas Persyaratan
                        </h3>

                        <div class="doc-list">
                            @foreach ($dokumen as $d)
                                @php $ada = !empty($d['file']); @endphp
                                <div class="doc-row {{ $ada ? 'is-uploaded' : '' }}" data-doc>
                                    <div class="doc-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $docIcons[$d['icon']] ?? $docIcons['proposal'] !!}</svg>
                                    </div>

                                    <div class="doc-info">
                                        <div class="doc-title">
                                            <span>{{ $d['nama'] }}</span>
                                            <span class="doc-badge {{ $ada ? 'ok' : 'warn' }}">
                                                {{ $ada ? 'Terunggah' : 'Belum Diunggah' }}
                                            </span>
                                        </div>
                                        <div class="doc-meta">
                                            {!! $svg('doc') !!}
                                            <span>
                                                @if ($ada)
                                                    {{ $d['file'] }}@if (!empty($d['size'])) &bull; {{ $d['size'] }}@endif (Maks {{ $d['max'] }}MB)
                                                @else
                                                    Wajib format PDF &bull; Ukuran maksimal {{ $d['max'] }}MB
                                                @endif
                                            </span>
                                        </div>
                                        {{-- Pesan error: dari server (setelah gagal kirim) atau dari JavaScript --}}
                                        <div class="doc-error" data-error>@if ($errors->has('file') && old('jenis_dokumen') === $d['jenis']){{ $errors->first('file') }}@endif</div>
                                    </div>

                                    <div class="doc-actions">
                                        @if ($ada)
                                            <a href="{{ $d['url'] }}" target="_blank" rel="noopener" class="btn btn-outline">
                                                {!! $svg('eye') !!}
                                                Lihat
                                            </a>
                                        @endif

                                        @if (!$sudahDikirim)
                                            <form method="POST" action="{{ route('peserta.dokumen.store') }}"
                                                enctype="multipart/form-data" class="doc-upload-form">
                                                @csrf
                                                <input type="hidden" name="jenis_dokumen" value="{{ $d['jenis'] }}">
                                                <input
                                                    class="file-input"
                                                    type="file"
                                                    name="file"
                                                    accept="application/pdf,.pdf"
                                                    required
                                                    data-file
                                                    data-max="{{ $d['max'] }}"
                                                >
                                                <button type="button"
                                                    class="btn {{ $ada ? 'btn-outline' : 'btn-primary' }} pick-button"
                                                    data-pick>
                                                    {!! $svg('upload') !!}
                                                    <span data-pick-label>{{ $ada ? 'Ganti Berkas' : 'Unggah Berkas' }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if (!$sudahDikirim)
                            <div class="bottom-actions">
                                @if ($jumlahTerunggah < 4)
                                    <p class="bottom-hint">
                                        Lengkapi seluruh dokumen wajib terlebih dahulu (<strong>{{ $jumlahTerunggah }}/4</strong> terunggah).
                                    </p>
                                @endif

                                <a href="{{ $urlBeranda }}" class="btn btn-outline">
                                    Simpan Draf
                                </a>

                                <form id="formKirimPengajuan" method="POST" action="{{ route('peserta.dokumen.kirim') }}" style="margin:0;">
                                    @csrf
                                    <button type="button"
                                            class="btn btn-primary"
                                            id="btnBukaKonfirmasi"
                                            {{ $jumlahTerunggah < 4 ? 'disabled' : '' }}>
                                        Kirim Berkas Pendaftaran
                                        {!! $svg('arrow') !!}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </section>
            </main>
        </div>
    </div>

    {{-- ============ MODAL KONFIRMASI PENGIRIMAN ============ --}}
    <div class="modal-backdrop" id="modalKonfirmasi" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-box">
            <div class="modal-icon" aria-hidden="true">{!! $svg('warning') !!}</div>
            <h3 class="modal-title" id="modalTitle">Kirim Berkas Pendaftaran?</h3>
            <p class="modal-desc">
                Seluruh dokumen wajib sudah lengkap. Pastikan semua berkas yang Anda unggah sudah benar, karena <strong>setelah dikirim dokumen tidak dapat diganti lagi.</strong>
            </p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" id="btnBatalKirim">Periksa Kembali</button>
                <button type="button" class="btn btn-primary" id="btnYaKirim">
                    Ya, Kirim Pengajuan
                    {!! $svg('arrow') !!}
                </button>
            </div>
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

        // Validasi dan unggah otomatis berkas PDF
        (function () {
            document.querySelectorAll('[data-doc]').forEach(function (row) {
                var input = row.querySelector('[data-file]');
                var pick  = row.querySelector('[data-pick]');
                var label = row.querySelector('[data-pick-label]');
                var err   = row.querySelector('[data-error]');

                if (!input || !pick) return;

                var maxMb = parseFloat(input.dataset.max);

                pick.addEventListener('click', function () {
                    input.click();
                });

                input.addEventListener('change', function () {
                    var file = input.files[0];
                    err.textContent = '';
                    if (!file) return;

                    var isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
                    if (!isPdf) {
                        err.textContent = 'Berkas harus berformat PDF.';
                        input.value = '';
                        return;
                    }
                    if (file.size > maxMb * 1024 * 1024) {
                        err.textContent = 'Ukuran berkas melebihi ' + maxMb + 'MB.';
                        input.value = '';
                        return;
                    }

                    pick.disabled = true;
                    if (label) label.textContent = 'Mengunggah...';
                    input.form.requestSubmit();
                });
            });
        })();

        // Modal konfirmasi sebelum kirim pengajuan
        (function () {
            var btnBuka  = document.getElementById('btnBukaKonfirmasi');
            var modal    = document.getElementById('modalKonfirmasi');
            var btnBatal = document.getElementById('btnBatalKirim');
            var btnYa    = document.getElementById('btnYaKirim');
            var form     = document.getElementById('formKirimPengajuan');

            if (!btnBuka || !modal || !form) return;

            function openModal() {
                document.body.classList.add('modal-open');
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                btnBatal.focus();
            }

            function closeModal() {
                document.body.classList.remove('modal-open');
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                btnBuka.focus();
            }

            btnBuka.addEventListener('click', function () {
                if (!btnBuka.disabled) openModal();
            });

            btnBatal.addEventListener('click', closeModal);

            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });

            btnYa.addEventListener('click', function () {
                btnYa.disabled = true;
                btnYa.textContent = 'Mengirim...';
                form.submit();
            });
        })();
    </script>
</body>
</html>