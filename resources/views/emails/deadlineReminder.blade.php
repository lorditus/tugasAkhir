<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Tenggat - Germ.id</title>
</head>
<body style="margin:0;padding:0;background-color:#FAF7F2;font-family:Arial,Helvetica,sans-serif;color:#0D090B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF7F2;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:580px;background-color:#FFFFFF;border:1px solid #E8E3DC;border-radius:14px;overflow:hidden;">
                    {{-- Header --}}
                    <tr>
                        <td style="background-color:#0D090B;padding:22px 28px;border-bottom:4px solid #A62103;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;color:#F2BD1D;text-transform:uppercase;">
                                GERM.ID — LEARNING MANAGEMENT SYSTEM
                            </div>
                            <h1 style="margin:6px 0 0;font-size:20px;font-weight:700;color:#FFFFFF;">
                                {{ $itemType === 'Materi' ? 'Materi Pembelajaran Baru' : 'Pengingat Tenggat ' . $itemType }}
                            </h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">
                                Halo <strong>{{ $studentName }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#444444;">
                                @if ($itemType === 'Materi')
                                    Guru baru saja membagikan <strong>materi pembelajaran baru</strong> di kelas Anda. Jangan lupa untuk membuka dan mempelajarinya.
                                @else
                                    Ini adalah pengingat otomatis bahwa Anda memiliki <strong>{{ strtolower($itemType) }}</strong> yang belum diselesaikan dan akan segera melewati batas waktu pengumpulan.
                                @endif
                            </p>

                            {{-- Detail Card --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF7F2;border:1px solid #E8E3DC;border-left:4px solid #F2BD1D;border-radius:8px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <div style="font-size:11px;font-weight:700;color:#A62103;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px;">
                                            {{ $className }} · {{ $itemType }}
                                        </div>
                                        <div style="font-size:16px;font-weight:700;color:#0D090B;margin-bottom:8px;">
                                            {{ $itemTitle }}
                                        </div>
                                        <div style="font-size:13px;color:#555555;">
                                            @if ($itemType === 'Materi')
                                                <strong>Diposting pada:</strong> {{ $deadline->translatedFormat('d M Y, H:i') }} WIB
                                            @else
                                                <strong>Batas Waktu:</strong> {{ $deadline->translatedFormat('d M Y, H:i') }} WIB
                                                ({{ $deadline->diffForHumans() }})
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            {{-- CTA Button --}}
                            <table role="presentation" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="background-color:#F2BD1D;border-radius:8px;">
                                        <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:700;color:#0D090B;text-decoration:none;">
                                            {{ $itemType === 'Materi' ? 'Baca Materi Sekarang →' : 'Kerjakan Sekarang →' }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:16px 28px;background-color:#FAF7F2;border-top:1px solid #E8E3DC;font-size:12px;color:#777777;">
                            Email ini dikirim otomatis oleh sistem pengingat Germ.id. Jika Anda sudah mengumpulkan atau menyelesaikan aktivitas ini, abaikan pesan ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
