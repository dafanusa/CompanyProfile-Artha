<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\ClientPartner;
use App\Models\CompanyProfileTab;
use App\Models\Equipment;
use App\Models\HseActivity;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class CompanyContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCertifications();
        $this->seedProfileTabs();
        $this->seedServices();
        $this->seedHseActivities();
        $this->seedTeamMembers();
        $this->seedClientPartners();
        $this->seedEquipments();
    }

    private function seedCertifications(): void
    {
        $certifications = [
            [
                'name' => 'ISO 9001:2015',
                'code' => 'QMS-9001',
                'issuer' => 'Sistem Manajemen Mutu Internasional',
                'category' => 'mutu',
                'badge_image' => 'images/certifications/iso-9001.svg',
                'description' => 'Audit mutu berkala untuk memastikan ketepatan eksekusi proyek, traceability material, dan keandalan aset jangka panjang.',
                'valid_until' => '2028-12-31',
                'sort_order' => 1,
            ],
            [
                'name' => 'ASME IX Welder',
                'code' => 'ASME-SEC-IX',
                'issuer' => 'Kualifikasi Pengelasan & Fabrikasi Baja',
                'category' => 'kompetensi',
                'badge_image' => 'images/certifications/asme-ix.svg',
                'description' => 'Sertifikasi juru las (6G/3G/4G) dan prosedur pengelasan WPS/PQR standar industri migas, pertambangan, dan pipeline bertekanan.',
                'valid_until' => '2028-06-30',
                'sort_order' => 2,
            ],
            [
                'name' => 'SBU LPJK RI',
                'code' => 'SBUJK-BG-SP',
                'issuer' => 'Lembaga Pengembangan Jasa Konstruksi',
                'category' => 'badan_usaha',
                'badge_image' => 'images/certifications/sbu-lpjk.svg',
                'description' => 'Sertifikat Badan Usaha resmi subklasifikasi konstruksi bangunan gedung, jalan & drainase sipil, serta instalasi mekanikal elektrikal.',
                'valid_until' => '2029-03-15',
                'sort_order' => 3,
            ],
            [
                'name' => 'SMK3 & Ahli K3 Umum',
                'code' => 'KEMNAKER-K3',
                'issuer' => 'Kementerian Ketenagakerjaan RI',
                'category' => 'k3',
                'badge_image' => 'images/certifications/smk3-kemnaker.svg',
                'description' => 'Kepatuhan Sistem Manajemen Keselamatan dan Kesehatan Kerja dengan pengawasan Ahli K3 Umum bersertifikat dan standar Zero LTI.',
                'valid_until' => '2028-09-20',
                'sort_order' => 4,
            ],
        ];

        foreach ($certifications as $cert) {
            Certification::updateOrCreate(['code' => $cert['code']], $cert);
        }
    }

    private function seedProfileTabs(): void
    {
        $tabs = [
            [
                'slug' => 'sejarah',
                'tab_label' => 'Sejarah',
                'highlight_metric' => 'Tahun 2014',
                'highlight_subtitle' => 'LAHIRNYA KOMITMEN DI KOTA TIMIKA',
                'title' => 'Awal Mula & Pendirian',
                'narrative' => 'Didirikan oleh sekelompok profesional rekayasa sipil & kelistrikan lokal di Kota Timika, Mimika, PT Artha Buana Primacoal lahir sebagai pelopor jasa konstruksi fabrikasi untuk menopang ketatnya percepatan pembangunan di Papua Tengah. Fokus awal kami adalah pengerjaan pengelasan struktur baja ringan serta instalasi vital komersial pendukung perumahan karyawan.',
                'achievements' => [
                    'Pendirian resmi berbadan hukum Perseroan (CV) di Papua Tengah',
                    'Pembangunan kantor cabang pembantu dan workshop kecil berukuran 500 m²',
                    'Kontraktor penyuplai struktur jembatan penyeberangan pipa harian pertama',
                    'Kemitraan awal dengan 5 supplier agregat lokal Timika',
                ],
                'media_type' => 'image',
                'media_path' => 'images/profile/sejarah-workshop.svg',
                'quote_caption' => '“Mewujudkan standar unggul untuk kemakmuran infrastruktur tanah Papua.”',
                'sort_order' => 1,
            ],
            [
                'slug' => 'visi-misi',
                'tab_label' => 'Visi-Misi',
                'highlight_metric' => 'Visi & Misi',
                'highlight_subtitle' => 'Pilar Komitmen Operasional & Pelayanan Mutu',
                'title' => '“Membangun Indonesia dengan SDM unggul dan inovasi teknologi, wujudkan konstruksi yang aman, berkualitas, dan tepat waktu.”',
                'narrative' => 'Setiap aktivitas yang kami lakukan mengarah kepada tiga misi inti yang secara disiplin dipatuhi oleh seluruh tingkatan staf dari manajemen puncak hingga pekerja lapangan:',
                'achievements' => [
                    'Kualitas Terbaik: Meningkatkan daya saing perusahaan di industri jasa konstruksi dengan mengembangkan pelayanan dan teknologi terbaik kepada konsumen dalam memenuhi harapan para pemangku kepentingan.',
                    'Mengutamakan Keselamatan: Meningkatkan pelatihan SDM terutama Orang Asli Papua (OAP) untuk menghasilkan tenaga kerja yang berkualitas dan menciptakan lingkungan kerja yang kondusif, serta menyediakan lapangan kerja yang luas.',
                    'Menjaga Kepuasan Klien: Memberikan kontribusi dan peningkatan nilai bagi masyarakat sekitar.',
                ],
                'media_type' => 'image',
                'media_path' => 'images/profile/visi-misi-site.svg',
                'quote_caption' => '“Hadir demi menghantarkan nilai tambah pembangunan bagi kesejahteraan Papua.”',
                'sort_order' => 2,
            ],
            [
                'slug' => 'struktur',
                'tab_label' => 'Struktur',
                'highlight_metric' => 'Tata Kelola EPC',
                'highlight_subtitle' => 'Organisasi Proyek Terpadu',
                'title' => 'Struktur Komando & Koordinasi Terpadu',
                'narrative' => 'Dipimpin oleh Komisaris (Abd. Rahman) dan Direktur (Irfandi Rahman) bersama PJO, Operation Manager, dan HR Admin Manager untuk memastikan kendali proyek dan keselamatan K3L yang terstruktur.',
                'achievements' => [
                    'Pimpinan & PJO: Komisaris & Direktur berkoordinasi dengan PJO, Operation Manager, dan HR Admin Manager.',
                    'Safety & Logistik: Safety Officer memimpin tim SHE-Rep, Logistic, dan Driver untuk kepatuhan K3L.',
                    'Pelaksanaan Proyek: Project Manager mengarahkan Engineer, Arsitek, dan Pengawas tim teknis lapangan.',
                    'HR & Keuangan: HR Admin Manager mengelola bagian Perpajakan, Keuangan, dan Pembukuan.',
                ],
                'media_type' => 'image',
                'media_path' => 'images/profile/struktur-tim.svg',
                'quote_caption' => '“Sinergi garis komando dan koordinasi menghasilkan eksekusi proyek yang aman, tertib, dan berkualitas.”',
                'sort_order' => 3,
            ],
        ];

        foreach ($tabs as $tab) {
            CompanyProfileTab::updateOrCreate(['slug' => $tab['slug']], $tab);
        }
    }

    private function seedServices(): void
    {
        $services = [
            [
                'title' => 'Rekayasa & Konstruksi Baja',
                'slug' => 'rekayasa-konstruksi-baja',
                'category_label' => 'STRUCTURAL STEEL',
                'short_description' => 'Desain, fabrikasi workshop, sandblasting-coating, dan ereksi struktur baja berat untuk gudang industri, hanggar, jembatan rangka, dan platform proses.',
                'description' => "Layanan Rekayasa & Konstruksi Baja PT Artha Buana Primacoal mencakup keseluruhan siklus kerja mulai dari pemodelan struktur, pembuatan shop drawing, fabrikasi di workshop Kuala Kencana, pelapisan anti-korosi industri, hingga pemasangan (erection) di lokasi proyek.\n\nSeluruh proses pengelasan dikerjakan oleh welder berkualifikasi ASME IX dan diawasi inspektor QA/QC menggunakan metode NDT (Non-Destructive Testing) seperti Ultrasonic Test dan Dye Penetrant Test.",
                'icon' => 'building-office-2',
                'image' => 'images/services/steel-structure.svg',
                'scope_of_work' => [
                    'Fabrikasi portal frame gudang & workshop industri bentang lebar',
                    'Konstruksi pipe rack, mezzanine, dan platform akses plant',
                    'Sandblasting & protective coating standar lingkungan korosif',
                    'Pengujian sambungan las (UT, MT, PT) dan sertifikasi material',
                ],
                'technical_standards' => ['AISC 360', 'AWS D1.1', 'SNI 1729', 'ISO 12944'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Instalasi Elektrikal & Gardu Distribusi',
                'slug' => 'instalasi-elektrikal-gardu-distribusi',
                'category_label' => 'ELECTRICAL & POWER',
                'short_description' => 'Pemasangan panel tegangan menengah/rendah, transformator distribusi, sistem grounding, penangkal petir, serta jaringan kabel daya kawasan industri.',
                'description' => "Kami menyediakan jasa instalasi sistem kelistrikan industri dan kawasan komersial dengan fokus pada keandalan pasokan daya dan keamanan instalasi.\n\nTim teknisi elektrikal kami menangani pemasangan gardu distribusi, terminasi kabel daya, integrasi panel MDP/SDP, sistem proteksi petir, hingga pengujian commissioning (Megger, Hi-Pot, dan Earth Resistance Test) sesuai PUIL dan standar PLN.",
                'icon' => 'bolt',
                'image' => 'images/services/electrical-substation.svg',
                'scope_of_work' => [
                    'Instalasi gardu trafo distribusi & panel TM/TR (MVMDP/LVMDP)',
                    'Penarikan dan terminasi kabel power bawah tanah maupun tray',
                    'Sistem pembumian (grounding) dan proteksi petir industri',
                    'Testing & commissioning serta thermography audit berkala',
                ],
                'technical_standards' => ['PUIL 2011 / SNI', 'IEC 61439', 'IEEE Std 80', 'SPLN'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Infrastruktur Jalan & Sistem Drainase',
                'slug' => 'infrastruktur-jalan-sistem-drainase',
                'category_label' => 'CIVIL INFRASTRUCTURE',
                'short_description' => 'Pekerjaan perkerasan jalan beton rigid & aspal, stabilisasi tanah, konstruksi box culvert, serta saluran drainase terpadu tahan curah hujan tinggi.',
                'description' => "Medan operasional di Papua Tengah menuntut perancangan jalan dan drainase yang mampu menahan beban kendaraan berat serta intensitas curah hujan ekstrem.\n\nKami melaksanakan pekerjaan pematangan lahan (cut & fill), pemadatan sub-base, pengecoran rigid pavement mutu K-350/K-400, pemasangan precast U-ditch dan box culvert, serta pembangunan tanggul penahan erosi.",
                'icon' => 'map',
                'image' => 'images/services/road-drainage.svg',
                'scope_of_work' => [
                    'Perkerasan jalan beton rigid pavement & jalan akses tambang/logistik',
                    'Pembangunan saluran drainase beton bertulang, U-ditch & box culvert',
                    'Pekerjaan earthworks, pemadatan tanah & stabilisasi lereng',
                    'Pengujian slump, kuat tekan beton, dan kepadatan lapangan (CBR/Sand Cone)',
                ],
                'technical_standards' => ['Spesifikasi Umum Bina Marga', 'SNI 2847', 'ASTM C39', 'AASHTO'],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Fabrikasi & Pemasangan Pipeline Industri',
                'slug' => 'fabrikasi-pemasangan-pipeline-industri',
                'category_label' => 'PIPING & PIPELINE',
                'short_description' => 'Fabrikasi spool pipa, pengelasan pipa carbon steel dan HDPE, instalasi jaringan air bersih/pemadam kebakaran, serta hydrotest bertekanan.',
                'description' => "Divisi perpipaan kami menangani proyek fabrikasi dan instalasi jalur pipa utilitas, sistem fire hydrant, distribusi air proses, hingga jalur pipa fluida bertekanan.\n\nSetiap sambungan pipa melalui prosedur Fit-Up Inspection, pengelasan bersertifikat ASME Section IX, pengujian radiografi/NDT bila disyaratkan, serta hydrostatic pressure test sebelum serah terima operasi.",
                'icon' => 'wrench-screwdriver',
                'image' => 'images/services/pipeline-fabrication.svg',
                'scope_of_work' => [
                    'Fabrikasi spool pipa carbon steel, stainless steel, dan HDPE butt-fusion',
                    'Instalasi sistem pemadam kebakaran (hydrant & sprinkler network)',
                    'Pemasangan support pipa, valve station, dan pompa transfer',
                    'Flushing, hydrostatic testing, dan dokumentasi as-built drawing',
                ],
                'technical_standards' => ['ASME B31.3 / B31.1', 'ASME Section IX', 'API 1104', 'NFPA 24'],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Pekerjaan Sipil & Struktur Pondasi',
                'slug' => 'pekerjaan-sipil-struktur-pondasi',
                'category_label' => 'CIVIL & FOUNDATION',
                'short_description' => 'Pembangunan pondasi mesin berat, gedung perkantoran/operasional, retaining wall, serta fasilitas penunjang kawasan industri.',
                'description' => "Kami mengerjakan berbagai struktur sipil dan bangunan gedung fungsional, mulai dari pondasi tiang pancang/footplat untuk peralatan berat, struktur beton bertulang gedung operasional, hingga pembangunan pagar keliling berstandar keamanan tinggi.\n\nPengendalian mutu material agregat, besi tulangan, dan pembetonan dilakukan secara ketat untuk memastikan daya dukung struktur sesuai umur rencana.",
                'icon' => 'cube',
                'image' => 'images/services/civil-foundation.svg',
                'scope_of_work' => [
                    'Konstruksi pondasi tapak, tie beam, dan pedestal mesin industri',
                    'Pembangunan gedung kantor operasional, camp akomodasi, dan klinik',
                    'Konstruksi dinding penahan tanah (retaining wall) & lantai gudang heavy-duty',
                    'Renovasi struktural dan perkuatan bangunan eksisting',
                ],
                'technical_standards' => ['SNI 2847-2019', 'SNI 1726 (Ketahanan Gempa)', 'ACI 318', 'ASTM A615'],
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Facilities Management & Pemeliharaan Gedung',
                'slug' => 'facilities-management-pemeliharaan-gedung',
                'category_label' => 'FACILITIES MANAGEMENT',
                'short_description' => 'Layanan pemeliharaan preventif dan korektif gedung perkantoran, perumahan kawasan (township), sistem MEP, serta utilitas kawasan secara terpadu.',
                'description' => "Divisi Facilities Management Town kami mendukung keberlangsungan operasional hunian karyawan, perkantoran, dan fasilitas publik di kawasan industri.\n\nDengan tim teknisi multi-disiplin yang siap sedia, kami mengelola jadwal preventive maintenance, perbaikan cepat (corrective action) sistem plumbing, HVAC, kelistrikan gedung, pengecatan, hingga pemeliharaan lanskap dan sanitasi kawasan.",
                'icon' => 'cog-6-tooth',
                'image' => 'images/services/facilities-management.svg',
                'scope_of_work' => [
                    'Pemeliharaan preventif & perbaikan MEP (Mekanikal, Elektrikal, Plumbing)',
                    'Perawatan berkala perumahan township, gedung kantor, dan fasilitas umum',
                    'Layanan tanggap darurat kerusakan utilitas 24/7 dengan SLA terukur',
                    'Manajemen aset pemeliharaan dan pelaporan inspeksi gedung bulanan',
                ],
                'technical_standards' => ['ISO 41001', 'ASHRAE Maintenance Std', 'Permen PU No. 24/2008'],
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }

    private function seedHseActivities(): void
    {
        $activities = [
            [
                'title' => 'Fire Drill & Simulasi Tanggap Darurat',
                'slug' => 'fire-drill-simulasi-tanggap-darurat',
                'badge_label' => 'AKTIF & PREVENTIF',
                'description' => 'Pelatihan berkala penanganan kebakaran workshop dan evakuasi darurat melibatkan seluruh tim proyek serta tim ERT internal.',
                'image' => 'images/hse/fire-drill.svg',
                'location' => 'Workshop Kuala Kencana, Timika',
                'activity_date' => '2026-09-18',
                'sort_order' => 1,
            ],
            [
                'title' => 'Inspeksi Jalur Evakuasi, APAR & Alat Angkat',
                'slug' => 'inspeksi-jalur-evakuasi-apar-alat-angkat',
                'badge_label' => 'AKTIF & PREVENTIF',
                'description' => 'Audit mingguan kelayakan alat pemadam api ringan, jalur evakuasi bebas hambatan, serta sertifikasi inspeksi sling dan crane sebelum pengoperasian.',
                'image' => 'images/hse/evacuation-inspection.svg',
                'location' => 'Seluruh Area Site Proyek',
                'activity_date' => '2026-10-05',
                'sort_order' => 2,
            ],
            [
                'title' => 'Toolbox Meeting & Pre-Start JSA Harian',
                'slug' => 'toolbox-meeting-pre-start-jsa',
                'badge_label' => 'AKTIF & PREVENTIF',
                'description' => 'Briefing keselamatan setiap pagi sebelum aktivitas dimulai untuk memetakan potensi bahaya, memastikan kelengkapan APD, dan menegaskan Stop Work Authority.',
                'image' => 'images/hse/toolbox-meeting.svg',
                'location' => 'Area Konstruksi & Fabrikasi',
                'activity_date' => '2026-11-12',
                'sort_order' => 3,
            ],
        ];

        foreach ($activities as $activity) {
            HseActivity::updateOrCreate(['slug' => $activity['slug']], $activity);
        }
    }

    private function seedTeamMembers(): void
    {
        // Hapus data dummy lama agar Struktur Organisasi hanya menampilkan jajaran pimpinan resmi
        TeamMember::whereIn('name', [
            'IR. HENDRA WIJAYA',
            'BUDI SANTOSO, S.T.',
            'ANDRI PRASETYO, S.T.',
            'RINA KUSUMA, S.K.M.',
        ])->delete();

        $members = [
            [
                'name' => 'IRFANDY RAHMAN',
                'position' => 'DIREKTUR UTAMA',
                'department' => 'Executive Leadership',
                'photo' => 'images/team/irfandy-rahman.jpg',
                'bio' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => "NUR AD'DIENUL RIZKY DAHLAN",
                'position' => 'PENANGGUNG JAWAB OPERASIONAL',
                'department' => 'Project Operations',
                'photo' => 'images/team/nur-addienul-rizky-dahlan.jpg',
                'bio' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'YAHYA NUSA',
                'position' => 'MANAGER',
                'department' => 'Operations & Project Management',
                'photo' => 'images/team/yahya-nusa.jpg',
                'bio' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'SAHARUDDIN',
                'position' => 'SUPERVISOR',
                'department' => 'Field Supervision & HSE',
                'photo' => 'images/team/saharuddin.jpg',
                'bio' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], $member);
        }
    }

    private function seedClientPartners(): void
    {
        $partners = [
            [
                'name' => 'PT. FREEPORT INDONESIA',
                'sector' => 'Pertambangan & Infrastruktur Strategis',
                'logo' => 'images/partners/freeport-indonesia.png',
                'divisions' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'PT Puncak Jaya Power (PJP)',
                'sector' => 'Pembangkit & Kelistrikan Industri',
                'logo' => null,
                'divisions' => null,
                'sort_order' => 2,
            ],
            [
                'name' => 'PT. Eksplorasi Nusa Jaya (ENJ)',
                'sector' => 'Eksplorasi Geologi & Pertambangan',
                'logo' => 'images/partners/eksplorasi-nusa-jaya.png',
                'divisions' => null,
                'sort_order' => 3,
            ],
            [
                'name' => 'YAYASAN PEMBERDAYAAN MASYARAKAT AMUNGME DAN KAMORO (YPMAK)',
                'sector' => 'Pengembangan Masyarakat & Sosial',
                'logo' => 'images/partners/ypmak.png',
                'divisions' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'PEMERINTAH DAERAH (PEMDA) Mimika',
                'sector' => 'Pemerintahan & Infrastruktur Publik',
                'logo' => 'images/partners/pemda-mimika.png',
                'divisions' => null,
                'sort_order' => 5,
            ],
        ];

        $partnerNames = array_column($partners, 'name');
        ClientPartner::whereNotIn('name', $partnerNames)->delete();

        foreach ($partners as $partner) {
            ClientPartner::updateOrCreate(['name' => $partner['name']], $partner + ['is_active' => true]);
        }
    }

    private function seedEquipments(): void
    {
        $equipments = [
            [
                'name' => 'Mobile Crane 25 Ton & Boom Truck',
                'slug' => 'mobile-crane-25-ton-boom-truck',
                'category' => 'Alat Berat',
                'capacity_spec' => 'Kapasitas Angkat 25 Ton • Jangkauan Boom 30 Meter',
                'quantity' => 2,
                'condition_status' => 'Tersertifikasi SILO',
                'image' => 'images/equipments/mobile-crane.svg',
                'description' => 'Mendukung pekerjaan ereksi struktur baja bentang lebar, pemasangan tiang gardu listrik, dan pemindahan material berat di site proyek.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Excavator Hydraulic 20 Ton & Vibro Roller',
                'slug' => 'excavator-hydraulic-20-ton',
                'category' => 'Alat Berat',
                'capacity_spec' => 'Bucket 0.9 m³ • Pemadatan Lapis Pondasi Jalan',
                'quantity' => 3,
                'condition_status' => 'Siap Operasi',
                'image' => 'images/equipments/excavator-roller.svg',
                'description' => 'Digunakan untuk pekerjaan cut & fill pematangan lahan, galian saluran drainase box culvert, dan pemadatan sub-base jalan rigid.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Workshop Fabrikasi Baja & Overhead Crane',
                'slug' => 'workshop-fabrikasi-baja-overhead-crane',
                'category' => 'Fabrikasi & Las',
                'capacity_spec' => 'Luas 1.200 m² • Kapasitas Fabrikasi 150 Ton/Bulan',
                'quantity' => 1,
                'condition_status' => 'Operasional Penuh',
                'image' => 'images/equipments/steel-workshop.svg',
                'description' => 'Fasilitas workshop mandiri di Kuala Kencana dengan CNC plasma cutting, radial drill, serta area sandblasting & protective coating.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Mesin Las Industri SMAW / GMAW / GTAW & HDPE Butt Fusion',
                'slug' => 'mesin-las-industri-hdpe-fusion',
                'category' => 'Fabrikasi & Las',
                'capacity_spec' => '400A–500A Multi-Process • Pipa HDPE s/d 450mm',
                'quantity' => 14,
                'condition_status' => 'Terkalibrasi',
                'image' => 'images/equipments/welding-units.svg',
                'description' => 'Unit mesin las industri terkalibrasi untuk pengelasan struktur baja berat dan pipa bertekanan standar ASME Section IX.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Perangkat Uji NDT, Megger & Hydrotest Pump',
                'slug' => 'perangkat-uji-ndt-megger-hydrotest',
                'category' => 'Pengujian & QA/QC',
                'capacity_spec' => 'Ultrasonic Flaw Detector, Hydrotest s/d 40 Bar, Fluke 5kV',
                'quantity' => 6,
                'condition_status' => 'Terkalibrasi KAN',
                'image' => 'images/equipments/ndt-testing.svg',
                'description' => 'Memastikan verifikasi mutu sambungan las, ketahanan tekanan pipeline, tahanan isolasi gardu 20kV, serta audit thermography.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Armada Dump Truck, Flatbed & Mobilisasi Lapangan',
                'slug' => 'armada-dump-truck-flatbed',
                'category' => 'Armada Logistik',
                'capacity_spec' => 'Dump Truck 20 Ton, Flatbed Trailer & 4x4 Site Support',
                'quantity' => 8,
                'condition_status' => 'Siap Operasi',
                'image' => 'images/equipments/logistics-fleet.svg',
                'description' => 'Menjamin ketepatan distribusi material baja fabrikasi, precast U-ditch, agregat beton, dan tim tanggap darurat 24/7.',
                'sort_order' => 6,
            ],
        ];

        foreach ($equipments as $eq) {
            Equipment::updateOrCreate(['slug' => $eq['slug']], $eq + ['is_active' => true]);
        }
    }
}
