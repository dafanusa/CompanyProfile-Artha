<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ContactInquiry;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class EditorialSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->first();

        $categoriesData = [
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'sort_order' => 1],
            ['name' => 'Bisnis', 'slug' => 'bisnis', 'sort_order' => 2],
            ['name' => 'Edukasi', 'slug' => 'edukasi', 'sort_order' => 3],
            ['name' => 'Event', 'slug' => 'event', 'sort_order' => 4],
            ['name' => 'Tips', 'slug' => 'tips', 'sort_order' => 5],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = ArticleCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        $articles = [
            [
                'article_category_id' => $categories['teknologi']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Andri Prasetyo, S.T.',
                'title' => 'Penerapan Standar Pengelasan ASME IX dan Uji NDT pada Fabrikasi Pipeline Industri',
                'slug' => 'penerapan-standar-pengelasan-asme-ix-uji-ndt-pipeline',
                'content' => "Integritas sambungan las merupakan faktor penentu keamanan operasional pada jaringan pipeline industri dan struktur baja berat. Di PT Artha Buana Primacoal, setiap tahapan fabrikasi dimulai dengan penyusunan Welding Procedure Specification (WPS) yang telah melalui pengujian Procedure Qualification Record (PQR).\n\nJuru las yang bertugas wajib memiliki sertifikat kualifikasi aktif sesuai standar ASME Section IX sesuai posisi pengelasan dan jenis material pipa. Setelah proses pengelasan selesai, inspektor QA/QC melakukan pengujian visual serta metode Non-Destructive Testing (NDT) meliputi Ultrasonic Test (UT) dan Liquid Penetrant Test (PT) untuk mendeteksi cacat internal maupun permukaan.\n\nTahap akhir sebelum serah terima adalah pengujian tekanan hidrostatik (hydrotest) dengan margin keamanan sesuai ASME B31.3 guna memastikan nol kebocoran sepanjang jalur pipa.",
                'featured_image' => 'images/articles/asme-welding-ndt.svg',
                'reading_time_minutes' => 6,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views_count' => 342,
            ],
            [
                'article_category_id' => $categories['edukasi']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Rina Kusuma, S.K.M.',
                'title' => 'Memahami Stop Work Authority: Mengapa Pekerja Berhak Menolak Kerja Jika Tidak Aman',
                'slug' => 'memahami-stop-work-authority-menolak-kerja-tidak-aman',
                'content' => "Prinsip 'Menolak Kerja Jika Tidak Aman' atau Stop Work Authority (SWA) adalah kebijakan inti K3L yang diterapkan di seluruh proyek kami. Kebijakan ini menjamin bahwa setiap pekerja lapangan—tanpa memandang jabatan—memiliki wewenang menghentikan pekerjaan ketika ditemukan kondisi tidak aman.\n\nImplementasi SWA didukung dengan Job Safety Analysis (JSA) yang dibahas setiap pagi pada sesi Toolbox Meeting. Melalui pendekatan ini, potensi bahaya seperti kegagalan isolasi energi (LOTO), kondisi cuaca ekstrem, atau kelayakan alat angkat dapat ditangani sebelum insiden terjadi.",
                'featured_image' => 'images/articles/stop-work-authority.svg',
                'reading_time_minutes' => 4,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(9),
                'views_count' => 218,
            ],
            [
                'article_category_id' => $categories['bisnis']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Ir. Hendra Wijaya',
                'title' => 'Strategi Efisiensi Biaya & Ketepatan Jadwal pada Proyek EPC di Indonesia Timur',
                'slug' => 'strategi-efisiensi-biaya-ketepatan-jadwal-epc-indonesia-timur',
                'content' => "Pelaksanaan proyek konstruksi dan infrastruktur di wilayah Indonesia Timur memiliki tantangan logistik tersendiri, terutama terkait waktu pengiriman material baja dan peralatan mekanikal elektrikal.\n\nDengan mengoperasikan workshop fabrikasi mandiri di Kuala Kencana, Timika, proses pemotongan, perakitan awal (pre-fabrication), serta coating struktur baja dapat dilakukan secara paralel saat pekerjaan pondasi berlangsung di site. Pendekatan ini terbukti memangkas durasi proyek hingga 20% sekaligus menekan risiko pembengkakan biaya.",
                'featured_image' => 'images/articles/epc-logistics-strategy.svg',
                'reading_time_minutes' => 5,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(16),
                'views_count' => 195,
            ],
            [
                'article_category_id' => $categories['tips']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Budi Santoso, S.T.',
                'title' => '5 Poin Penting Sebelum Memilih Kontraktor Spesialis Infrastruktur Jalan & Drainase',
                'slug' => '5-poin-memilih-kontraktor-infrastruktur-jalan-drainase',
                'content' => "Kualitas jalan akses dan drainase menentukan kelancaran distribusi operasional industri dalam jangka panjang. Sebelum menunjuk kontraktor pelaksana, pemilik proyek perlu memverifikasi lima aspek krusial: legalitas SBU Jasa Konstruksi, kepemilikan alat berat, metode pengendalian mutu beton (slump dan kuat tekan), rekam jejak proyek serupa, serta komitmen penerapan K3L.",
                'featured_image' => 'images/articles/road-contractor-tips.svg',
                'reading_time_minutes' => 4,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(24),
                'views_count' => 164,
            ],
            [
                'article_category_id' => $categories['event']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Tim Komunikasi Korporat',
                'title' => 'Simulasi Tanggap Darurat & Audit K3L Semesteran Workshop Kuala Kencana',
                'slug' => 'simulasi-tanggap-darurat-audit-k3l-workshop-kuala-kencana',
                'content' => "Sebagai bagian dari komitmen berkelanjutan terhadap standar SMK3, PT Artha Buana Primacoal sukses menyelenggarakan Fire Drill dan audit kesiapan fasilitas darurat di Workshop Kuala Kencana. Seluruh personel mengikuti praktik penggunaan APAR, prosedur pengamanan area kerja panas (hot work), serta koordinasi tim evakuasi.",
                'featured_image' => 'images/articles/safety-drill-event.svg',
                'reading_time_minutes' => 3,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(31),
                'views_count' => 129,
            ],
            [
                'article_category_id' => $categories['teknologi']->id,
                'author_id' => $admin?->id,
                'author_name' => 'Andri Prasetyo, S.T.',
                'title' => 'Audit Thermography Inframerah pada Preventive Maintenance Gardu Distribusi',
                'slug' => 'audit-thermography-inframerah-preventive-maintenance-gardu',
                'content' => "Dalam layanan Facilities Management dan instalasi elektrikal, inspeksi thermography inframerah menjadi instrumen vital untuk mencegah gangguan kelistrikan mendadak. Dengan memindai suhu koneksi terminal panel dan transformator saat berbeban, teknisi dapat menjadwalkan pengencangan ulang atau penggantian komponen sebelum terjadi kegagalan sistem.",
                'featured_image' => 'images/articles/electrical-thermography.svg',
                'reading_time_minutes' => 5,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDays(40),
                'views_count' => 148,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }

        $firstProject = Project::query()->first();

        $testimonials = [
            [
                'project_id' => $firstProject?->id,
                'client_name' => 'Budi Santoso',
                'client_position' => 'Senior Project Engineer',
                'company_name' => 'PT Papua Mineral Ventures',
                'avatar' => null,
                'quote' => 'Kerja sama kami dengan ArthaBuana Primacoal dalam proyek restrukturisasi hanggar logistik baja di Timika sangat memuaskan. Presisi ukuran baja yang dikerjakan di workshop mereka menghemat waktu instalasi di lokasi pertambangan hingga 5 hari lebih awal dari schedule.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'project_id' => null,
                'client_name' => 'Sarah Wanma',
                'client_position' => 'Kepala Bidang Infrastruktur Jalan',
                'company_name' => 'Dinas Pekerjaan Umum Mimika',
                'avatar' => null,
                'quote' => 'Medan pegunungan dan curah hujan tinggi di Papua Tengah sering kali menjadi kendala kontraktor luar. Namun, koordinasi logistik lokal dan armada alat berat mandiri milik ArthaBuana Primacoal membuktikan bahwa proyek jalan raya penghubung distrik berhasil diaspal mulus tepat spesifikasi teknis.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'project_id' => null,
                'client_name' => 'Ir. Robert Mangiri',
                'client_position' => 'Engineering Director',
                'company_name' => 'KSO Timika Megah Development',
                'avatar' => null,
                'quote' => 'Fabrikasi dan instalasi pipeline HDPE water treatment mereka di distrik Kuala Kencana lolos uji ketahanan hydrotest 12 bar tanpa kendala pada percobaan pertama. Welder mereka sangat andal dan mengerti standar ketat kepatuhan ASME.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'project_id' => null,
                'client_name' => 'Leonardus Taplo',
                'client_position' => 'Pengawas Teknis Pembangunan',
                'company_name' => 'Yayasan Pemberdayaan Masyarakat Mimika',
                'avatar' => null,
                'quote' => 'Pekerjaan sipil dan perbaikan gedung pusat keterampilan berjalan profesional. Manajemen HSE mereka sangat rapi, seluruh pekerja disiplin mengenakan helm, sepatu safety, dan rompi reflektif sepanjang hari. Sangat menginspirasi standar K3 kontraktor lokal.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'project_id' => null,
                'client_name' => 'Andi Wijono',
                'client_position' => 'General Manager Operasi',
                'company_name' => 'PT Sarana Energi Papua',
                'avatar' => null,
                'quote' => 'Sistem instalasi jaringan elektrikal gardu trafo 20 kV yang dipasang oleh tim elektrikal ArthaBuana Primacoal beroperasi dengan stabil. Penataan kabel bawah tanah dan sinkronisasi panel distribusi berkelas industri. Menghadirkan ketenangan dalam kelangsungan sistem vital pabrik.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 5,
            ],
        ];

        $testimonialNames = array_column($testimonials, 'client_name');
        Testimonial::whereNotIn('client_name', $testimonialNames)->delete();

        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(
                ['client_name' => $item['client_name'], 'company_name' => $item['company_name']],
                $item + ['is_active' => true]
            );
        }

        $faqs = [
            [
                'question' => 'Bagaimana alur pengajuan penawaran atau permintaan survei lokasi proyek?',
                'answer' => 'Anda dapat mengisi formulir pengajuan penawaran di bagian bawah halaman ini atau menghubungi hotline WhatsApp kami. Tim estimator akan menjadwalkan diskusi awal serta survei teknis lokasi dalam 1–2 hari kerja sebelum menyusun BOQ dan proposal penawaran resmi.',
                'category' => 'Penawaran & Tender',
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah PT Artha Buana Primacoal memiliki sertifikasi SBU LPJK dan standar K3 resmi?',
                'answer' => 'Ya. Kami terdaftar resmi pada LPJK dengan Sertifikat Badan Usaha (SBU) Jasa Konstruksi untuk klasifikasi bangunan gedung dan sipil, menerapkan sistem manajemen mutu ISO 9001:2015, serta didukung Ahli K3 Umum bersertifikat Kemnaker dan welder ASME IX.',
                'category' => 'Legalitas & K3',
                'sort_order' => 2,
            ],
            [
                'question' => 'Di wilayah mana saja cakupan layanan operasional perusahaan?',
                'answer' => 'Pusat operasional dan workshop fabrikasi kami berada di Kuala Kencana, Timika, Papua Tengah. Kami melayani proyek konstruksi dan pemeliharaan fasilitas di seluruh Kabupaten Mimika serta wilayah Indonesia Timur lainnya sesuai kesiapan mobilisasi proyek.',
                'category' => 'Operasional',
                'sort_order' => 3,
            ],
            [
                'question' => 'Apakah perusahaan melayani kontrak kerja EPC penuh maupun sub-pekerjaan spesialis?',
                'answer' => 'Kami fleksibel menangani paket kontrak Engineering, Procurement, and Construction (EPC) secara penuh (turnkey), maupun paket pekerjaan spesialis seperti fabrikasi struktur baja, instalasi gardu listrik, pekerjaan sipil drainase, dan kontrak pemeliharaan fasilitas tahunan.',
                'category' => 'Layanan',
                'sort_order' => 4,
            ],
            [
                'question' => 'Bagaimana pengendalian mutu dan garansi pemeliharaan setelah proyek selesai?',
                'answer' => 'Setiap pekerjaan disertai dokumen QA/QC (laporan pengujian material, NDT, slump test, atau commissioning elektrikal) serta gambar as-built. Kami memberikan masa retensi dan garansi pemeliharaan sesuai kesepakatan kontrak kerja.',
                'category' => 'Mutu & Garansi',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq + ['is_active' => true]);
        }

        $steelService = Service::where('slug', 'rekayasa-konstruksi-baja')->first();
        $electricalService = Service::where('slug', 'instalasi-elektrikal-gardu-distribusi')->first();

        ContactInquiry::firstOrCreate(
            ['phone' => '081234567890', 'full_name' => 'Rudi Hartono'],
            [
                'service_id' => $steelService?->id,
                'company_name' => 'PT Papua Infrastruktur Jaya',
                'email' => 'rudi.hartono@papuainfra.co.id',
                'service_interest' => $steelService?->title,
                'project_brief' => 'Kebutuhan pembangunan workshop alat berat bentang 24m x 40m di area Timika. Mohon jadwal survei dan estimasi waktu fabrikasi.',
                'status' => 'new',
            ]
        );

        ContactInquiry::firstOrCreate(
            ['phone' => '081398765432', 'full_name' => 'Siti Aminah'],
            [
                'service_id' => $electricalService?->id,
                'company_name' => 'CV Sinar Timur Mandiri',
                'email' => 'procurement@sinartimur.id',
                'service_interest' => $electricalService?->title,
                'project_brief' => 'Pengadaan & instalasi panel LVMDP serta sistem grounding untuk gedung cold storage baru.',
                'status' => 'contacted',
                'read_at' => now()->subDay(),
            ]
        );

        foreach (['engineering@mitralogistik.co.id', 'procurement@energimimika.id', 'info@kualakencana-town.id'] as $subscriberEmail) {
            NewsletterSubscriber::firstOrCreate(
                ['email' => $subscriberEmail],
                ['status' => 'active', 'subscribed_at' => now()->subDays(5)]
            );
        }
    }
}
