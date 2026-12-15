<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General & Brand
            [
                'key' => 'company_name',
                'group' => 'general',
                'label' => 'Nama Perusahaan',
                'type' => 'text',
                'value' => 'PT Artha Buana Primacoal',
            ],
            [
                'key' => 'company_short_name',
                'group' => 'general',
                'label' => 'Nama Singkat / Brand',
                'type' => 'text',
                'value' => 'ARTHA BUANA',
            ],
            [
                'key' => 'company_tagline',
                'group' => 'general',
                'label' => 'Tagline Navbar (Baris Kedua)',
                'type' => 'text',
                'value' => 'Primacoal',
            ],
            [
                'key' => 'company_logo',
                'group' => 'general',
                'label' => 'Logo Perusahaan',
                'type' => 'image',
                'value' => 'images/logo-arthabuana.png',
            ],
            [
                'key' => 'primary_color',
                'group' => 'general',
                'label' => 'Warna Primer Gelap (Hex)',
                'type' => 'color',
                'value' => '#0B1526',
            ],
            [
                'key' => 'accent_color',
                'group' => 'general',
                'label' => 'Warna Aksen (Hex)',
                'type' => 'color',
                'value' => '#10B981',
            ],
            [
                'key' => 'operational_region',
                'group' => 'general',
                'label' => 'Wilayah Operasi (Top Bar)',
                'type' => 'text',
                'value' => 'Timika, Papua Tengah • Indonesia Timur',
            ],
            [
                'key' => 'topbar_certification_badge',
                'group' => 'general',
                'label' => 'Badge Sertifikasi (Top Bar)',
                'type' => 'text',
                'value' => 'Sertifikasi K3 Umum & SBU Jasa Konstruksi',
            ],
            [
                'key' => 'timezone_label',
                'group' => 'general',
                'label' => 'Label Zona Waktu',
                'type' => 'text',
                'value' => 'WIT',
            ],
            [
                'key' => 'timezone_iana',
                'group' => 'general',
                'label' => 'Zona Waktu IANA',
                'type' => 'text',
                'value' => 'Asia/Jayapura',
            ],

            // Hero Section
            [
                'key' => 'hero_badge',
                'group' => 'hero',
                'label' => 'Badge Hero',
                'type' => 'text',
                'value' => 'EP&C Contractor • Timika, Papua Tengah',
            ],
            [
                'key' => 'hero_headline',
                'group' => 'hero',
                'label' => 'Headline Utama Hero',
                'type' => 'text',
                'value' => 'Mitra Terpercaya Rekayasa Konstruksi & Infrastruktur Industri',
            ],
            [
                'key' => 'hero_headline_highlight',
                'group' => 'hero',
                'label' => 'Kata Kunci Highlight Hero',
                'type' => 'text',
                'value' => 'Konstruksi & Infrastruktur',
            ],
            [
                'key' => 'hero_subheadline',
                'group' => 'hero',
                'label' => 'Sub-headline Hero',
                'type' => 'textarea',
                'value' => 'ArthaBuana Primacoal hadir memberikan layanan konstruksi baja, teknik kelistrikan, sipil bangunan, dan pemeliharaan industri berkualitas tinggi dengan standar keselamatan (K3) dan profesionalisme terbaik di Indonesia Timur.',
            ],
            [
                'key' => 'hero_background_image',
                'group' => 'hero',
                'label' => 'Background Foto Hero',
                'type' => 'image',
                'value' => 'images/hero/arthabuana-team-hero.jpg',
            ],
            [
                'key' => 'hero_primary_cta_text',
                'group' => 'hero',
                'label' => 'Teks Tombol Utama Hero',
                'type' => 'text',
                'value' => 'Pelajari Jasa Layanan',
            ],
            [
                'key' => 'hero_secondary_cta_text',
                'group' => 'hero',
                'label' => 'Teks Tombol Sekunder Hero',
                'type' => 'text',
                'value' => 'Konsultasi Penawaran',
            ],
            [
                'key' => 'hero_feature_cards',
                'group' => 'hero',
                'label' => '3 Kartu Keunggulan Hero',
                'type' => 'json',
                'value' => json_encode([
                    [
                        'icon' => 'shield-check',
                        'title' => 'Patuh Standar K3',
                        'description' => 'Menerapkan inspeksi keselamatan harian dan prosedur kerja zero accident di setiap area proyek.',
                    ],
                    [
                        'icon' => 'wrench-screwdriver',
                        'title' => 'Peralatan Mandiri',
                        'description' => 'Didukung armada alat berat, mesin fabrikasi las, dan fasilitas workshop terpadu di Timika.',
                    ],
                    [
                        'icon' => 'academic-cap',
                        'title' => 'Tim Tersertifikasi',
                        'description' => 'Tenaga ahli teknik sipil, elektrikal, dan welder berkualifikasi ASME IX serta bersertifikat LPJK.',
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ],

            // Certifications Strip
            [
                'key' => 'certifications_eyebrow',
                'group' => 'about',
                'label' => 'Label Strip Sertifikasi',
                'type' => 'text',
                'value' => 'STANDAR MUTU & LEGALITAS',
            ],
            [
                'key' => 'certifications_title',
                'group' => 'about',
                'label' => 'Judul Strip Sertifikasi',
                'type' => 'text',
                'value' => 'Standar Mutu & Kepatuhan Konstruksi Terverifikasi',
            ],
            [
                'key' => 'certifications_description',
                'group' => 'about',
                'label' => 'Deskripsi Strip Sertifikasi',
                'type' => 'textarea',
                'value' => 'Setiap pekerjaan konstruksi dan fabrikasi mengacu pada sistem manajemen mutu ISO 9001, kualifikasi pengelasan ASME IX, serta legalitas Badan Usaha Jasa Konstruksi (SBU LPJK).',
            ],
            [
                'key' => 'company_video_title',
                'group' => 'about',
                'label' => 'Judul Section Video Beranda',
                'type' => 'text',
                'value' => 'Mengenal Lebih Dekat PT Artha Buana Primacoal',
            ],
            [
                'key' => 'company_video_description',
                'group' => 'about',
                'label' => 'Deskripsi Section Video Beranda',
                'type' => 'textarea',
                'value' => 'Saksikan gambaran kapabilitas konstruksi baja, infrastruktur sipil, kesiapan armada kerja, serta penerapan standar keselamatan kerja K3L tim kami di lapangan.',
            ],
            [
                'key' => 'company_video_path',
                'group' => 'about',
                'label' => 'File Video Company Profile (MP4/WebM)',
                'type' => 'video',
                'value' => 'videos/video artha.mp4',
            ],

            // Services CTA Banner
            [
                'key' => 'services_cta_title',
                'group' => 'about',
                'label' => 'Judul Banner CTA Layanan',
                'type' => 'text',
                'value' => 'Mencari Konsultasi Kustom atau Tipe Kerja Lainnya?',
            ],
            [
                'key' => 'services_cta_subtitle',
                'group' => 'about',
                'label' => 'Subjudul Banner CTA Layanan',
                'type' => 'text',
                'value' => 'Tim engineering dan estimator kami siap menyusun studi kelayakan, RAB, dan jadwal eksekusi sesuai spesifikasi teknis proyek Anda.',
            ],
            [
                'key' => 'services_cta_button',
                'group' => 'about',
                'label' => 'Tombol Banner CTA Layanan',
                'type' => 'text',
                'value' => 'Hubungi Estimator Kami',
            ],

            // K3L Section
            [
                'key' => 'k3l_badge',
                'group' => 'k3l',
                'label' => 'Badge Section K3L',
                'type' => 'text',
                'value' => 'KOMITMEN K3',
            ],
            [
                'key' => 'k3l_title',
                'group' => 'k3l',
                'label' => 'Judul Section K3L',
                'type' => 'text',
                'value' => 'Keselamatan Kerja Adalah Prioritas Tanpa Kompromi',
            ],
            [
                'key' => 'k3l_description',
                'group' => 'k3l',
                'label' => 'Deskripsi Section K3L',
                'type' => 'textarea',
                'value' => 'Kami membangun budaya kerja preventif melalui evaluasi risiko harian (JSA), inspeksi peralatan berkala, dan pemberdayaan seluruh personel untuk menjaga zero accident.',
            ],
            [
                'key' => 'k3l_quote',
                'group' => 'k3l',
                'label' => 'Prinsip Keselamatan (Quote K3L)',
                'type' => 'text',
                'value' => 'Menolak Kerja Jika Tidak Aman',
            ],
            [
                'key' => 'k3l_quote_subtext',
                'group' => 'k3l',
                'label' => 'Keterangan Prinsip K3L',
                'type' => 'text',
                'value' => 'Stop Work Authority — Setiap pekerja memiliki hak dan kewajiban penuh menghentikan pekerjaan apabila ditemukan kondisi tidak aman.',
            ],

            // FAQ Help Box
            [
                'key' => 'faq_help_title',
                'group' => 'contact',
                'label' => 'Judul Kotak Bantuan FAQ',
                'type' => 'text',
                'value' => 'Ada Pertanyaan Khusus?',
            ],
            [
                'key' => 'faq_help_description',
                'group' => 'contact',
                'label' => 'Deskripsi Kotak Bantuan FAQ',
                'type' => 'text',
                'value' => 'Konsultasikan kebutuhan tender, jadwal mobilisasi, atau spesifikasi teknis langsung dengan tim operasional kami.',
            ],

            // Contact & Footer
            [
                'key' => 'contact_phone',
                'group' => 'contact',
                'label' => 'Hotline Telepon / WhatsApp',
                'type' => 'text',
                'value' => '+62 813-4278-9071',
            ],
            [
                'key' => 'contact_whatsapp_raw',
                'group' => 'contact',
                'label' => 'Nomor WhatsApp (Format Internasional)',
                'type' => 'text',
                'value' => '6281342789071',
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'label' => 'Email Resmi',
                'type' => 'text',
                'value' => 'arthabuana.timika@gmail.com',
            ],
            [
                'key' => 'office_address',
                'group' => 'contact',
                'label' => 'Alamat Workshop & Kantor',
                'type' => 'textarea',
                'value' => 'Kawasan Kuala Kencana, Distrik Kuala Kencana, Kabupaten Mimika, Papua Tengah 99968, Indonesia',
            ],
            [
                'key' => 'social_instagram_url',
                'group' => 'contact',
                'label' => 'Link Instagram Resmi',
                'type' => 'text',
                'value' => 'https://www.instagram.com/arthabuanaprimacoal?fqnt=MTVxa21tbWl4dnkwdw==',
            ],
            [
                'key' => 'social_linkedin_url',
                'group' => 'contact',
                'label' => 'Link LinkedIn Resmi',
                'type' => 'text',
                'value' => 'https://www.linkedin.com/company/pt-artha-buana-primacoal/',
            ],
            [
                'key' => 'social_facebook_url',
                'group' => 'contact',
                'label' => 'Link Facebook Resmi',
                'type' => 'text',
                'value' => 'https://www.facebook.com/share/19vWwTPpKY/',
            ],
            [
                'key' => 'footer_description',
                'group' => 'footer',
                'label' => 'Deskripsi Singkat Footer',
                'type' => 'textarea',
                'value' => 'PT Artha Buana Primacoal adalah perusahaan kontraktor Engineering, Procurement, and Construction (EPC) yang berfokus pada konstruksi baja, elektrikal, infrastruktur sipil, pipeline, dan pemeliharaan fasilitas industri di Indonesia Timur.',
            ],
            [
                'key' => 'footer_copyright',
                'group' => 'footer',
                'label' => 'Teks Copyright Footer',
                'type' => 'text',
                'value' => '© ' . date('Y') . ' PT Artha Buana Primacoal. Seluruh hak cipta dilindungi.',
            ],
            [
                'key' => 'footer_sbu_badge',
                'group' => 'footer',
                'label' => 'Badge Legalitas Footer',
                'type' => 'text',
                'value' => 'SBU Terdaftar LPJK',
            ],
            [
                'key' => 'company_profile_pdf',
                'group' => 'general',
                'label' => 'Dokumen Company Profile (PDF)',
                'type' => 'file',
                'value' => 'docs/company-profile-pt-artha-buana-primacoal.pdf',
            ],
            [
                'key' => 'whatsapp_prefill_message',
                'group' => 'contact',
                'label' => 'Pesan Default Floating WhatsApp',
                'type' => 'textarea',
                'value' => 'Halo PT Artha Buana Primacoal, saya ingin berkonsultasi mengenai kebutuhan proyek konstruksi / penawaran EPC.',
            ],
            [
                'key' => 'google_maps_embed_url',
                'group' => 'contact',
                'label' => 'URL Embed Google Maps Workshop',
                'type' => 'text',
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1500!2d136.8855133!3d-4.5686032!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6823793948edba6b%3A0x77ce39be41526a22!2sPT.%20Artha%20Buana%20Primacoal!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
            ],
            [
                'key' => 'google_maps_direct_url',
                'group' => 'contact',
                'label' => 'Link Langsung Google Maps (Rute)',
                'type' => 'text',
                'value' => 'https://maps.app.goo.gl/a4zw4h8JJwPmG2Dv6',
            ],
            [
                'key' => 'kpi_stats',
                'group' => 'about',
                'label' => 'Statistik Kinerja EPC (4 Metrik)',
                'type' => 'json',
                'value' => json_encode([
                    ['value' => '12+', 'label' => 'Tahun Pengalaman', 'sublabel' => 'Sejak 2014 di Timika, Papua Tengah'],
                    ['value' => '45+', 'label' => 'Proyek Selesai', 'sublabel' => 'Sipil, Baja, Elektrikal & MEP'],
                    ['value' => '500K+', 'label' => 'Jam Kerja Aman', 'sublabel' => 'Komitmen Zero LTI / Zero Accident'],
                    ['value' => '100%', 'label' => 'Tim Tersertifikasi', 'sublabel' => 'ASME IX, SBU LPJK & Ahli K3'],
                ], JSON_UNESCAPED_UNICODE),
            ],
            [
                'key' => 'workshop_equipments',
                'group' => 'about',
                'label' => 'Kapabilitas Workshop & Peralatan',
                'type' => 'json',
                'value' => json_encode([
                    ['name' => 'Workshop Fabrikasi Baja Kuala Kencana', 'capacity' => 'Kapasitas 150 Ton / Bulan • Overhead Crane & CNC Cutting'],
                    ['name' => 'Armada Alat Berat & Angkat Mandiri', 'capacity' => 'Excavator, Mobile Crane, Dump Truck, Forklift & Manlift'],
                    ['name' => 'Unit Mesin Las & Uji NDT Internal', 'capacity' => 'SMAW/GMAW/GTAW, HDPE Butt Fusion, Ultrasonic & Hydrotest Pump'],
                    ['name' => 'Tim Siaga MEP & Facilities Management', 'capacity' => 'Mobilisasi Cepat 24/7 untuk Kawasan Township & Industri'],
                ], JSON_UNESCAPED_UNICODE),
            ],
        ];

        foreach ($settings as $item) {
            WebsiteSetting::updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
