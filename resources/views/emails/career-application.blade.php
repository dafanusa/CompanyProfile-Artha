<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lamaran Karir Baru</title>
</head>
<body style="margin:0; padding:0; background-color:#F1F5F9; font-family:Arial, Helvetica, sans-serif; color:#0F172A;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="620" cellspacing="0" cellpadding="0" style="max-width:620px; width:100%; background-color:#FFFFFF; border-radius:14px; overflow:hidden; border:1px solid #E2E8F0;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#0B1526; padding:24px 28px; border-bottom:4px solid #10B981;">
                            <div style="font-size:11px; font-weight:700; letter-spacing:1.4px; text-transform:uppercase; color:#6EE7B7;">
                                PT ARTHA BUANA PRIMACOAL &bull; REKRUTMEN &amp; KARIR
                            </div>
                            <h1 style="margin:8px 0 0; font-size:20px; line-height:1.3; color:#FFFFFF;">
                                Lamaran Kerja Baru: {{ $application->position_title }}
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:26px 28px;">
                            <p style="margin:0 0 18px; font-size:14px; line-height:1.6; color:#334155;">
                                Ada kandidat baru yang mengirimkan lamaran melalui halaman <strong>Karir</strong> website PT Artha Buana Primacoal. Data pelamar juga sudah tersimpan otomatis di database Admin.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; margin-bottom:20px;">
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569; width:36%;">Nama Lengkap</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#0B1526;">{{ $application->full_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Posisi Dilamar</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#059669;">{{ $application->position_title }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Nomor HP / WhatsApp</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#059669;">{{ $application->phone }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Email Pelamar</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#0B1526;">{{ $application->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Domisili</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; color:#0F172A;">{{ $application->domicile ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Waktu Masuk</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; color:#475569;">{{ $application->created_at?->format('d M Y H:i') }} WIT</td>
                                </tr>
                            </table>

                            <div style="margin-bottom:20px;">
                                <div style="font-size:12px; font-weight:700; text-transform:uppercase; color:#475569; margin-bottom:6px;">
                                    Ringkasan Pengalaman &amp; Keahlian
                                </div>
                                <div style="padding:14px 16px; background:#F8FAFC; border:1px solid #E2E8F0; border-left:4px solid #10B981; border-radius:8px; font-size:13px; line-height:1.6; color:#1E293B; white-space:pre-line;">{{ $application->experience_summary }}</div>
                            </div>

                            @if($application->cv_path)
                                <p style="margin:0 0 14px; font-size:12px; color:#059669; font-weight:700;">
                                    File CV: {{ $application->cv_original_name ?: basename($application->cv_path) }} (terlampir pada email ini).
                                </p>
                            @endif

                            <div style="margin-top:18px;">
                                <a href="{{ route('admin.careers.index') }}"
                                   style="display:inline-block; padding:11px 20px; background-color:#059669; color:#FFFFFF; text-decoration:none; border-radius:8px; font-size:13px; font-weight:700; margin-right:8px;">
                                    Buka Panel Karir &amp; Pelamar &rarr;
                                </a>
                                @if($application->drive_file_url)
                                    <a href="{{ $application->drive_file_url }}"
                                       style="display:inline-block; padding:11px 18px; background-color:#0B1526; color:#FFFFFF; text-decoration:none; border-radius:8px; font-size:13px; font-weight:700;">
                                        Lihat CV di Google Drive &rarr;
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
