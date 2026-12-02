<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - PEMADIK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #20212b;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
        }

        .password-page {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            min-height: 100vh;
            background: #f7f6ff;
        }

        .password-hero {
            display: flex;
            align-items: flex-end;
            min-height: 100%;
            padding: 32px;
            color: white;
            background-image:
                linear-gradient(to top, rgba(5, 18, 37, 0.88), rgba(5, 18, 37, 0.12)),
                url('/images/gedung.jpg');
            background-position: center;
            background-size: cover;
        }

        .password-hero-content {
            max-width: 540px;
        }

        .password-badge {
            display: inline-flex;
            margin-bottom: 16px;
            padding: 7px 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.15);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.6px;
        }

        .password-hero h1 {
            margin: 0 0 10px;
            color: white;
            font-size: clamp(25px, 2.1vw, 30px);
            line-height: 1.25;
        }

        .password-hero p {
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            line-height: 1.8;
        }

        .password-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: 24px;
        }

        .password-card {
            width: 100%;
            max-width: 440px;
            padding: 30px;
            border: 1px solid #d9dce8;
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 8px rgba(25, 35, 70, 0.05);
        }

        .password-card h2 {
            margin: 0 0 8px;
            color: #20212b;
            font-size: 20px;
            line-height: 1.3;
        }

        .password-description {
            margin: 0 0 20px;
            color: #606477;
            font-size: 12px;
            line-height: 1.7;
        }

        .password-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .password-field label {
            display: block;
            margin-bottom: 6px;
            color: #3a3f55;
            font-size: 11px;
            font-weight: 600;
        }

        .password-input-wrap {
            position: relative;
        }

        .password-field input {
            display: block;
            width: 100%;
            height: 40px;
            padding: 0 40px 0 12px;
            border: 1px solid #d9dce8;
            border-radius: 6px;
            background: white;
            color: #20212b;
            font: inherit;
            font-size: 12px;
        }

        .password-field input[readonly] {
            padding-right: 12px;
            background: #f6f7fb;
        }

        .password-field input:focus {
            outline: none;
            border-color: #0b3d9e;
            box-shadow: 0 0 0 3px rgba(11, 61, 158, 0.12);
        }

        .password-field.has-error input {
            border-color: #c62828;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            display: flex;
            padding: 2px;
            border: 0;
            background: none;
            color: #606477;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .password-toggle svg {
            width: 16px;
            height: 16px;
        }

        .password-error {
            margin-top: 5px;
            color: #c62828;
            font-size: 11px;
        }

        .password-status {
            margin-bottom: 18px;
            padding: 10px 12px;
            border: 1px solid #a7e3c0;
            border-radius: 8px;
            background: #e9f9ef;
            color: #15803d;
            font-size: 12px;
            line-height: 1.6;
        }

        .password-errors {
            margin-bottom: 18px;
            color: #c62828;
            font-size: 12px;
            line-height: 1.6;
        }

        .password-errors ul {
            margin: 0;
            padding-left: 18px;
        }

        .password-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            margin-top: 3px;
            border: 0;
            border-radius: 8px;
            background: #0b3d9e;
            color: white;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .password-submit:hover {
            background: #09327f;
        }

        .password-back {
            display: block;
            margin-top: 18px;
            color: #0b3d9e;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }

        .password-back:hover {
            text-decoration: underline;
        }

        .password-copyright {
            margin-top: 22px;
            color: #55586b;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .password-page {
                grid-template-columns: 1fr;
            }

            .password-hero {
                min-height: 240px;
                padding: 24px;
            }

            .password-panel {
                padding: 24px 16px;
            }

            .password-card {
                padding: 24px 18px;
            }
        }
    </style>
</head>
<body>
    <main class="password-page">
        <section class="password-hero">
            <div class="password-hero-content">
                <div class="password-badge">PEMADIK • PORTAL MAGANG</div>
                <h1>Pemulihan Akun PEMADIK</h1>
                <p>
                    Buat kata sandi baru untuk melanjutkan akses ke portal magang.
                </p>
            </div>
        </section>

        <section class="password-panel">
            <div class="password-card">
                <h2>Atur Ulang Kata Sandi</h2>
                <p class="password-description">
                    Akun: {{ $accountLabel }}
                </p>

                @if ($errors->any())
                    <div class="password-errors" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="password-form"
                      method="POST"
                      action="{{ route('password.update', ['accountType' => $accountType, 'account' => $account, 'token' => $token]) }}">
                    @csrf

                    <div class="password-field">
                        <label for="account_email">Alamat Email</label>
                        <input id="account_email" type="email" value="{{ $accountEmail }}" readonly>
                    </div>

                    <div class="password-field @error('password') has-error @enderror">
                        <label for="password">Kata Sandi Baru</label>
                        <div class="password-input-wrap">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   autocomplete="new-password"
                                   minlength="8"
                                   required>
                            <button class="password-toggle"
                                    type="button"
                                    data-target="password"
                                    aria-label="Tampilkan kata sandi">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="password-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="password-field @error('password_confirmation') has-error @enderror">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="password-input-wrap">
                            <input id="password_confirmation"
                                   name="password_confirmation"
                                   type="password"
                                   autocomplete="new-password"
                                   required>
                            <button class="password-toggle"
                                    type="button"
                                    data-target="password_confirmation"
                                    aria-label="Tampilkan kata sandi">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="password-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="password-submit" type="submit">Simpan Kata Sandi</button>
                </form>

                <a class="password-back"
                   href="{{ route($accountType === 'petugas' ? 'petugas.login' : 'login') }}">
                    Kembali ke Login
                </a>
            </div>

            <footer class="password-copyright">
                © {{ date('Y') }} Dinas Pendidikan Provinsi Jawa Timur. Hak Cipta Dilindungi.
            </footer>
        </section>
    </main>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.target);
                var visible = input.type === 'password';

                input.type = visible ? 'text' : 'password';
                button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>
</body>
</html>
