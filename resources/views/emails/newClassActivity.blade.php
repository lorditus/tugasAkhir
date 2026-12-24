<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $itemType }} Baru - Germ.id</title>
</head>
<body style="margin:0;padding:0;background:#faf7f2;font-family:Arial,Helvetica,sans-serif;color:#0d090b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;background:#faf7f2;">
        <tr><td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:580px;background:#fff;border:1px solid #e8e3dc;border-radius:14px;overflow:hidden;">
                <tr><td style="background:#0d090b;padding:22px 28px;border-bottom:4px solid #a62103;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;color:#f2bd1d;">GERM.ID — LEARNING MANAGEMENT SYSTEM</div>
                    <h1 style="margin:8px 0 0;font-size:20px;color:#fff;">{{ $itemType }} Baru di Kelas</h1>
                </td></tr>
                <tr><td style="padding:28px;">
                    <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">Halo <strong>{{ $studentName }}</strong>,</p>
                    <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#444;">
                        Guru baru saja memposting {{ strtolower($itemType) }} di kelasmu.
                        @if ($description) {{ $description }} @endif
                    </p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#faf7f2;border:1px solid #e8e3dc;border-left:4px solid #f2bd1d;border-radius:8px;margin-bottom:24px;">
                        <tr><td style="padding:16px 18px;">
                            <div style="font-size:11px;font-weight:700;color:#a62103;text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px;">{{ $className }} · {{ $itemType }}</div>
                            <div style="font-size:16px;font-weight:700;margin-bottom:8px;">{{ $itemTitle }}</div>
                            <div style="font-size:13px;color:#555;">Diposting pada: {{ $publishedAt->format('d M Y, H:i') }} WIB</div>
                        </td></tr>
                    </table>
                    <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 24px;background:#f2bd1d;border-radius:8px;font-size:14px;font-weight:700;color:#0d090b;text-decoration:none;">{{ $itemType === 'Pengumuman' ? 'Baca Pengumuman' : 'Buka Latihan' }} →</a>
                </td></tr>
                <tr><td style="padding:16px 28px;background:#faf7f2;border-top:1px solid #e8e3dc;font-size:12px;color:#777;">Email otomatis dari Germ.id.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
