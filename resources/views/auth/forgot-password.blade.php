<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - PEMADIK</title>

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
            margin: 0 0 22px;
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

        .password-field input {
            display: block;
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #d9dce8;
            border-radius: 6px;
            background: white;
            color: #20212b;
            font: inherit;
            font-size: 12px;
        }

        .password-field input:focus {
            outline: none;
            border-color: #0b3d9e;
            box-shadow: 0 0 0 3px rgba(11, 61, 158, 0.12);
        }

        .password-field.has-error input {
            border-color: #c62828;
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
                    Gunakan alamat email akun Anda untuk menerima tautan aman
                    guna membuat kata sandi baru.
                </p>
            </div>
        </section>

        <section class="password-panel">
            <div class="password-card">
                <h2>Lupa Kata Sandi?</h2>
                <p class="password-description">
                    Masukkan alamat email akun Anda. Jika terdaftar, instruksi untuk mengatur ulang kata sandi akan dikirim melalui email.
                </p>

                @if (session('status'))
                    <div class="password-status" role="status" aria-live="polite">
                        {{ session('status') }}
                    </div>
                @endif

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
                      action="{{ route('password.email', ['from' => $from]) }}">
                    @csrf
                    <input type="hidden" name="from" value="{{ $from }}">

                    <div class="password-field @error('email') has-error @enderror">
                        <label for="email">Alamat Email</label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required
                               autofocus>
                        @error('email')
                            <div class="password-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="password-submit" type="submit">Kirim Link Reset</button>
                </form>

                <a class="password-back" href="{{ $loginUrl }}">Kembali ke Login</a>
            </div>

            <footer class="password-copyright">
                © {{ date('Y') }} Dinas Pendidikan Provinsi Jawa Timur. Hak Cipta Dilindungi.
            </footer>
        </section>
    </main>
</body>
</html>
