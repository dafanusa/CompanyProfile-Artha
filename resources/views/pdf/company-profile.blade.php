<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Company Profile — {{ $companyName }}</title>
    <style>
        @page { size: A4 portrait; margin: 13mm 15mm 18mm; }
        body { margin: 0; font: 9pt/1.32 Helvetica, sans-serif; color: #334155; }
        table { border-collapse: collapse; table-layout: fixed; width: 100%; }
        td, th { padding: 0; vertical-align: top; overflow-wrap: anywhere; }
        h1, h2, h3, p { margin: 0; }
        h1, h2, h3 { color: #0b1526; line-height: 1.15; }
        h1 { font-size: 14pt; }
        h2 { font-size: 12pt; margin: 2pt 0 5pt; page-break-after: avoid; }
        h3 { font-size: 9pt; margin-bottom: 3pt; }
        .section { page-break-before: always; }
        .eyebrow, .tag { color: #047857; font-weight: bold; text-transform: uppercase; }
        .eyebrow { font-size: 7.5pt; letter-spacing: .7pt; margin-top: 10pt; page-break-after: avoid; }
        .tag { font-size: 6.8pt; }
        .header { border-bottom: 2pt solid #059669; margin-bottom: 9pt; }
        .header td { vertical-align: middle; padding-bottom: 7pt; }
        .header img { max-width: 31pt; max-height: 32pt; }
        .header .identity { font-weight: bold; font-size: 10pt; color: #0b1526; }
        .right { text-align: right; }
        .center { text-align: center; }
        .muted { color: #64748b; font-size: 7.5pt; }
        .banner, .contact { background: #0b1526; color: white; }
        .banner td, .contact td { padding: 8pt; vertical-align: middle; }
        .banner b { color: #6ee7b7; font-size: 12pt; }
        .banner .metric { border-left: 1pt solid #334155; font-size: 7pt; text-align: center; }
        .banner .tag, .contact b { color: #6ee7b7; }
        .cards { border-collapse: separate; border-spacing: 3pt; }
        .cards > tbody > tr > td { padding: 6pt; border: .7pt solid #d9e2ea; border-radius: 5pt; }
        .cards .tag { margin-bottom: 3pt; }
        .tinted { background: #f5f8fb; }
        .small { font-size: 8pt; }
        .compact { font-size: 7.5pt; line-height: 1.25; }
        .overview { line-height: 1.2; }
        .overview .eyebrow { margin-top: 6pt; }
        .overview .cards > tbody > tr > td { padding: 4pt 5pt; }
        .point { margin: 1.5pt 0 0 7pt; text-indent: -7pt; }
        .point b { color: #059669; }
        .badge { height: 18pt; width: 18pt; vertical-align: middle; margin-right: 3pt; }
        .rows th { color: white; background: #0b1526; text-align: left; }
        .rows td, .rows th { padding: 3.5pt 7pt; }
        .rows td { border-bottom: .6pt solid #e2e8f0; }
        .rows tr:nth-child(even) { background: #f5f8fb; }
        .legalities { page-break-inside: avoid; }
        .legalities .rows td { padding: 2pt 7pt; }
        .partner { height: 32pt; line-height: 32pt; margin-bottom: 4pt; }
        .partner img { max-width: 68pt; max-height: 31pt; vertical-align: middle; }
        .project h3 { font-size: 8.5pt; }
        .project { height: 68pt; }
        .cover { width: 37%; vertical-align: middle; }
        .cover img { max-width: 76pt; max-height: 76pt; }
        .status { color: #047857; font-weight: bold; }
        .ongoing { color: #b45309; }
        .portrait { height: 124pt; margin-bottom: 6pt; }
        .portrait img { max-width: 109pt; max-height: 124pt; }
        .contact { margin-top: 7pt; page-break-inside: avoid; }
        .contact h2 { color: white; font-size: 11pt; }
        .contact a { color: white; }
        .footer { position: fixed; bottom: -8mm; left: 0; right: 0; border-top: .7pt solid #cbd5e1; padding-top: 5pt; }
    </style>
</head>
<body>
<div class="footer muted">&copy; {{ date('Y') }} {{ $companyName }} &nbsp; • &nbsp; {{ $sbuBadge }}</div>

<table class="header">
    <tr>
        @if($logo)
            <td style="width: 9%"><img src="{{ $logo }}" alt=""></td>
        @endif
        <td style="width: 48%">
            <h1>{{ strtoupper($companyName) }}</h1>
            <div class="tag">{{ $settings['hero_badge'] ?? $settings['company_tagline'] ?? '' }}</div>
        </td>
        <td class="right small">
            {{ $officeAddress }}<br>
            <b>{{ $contactPhone }} &nbsp; • &nbsp; {{ $contactEmail }}</b><br>
            <span class="tag">{{ $sbuBadge }}</span>
        </td>
    </tr>
</table>

<table class="banner">
    <tr>
        <td style="width: 40%">
            <div class="tag">Company Profile</div>
            <strong>{{ $operationalRegion }}</strong>
        </td>
        @foreach($kpis as $kpi)
            <td class="metric"><b>{{ $kpi['value'] ?? '' }}</b><br>{{ $kpi['label'] ?? '' }}</td>
        @endforeach
    </tr>
</table>

<div class="overview">
    @if($profileTabs->isNotEmpty())
        <div class="eyebrow">Tentang Perusahaan</div>
        <h2>{{ $profileTabs->pluck('tab_label')->join(', ', ' & ') }}</h2>
        @foreach($profileTabs->chunk(2) as $row)
            <table class="cards small">
                <tbody><tr>
                    @foreach($row as $tab)
                        <td class="tinted">
                            <h3>{{ $tab->title }}</h3>
                            <p>{{ trim(strip_tags($tab->narrative)) }}</p>
                            @foreach($tab->achievements ?? [] as $line)
                                <p class="point"><b>•</b> &nbsp;{{ $line }}</p>
                            @endforeach
                        </td>
                    @endforeach
                </tr></tbody>
            </table>
        @endforeach
    @endif

    @if($certifications->isNotEmpty())
        <div class="eyebrow">{{ $settings['certifications_eyebrow'] ?? 'Standar Mutu & Legalitas' }}</div>
        <h2>{{ $settings['certifications_title'] ?? 'Standar Mutu & Kepatuhan Konstruksi Terverifikasi' }}</h2>
        @if(!empty($settings['certifications_description']))
            <p class="small">{{ $settings['certifications_description'] }}</p>
        @endif
        @foreach($certifications->chunk(4) as $row)
            <table class="cards compact">
                <tbody><tr>
                    @foreach($row as $cert)
                        <td>
                            <div class="tag">
                                @if($badge = $image($cert->badge_image))
                                    <img class="badge" src="{{ $badge }}" alt="">
                                @endif
                                {{ $cert->code }}
                            </div>
                            <b>{{ $cert->name }}</b><br>{{ $cert->issuer }}
                        </td>
                    @endforeach
                </tr></tbody>
            </table>
        @endforeach
    @endif

    @if($legalities)
        <div class="legalities">
            <div class="eyebrow">Legalitas Perusahaan</div>
            <table class="rows small">
                @foreach($legalities as $row)
                    @php($english = \App\Support\LocaleTranslator::english($row['label']))
                    <tr>
                        <td style="width: 41%"><b>{{ $row['label'] }}</b> @if($english !== $row['label'])<span class="muted">/ {{ $english }}</span>@endif</td>
                        <td>{{ $row['value'] }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif
</div>

@if($services->isNotEmpty() || $equipments->isNotEmpty() || $partners->isNotEmpty() || $hseActivities->isNotEmpty())
    <div class="section">
        <table class="header"><tr>
            <td class="identity">{{ strtoupper($companyName) }}</td>
            <td class="tag right">Layanan, Peralatan, Mitra &amp; K3L</td>
        </tr></table>

        @if($services->isNotEmpty())
            <div class="eyebrow">Layanan Spesialis</div>
            <h2>Kapabilitas Konstruksi &amp; Rekayasa</h2>
            @foreach($services->chunk(2) as $row)
                <table class="cards small">
                    <tbody><tr>
                        @foreach($row as $service)
                            <td>
                                <div class="tag">{{ $service->category_label }}</div>
                                <h3>{{ $service->title }}</h3>
                                <p>{{ Str::limit($service->short_description, 155, preserveWords: true) }}</p>
                            </td>
                        @endforeach
                    </tr></tbody>
                </table>
            @endforeach
        @endif

        @if($equipments->isNotEmpty())
            <div class="eyebrow">Armada &amp; Fasilitas Kerja</div>
            <table class="rows compact">
                <thead><tr><th style="width: 40%">Peralatan</th><th>Spesifikasi</th><th style="width: 10%">Jumlah</th></tr></thead>
                <tbody>
                    @foreach($equipments as $equipment)
                        <tr><td>{{ $equipment->name }}</td><td>{{ $equipment->capacity_spec }}</td><td>{{ $equipment->quantity }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($partners->isNotEmpty())
            <div class="eyebrow">Mitra Strategis &amp; Klien Utama</div>
            @foreach($partners->chunk(5) as $row)
                <table class="cards center compact">
                    <tbody><tr>
                        @foreach($row as $partner)
                            <td>
                                @if($partnerLogo = $image($partner->logo))
                                    <div class="partner"><img src="{{ $partnerLogo }}" alt=""></div>
                                @endif
                                <b>{{ $partner->name }}</b><br>{{ $partner->sector }}
                            </td>
                        @endforeach
                    </tr></tbody>
                </table>
            @endforeach
        @endif

        @if($hseActivities->isNotEmpty())
            <div class="eyebrow">{{ $settings['k3l_badge'] ?? 'Komitmen K3L' }}</div>
            <h2>{{ $settings['k3l_title'] ?? 'Keselamatan Kerja Adalah Prioritas Tanpa Kompromi' }}</h2>
            @if(!empty($settings['k3l_description']))
                <p class="small">{{ $settings['k3l_description'] }}</p>
            @endif
            @foreach($hseActivities->chunk(3) as $row)
                <table class="cards compact">
                    <tbody><tr>
                        @foreach($row as $activity)
                            <td class="tinted">
                                <div class="tag">{{ $activity->badge_label }}</div>
                                <h3>{{ $activity->title }}</h3>
                                <p>{{ Str::limit($activity->description, 145, preserveWords: true) }}</p>
                            </td>
                        @endforeach
                    </tr></tbody>
                </table>
            @endforeach
        @endif
    </div>
@endif

<div class="section">
    <table class="header"><tr>
        <td class="identity">{{ strtoupper($companyName) }}</td>
        <td class="tag right">Aktivitas Proyek, Struktur &amp; Kontak</td>
    </tr></table>

    @if($projects->isNotEmpty())
        <div class="eyebrow">Dokumentasi Lapangan</div>
        <h2>Aktivitas Proyek Terbaru</h2>
        @foreach($projects->chunk(2) as $row)
            <table class="cards compact">
                <tbody><tr>
                    @foreach($row as $project)
                        <td class="project">
                            <table><tr>
                                @if($cover = $image($project->coverPath()))
                                    <td class="cover"><img src="{{ $cover }}" alt=""></td>
                                @endif
                                <td>
                                    <div class="tag">{{ $project->category?->name }}</div>
                                    <h3>{{ $project->title }}</h3>
                                    <b>{{ __('ui.labels.work_types.'.$project->work_type, [], 'id') }}</b>
                                    <span class="status {{ $project->status }}"> • {{ __('ui.labels.status_'.$project->status, [], 'id') }}</span>
                                    <p class="muted">{{ implode(' • ', array_filter([$project->location, $project->completion_year])) }}</p>
                                    {{ Str::limit($project->short_description, 80, preserveWords: true) }}
                                </td>
                            </tr></table>
                        </td>
                    @endforeach
                </tr></tbody>
            </table>
        @endforeach
    @endif

    @if($structure || $teamMembers->isNotEmpty())
        <div class="eyebrow">{{ $structure?->tab_label ?? 'Struktur Organisasi' }}</div>
        <h2>{{ $structure?->title ?? 'Jajaran Pimpinan & Penanggung Jawab Proyek' }}</h2>
        @if($structure)
            <p class="small" style="margin-bottom: 3pt">{{ trim(strip_tags($structure->narrative)) }}</p>
        @endif
        @foreach($teamMembers->chunk(4) as $row)
            <table class="cards center compact">
                <tbody><tr>
                    @foreach($row as $member)
                        <td>
                            @if($photo = $image($member->photo))
                                <div class="portrait"><img src="{{ $photo }}" alt=""></div>
                            @endif
                            <b>{{ strtoupper($member->name) }}</b>
                            <div class="tag">{{ $member->position }}</div>
                        </td>
                    @endforeach
                </tr></tbody>
            </table>
        @endforeach
    @endif

    <table class="contact small">
        <tr>
            <td>
                <b>HUBUNGI KAMI &nbsp; • &nbsp; KONSULTASI PROYEK</b>
                <h2>{{ $settings['services_cta_title'] ?? 'Mencari Konsultasi Kustom atau Tipe Kerja Lainnya?' }}</h2>
                {{ $settings['services_cta_subtitle'] ?? $settings['footer_description'] ?? '' }}
            </td>
            <td>
                <b>Telepon</b> &nbsp; {{ $contactPhone }}
                @if(!empty($settings['contact_whatsapp_raw']))
                    &nbsp; • &nbsp; <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['contact_whatsapp_raw']) }}">WhatsApp</a>
                @endif
                <br>
                <b>Email</b> &nbsp; {{ $contactEmail }}<br>
                <b>Wilayah Operasi</b> &nbsp; {{ $operationalRegion }}<br>
                <b>Kantor &amp; Workshop</b> &nbsp; {{ $officeAddress }}
            </td>
        </tr>
    </table>
</div>
</body>
</html>
