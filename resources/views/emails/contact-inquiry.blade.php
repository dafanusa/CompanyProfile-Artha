<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Penawaran Proyek Baru</title>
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
                                PT ARTHA BUANA PRIMACOAL &bull; FORM HUBUNGI KAMI
                            </div>
                            <h1 style="margin:8px 0 0; font-size:20px; line-height:1.3; color:#FFFFFF;">
                                Pengajuan Konsultasi &amp; Penawaran Proyek Baru
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:26px 28px;">
                            <p style="margin:0 0 18px; font-size:14px; line-height:1.6; color:#334155;">
                                Ada pesan penawaran baru dari halaman <strong>Hubungi Kami</strong> website PT Artha Buana Primacoal. Data ini juga sudah tersimpan otomatis di Kotak Masuk Admin.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; margin-bottom:20px;">
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569; width:36%;">Nama Lengkap</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#0B1526;">{{ $inquiry->full_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Instansi / Perusahaan</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; color:#0F172A;">{{ $inquiry->company_name ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Nomor HP / WhatsApp</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#059669;">{{ $inquiry->phone }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Email Pengirim</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; font-weight:700; color:#0B1526;">{{ $inquiry->email ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Layanan Diminati</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; color:#0F172A;">{{ $inquiry->service?->title ?? ($inquiry->service_interest ?: 'Umum') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:700; color:#475569;">Waktu Masuk</td>
                                    <td style="padding:9px 12px; border:1px solid #E2E8F0; font-size:13px; color:#475569;">{{ $inquiry->created_at?->format('d M Y H:i') }} WIT</td>
                                </tr>
                            </table>

                            <div style="margin-bottom:20px;">
                                <div style="font-size:12px; font-weight:700; text-transform:uppercase; color:#475569; margin-bottom:6px;">
                                    Uraian Singkat Rencana Proyek
                                </div>
                                <div style="padding:14px 16px; background:#F8FAFC; border:1px solid #E2E8F0; border-left:4px solid #10B981; border-radius:8px; font-size:13px; line-height:1.6; color:#1E293B; white-space:pre-line;">{{ $inquiry->project_brief }}</div>
                            </div>

                            @if($inquiry->attachment_path)
                                <p style="margin:0 0 18px; font-size:12px; color:#059669; font-weight:700;">
                                    Lampiran Dokumen: {{ $inquiry->attachment_original_name ?: basename($inquiry->attachment_path) }} (terlampir pada email ini).
                                </p>
                            @endif

                            <a href="{{ route('admin.inquiries.show', $inquiry) }}"
                               style="display:inline-block; padding:11px 20px; background-color:#059669; color:#FFFFFF; text-decoration:none; border-radius:8px; font-size:13px; font-weight:700;">
                                Buka Detail di Admin Portal ABP &rarr;
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
