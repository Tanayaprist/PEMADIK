<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Penerimaan Magang</title>
</head>
<body>
    <p>Yth. {{ $namaPeserta }},</p>

    <p>Selamat, Anda telah diterima untuk mengikuti program magang.</p>

    <p>Surat Penerimaan Magang Anda telah diterbitkan dengan informasi berikut:</p>
    <ul>
        <li>Nomor surat: {{ $nomorSurat }}</li>
        <li>Tanggal terbit: {{ $tanggalTerbit }}</li>
    </ul>

    <p>
        Untuk membuka atau mengunduh surat, silakan masuk ke portal peserta dan gunakan tautan berikut:
        <a href="{{ $urlSurat }}">Buka Surat Penerimaan</a>
    </p>

    <p>Tautan hanya dapat diakses setelah Anda masuk menggunakan akun peserta.</p>
</body>
</html>
