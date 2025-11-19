<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background:#f3f4f6; padding:24px;">
<table width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:12px;border:1px solid #e5e7eb;">
    <tr>
        <td style="padding:20px 24px 12px 24px; border-bottom:1px solid #e5e7eb;">
            <h1 style="margin:0;font-size:18px;color:#0f172a;">Monitoring Surat Desa</h1>
            <p style="margin:4px 0 0 0;font-size:12px;color:#6b7280;">Sistem notifikasi kode verifikasi OTP</p>
        </td>
    </tr>
    <tr>
        <td style="padding:18px 24px 8px 24px;">
            <p style="font-size:14px;color:#111827;margin:0 0 8px 0;">Halo,</p>
            <p style="font-size:13px;color:#4b5563;margin:0 0 12px 0;">{{ $description }}</p>
            <p style="font-size:12px;color:#6b7280;margin:0 0 4px 0;">Kode OTP Anda:</p>
            <div style="display:inline-block;padding:10px 16px;border-radius:999px;border:1px solid #2563eb;background:#eff6ff;color:#1d4ed8;font-weight:600;letter-spacing:0.35em;font-size:16px;">
                {{ $code }}
            </div>
            <p style="font-size:11px;color:#6b7280;margin:12px 0 0 0;">Jangan berikan kode ini kepada siapa pun. Jika Anda tidak meminta kode ini, abaikan email ini.</p>
        </td>
    </tr>
    <tr>
        <td style="padding:12px 24px 16px 24px;border-top:1px solid #e5e7eb;">
            <p style="margin:0;font-size:11px;color:#9ca3af;">&copy; {{ date('Y') }} Sistem Monitoring Surat Desa.</p>
        </td>
    </tr>
</table>
</body>
</html>
