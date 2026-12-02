<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Kata Sandi PEMADIK</title>
</head>
<body style="margin:0;padding:24px;background:#f7f6ff;font-family:Arial,Helvetica,sans-serif;color:#20212b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #d9dce8;border-radius:12px;">
        <tr>
            <td style="padding:28px 30px;">
                <p style="margin:0 0 18px;color:#0b3d9e;font-size:12px;font-weight:bold;letter-spacing:1px;">PEMADIK · PORTAL MAGANG</p>
                <h1 style="margin:0 0 16px;font-size:22px;line-height:1.35;">Permintaan Reset Kata Sandi</h1>
                <p style="margin:0 0 14px;font-size:14px;line-height:1.7;">Halo,</p>
                <p style="margin:0 0 18px;font-size:14px;line-height:1.7;">
                    Kami menerima permintaan untuk mengatur ulang kata sandi akun PEMADIK. Pilih akun yang ingin diatur ulang:
                </p>

                @foreach ($resetLinks as $resetLink)
                    <div style="margin:0 0 18px;padding:16px;border:1px solid #e3e7f0;border-radius:8px;">
                        <p style="margin:0 0 6px;font-size:13px;font-weight:bold;">{{ $resetLink['name'] }}</p>
                        <p style="margin:0 0 14px;color:#606477;font-size:12px;">{{ $resetLink['label'] }}</p>
                        <a href="{{ $resetLink['url'] }}"
                           style="display:inline-block;padding:11px 18px;border-radius:7px;background:#0b3d9e;color:#ffffff;font-size:13px;font-weight:bold;text-decoration:none;">
                            Reset Kata Sandi
                        </a>
                    </div>
                @endforeach

                <p style="margin:0 0 12px;font-size:13px;line-height:1.7;">
                    Tautan reset berlaku selama {{ $expiresIn }} menit dan hanya dapat digunakan satu kali.
                </p>
                <p style="margin:0;color:#606477;font-size:12px;line-height:1.7;">
                    Jika Anda tidak meminta reset kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
