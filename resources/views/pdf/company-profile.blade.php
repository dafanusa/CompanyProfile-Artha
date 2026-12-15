<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Company Profile — {{ $companyName }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
            color: #1E293B;
            background: #FFFFFF;
            font-size: 9.5pt;
            line-height: 1.42;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page {
            width: 210mm;
            height: 297mm;
            padding: 13mm 15mm 14mm;
            position: relative;
            overflow: hidden;
            page-break-after: always;
            background: #FFFFFF;
        }
        .page:last-child {
            page-break-after: auto;
        }

        /* Kop Surat / Letterhead */
        .kop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 10px;
            border-bottom: 3px solid #0B1526;
            position: relative;
            margin-bottom: 12px;
        }
        .kop::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -6px;
            height: 1.5px;
            background: #10B981;
        }
        .kop-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .kop-logo {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            padding: 4px;
            object-fit: contain;
        }
        .kop-company {
            font-size: 14.5pt;
            font-weight: 800;
            color: #0B1526;
            letter-spacing: -0.3px;
            line-height: 1.1;
        }
        .kop-sub {
            font-size: 7.2pt;
            font-weight: 800;
            color: #059669;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .kop-right {
            text-align: right;
            font-size: 7.4pt;
            color: #475569;
            line-height: 1.4;
            max-width: 78mm;
        }
        .kop-badge {
            display: inline-block;
            margin-top: 2px;
            padding: 1.5px 7px;
            border-radius: 99px;
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #047857;
            font-size: 6.8pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Compact Running Header on Pages 2-4 */
        .kop-mini {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 7px;
            border-bottom: 2px solid #0B1526;
            margin-bottom: 11px;
            position: relative;
        }
        .kop-mini::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -4.5px;
            height: 1.5px;
            background: #10B981;
        }
        .kop-mini-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kop-mini-logo {
            width: 24px;
            height: 24px;
            object-fit: contain;
            border-radius: 5px;
            border: 1px solid #E2E8F0;
            padding: 2px;
        }
        .kop-mini-name {
            font-size: 9pt;
            font-weight: 800;
            color: #0B1526;
            letter-spacing: 0.2px;
        }
        .kop-mini-tag {
            font-size: 7.2pt;
            font-weight: 800;
            color: #059669;
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        /* Footer */
        .page-footer {
            position: absolute;
            left: 15mm;
            right: 15mm;
            bottom: 8.5mm;
            padding-top: 6px;
            border-top: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 7.2pt;
            color: #64748B;
        }

        /* Section Titles */
        .eyebrow {
            font-size: 7pt;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: #059669;
            margin-bottom: 2px;
        }
        .sec-title {
            font-size: 12pt;
            font-weight: 800;
            color: #0B1526;
            letter-spacing: -0.2px;
            margin-bottom: 7px;
        }

        /* Page 1 Hero */
        .hero-box {
            background: #0B1526;
            color: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.38fr 1fr;
            border: 1px solid #1E293B;
            margin-bottom: 11px;
        }
        .hero-left {
            padding: 15px 17px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .hero-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 99px;
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(52, 211, 153, 0.35);
            color: #6EE7B7;
            font-size: 6.8pt;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }
        .hero-h1 {
            font-size: 15pt;
            font-weight: 800;
            line-height: 1.18;
            color: #FFFFFF;
            margin-bottom: 6px;
        }
        .hero-desc {
            font-size: 8.2pt;
            color: #CBD5E1;
            line-height: 1.45;
            margin-bottom: 10px;
        }
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
        }
        .kpi-chip {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 7px;
            padding: 5px 6px;
            text-align: center;
        }
        .kpi-val {
            font-size: 10pt;
            font-weight: 800;
            color: #34D399;
            line-height: 1.1;
        }
        .kpi-lbl {
            font-size: 6.3pt;
            color: #CBD5E1;
            margin-top: 2px;
            line-height: 1.15;
        }
        .hero-right {
            position: relative;
            background: #132238;
        }
        .hero-right img {
            width: 100%;
            height: 100%;
            min-height: 168px;
            max-height: 185px;
            object-fit: cover;
            display: block;
        }

        /* Two Col Profile Summary */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 11px;
        }
        .card {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            border-radius: 10px;
            padding: 10px 12px;
        }
        .card-white {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            border-radius: 10px;
            padding: 9px 11px;
        }
        .card-title {
            font-size: 9.2pt;
            font-weight: 800;
            color: #0B1526;
            margin-bottom: 4px;
        }
        .card-text {
            font-size: 7.9pt;
            color: #475569;
            line-height: 1.42;
        }
        .bullet-list {
            list-style: none;
            margin-top: 5px;
        }
        .bullet-list li {
            font-size: 7.5pt;
            color: #334155;
            padding-left: 11px;
            position: relative;
            margin-bottom: 2.5px;
            line-height: 1.35;
        }
        .bullet-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #059669;
            font-weight: 800;
        }

        /* Legality Box */
        .legal-wrap {
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            overflow: hidden;
        }
        .legal-head {
            background: #0B1526;
            color: #FFFFFF;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .legal-head-title {
            font-size: 9.2pt;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .legal-head-sub {
            font-size: 7.5pt;
            color: #6EE7B7;
            font-style: italic;
            font-weight: 600;
        }
        .legal-table {
            width: 100%;
            border-collapse: collapse;
        }
        .legal-table tr {
            border-bottom: 1px solid #E2E8F0;
        }
        .legal-table tr:nth-child(even) {
            background: #F8FAFC;
        }
        .legal-table tr:last-child {
            border-bottom: none;
        }
        .legal-table td {
            padding: 5.5px 12px;
            font-size: 8pt;
            vertical-align: middle;
        }
        .legal-label {
            width: 44%;
            font-weight: 700;
            color: #1E293B;
        }
        .legal-label em {
            color: #64748B;
            font-weight: 500;
        }
        .legal-val {
            font-weight: 800;
            color: #0B1526;
        }

        /* Page 2 Certs, Services & Equipment */
        .cert-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 8px;
        }
        .cert-card {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            border-radius: 9px;
            padding: 8px;
            text-align: left;
        }
        .cert-top {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
        }
        .cert-icon {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            padding: 2px;
            object-fit: contain;
        }
        .cert-code {
            font-size: 6.4pt;
            font-weight: 800;
            background: #E2E8F0;
            color: #334155;
            padding: 2px 5px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .cert-name {
            font-size: 8.3pt;
            font-weight: 800;
            color: #0B1526;
            line-height: 1.2;
        }
        .cert-issuer {
            font-size: 6.8pt;
            color: #64748B;
            margin-top: 2px;
            line-height: 1.25;
        }
        .k3-strip {
            background: #0B1526;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 6px 11px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 7.5pt;
        }
        .k3-strip strong {
            color: #34D399;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .srv-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 7px;
            margin-bottom: 10px;
        }
        .srv-card {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            border-radius: 9px;
            padding: 8px 10px;
        }
        .srv-cat {
            font-size: 6.2pt;
            font-weight: 800;
            color: #047857;
            background: #ECFDF5;
            padding: 1.5px 6px;
            border-radius: 4px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .srv-title {
            font-size: 8.6pt;
            font-weight: 800;
            color: #0B1526;
            margin-bottom: 2px;
        }
        .srv-desc {
            font-size: 7.2pt;
            color: #475569;
            line-height: 1.32;
        }

        .eq-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            overflow: hidden;
            font-size: 7.3pt;
        }
        .eq-table th {
            background: #0B1526;
            color: #FFFFFF;
            text-align: left;
            padding: 5px 8px;
            font-size: 6.8pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .eq-table td {
            padding: 4.5px 8px;
            border-bottom: 1px solid #E2E8F0;
            color: #334155;
        }
        .eq-table tr:nth-child(even) td {
            background: #F8FAFC;
        }

        /* Page 3 Projects */
        .proj-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 10px;
        }
        .proj-card {
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            overflow: hidden;
            background: #FFFFFF;
            display: grid;
            grid-template-columns: 33mm 1fr;
        }
        .proj-img {
            width: 33mm;
            height: 100%;
            min-height: 25mm;
            max-height: 27mm;
            object-fit: cover;
            background: #0B1526;
            display: block;
        }
        .proj-body {
            padding: 6px 8px;
        }
        .proj-badges {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            margin-bottom: 2px;
        }
        .proj-cat {
            font-size: 5.8pt;
            font-weight: 800;
            color: #047857;
            background: #ECFDF5;
            padding: 1px 5px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .proj-status-done {
            font-size: 5.8pt;
            font-weight: 800;
            background: #10B981;
            color: #FFFFFF;
            padding: 1px 5px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .proj-status-prog {
            font-size: 5.8pt;
            font-weight: 800;
            background: #FBBF24;
            color: #0B1526;
            padding: 1px 5px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .proj-title {
            font-size: 7.9pt;
            font-weight: 800;
            color: #0B1526;
            line-height: 1.22;
            margin-bottom: 2px;
        }
        .proj-meta {
            font-size: 6.5pt;
            color: #64748B;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .proj-desc {
            font-size: 6.8pt;
            color: #475569;
            line-height: 1.3;
        }

        /* Page 4 Team, Partners, Contact */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .team-card {
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            overflow: hidden;
            background: #FFFFFF;
            text-align: center;
            display: flex;
            flex-direction: column;
        }
        .team-photo-wrap {
            background: #0B1526;
            width: 100%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
        }
        .team-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }
        .team-info {
            background: #FFFFFF;
            padding: 7px 6px 8px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .team-name {
            font-size: 7.4pt;
            font-weight: 800;
            color: #0B1526;
            line-height: 1.2;
        }
        .team-pos {
            font-size: 6.2pt;
            font-weight: 800;
            color: #059669;
            margin-top: 2px;
            text-transform: uppercase;
        }

        .partner-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 7px;
            margin-bottom: 12px;
        }
        .partner-card {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            border-radius: 9px;
            padding: 8px 6px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }
        .partner-logo-box {
            height: 14mm;
            width: 100%;
            background: #F8FAFC;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            margin-bottom: 5px;
        }
        .partner-logo-box img {
            max-height: 11mm;
            max-width: 90%;
            object-fit: contain;
        }
        .partner-badge-pjp {
            background: #0B1526;
            color: #6EE7B7;
            font-size: 7.5pt;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.6px;
        }
        .partner-name {
            font-size: 6.7pt;
            font-weight: 800;
            color: #0B1526;
            line-height: 1.25;
        }
        .partner-sector {
            font-size: 5.9pt;
            color: #64748B;
            margin-top: 3px;
            padding-top: 3px;
            border-top: 1px solid #F1F5F9;
            width: 100%;
        }

        .testi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 12px;
        }
        .testi-card {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            border-radius: 9px;
            padding: 9px 11px;
        }
        .testi-quote {
            font-size: 7.4pt;
            color: #334155;
            font-style: italic;
            line-height: 1.38;
            margin-bottom: 5px;
        }
        .testi-author {
            font-size: 7.2pt;
            font-weight: 800;
            color: #0B1526;
        }
        .testi-role {
            font-size: 6.4pt;
            color: #059669;
            font-weight: 700;
        }

        .cta-footer-box {
            background: #0B1526;
            color: #FFFFFF;
            border-radius: 11px;
            padding: 13px 16px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 14px;
            align-items: center;
        }
        .cta-title {
            font-size: 11pt;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 4px;
        }
        .cta-sub {
            font-size: 7.6pt;
            color: #CBD5E1;
            line-height: 1.4;
        }
        .cta-contact-list {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            padding: 9px 11px;
            font-size: 7.5pt;
            line-height: 1.55;
        }
        .cta-contact-list strong {
            color: #34D399;
        }
    </style>
</head>
<body>

{{-- ==================== HALAMAN 1: KOP, PROFIL EKSEKUTIF & LEGALITAS ==================== --}}
<div class="page">
    <header class="kop" style="margin-bottom:9px; padding-bottom:7px;">
        <div class="kop-left">
            @if($logoDataUri)
                <img src="{{ $logoDataUri }}" alt="{{ $companyName }}" class="kop-logo" style="width:42px; height:42px;">
            @endif
            <div>
                <div class="kop-company" style="font-size:13.5pt;">{{ strtoupper($companyName) }}</div>
                <div class="kop-sub">EP&amp;C Contractor &bull; General Construction &bull; Facilities Management</div>
            </div>
        </div>
        <div class="kop-right">
            <div>{{ $officeAddress }}</div>
            <div>Telp/WA: <strong>{{ $contactPhone }}</strong></div>
            <div>Email: <strong>{{ $contactEmail }}</strong></div>
            <span class="kop-badge">{{ $sbuBadge }}</span>
        </div>
    </header>

    <div style="background:#0B1526; color:#FFFFFF; border-radius:9px; padding:8px 13px; margin-bottom:9px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
        <div style="min-width:0;">
            <div style="font-size:6.4pt; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:#6EE7B7;">COMPANY PROFILE RESMI &bull; {{ $operationalRegion }}</div>
            <div style="font-size:11.5pt; font-weight:800; color:#FFFFFF; margin-top:1px; line-height:1.18;">Profil Perusahaan, Standar Mutu &amp; Legalitas</div>
        </div>
        <div class="kpi-row" style="shrink:0;">
            @foreach($kpis as $kpi)
                <div class="kpi-chip" style="min-width:18.5mm; padding:4px 5px;">
                    <div class="kpi-val" style="font-size:9.2pt;">{{ $kpi['value'] }}</div>
                    <div class="kpi-lbl" style="font-size:6pt;">{{ $kpi['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="eyebrow">TENTANG PERUSAHAAN</div>
    <div class="sec-title" style="font-size:10.5pt; margin-bottom:5px;">Profil Singkat, Sejarah &amp; Visi Misi</div>

    <div class="two-col" style="margin-bottom:8px;">
        <div class="card" style="padding:7px 9px;">
            <div class="card-title" style="font-size:8.3pt; margin-bottom:3px;">{{ $sejarahTab?->title ?? 'Awal Mula & Pendirian' }}</div>
            <p class="card-text" style="font-size:6.8pt; line-height:1.33;">{{ trim(strip_tags((string) ($sejarahTab?->narrative ?? ''))) }}</p>
            @if(!empty($sejarahTab?->achievements))
                <ul class="bullet-list" style="margin-top:4px;">
                    @foreach($sejarahTab->achievements as $ach)
                        <li style="font-size:6.6pt; line-height:1.28; margin-bottom:2px;">{{ $ach }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="card" style="padding:7px 9px;">
            <div class="card-title" style="font-size:7.9pt; line-height:1.22; margin-bottom:3px;">{{ $visiTab?->title ?? 'Visi & Misi Perusahaan' }}</div>
            <p class="card-text" style="font-size:6.8pt; line-height:1.3;">{{ trim(strip_tags((string) ($visiTab?->narrative ?? ''))) }}</p>
            @if(!empty($visiTab?->achievements))
                <ul class="bullet-list" style="margin-top:4px;">
                    @foreach($visiTab->achievements as $misi)
                        <li style="font-size:6.5pt; line-height:1.26; margin-bottom:2px;">{{ $misi }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="eyebrow">STANDAR MUTU &amp; LEGALITAS</div>
    <div class="sec-title" style="font-size:10.5pt; margin-bottom:4px;">Sertifikasi &amp; Komitmen Keselamatan Kerja (K3L)</div>

    <div class="cert-grid" style="margin-bottom:5px;">
        @foreach($certifications as $cert)
            <div class="cert-card" style="padding:5px 7px;">
                <div class="cert-top" style="margin-bottom:2px;">
                    @if(!empty($cert->badgeDataUri))
                        <img src="{{ $cert->badgeDataUri }}" alt="{{ $cert->name }}" class="cert-icon" style="width:22px; height:22px;">
                    @endif
                    <span class="cert-code">{{ $cert->code }}</span>
                </div>
                <div class="cert-name" style="font-size:7.7pt;">{{ $cert->name }}</div>
                <div class="cert-issuer" style="font-size:6.2pt;">{{ $cert->issuer }}</div>
            </div>
        @endforeach
    </div>

    <div class="k3-strip" style="padding:4.5px 10px; margin-bottom:8px; font-size:6.9pt;">
        <div><strong>Prinsip K3L:</strong> &ldquo;Menolak Kerja Jika Tidak Aman (Stop Work Authority)&rdquo;</div>
        <div>JSA Harian &bull; Toolbox Meeting &bull; Inspeksi Alat Berkala &bull; Zero LTI</div>
    </div>

    <div class="legal-wrap">
        <div class="legal-head" style="padding:4.5px 11px;">
            <span class="legal-head-title" style="font-size:8.4pt;">Legalitas Perusahaan</span>
            <span class="legal-head-sub" style="font-size:6.8pt;">Legality of Company</span>
        </div>
        <table class="legal-table">
            @foreach($legalities as $row)
                <tr>
                    <td class="legal-label" style="padding:3.5px 11px; font-size:7.3pt;">{{ $row['label_id'] }} @if($row['label_en'])<em>/ {{ $row['label_en'] }}</em>@endif</td>
                    <td class="legal-val" style="padding:3.5px 11px; font-size:7.3pt;">: {{ $row['value'] }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <footer class="page-footer">
        <span>&copy; {{ date('Y') }} {{ $companyName }} &bull; Dokumen Company Profile Resmi</span>
        <span>Halaman 1 / 3</span>
    </footer>
</div>

{{-- ==================== HALAMAN 2: LAYANAN SPESIALIS, MITRA & IMPLEMENTASI K3L ==================== --}}
<div class="page">
    <header class="kop-mini">
        <div class="kop-mini-left">
            @if($logoDataUri)
                <img src="{{ $logoDataUri }}" alt="{{ $companyName }}" class="kop-mini-logo">
            @endif
            <span class="kop-mini-name">{{ strtoupper($companyName) }}</span>
        </div>
        <span class="kop-mini-tag">Layanan Spesialis, Mitra Strategis &amp; Implementasi K3L</span>
    </header>

    <div class="eyebrow">BIDANG PELAYANAN SPESIALIS</div>
    <div class="sec-title">Kapabilitas Konstruksi &amp; Rekayasa Terintegrasi</div>

    <div class="srv-grid" style="margin-bottom:13px;">
        @foreach($services as $srv)
            <div class="srv-card" style="padding:9px 11px;">
                <span class="srv-cat">{{ $srv->category_label ?: 'SPECIALIST SERVICE' }}</span>
                <div class="srv-title">{{ $srv->title }}</div>
                <p class="srv-desc">{{ \Illuminate\Support\Str::limit($srv->short_description, 155) }}</p>
            </div>
        @endforeach
    </div>

    <div class="eyebrow">DIPERCAYA OLEH MITRA INDUSTRI &amp; INSTANSI</div>
    <div class="sec-title">Mitra Strategis &amp; Klien Utama</div>

    <div class="partner-grid" style="margin-bottom:13px;">
        @foreach($partners as $partner)
            <div class="partner-card">
                <div class="partner-logo-box">
                    @if(!empty($partner->logoDataUri))
                        <img src="{{ $partner->logoDataUri }}" alt="{{ $partner->name }}">
                    @else
                        <span class="partner-badge-pjp">PJP</span>
                    @endif
                </div>
                <div class="partner-name">{{ $partner->name }}</div>
                @if($partner->sector)
                    <div class="partner-sector">{{ $partner->sector }}</div>
                @endif
            </div>
        @endforeach
    </div>

    @if($hseActivities->isNotEmpty())
        <div class="eyebrow">IMPLEMENTASI KESELAMATAN KERJA (K3L)</div>
        <div class="sec-title">Budaya Keselamatan Aktif &amp; Preventif di Lapangan</div>
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:8px;">
            @foreach($hseActivities as $hse)
                <div class="card" style="padding:9px 11px;">
                    <span class="srv-cat" style="margin-bottom:4px;">{{ $hse->badge_label ?: 'AKTIF & PREVENTIF' }}</span>
                    <div class="card-title" style="font-size:8.4pt; margin-bottom:3px;">{{ $hse->title }}</div>
                    <p class="card-text" style="font-size:7.3pt; line-height:1.38;">{{ \Illuminate\Support\Str::limit($hse->description, 145) }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <footer class="page-footer">
        <span>&copy; {{ date('Y') }} {{ $companyName }} &bull; {{ $operationalRegion }}</span>
        <span>Halaman 2 / 3</span>
    </footer>
</div>

{{-- ==================== HALAMAN 3: PORTOFOLIO PROYEK, STRUKTUR PIMPINAN & KONTAK ==================== --}}
<div class="page">
    <header class="kop-mini">
        <div class="kop-mini-left">
            @if($logoDataUri)
                <img src="{{ $logoDataUri }}" alt="{{ $companyName }}" class="kop-mini-logo">
            @endif
            <span class="kop-mini-name">{{ strtoupper($companyName) }}</span>
        </div>
        <span class="kop-mini-tag">Portofolio Proyek, Struktur Pimpinan &amp; Kontak Resmi</span>
    </header>

    <div class="eyebrow">REKAM JEJAK EKSEKUSI LAPANGAN</div>
    <div class="sec-title" style="margin-bottom:6px;">Proyek Konstruksi &amp; Pemeliharaan Fasilitas Terpilih</div>

    <div class="proj-grid" style="gap:7px; margin-bottom:12px;">
        @foreach($featuredProjects as $proj)
            <div class="proj-card">
                <div>
                    @if(!empty($proj->thumbDataUri))
                        <img src="{{ $proj->thumbDataUri }}" alt="{{ $proj->title }}" class="proj-img" style="min-height:23mm; max-height:25mm;">
                    @endif
                </div>
                <div class="proj-body" style="padding:6px 8px;">
                    <div class="proj-badges">
                        <span class="proj-cat">{{ \Illuminate\Support\Str::limit($proj->category?->name ?? 'PROYEK EPC', 24) }}</span>
                        <span class="{{ $proj->status === 'ongoing' ? 'proj-status-prog' : 'proj-status-done' }}">
                            {{ $proj->status === 'ongoing' ? 'PROSES' : 'SELESAI' }}
                        </span>
                    </div>
                    <div class="proj-title" style="font-size:7.8pt;">{{ \Illuminate\Support\Str::limit($proj->title, 56) }}</div>
                    <div class="proj-meta">{{ $proj->location ?: 'Mimika, Papua Tengah' }} &bull; {{ $proj->completion_year ?: '2025' }}</div>
                    <p class="proj-desc" style="font-size:6.7pt;">{{ \Illuminate\Support\Str::limit($proj->short_description, 80) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="eyebrow">STRUKTUR ORGANISASI</div>
    <div class="sec-title" style="margin-bottom:6px;">Jajaran Pimpinan &amp; Penanggung Jawab Proyek</div>

    <div class="team-grid" style="margin-bottom:12px;">
        @foreach($teamMembers as $member)
            <div class="team-card">
                <div class="team-photo-wrap">
                    @if(!empty($member->photoDataUri))
                        <img src="{{ $member->photoDataUri }}" alt="{{ $member->name }}">
                    @endif
                </div>
                <div class="team-info" style="padding:7px 6px 8px;">
                    <div class="team-name" style="font-size:7.3pt;">{{ strtoupper($member->name) }}</div>
                    <div class="team-pos" style="font-size:6.1pt;">{{ strtoupper($member->position) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="cta-footer-box" style="padding:12px 15px;">
        <div>
            <div class="eyebrow" style="color:#6EE7B7;">HUBUNGI KAMI &bull; KONSULTASI PROYEK</div>
            <div class="cta-title" style="font-size:10.5pt;">Siap Bermitra untuk Pekerjaan Konstruksi &amp; Pemeliharaan Fasilitas Anda</div>
            <p class="cta-sub" style="font-size:7.4pt;">Tim estimator dan engineering {{ $companyName }} siap melayani survei lapangan, penyusunan BoQ/RAB, dan eksekusi proyek sesuai standar K3L tertinggi.</p>
        </div>
        <div class="cta-contact-list" style="padding:8px 11px; font-size:7.3pt; line-height:1.5;">
            <div><strong>Hotline / WhatsApp:</strong> {{ $contactPhone }}</div>
            <div><strong>Email Resmi:</strong> {{ $contactEmail }}</div>
            <div><strong>Wilayah Operasi:</strong> {{ $operationalRegion }}</div>
            <div><strong>Kantor &amp; Workshop:</strong> {{ $officeAddress }}</div>
        </div>
    </div>

    <footer class="page-footer">
        <span>&copy; {{ date('Y') }} {{ $companyName }} &bull; {{ $sbuBadge }}</span>
        <span>Halaman 3 / 3</span>
    </footer>
</div>

</body>
</html>
