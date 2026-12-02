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
            --border: #dfe3ee;
            --bg: #f6f8fc;
            --green: #16a34a;
            --green-dark: #15803d;
            --green-hover: #15803d;
            --red: #dc2626;
            --sidebar-w: 240px;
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
            padding: 22px 14px 26px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a5be0 0%, #0050cf 100%);
            color: white;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: 85px;
            right: -85px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            bottom: -85px;
            left: -75px;
            width: 310px;
            height: 310px;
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
            margin-bottom: 24px;
        }

        .brand-logo {
            width: 48px;
            height: 68px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: 2px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 10px;
            line-height: 1.35;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            border: 0;
            border-radius: 10px;
            background: none;
            color: white;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            text-align: left;
            cursor: pointer;
        }

        .nav-link svg {
            width: 17px;
            height: 17px;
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
            gap: 6px;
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
            min-height: 64px;
            padding: 10px 28px;
            border-bottom: 1px solid var(--border);
            background: white;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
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
            margin: 2px 0 0;
            color: var(--soft);
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1.1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 16px;
        }

        .bell {
            display: flex;
            padding: 4px;
            border: 0;
            background: none;
            color: #64748b;
            cursor: pointer;
        }

        .bell svg {
            width: 16px;
            height: 16px;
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
            font-size: 11px;
            font-weight: 700;
            color: var(--text);
        }

        .user-role {
            color: var(--soft);
            font-size: 9px;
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
            max-width: 1280px;
            margin: 0 auto;
            padding: 22px 28px 36px;
        }

        .top-bar-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .back-link svg {
            width: 13px;
            height: 13px;
        }

        .back-link:hover {
            color: var(--blue2);
        }

        .candidate-select {
            height: 30px;
            padding: 0 26px 0 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
        }

        .candidate-select:focus {
            border-color: var(--blue2);
        }

        .page-heading {
            margin-bottom: 16px;
        }

        .page-title {
            margin: 0 0 4px;
            font-size: 21px;
            font-weight: 800;
            color: var(--text);
        }

        .page-description {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.55;
        }

        /* CARD */
        .card {
            padding: 20px 22px;
            margin-bottom: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 1px 3px rgba(25, 35, 70, 0.04);
        }

        /* PARTICIPANT CARD */
        .participant-card {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.15fr);
            align-items: center;
            gap: 20px;
        }

        .participant-info {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .participant-avatar-wrap {
            position: relative;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
        }

        .participant-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #e8f1ff;
            color: var(--blue2);
            font-size: 14px;
            font-weight: 700;
        }

        .participant-check {
            position: absolute;
            right: -1px;
            bottom: -1px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 2px solid white;
            background: var(--blue2);
            color: white;
        }

        .participant-check svg {
            width: 8px;
            height: 8px;
        }

        .participant-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .participant-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--text);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 700;
            line-height: 1.3;
        }

        .status-accepted {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: var(--green-dark);
        }

        .status-rejected {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: var(--red);
        }

        .status-pending {
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #b45309;
        }

        .period-badge {
            display: inline-flex;
            align-items: center;
            margin: 5px 0 5px;
            padding: 2px 8px;
            border-radius: 99px;
            border: 1px solid #dbeafe;
            background: #f8fbff;
            color: #2563eb;
            font-size: 9px;
            font-weight: 600;
        }

        .participant-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .participant-detail svg {
            width: 11px;
            height: 11px;
            flex-shrink: 0;
            color: var(--soft);
        }

        .participant-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-box {
            min-width: 0;
            padding: 12px 13px;
            border-radius: 8px;
            border: 1px solid #eef1f6;
            background: #f9fafc;
        }

        .summary-box small {
            display: block;
            margin-bottom: 5px;
            color: var(--soft);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.45px;
            text-transform: uppercase;
        }

        .summary-box strong {
            display: block;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        /* FORM SECTION */
        .form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .form-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 5px;
            background: var(--blue2);
            color: white;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .form-label svg {
            width: 11px;
            height: 11px;
            flex-shrink: 0;
        }

        .ready-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 99px;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: var(--green-dark);
            font-size: 9px;
            font-weight: 700;
        }

        .ready-badge i {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--green);
            display: inline-block;
        }

        .form-title {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 800;
            color: var(--text);
        }

        .form-description {
            max-width: 620px;
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .field {
            min-width: 0;
            margin-bottom: 15px;
        }

        .field-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
        }

        .field label {
            display: inline-block;
            color: #334155;
            font-size: 10px;
            font-weight: 700;
        }

        .field-heading label {
            margin-bottom: 0;
        }

        .gen-link {
            padding: 0;
            border: 0;
            background: none;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .gen-link:hover {
            color: var(--blue-hover);
        }

        .required {
            color: var(--red);
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 11px;
            transform: translateY(-50%);
            display: inline-flex;
            color: var(--soft);
            pointer-events: none;
        }

        .input-icon svg {
            width: 13px;
            height: 13px;
        }

        .field input {
            width: 100%;
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: white;
            color: var(--text);
            font-size: 11px;
        }

        .field input.has-icon {
            padding-left: 31px;
        }

        .field input:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, 0.1);
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .upload-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px;
            border: 1px dashed #c7d6f0;
            border-radius: 9px;
            background: #fafbfe;
            text-align: center;
            cursor: pointer;
            transition: 0.15s;
        }

        .upload-area:hover {
            background: #f3f7ff;
            border-color: var(--blue2);
        }

        .upload-area svg {
            width: 22px;
            height: 22px;
            margin-bottom: 6px;
            color: var(--blue2);
        }

        .upload-area strong {
            display: block;
            margin-bottom: 2px;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
        }

        .upload-area span {
            color: var(--soft);
            font-size: 10px;
        }

        .upload-area input {
            display: none;
        }

        .file-preview {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #fafbfe;
        }

        .file-preview.show {
            display: flex;
        }

        .file-preview-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 7px;
            background: #eff6ff;
            color: var(--blue2);
        }

        .file-icon svg {
            width: 15px;
            height: 15px;
        }

        .file-name {
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .file-meta {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 2px;
            color: var(--soft);
            font-size: 9px;
        }

        .file-meta .tte-ok {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            color: #2563eb;
            font-weight: 700;
        }

        .file-meta .tte-ok svg {
            width: 10px;
            height: 10px;
        }

        .file-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .icon-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: var(--soft);
            cursor: pointer;
            transition: 0.15s;
        }

        .icon-action-btn:hover {
            background: #eef2f7;
            color: #334155;
        }

        .icon-action-btn.delete:hover {
            background: #fef2f2;
            color: var(--red);
        }

        .icon-action-btn svg {
            width: 14px;
            height: 14px;
        }

        .notification {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #edf0f5;
            background: #fafbfe;
        }

        .eligibility-control {
            align-items: flex-start;
            margin-top: 0;
        }

        .eligibility-control input {
            margin-top: 2px;
        }

        .eligibility-control label span {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 400;
        }

        .notification input {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: var(--blue2);
            flex-shrink: 0;
            cursor: pointer;
        }

        .notification label {
            margin: 0;
            color: #334155;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.45;
            cursor: pointer;
        }

        .submit-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-full-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            height: 38px;
            border: 0;
            border-radius: 8px;
            background: var(--blue2);
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }

        .btn-full-primary:hover {
            background: var(--blue-hover);
        }

        .btn-full-primary:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        .btn-full-primary svg {
            width: 13px;
            height: 13px;
        }

        .btn-full-outline-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            height: 36px;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            background: white;
            color: var(--red);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }

        .btn-full-outline-danger:hover {
            background: #fef2f2;
            border-color: #f87171;
        }

        .footer-caption {
            margin-top: 6px;
            color: var(--soft);
            font-size: 9px;
            text-align: center;
        }

        .confirm-dialog {
            width: min(440px, calc(100vw - 32px));
            max-width: 440px;
            padding: 0;
            border: 0;
            border-radius: 16px;
            color: var(--text);
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.24);
        }

        .confirm-dialog::backdrop {
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(2px);
        }

        .confirm-dialog-content {
            padding: 25px 24px 22px;
            text-align: center;
        }

        .confirm-dialog-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 13px;
            border-radius: 15px;
        }

        .confirm-dialog-icon svg {
            width: 24px;
            height: 24px;
        }

        .confirm-dialog-icon.blue {
            background: #eaf1ff;
            color: var(--blue2);
        }

        .confirm-dialog-icon.red {
            background: #fff0f0;
            color: var(--red);
        }

        .confirm-dialog-title {
            margin: 0;
            color: var(--text);
            font-size: 16px;
            font-weight: 800;
        }

        .confirm-dialog-message {
            margin: 9px auto 0;
            max-width: 350px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.65;
        }

        .confirm-dialog-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .confirm-dialog-actions button {
            flex: 1;
            min-height: 40px;
            padding: 0 12px;
            border-radius: 9px;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }

        .confirm-dialog-cancel {
            border: 1px solid var(--border);
            background: white;
            color: var(--muted);
        }

        .confirm-dialog-cancel:hover {
            background: #f8fafc;
        }

        .confirm-dialog-accept-blue {
            border: 1px solid var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .confirm-dialog-accept-blue:hover {
            background: var(--blue-hover);
        }

        .confirm-dialog-accept-red {
            border: 1px solid var(--red);
            background: var(--red);
            color: white;
        }

        .confirm-dialog-accept-red:hover {
            background: #b91c1c;
        }

        .confirm-dialog-actions button:focus-visible {
            outline: 2px solid var(--blue2);
            outline-offset: 2px;
        }

        .error {
            margin-top: 4px;
            color: var(--red);
            font-size: 10px;
            font-weight: 500;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.5;
        }

        .alert-success {
            border: 1px solid #b9e5c8;
            background: #e8f6ed;
            color: var(--green-dark);
        }

        .alert-warning {
            border: 1px solid #fcd9a6;
            background: #fff7e6;
            color: #854d0e;
        }

        .alert-danger {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }

        @media (max-width: 1100px) {
            :root {
                --sidebar-w: 224px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 1050px) {
            .participant-card {
                grid-template-columns: 1fr;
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
                padding: 16px;
            }
        }

        @media (max-width: 640px) {
            .user-info {
                display: none;
            }

            .topbar-right {
                gap: 10px;
            }

            .participant-summary {
                grid-template-columns: 1fr;
            }

            .field-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card {
                padding: 16px;
            }

            .page-title {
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
        'arrowleft'   => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
        'check'       => '<path d="M20 6 9 17l-5-5"/>',
        'building'    => '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 13v.01M9 17v.01"/>',
        'id-card'     => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M7 15h4"/>',
        'upload'      => '<path d="M12 16V4m-4 4 4-4 4 4"/><path d="M4 16v4h16v-4"/>',
        'eye'         => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'trash'       => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>',
        'warning'     => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><path d="M12 9v4M12 17h.01"/>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $peserta = $pengajuan->peserta;
    $periode = $pengajuan->periode;
    $hasil = $pengajuan->hasilSeleksi;
    $surat = $pengajuan->suratPenerimaan;

    $adminPetugas = auth('petugas')->user();
    $namaAdmin = $adminPetugas->nama ?? 'Admin UPT TIKP';

    $inisialAdmin = collect(preg_split('/\s+/', trim($namaAdmin)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $namaPeserta = $peserta->nama ?? 'Nama peserta tidak tersedia';
    $inisialPeserta = collect(preg_split('/\s+/', trim($namaPeserta)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $namaPeriode = $periode->nama_periode ?? '-';
    $tanggalMulai = $pengajuan->tanggal_mulai ?? ($periode->tanggal_mulai ?? null);
    $tanggalSelesai = $pengajuan->tanggal_selesai ?? ($periode->tanggal_selesai ?? null);

    $durasi = '-';
    if ($tanggalMulai && $tanggalSelesai) {
        $cMulai = \Carbon\Carbon::parse($tanggalMulai);
        $cSelesai = \Carbon\Carbon::parse($tanggalSelesai);
        $bulan = max(1, (int) round($cMulai->floatDiffInMonths($cSelesai)));
        $durasi = $cMulai->translatedFormat('j M Y') . ' - ' . $cSelesai->translatedFormat('j M Y') . ' (' . $bulan . ' bulan)';
    }

    $kodeRegistrasi = $pengajuan->nomor_registrasi
        ?? $pengajuan->kode_registrasi
        ?? ('REG-' . str_pad((string) ($pengajuan->id_pengajuan ?? 0), 4, '0', STR_PAD_LEFT));

    $jenjangRaw = strtoupper((string) ($peserta->jenjang_pendidikan ?? ''));
    $jenjangTeks = match ($jenjangRaw) {
        'MAHASISWA', 'S1' => 'Mahasiswa',
        'SMK'             => 'SMK',
        default           => ($peserta->jenjang_pendidikan ?: '-'),
    };

    $nomorOtomatisDefault = 'TIKP/' . str_pad((string) ($pengajuan->id_pengajuan ?? 41), 3, '0', STR_PAD_LEFT) . '/' . now()->year;

    $sudahDiterbitkan = (bool) $surat;
    $hasilDiterima = $hasil?->status === 'Diterima';
    $urlSuratTersimpan = ($surat && !empty($surat->file_path))
        ? route('admin-upt.surat-penerimaan.file', $surat->id_surat)
        : null;
    $namaFileTersimpan = ($surat && !empty($surat->file_path))
        ? ($surat->nama_berkas ?: basename($surat->file_path))
        : ('Surat_Penerimaan_' . \Illuminate\Support\Str::slug($namaPeserta, '_') . '.pdf');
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
                        <div class="user-role">{{ $adminPetugas->unit_kerja ?? 'Subbag Tata Usaha' }}</div>
                    </div>
                    <div class="avatar">{{ $inisialAdmin ?: 'AU' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <div class="top-bar-nav">
                <a href="{{ route('admin-upt.surat-penerimaan') }}" class="back-link">
                    {!! $svg('arrowleft') !!}
                    Kembali ke Daftar Penerbitan Dokumen
                </a>

                @if (!empty($daftarKandidatLain) && count($daftarKandidatLain) > 0)
                    <select class="candidate-select"
                            aria-label="Pilih Kandidat Lain"
                            onchange="if (this.value) window.location.href = this.value;">
                        <option value="">Kandidat Lain</option>
                        @foreach ($daftarKandidatLain as $kandidatLain)
                            <option value="{{ route('admin-upt.surat-penerimaan.create', $kandidatLain->id_pengajuan) }}">
                                {{ $kandidatLain->peserta->nama ?? 'Kandidat' }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <select class="candidate-select" aria-label="Kandidat Lain" disabled>
                        <option>Kandidat Lain</option>
                    </select>
                @endif
            </div>

            <section class="page-heading">
                <h1 class="page-title">Penetapan Hasil &amp; Surat Penerimaan</h1>
                <p class="page-description">
                    Tetapkan hasil seleksi kandidat; terbitkan surat penerimaan bagi yang diterima, atau tetapkan tidak diterima beserta alasannya.
                </p>
            </section>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul style="margin:6px 0 0;padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- INFORMASI PESERTA -->
            <section class="card participant-card">
                <div class="participant-info">
                    <div class="participant-avatar-wrap">
                        <div class="participant-avatar">{{ $inisialPeserta ?: 'P' }}</div>
                        <span class="participant-check" aria-hidden="true">
                            {!! $svg('check') !!}
                        </span>
                    </div>

                    <div>
                        <div class="participant-name-row">
                            <span class="participant-name">{{ $namaPeserta }}</span>

                            @if($hasil?->status === 'Diterima')
                                <span class="status status-accepted">Diterima</span>
                            @elseif($hasil?->status === 'Ditolak')
                                <span class="status status-rejected">Ditolak</span>
                            @else
                                <span class="status status-pending">Menunggu Keputusan</span>
                            @endif
                        </div>

                        <div class="period-badge">
                            Periode {{ $namaPeriode }}
                        </div>

                        <div class="participant-detail">
                            {!! $svg('building') !!}
                            <span>
                                {{ $peserta->nama_instansi ?? '-' }}
                                &bull;
                                {{ $peserta->jurusan ?? '-' }}
                                ({{ $jenjangTeks }})
                            </span>
                        </div>

                        <div class="participant-detail">
                            {!! $svg('id-card') !!}
                            <span>ID REGISTRASI: {{ $kodeRegistrasi }}</span>
                        </div>
                    </div>
                </div>

                <div class="participant-summary">
                    <div class="summary-box">
                        <small>TUJUAN MAGANG</small>
                        <strong>{{ $pengajuan->tujuan_magang ?? 'UPT TIKP' }}</strong>
                    </div>

                    <div class="summary-box">
                        <small>PERIODE DATA</small>
                        <strong>{{ $namaPeriode }}</strong>
                    </div>

                    <div class="summary-box">
                        <small>DURASI MAGANG</small>
                        <strong>{{ $durasi }}</strong>
                    </div>
                </div>
            </section>

            <!-- FORM SURAT -->
            <section class="card">
                <div class="form-header">
                    <span class="form-label">
                        {!! $svg('doc') !!}
                        SURAT PENERIMAAN
                    </span>

                    <span class="ready-badge">
                        <i></i>
                        {{ $sudahDiterbitkan ? 'Terkirim' : ($hasilDiterima ? 'Siap Diterbitkan' : 'Belum Memenuhi Syarat') }}
                    </span>
                </div>

                @unless($sudahDiterbitkan)
                    <div class="notification eligibility-control">
                        <input
                            type="checkbox"
                            id="kandidat-layak"
                            name="kandidat_layak"
                            value="1"
                            form="surat-form"
                            {{ old('kandidat_layak') ? 'checked' : '' }}
                        >
                        <label for="kandidat-layak">
                            Kandidat layak diterima
                            <span>Centang untuk mengaktifkan penerbitan surat penerimaan.</span>
                        </label>
                    </div>
                @endunless

                <h2 class="form-title">Surat Keterangan Penerimaan Magang</h2>

                <p class="form-description">
                    Dokumen legalitas sebagai bukti persetujuan institusi Dinas Pendidikan
                    atas usulan praktek kerja peserta magang.
                </p>

                @if($sudahDiterbitkan)
                    <div class="alert alert-success">
                        Surat Penerimaan berhasil diterbitkan. Status: <strong>Terkirim</strong>.
                    </div>
                    @if($urlSuratTersimpan)
                        <a href="{{ $urlSuratTersimpan }}" class="action-link action-outline" target="_blank" rel="noopener">
                            {!! $svg('eye') !!} Lihat Surat Penerimaan
                        </a>
                    @endif
                @else
                    @if(!$hasilDiterima)
                        <div class="alert alert-danger">
                            @if($hasil?->status === 'Ditolak')
                                Peserta telah ditetapkan <strong>Tidak Diterima</strong>; surat hanya dapat diterbitkan setelah hasil seleksi ditetapkan Diterima.
                            @else
                                Centang <strong>Kandidat layak diterima</strong> dan terbitkan surat untuk menetapkan hasil seleksi menjadi Diterima.
                            @endif
                        </div>
                    @endif

                    <form
                        action="{{ route('admin-upt.surat-penerimaan.store', $pengajuan->id_pengajuan) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="surat-form"
                    >
                        @csrf

                        <!-- NOMOR SURAT -->
                        <div class="field">
                            <div class="field-heading">
                                <label for="nomor_surat">
                                    Nomor Registrasi Surat Dinas <span class="required">*</span>
                                </label>
                                <button type="button"
                                        class="gen-link"
                                        id="generate-nomor-btn"
                                        data-auto="{{ $nomorOtomatisDefault }}">
                                    Generate No. Otomatis
                                </button>
                            </div>

                            <div class="input-wrap">
                                <span class="input-icon">{!! $svg('doc') !!}</span>
                                <input
                                    type="text"
                                    id="nomor_surat"
                                    name="nomor_surat"
                                    class="has-icon"
                                    value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}"
                                    placeholder="{{ $nomorOtomatisDefault }}"
                                    required
                                >
                            </div>

                            @error('nomor_surat')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- TANGGAL DAN PEJABAT -->
                        <div class="field-row">
                            <div class="field">
                                <div class="field-heading">
                                    <label for="tanggal_terbit">
                                        Tanggal Surat Terbit <span class="required">*</span>
                                    </label>
                                </div>

                                <input
                                    type="date"
                                    id="tanggal_terbit"
                                    name="tanggal_terbit"
                                    value="{{ old('tanggal_terbit', isset($surat->tanggal_terbit) ? \Carbon\Carbon::parse($surat->tanggal_terbit)->format('Y-m-d') : '') }}"
                                    required
                                >

                                @error('tanggal_terbit')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <div class="field-heading">
                                    <label for="pejabat">
                                        Pejabat Penandatangan <span class="required">*</span>
                                    </label>
                                </div>

                                <input
                                    type="text"
                                    id="pejabat"
                                    name="pejabat_penandatangan"
                                    value="{{ old('pejabat_penandatangan', $surat->pejabat_penandatangan ?? ($pejabatPenandatangan ?? 'Kepala UPT TIKP Dinas Pendidikan Prov. Jatim')) }}"
                                    required
                                >
                                @error('pejabat_penandatangan')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- UPLOAD PDF -->
                        <div class="field">
                            <div class="field-heading">
                                <label>
                                    Unggah Berkas PDF (TTE BSrE / Cap Resmi)
                                    @if(!$sudahDiterbitkan)
                                        <span class="required">*</span>
                                    @endif
                                </label>
                            </div>

                            <label for="file_surat"
                                   class="upload-area"
                                   id="upload-area"
                                   style="{{ $sudahDiterbitkan ? 'display:none;' : '' }}">
                                {!! $svg('upload') !!}
                                <strong>Pilih berkas PDF Surat Penerimaan</strong>
                                <span>Format PDF &bull; Maksimal 5 MB</span>
                                <input
                                    type="file"
                                    id="file_surat"
                                    name="file_surat"
                                    accept="application/pdf,.pdf"
                                    {{ $sudahDiterbitkan ? '' : 'required' }}
                                >
                            </label>

                            <div class="error" id="file-validation-error" role="alert" hidden></div>

                            <div class="file-preview {{ $sudahDiterbitkan ? 'show' : '' }}"
                                 id="filePreview"
                                 data-existing-url="{{ $urlSuratTersimpan ?? '' }}">
                                <div class="file-preview-left">
                                    <div class="file-icon">
                                        {!! $svg('doc') !!}
                                    </div>
                                    <div>
                                        <div class="file-name" id="fileName">{{ $namaFileTersimpan }}</div>
                                        <div class="file-meta">
                                            <span class="tte-ok">{!! $svg('check') !!} TTE Valid</span>
                                            <span>&bull;</span>
                                            <span id="fileSize">{{ $sudahDiterbitkan ? 'PDF Tersimpan' : '' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="file-actions">
                                    <button type="button"
                                            class="icon-action-btn"
                                            id="preview-pdf-btn"
                                            title="Pratinjau PDF"
                                            aria-label="Pratinjau PDF">
                                        {!! $svg('eye') !!}
                                    </button>
                                    <button type="button"
                                            class="icon-action-btn delete"
                                            id="remove-pdf-btn"
                                            title="Ganti berkas"
                                            aria-label="Ganti berkas">
                                        {!! $svg('trash') !!}
                                    </button>
                                </div>
                            </div>

                            @error('file_surat')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- INFORMASI NOTIFIKASI -->
                        <div class="notification">
                            <input type="checkbox"
                                   id="notifikasi"
                                   name="kirim_notifikasi"
                                   value="1"
                                   required
                                   {{ old('kirim_notifikasi') ? 'checked' : '' }}>
                            <label for="notifikasi">
                                Notifikasi email otomatis: surat penerimaan dapat diunduh di portal peserta dan tautan unduh dikirim ke email peserta.
                            </label>
                        </div>
                        @error('kirim_notifikasi')
                            <div class="error" role="alert">{{ $message }}</div>
                        @enderror

                        <div class="submit-stack">
                            <button type="submit"
                                    class="btn-full-primary"
                                    id="submit-surat-btn"
                                    {{ old('kandidat_layak') ? '' : 'disabled' }}>
                                {!! $svg('warning') !!}
                                Terbitkan Surat Penerimaan Sekarang
                            </button>
                        </div>
                    </form>

                    <p class="footer-caption">
                        Dokumen akan langsung dapat diunduh pada portal kandidat.
                    </p>
                @endif

                @if(!$hasil && !$sudahDiterbitkan)
                    <form
                        action="{{ route('admin-upt.surat-penerimaan.tolak', $pengajuan->id_pengajuan) }}"
                        method="POST"
                        id="reject-form"
                        class="submit-stack"
                        style="margin-top: 8px;"
                    >
                        @csrf
                        <button type="submit" class="btn-full-outline-danger">
                            Tetapkan Tidak Diterima
                        </button>
                    </form>
                @endif
            </section>

            <dialog class="confirm-dialog" id="publish-confirmation" aria-labelledby="publish-confirmation-title" aria-modal="true">
                <div class="confirm-dialog-content">
                    <div class="confirm-dialog-icon blue">{!! $svg('doc') !!}</div>
                    <h2 class="confirm-dialog-title" id="publish-confirmation-title">Terbitkan Surat Penerimaan?</h2>
                    <p class="confirm-dialog-message">
                        Peserta akan ditetapkan <strong>Diterima</strong> dan Surat Penerimaan akan diterbitkan.
                    </p>
                    <div class="confirm-dialog-actions">
                        <button type="button" class="confirm-dialog-cancel" data-dialog-cancel>Batal</button>
                        <button type="button" class="confirm-dialog-accept-blue" id="confirm-publish">Ya, Terbitkan</button>
                    </div>
                </div>
            </dialog>

            <dialog class="confirm-dialog" id="reject-confirmation" aria-labelledby="reject-confirmation-title" aria-modal="true">
                <div class="confirm-dialog-content">
                    <div class="confirm-dialog-icon red">{!! $svg('warning') !!}</div>
                    <h2 class="confirm-dialog-title" id="reject-confirmation-title">Tetapkan Tidak Diterima?</h2>
                    <p class="confirm-dialog-message">
                        Keputusan peserta akan ditetapkan <strong>Tidak Diterima</strong>.
                    </p>
                    <div class="confirm-dialog-actions">
                        <button type="button" class="confirm-dialog-cancel" data-dialog-cancel>Batal</button>
                        <button type="button" class="confirm-dialog-accept-red" id="confirm-reject">Ya, Tetapkan</button>
                    </div>
                </div>
            </dialog>

        </main>
    </div>
</div>

<script>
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

    document.getElementById('generate-nomor-btn')?.addEventListener('click', function () {
        var input = document.getElementById('nomor_surat');
        if (input && this.dataset.auto) {
            input.value = this.dataset.auto;
            input.focus();
        }
    });

    (function () {
        var fileInput = document.getElementById('file_surat');
        var uploadArea = document.getElementById('upload-area');
        var preview = document.getElementById('filePreview');
        var fileName = document.getElementById('fileName');
        var fileSize = document.getElementById('fileSize');
        var previewBtn = document.getElementById('preview-pdf-btn');
        var removeBtn = document.getElementById('remove-pdf-btn');
        var fileValidationError = document.getElementById('file-validation-error');
        var currentUrl = null;
        var existingUrl = preview ? (preview.getAttribute('data-existing-url') || '') : '';
        var wasAlreadyIssued = preview ? preview.classList.contains('show') : false;

        if (!fileInput || !preview) return;

        function showFileError(message) {
            if (!fileValidationError) return;
            fileValidationError.textContent = message;
            fileValidationError.hidden = false;
        }

        function clearFileError() {
            if (!fileValidationError) return;
            fileValidationError.textContent = '';
            fileValidationError.hidden = true;
        }

        function clearFile() {
            clearFileError();
            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
                currentUrl = null;
            }
            existingUrl = '';
            fileInput.value = '';
            if (!wasAlreadyIssued) {
                fileInput.required = true;
            }
            preview.classList.remove('show');
            if (uploadArea) uploadArea.style.display = 'flex';
        }

        fileInput.addEventListener('change', function () {
            var file = this.files[0];
            if (!file) {
                clearFile();
                return;
            }

            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                clearFile();
                showFileError('File harus berformat PDF.');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                clearFile();
                showFileError('Ukuran file maksimal 5 MB.');
                return;
            }

            clearFileError();
            if (currentUrl) URL.revokeObjectURL(currentUrl);
            currentUrl = URL.createObjectURL(file);

            fileName.textContent = file.name;
            fileSize.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            preview.classList.add('show');
            if (uploadArea) uploadArea.style.display = 'none';
        });

        previewBtn?.addEventListener('click', function () {
            var targetUrl = currentUrl || existingUrl;
            if (targetUrl) {
                window.open(targetUrl, '_blank', 'noopener');
            }
        });

        removeBtn?.addEventListener('click', clearFile);
    })();

    (function () {
        var eligibility = document.getElementById('kandidat-layak');
        var publishButton = document.getElementById('submit-surat-btn');

        if (!eligibility || !publishButton) return;

        function updatePublishButton() {
            publishButton.disabled = !eligibility.checked;
        }

        eligibility.addEventListener('change', updatePublishButton);
        updatePublishButton();
    })();

    (function () {
        var notification = document.getElementById('notifikasi');
        var publishButton = document.getElementById('submit-surat-btn');
        if (!notification) return;

        var warning = 'Silakan centang notifikasi email otomatis terlebih dahulu agar Surat Penerimaan dapat diterbitkan dan dikirim ke email peserta.';

        notification.addEventListener('invalid', function () {
            notification.setCustomValidity(warning);
        });

        notification.addEventListener('change', function () {
            notification.setCustomValidity('');
        });

        if (publishButton) {
            publishButton.addEventListener('click', function (event) {
                if (notification.checked) return;

                event.preventDefault();
                notification.setCustomValidity(warning);
                notification.reportValidity();
            });
        }
    })();

    function bindConfirmation(formId, dialogId, confirmButtonId, submitButtonId, processingText) {
        var form = document.getElementById(formId);
        var dialog = document.getElementById(dialogId);
        var confirmButton = document.getElementById(confirmButtonId);

        if (!form || !dialog || !confirmButton) return;

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            dialog.showModal();
        });

        dialog.querySelector('[data-dialog-cancel]')?.addEventListener('click', function () {
            dialog.close();
        });

        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });

        confirmButton.addEventListener('click', function () {
            dialog.close();

            var submitButton = submitButtonId
                ? document.getElementById(submitButtonId)
                : null;

            if (submitButton && processingText) {
                submitButton.disabled = true;
                submitButton.textContent = processingText;
            }

            form.submit();
        });
    }

    bindConfirmation(
        'surat-form',
        'publish-confirmation',
        'confirm-publish',
        'submit-surat-btn',
        'Memproses...'
    );
    bindConfirmation(
        'reject-form',
        'reject-confirmation',
        'confirm-reject',
        null,
        null
    );
</script>

</body>
</html>