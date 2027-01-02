<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi SILUAR UNISLA</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#064e3b;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:#fcd34d;font-weight:700;">
                                Litbang Pemas UNISLA
                            </div>
                            <h1 style="margin:6px 0 0;font-size:22px;font-weight:700;">SILUAR — Verifikasi Email</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px;font-size:15px;">Assalamu'alaikum, <strong>{{ $lecturerName }}</strong></p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                                @if ($purpose === \App\Models\SiluarLoginToken::PURPOSE_RESET_PASSWORD)
                                    Anda meminta pengaturan ulang password untuk akun SILUAR dengan NIDN <strong>{{ $nidn }}</strong>. Gunakan kode OTP di bawah ini untuk melanjutkan:
                                @else
                                    Terima kasih telah melakukan aktivasi pertama akun SILUAR dengan NIDN <strong>{{ $nidn }}</strong>. Masukkan kode OTP berikut untuk memverifikasi email dan menyelesaikan pembuatan password:
                                @endif
                            </p>

                            <div style="text-align:center;margin:24px 0;padding:18px;background:#ecfdf5;border:1px dashed #10b981;border-radius:12px;">
                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.12em;color:#047857;font-weight:700;margin-bottom:6px;">
                                    Kode OTP 6 Digit
                                </div>
                                <div style="font-size:32px;letter-spacing:0.35em;font-weight:800;color:#064e3b;padding-left:0.35em;">
                                    {{ $otpCode }}
                                </div>
                            </div>

                            <p style="margin:0 0 8px;font-size:13px;color:#64748b;line-height:1.6;">
                                Kode ini berlaku selama <strong>{{ $expiryMinutes }} menit</strong> dan hanya dapat digunakan satu kali. Demi keamanan, jangan bagikan kode ini kepada siapa pun.
                            </p>
                            <p style="margin:0;font-size:13px;color:#94a3b8;">
                                Abaikan email ini jika Anda tidak merasa melakukan permintaan ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#94a3b8;text-align:center;">
                            SILUAR · Lembaga Penelitian dan Pengabdian kepada Masyarakat<br>
                            Universitas Islam Lamongan
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
