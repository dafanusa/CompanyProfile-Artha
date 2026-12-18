<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class LocaleTranslator
{
    /**
     * Exact Indonesian-to-English translations for seeded & configured corporate EPC content.
     * Admin forms continue editing raw database values cleanly while public pages reflect
     * the visitor's active locale ('id' or 'en').
     *
     * @var array<string, string>
     */
    private const EN_MAP = [
        // Settings & Header/Footer
        'Timika, Papua Tengah • Indonesia Timur' => 'Timika, Central Papua • Eastern Indonesia',
        'Sertifikasi K3 Umum & SBU Jasa Konstruksi' => 'OHS Certified & LPJK Construction License (SBU)',
        'EP&C Contractor • Timika, Papua Tengah' => 'EP&C Contractor • Timika, Central Papua',
        'Mitra Terpercaya Rekayasa Konstruksi & Infrastruktur Industri' => 'Trusted Partner in Industrial Construction Engineering & Infrastructure',
        'Konstruksi & Infrastruktur' => 'Construction Engineering & Infrastructure',
        'ArthaBuana Primacoal hadir memberikan layanan konstruksi baja, teknik kelistrikan, sipil bangunan, dan pemeliharaan industri berkualitas tinggi dengan standar keselamatan (K3) dan profesionalisme terbaik di Indonesia Timur.' => 'ArthaBuana Primacoal delivers high-quality steel construction, electrical engineering, civil building, and industrial maintenance services backed by top-tier occupational safety (HSE) standards and professionalism across Eastern Indonesia.',
        'Pelajari Jasa Layanan' => 'Explore Our Services',
        'Konsultasi Penawaran' => 'Request a Quote',
        'Patuh Standar K3' => 'HSE Compliance',
        'Menerapkan inspeksi keselamatan harian dan prosedur kerja zero accident di setiap area proyek.' => 'Enforcing daily safety inspections and zero-accident work procedures across every project site.',
        'Peralatan Mandiri' => 'Owned Equipment & Fleet',
        'Didukung armada alat berat, mesin fabrikasi las, dan fasilitas workshop terpadu di Timika.' => 'Backed by our own heavy equipment fleet, welding machinery, and integrated workshop in Timika.',
        'Tim Tersertifikasi' => 'Certified Workforce',
        'Tenaga ahli teknik sipil, elektrikal, dan welder berkualifikasi ASME IX serta bersertifikat LPJK.' => 'Civil & electrical engineers and ASME IX-qualified welders certified under LPJK standards.',
        'MITRA TERPERCAYA' => 'TRUSTED PARTNER',
        'STANDAR MUTU & LEGALITAS' => 'QUALITY & LEGALITY STANDARDS',
        'Standar Mutu & Kepatuhan Konstruksi Terverifikasi' => 'Verified Quality & Construction Compliance Standards',
        'Setiap pekerjaan konstruksi dan fabrikasi mengacu pada sistem manajemen mutu ISO 9001, kualifikasi pengelasan ASME IX, serta legalitas Badan Usaha Jasa Konstruksi (SBU LPJK).' => 'Every construction and fabrication scope adheres to ISO 9001 quality management, ASME IX welding qualifications, and official LPJK Construction Business Licensing (SBU).',
        'Mencari Konsultasi Kustom atau Tipe Kerja Lainnya?' => 'Looking for Custom Engineering or Specialized Work?',
        'Tim engineering dan estimator kami siap menyusun studi kelayakan, RAB, dan jadwal eksekusi sesuai spesifikasi teknis proyek Anda.' => 'Our engineering and estimating team is ready to prepare feasibility studies, BoQ budgets, and execution schedules tailored to your technical specifications.',
        'Hubungi Estimator Kami' => 'Contact Our Estimators',
        'KOMITMEN K3' => 'HSE COMMITMENT',
        'Keselamatan Kerja Adalah Prioritas Tanpa Kompromi' => 'Workplace Safety Without Compromise',
        'Kami membangun budaya kerja preventif melalui evaluasi risiko harian (JSA), inspeksi peralatan berkala, dan pemberdayaan seluruh personel untuk menjaga zero accident.' => 'We build a preventive safety culture through daily Job Safety Analysis (JSA), scheduled equipment inspections, and empowering every worker to uphold zero accidents.',
        'Menolak Kerja Jika Tidak Aman' => 'Refuse Unsafe Work',
        'Stop Work Authority — Setiap pekerja memiliki hak dan kewajiban penuh menghentikan pekerjaan apabila ditemukan kondisi tidak aman.' => 'Stop Work Authority — Every worker holds the full right and duty to halt any task whenever unsafe conditions are found.',
        'Ada Pertanyaan Khusus?' => 'Have a Specific Question?',
        'Konsultasikan kebutuhan tender, jadwal mobilisasi, atau spesifikasi teknis langsung dengan tim operasional kami.' => 'Discuss your tender requirements, mobilization schedule, or technical specifications directly with our operations team.',
        'Kawasan Kuala Kencana, Distrik Kuala Kencana, Kabupaten Mimika, Papua Tengah 99968, Indonesia' => 'Kuala Kencana Area, Kuala Kencana District, Mimika Regency, Central Papua 99968, Indonesia',
        'PT Artha Buana Primacoal adalah perusahaan kontraktor Engineering, Procurement, and Construction (EPC) yang berfokus pada konstruksi baja, elektrikal, infrastruktur sipil, pipeline, dan pemeliharaan fasilitas industri di Indonesia Timur.' => 'PT Artha Buana Primacoal is an Engineering, Procurement, and Construction (EPC) contractor specializing in steel fabrication, electrical systems, civil infrastructure, industrial piping, and facility maintenance in Eastern Indonesia.',
        '© 2026 PT Artha Buana Primacoal. Seluruh hak cipta dilindungi.' => '© 2026 PT Artha Buana Primacoal. All rights reserved.',
        'SBU Terdaftar LPJK' => 'LPJK Registered SBU',
        'Halo PT Artha Buana Primacoal, saya ingin berkonsultasi mengenai kebutuhan proyek konstruksi / penawaran EPC.' => 'Hello PT Artha Buana Primacoal, I would like to consult regarding a construction project / EPC quotation.',
        'Mengenal Lebih Dekat PT Artha Buana Primacoal' => 'Discover PT Artha Buana Primacoal',
        'Saksikan gambaran kapabilitas konstruksi baja, infrastruktur sipil, kesiapan armada kerja, serta penerapan standar keselamatan kerja K3L tim kami di lapangan.' => 'Watch an overview of our steel construction, civil infrastructure capabilities, fleet readiness, and HSE safety execution in the field.',

        // KPI Stats & Workshop
        'Tahun Pengalaman' => 'Years Experience',
        'Sejak 2014 di Timika, Papua Tengah' => 'Since 2014 in Timika, Central Papua',
        'Sejak 2014 di Indonesia Timur' => 'Since 2014 in Eastern Indonesia',
        'Proyek Selesai' => 'Projects Completed',
        'Sipil, Baja, Elektrikal & MEP' => 'Civil, Steel, Electrical & MEP',
        'Jam Kerja Aman' => 'Safe Work Hours',
        'Komitmen Zero LTI / Zero Accident' => 'Zero LTI / Zero Accident Commitment',
        'ASME IX, SBU LPJK & Ahli K3' => 'ASME IX, LPJK SBU & HSE Experts',
        'Workshop Fabrikasi Baja Kuala Kencana' => 'Kuala Kencana Steel Fabrication Workshop',
        'Kapasitas 150 Ton / Bulan • Overhead Crane & CNC Cutting' => '150 Tons / Month Capacity • Overhead Crane & CNC Cutting',
        'Armada Alat Berat & Angkat Mandiri' => 'Owned Heavy & Lifting Equipment Fleet',
        'Excavator, Mobile Crane, Dump Truck, Forklift & Manlift' => 'Excavator, Mobile Crane, Dump Truck, Forklift & Manlift',
        'Unit Mesin Las & Uji NDT Internal' => 'In-House Welding & NDT Testing Units',
        'SMAW/GMAW/GTAW, HDPE Butt Fusion, Ultrasonic & Hydrotest Pump' => 'SMAW/GMAW/GTAW, HDPE Butt Fusion, Ultrasonic & Hydrotest Pump',
        'Tim Siaga MEP & Facilities Management' => '24/7 MEP & Facilities Management Standby Team',
        'Mobilisasi Cepat 24/7 untuk Kawasan Township & Industri' => '24/7 Rapid Mobilization for Township & Industrial Estates',

        // Profile Tabs (Sejarah, Visi-Misi, Struktur)
        'Sejarah' => 'History',
        'Visi-Misi' => 'Vision & Mission',
        'Struktur' => 'Organization',
        'Akte Pendirian' => 'Deed of Establishment',
        'Akte Perubahan' => 'Deed of Amendment',
        'SK Kehakiman' => 'Judicial Certificate',
        'Domisili' => 'Domicile',
        'SIUP' => 'SIUP',
        'NIB' => 'NIB',
        'SIUJK' => 'SIUJK',
        'NPWP' => 'NPWP',
        'Tahun 2014' => 'Year 2014',
        'LAHIRNYA KOMITMEN DI KOTA TIMIKA' => 'THE BIRTH OF COMMITMENT IN TIMIKA',
        'Awal Mula & Pendirian' => 'Origins & Founding',
        'Didirikan oleh sekelompok profesional rekayasa sipil & kelistrikan lokal di Kota Timika, Mimika, PT Artha Buana Primacoal lahir sebagai pelopor jasa konstruksi fabrikasi untuk menopang ketatnya percepatan pembangunan di Papua Tengah. Fokus awal kami adalah pengerjaan pengelasan struktur baja ringan serta instalasi vital komersial pendukung perumahan karyawan.' => 'Founded by a group of local civil & electrical engineering professionals in Timika, Mimika, PT Artha Buana Primacoal emerged as a pioneer in fabrication construction services supporting rapid infrastructure growth in Central Papua. Our initial focus centered on light structural steel welding and essential commercial installations for employee housing.',
        'Pendirian resmi berbadan hukum Perseroan (CV) di Papua Tengah' => 'Official legal incorporation of the enterprise in Central Papua',
        'Pembangunan kantor cabang pembantu dan workshop kecil berukuran 500 m²' => 'Construction of branch office and initial 500 m² fabrication workshop',
        'Kontraktor penyuplai struktur jembatan penyeberangan pipa harian pertama' => 'Initial contractor supplying daily pipe-crossing bridge steel structures',
        'Kemitraan awal dengan 5 supplier agregat lokal Timika' => 'Early strategic partnerships with 5 local Timika aggregate suppliers',
        '“Mewujudkan standar unggul untuk kemakmuran infrastruktur tanah Papua.”' => '“Delivering superior standards for the infrastructure prosperity of Papua.”',
        'Pilar Komitmen Operasional & Pelayanan Mutu' => 'Pillars of Operational Commitment & Quality Service',
        '“Membangun Indonesia dengan SDM unggul dan inovasi teknologi, wujudkan konstruksi yang aman, berkualitas, dan tepat waktu.”' => '“Building Indonesia through superior human capital and technological innovation, delivering safe, high-quality, and on-time construction.”',
        'Setiap aktivitas yang kami lakukan mengarah kepada tiga misi inti yang secara disiplin dipatuhi oleh seluruh tingkatan staf dari manajemen puncak hingga pekerja lapangan:' => 'Every activity we carry out aligns with three core missions strictly upheld across every level of our team from executive leadership to field crew:',
        'Kualitas Terbaik: Meningkatkan daya saing perusahaan di industri jasa konstruksi dengan mengembangkan pelayanan dan teknologi terbaik kepada konsumen dalam memenuhi harapan para pemangku kepentingan.' => 'Best Quality: Enhancing corporate competitiveness in construction services by developing top-tier service and technology to fulfill stakeholder expectations.',
        'Mengutamakan Keselamatan: Meningkatkan pelatihan SDM terutama Orang Asli Papua (OAP) untuk menghasilkan tenaga kerja yang berkualitas dan menciptakan lingkungan kerja yang kondusif, serta menyediakan lapangan kerja yang luas.' => 'Safety First: Advancing workforce training, especially for Indigenous Papuans (OAP), to cultivate skilled professionals, foster a conducive work environment, and create broad employment opportunities.',
        'Menjaga Kepuasan Klien: Memberikan kontribusi dan peningkatan nilai bagi masyarakat sekitar.' => 'Client Satisfaction: Delivering meaningful contributions and added value to surrounding communities.',
        '“Hadir demi menghantarkan nilai tambah pembangunan bagi kesejahteraan Papua.”' => '“Dedicated to bringing lasting development value for the prosperity of Papua.”',
        'Bertumbuh dari Workshop Fabrikasi Hingga Kontraktor EPC Terintegrasi' => 'Growing from a Fabrication Workshop to an Integrated EPC Contractor',
        'Sejak 2014' => 'Since 2014',
        'Berdiri di Timika, Papua Tengah, PT Artha Buana Primacoal memulai perjalanan sebagai mitra rekayasa konstruksi baja dan pemeliharaan fasilitas industri. Seiring meningkatnya kepercayaan mitra strategis sektor pertambangan dan pemerintahan, kami memperluas kapabilitas ke bidang instalasi elektrikal gardu distribusi, pekerjaan sipil jalan dan drainase, fabrikasi pipeline, serta manajemen fasilitas kawasan perkotaan (Township Facilities Management).' => 'Established in Timika, Central Papua, PT Artha Buana Primacoal began as a steel construction engineering and industrial maintenance partner. With growing trust from strategic mining and government partners, we expanded into power distribution substations, road and drainage civil works, pipeline fabrication, and Township Facilities Management.',
        '“Ketepatan rekayasa dan disiplin keselamatan kerja adalah fondasi utama yang menjaga kepercayaan klien kami selama lebih dari satu dekade.”' => '“Engineering precision and workplace safety discipline form the core foundation preserving our clients’ trust for over a decade.”',
        'Lebih dari 45+ paket proyek konstruksi, fabrikasi baja, dan pemeliharaan infrastruktur selesai tepat waktu.' => 'Over 45+ construction, steel fabrication, and infrastructure maintenance packages completed on schedule.',
        'Memiliki fasilitas workshop fabrikasi mandiri, armada alat berat, serta peralatan pengujian kualitas las di Kuala Kencana.' => 'Operating an independent fabrication workshop, heavy equipment fleet, and weld inspection tools in Kuala Kencana.',
        'Rekam jejak nol kecelakaan kerja berat (Zero LTI) melalui penerapan standar K3L ketat di setiap site operasi.' => 'Zero Lost Time Injury (Zero LTI) safety record driven by strict HSE standards across all project sites.',
        'Bermitra dengan perusahaan multinasional, BUMN, serta instansi pemerintah daerah di wilayah Papua Tengah.' => 'Partnering with multinational corporations, state-owned enterprises, and regional government agencies across Central Papua.',
        'Menjadi Kontraktor EPC Nasional yang Unggul dalam Mutu, Keselamatan, dan Keandalan' => 'Becoming a Leading National EPC Contractor in Quality, Safety, and Reliability',
        'Visi & Misi' => 'Vision & Mission',
        'Visi kami adalah menjadi mitra kontraktor konstruksi dan rekayasa infrastruktur pilihan utama di Indonesia Timur yang dikenal karena standar keselamatan kelas dunia, inovasi teknis, dan ketepatan waktu serah terima. Misi kami berfokus pada pemberdayaan talenta teknik lokal, modernisasi peralatan konstruksi, serta tata kelola proyek yang transparan.' => 'Our vision is to be the premier construction and infrastructure engineering partner in Eastern Indonesia, recognized for world-class safety, technical innovation, and on-time delivery. Our mission focuses on empowering local engineering talent, modernizing construction assets, and transparent project governance.',
        '“Setiap struktur yang kami bangun dirancang untuk mendukung kelancaran operasional industri klien dalam jangka panjang.”' => '“Every structure we build is engineered to sustain our clients’ industrial operations reliably over the long term.”',
        'Menjalankan setiap tahapan Engineering, Procurement, dan Construction sesuai spesifikasi ISO 9001:2015 dan standar K3L.' => 'Executing every phase of Engineering, Procurement, and Construction in compliance with ISO 9001:2015 and HSE standards.',
        'Mengembangkan kompetensi tenaga ahli dan juru las bersertifikat lokal di Kabupaten Mimika dan sekitarnya.' => 'Developing local certified engineering specialists and welders across Mimika Regency and surrounding regions.',
        'Memberikan efisiensi biaya dan durasi pelaksanaan melalui perencanaan metode kerja dan logistik yang terukur.' => 'Delivering cost and schedule efficiency through measured work methodology and supply-chain planning.',
        'Menjaga integritas kemitraan jangka panjang dengan kualitas hasil kerja yang tahan uji di medan operasi berat.' => 'Upholding long-term partnership integrity with durable workmanship tested in demanding field conditions.',
        'Struktur Komando & Koordinasi Operasional Terpadu' => 'Integrated Command & Operational Coordination Structure',
        'Struktur organisasi PT Artha Buana Primacoal dipimpin oleh Komisaris (Abd. Rahman) dan Direktur (Irfandi Rahman) dengan garis komando serta koordinasi yang jelas bersama Penanggung Jawab Operasional (PJO), Operation Manager, dan HR Admin Manager untuk menjamin pengendalian proyek, keselamatan K3L, dan administrasi keuangan yang akuntabel.' => 'PT Artha Buana Primacoal is led by the Commissioner (Abd. Rahman) and Director (Irfandi Rahman) with clear command and coordination lines across the Operational Person-in-Charge (PJO), Operation Manager, and HR Admin Manager to guarantee accountable project control, HSE safety, and financial administration.',
        'Pimpinan & Tata Kelola: Komisaris (Abd. Rahman) dan Direktur (Irfandi Rahman) berkoordinasi langsung dengan Penanggung Jawab Operasional (PJO) serta Operation Manager dan HR Admin Manager.' => 'Leadership & Governance: Commissioner (Abd. Rahman) and Director (Irfandi Rahman) coordinate directly with the Operational Person-in-Charge (PJO), Operation Manager, and HR Admin Manager.',
        'Divisi Safety & Logistik: Safety Officer membawahi tim SHE-Rep, Logistic, dan Driver guna memastikan kepatuhan keselamatan K3L dan kelancaran suplai material proyek.' => 'Safety & Logistics Division: The Safety Officer oversees SHE-Rep, Logistics, and Drivers to ensure strict HSE compliance and smooth project material delivery.',
        'Divisi Pelaksanaan Proyek: Project Manager memimpin Engineer, Arsitek, dan Pengawas lapangan yang mengendalikan tim teknis Struktur, Welding, Elektrikal, Carpenter, Mason, dan Interior.' => 'Project Execution Division: The Project Manager leads Engineers, Architects, and Field Supervisors overseeing Structural, Welding, Electrical, Carpenter, Mason, and Interior crews.',
        'Divisi HR & Administrasi Keuangan: HR Admin Manager mengelola Bag. Perpajakan, Bag. Keuangan, dan Bag. Pembukuan melalui garis komando terstruktur.' => 'HR & Financial Administration Division: The HR Admin Manager oversees Taxation, Finance, and Bookkeeping under structured lines of command.',
        '“Sinergi garis komando dan garis koordinasi antara manajemen, tim K3L, pelaksana teknis lapangan, dan administrasi menghasilkan eksekusi proyek yang tertib dan berkualitas tinggi.”' => '“Synergy across command and coordination lines between management, HSE teams, field technical crews, and administration delivers disciplined, high-quality project execution.”',
        'Tata Kelola EPC' => 'EPC Governance',
        'Organisasi PT Artha Buana Primacoal dirancang ramping dan akuntabel untuk menjamin koordinasi cepat antara manajemen puncak, divisi engineering & estimator, tim pengadaan logistik, pengawas K3L independen, serta pelaksana lapangan di berbagai lokasi proyek secara bersamaan.' => 'PT Artha Buana Primacoal is structured to be lean and accountable, ensuring rapid coordination among executive leadership, engineering & estimating, procurement logistics, independent HSE supervisors, and multi-site field teams.',
        '“Sinergi antara disiplin teknik, pengawasan K3 independen, dan eksekusi lapangan yang solid menghasilkan proyek berkualitas tinggi.”' => '“Synergy between engineering discipline, independent HSE oversight, and solid field execution delivers high-quality projects.”',
        'Divisi Engineering & QA/QC melakukan verifikasi gambar kerja (shop drawing) dan inspeksi material sebelum fabrikasi.' => 'Engineering & QA/QC teams verify shop drawings and material traceability prior to fabrication.',
        'Unit HSE/K3L memiliki kewenangan independen untuk audit kepatuhan izin kerja (PTW) dan keselamatan lapangan.' => 'The HSE division exercises independent authority to audit Permit-to-Work (PTW) and site safety compliance.',
        'Tim Site Operations & Facilities Management siaga 24/7 untuk pekerjaan pemeliharaan infrastruktur kritikal.' => 'Site Operations & Facilities Management teams remain on 24/7 standby for critical infrastructure maintenance.',
        'Sistem pelaporan progres mingguan berbasis kurva-S yang transparan bagi pemilik proyek.' => 'Transparent weekly S-curve progress reporting for project owners.',

        // Certifications
        'Sistem Manajemen Mutu Internasional' => 'International Quality Management System',
        'Audit mutu berkala untuk memastikan ketepatan eksekusi proyek, traceability material, dan keandalan aset jangka panjang.' => 'Periodic quality audits ensuring project execution accuracy, material traceability, and long-term asset reliability.',
        'Kualifikasi Pengelasan & Fabrikasi Baja' => 'Welding & Steel Fabrication Qualification',
        'Sertifikasi juru las (6G/3G/4G) dan prosedur pengelasan WPS/PQR standar industri migas, pertambangan, dan pipeline bertekanan.' => 'Certified welders (6G/3G/4G) and WPS/PQR welding procedures meeting oil & gas, mining, and pressurized pipeline standards.',
        'Lembaga Pengembangan Jasa Konstruksi' => 'Construction Services Development Board (LPJK)',
        'Sertifikat Badan Usaha resmi subklasifikasi konstruksi bangunan gedung, jalan & drainase sipil, serta instalasi mekanikal elektrikal.' => 'Official Business Entity Certificate covering building construction, civil roads & drainage, and mechanical-electrical installations.',
        'Kementerian Ketenagakerjaan RI' => 'Ministry of Manpower RI',
        'Kepatuhan Sistem Manajemen Keselamatan dan Kesehatan Kerja dengan pengawasan Ahli K3 Umum bersertifikat dan standar Zero LTI.' => 'Occupational Safety & Health Management System compliance supervised by certified General OHS Experts under Zero LTI targets.',
        'mutu' => 'quality',
        'kompetensi' => 'competency',
        'badan_usaha' => 'business_license',
        'k3' => 'hse_safety',

        // Services (6)
        'Rekayasa & Konstruksi Baja' => 'Steel Engineering & Construction',
        'Desain, fabrikasi workshop, sandblasting-coating, dan ereksi struktur baja berat untuk gudang industri, hanggar, jembatan rangka, dan platform proses.' => 'Design, workshop fabrication, sandblasting-coating, and heavy structural steel erection for industrial warehouses, hangars, truss bridges, and process platforms.',
        "Layanan Rekayasa & Konstruksi Baja PT Artha Buana Primacoal mencakup keseluruhan siklus kerja mulai dari pemodelan struktur, pembuatan shop drawing, fabrikasi di workshop Kuala Kencana, pelapisan anti-korosi industri, hingga pemasangan (erection) di lokasi proyek.\n\nSeluruh proses pengelasan dikerjakan oleh welder berkualifikasi ASME IX dan diawasi inspektor QA/QC menggunakan metode NDT (Non-Destructive Testing) seperti Ultrasonic Test dan Dye Penetrant Test." => "Our Steel Engineering & Construction service covers the full lifecycle from structural modeling and shop drawings to Kuala Kencana workshop fabrication, industrial anti-corrosion coating, and on-site erection.\n\nAll welding is executed by ASME IX-qualified welders and inspected by QA/QC engineers using Non-Destructive Testing (NDT) including Ultrasonic and Dye Penetrant tests.",
        'Fabrikasi portal frame gudang & workshop industri bentang lebar' => 'Wide-span industrial warehouse & workshop portal frame fabrication',
        'Konstruksi pipe rack, mezzanine, dan platform akses plant' => 'Pipe rack, mezzanine, and industrial plant access platform construction',
        'Sandblasting & protective coating standar lingkungan korosif' => 'Sandblasting & heavy-duty protective coating for corrosive environments',
        'Pengujian sambungan las (UT, MT, PT) dan sertifikasi material' => 'Weld joint testing (UT, MT, PT) and full material certification',

        'Instalasi Elektrikal & Gardu Distribusi' => 'Electrical Installation & Power Substations',
        'Pemasangan panel tegangan menengah/rendah, transformator distribusi, sistem grounding, penangkal petir, serta jaringan kabel daya kawasan industri.' => 'Medium/low-voltage switchgear installation, distribution transformers, grounding grids, lightning protection, and industrial power cabling.',
        "Kami menyediakan jasa instalasi sistem kelistrikan industri dan kawasan komersial dengan fokus pada keandalan pasokan daya dan keamanan instalasi.\n\nTim teknisi elektrikal kami menangani pemasangan gardu distribusi, terminasi kabel daya, integrasi panel MDP/SDP, sistem proteksi petir, hingga pengujian commissioning (Megger, Hi-Pot, dan Earth Resistance Test) sesuai PUIL dan standar PLN." => "We deliver industrial and commercial electrical installation services engineered for power reliability and operational safety.\n\nOur electrical engineers handle distribution substation setup, power cable termination, MDP/SDP panel integration, lightning protection, and commissioning tests (Megger, Hi-Pot, Earth Resistance) to PUIL and PLN standards.",
        'Instalasi gardu trafo distribusi & panel TM/TR (MVMDP/LVMDP)' => 'Distribution transformer substation & MV/LV panel installation (MVMDP/LVMDP)',
        'Penarikan dan terminasi kabel power bawah tanah maupun tray' => 'Underground & cable-tray power cable pulling and termination',
        'Sistem pembumian (grounding) dan proteksi petir industri' => 'Industrial grounding systems and lightning protection networks',
        'Testing & commissioning serta thermography audit berkala' => 'Testing, commissioning, and scheduled infrared thermography audits',

        'Infrastruktur Jalan & Sistem Drainase' => 'Road Infrastructure & Drainage Systems',
        'Pekerjaan perkerasan jalan beton rigid & aspal, stabilisasi tanah, konstruksi box culvert, serta saluran drainase terpadu tahan curah hujan tinggi.' => 'Rigid concrete & asphalt road paving, soil stabilization, box culvert installation, and heavy-rainfall drainage systems.',
        "Medan operasional di Papua Tengah menuntut perancangan jalan dan drainase yang mampu menahan beban kendaraan berat serta intensitas curah hujan ekstrem.\n\nKami melaksanakan pekerjaan pematangan lahan (cut & fill), pemadatan sub-base, pengecoran rigid pavement mutu K-350/K-400, pemasangan precast U-ditch dan box culvert, serta pembangunan tanggul penahan erosi." => "Operating terrain in Central Papua demands roads and drainage engineered for heavy haul loads and extreme tropical rainfall.\n\nWe perform cut & fill earthworks, sub-base compaction, K-350/K-400 rigid concrete paving, precast U-ditch and box culvert installation, and erosion protection embankments.",
        'Perkerasan jalan beton rigid pavement & jalan akses tambang/logistik' => 'Rigid concrete pavement & heavy mining/logistics access roads',
        'Pembangunan saluran drainase beton bertulang, U-ditch & box culvert' => 'Reinforced concrete drainage channels, U-ditch & box culvert construction',
        'Pekerjaan earthworks, pemadatan tanah & stabilisasi lereng' => 'Earthworks, soil compaction & slope stabilization',
        'Pengujian slump, kuat tekan beton, dan kepadatan lapangan (CBR/Sand Cone)' => 'Slump, compressive strength, and field density testing (CBR/Sand Cone)',

        'Fabrikasi & Pemasangan Pipeline Industri' => 'Industrial Pipeline Fabrication & Installation',
        'Fabrikasi spool pipa, pengelasan pipa carbon steel dan HDPE, instalasi jaringan air bersih/pemadam kebakaran, serta hydrotest bertekanan.' => 'Pipe spool fabrication, carbon steel & HDPE welding, potable water/fire hydrant networks, and pressurized hydrotesting.',
        "Divisi perpipaan kami menangani proyek fabrikasi dan instalasi jalur pipa utilitas, sistem fire hydrant, distribusi air proses, hingga jalur pipa fluida bertekanan.\n\nSetiap sambungan pipa melalui prosedur Fit-Up Inspection, pengelasan bersertifikat ASME Section IX, pengujian radiografi/NDT bila disyaratkan, serta hydrostatic pressure test sebelum serah terima operasi." => "Our piping division executes fabrication and installation of utility pipelines, fire hydrant systems, process water lines, and pressurized fluid networks.\n\nEvery joint undergoes Fit-Up Inspection, ASME Section IX certified welding, radiography/NDT examination where required, and hydrostatic pressure testing prior to handover.",
        'Fabrikasi spool pipa carbon steel, stainless steel, dan HDPE butt-fusion' => 'Carbon steel, stainless steel & HDPE butt-fusion pipe spool fabrication',
        'Instalasi sistem pemadam kebakaran (hydrant & sprinkler network)' => 'Fire protection piping installation (hydrant & sprinkler networks)',
        'Pemasangan support pipa, valve station, dan pompa transfer' => 'Pipe supports, valve stations, and transfer pump installation',
        'Flushing, hydrostatic testing, dan dokumentasi as-built drawing' => 'Flushing, hydrostatic testing, and complete as-built drawing packages',

        'Pekerjaan Sipil & Struktur Pondasi' => 'Civil Works & Foundation Engineering',
        'Pembangunan pondasi mesin berat, gedung perkantoran/operasional, retaining wall, serta fasilitas penunjang kawasan industri.' => 'Heavy machinery foundations, operational office buildings, retaining walls, and supporting industrial facilities.',
        "Kami mengerjakan berbagai struktur sipil dan bangunan gedung fungsional, mulai dari pondasi tiang pancang/footplat untuk peralatan berat, struktur beton bertulang gedung operasional, hingga pembangunan pagar keliling berstandar keamanan tinggi.\n\nPengendalian mutu material agregat, besi tulangan, dan pembetonan dilakukan secara ketat untuk memastikan daya dukung struktur sesuai umur rencana." => "We construct functional civil structures and industrial buildings, ranging from pile/footplat heavy equipment foundations and reinforced concrete operational facilities to high-security perimeter fencing.\n\nStrict quality control over aggregates, rebar, and concrete pouring ensures structural load capacity throughout design life.",
        'Konstruksi pondasi tapak, tie beam, dan pedestal mesin industri' => 'Pad footings, tie beams, and industrial equipment concrete pedestals',
        'Pembangunan gedung kantor operasional, camp akomodasi, dan klinik' => 'Operational office buildings, accommodation camps, and clinic construction',
        'Konstruksi dinding penahan tanah (retaining wall) & lantai gudang heavy-duty' => 'Retaining walls & heavy-duty industrial warehouse slab construction',
        'Renovasi struktural dan perkuatan bangunan eksisting' => 'Structural renovation and existing building reinforcement',

        'Facilities Management & Pemeliharaan Gedung' => 'Facilities Management & Building Maintenance',
        'Layanan pemeliharaan preventif dan korektif gedung perkantoran, perumahan kawasan (township), sistem MEP, serta utilitas kawasan secara terpadu.' => 'Integrated preventive & corrective maintenance for offices, township housing, MEP systems, and estate utilities.',
        "Divisi Facilities Management Town kami mendukung keberlangsungan operasional hunian karyawan, perkantoran, dan fasilitas publik di kawasan industri.\n\nDengan tim teknisi multi-disiplin yang siap sedia, kami mengelola jadwal preventive maintenance, perbaikan cepat (corrective action) sistem plumbing, HVAC, kelistrikan gedung, pengecatan, hingga pemeliharaan lanskap dan sanitasi kawasan." => "Our Township Facilities Management division sustains uninterrupted operations for employee housing, offices, and public facilities.\n\nBacked by multi-disciplinary standby technicians, we manage preventive maintenance schedules, rapid corrective repairs for plumbing, HVAC, and building electrical systems, painting, and estate sanitation.",
        'Pemeliharaan preventif & perbaikan MEP (Mekanikal, Elektrikal, Plumbing)' => 'Preventive maintenance & repair for MEP (Mechanical, Electrical, Plumbing)',
        'Perawatan berkala perumahan township, gedung kantor, dan fasilitas umum' => 'Scheduled maintenance for township housing, offices, and public facilities',
        'Layanan tanggap darurat kerusakan utilitas 24/7 dengan SLA terukur' => '24/7 emergency utility repair response under measured SLAs',
        'Manajemen aset pemeliharaan dan pelaporan inspeksi gedung bulanan' => 'Maintenance asset management and monthly building inspection reporting',

        // HSE Activities (3)
        'AKTIF & PREVENTIF' => 'ACTIVE & PREVENTIVE',
        'Fire Drill & Simulasi Tanggap Darurat' => 'Fire Drill & Emergency Response Simulation',
        'Pelatihan berkala penanganan kebakaran workshop dan evakuasi darurat melibatkan seluruh tim proyek serta tim ERT internal.' => 'Scheduled workshop fire-fighting drills and emergency evacuation exercises involving project crews and internal ERT units.',
        'Workshop Kuala Kencana, Timika' => 'Kuala Kencana Workshop, Timika',
        'Inspeksi Jalur Evakuasi, APAR & Alat Angkat' => 'Evacuation Route, Extinguisher & Lifting Gear Inspection',
        'Audit mingguan kelayakan alat pemadam api ringan, jalur evakuasi bebas hambatan, serta sertifikasi inspeksi sling dan crane sebelum pengoperasian.' => 'Weekly audits of fire extinguishers, unobstructed evacuation pathways, and pre-use sling and crane safety certifications.',
        'Seluruh Area Site Proyek' => 'All Active Project Sites',
        'Toolbox Meeting & Pre-Start JSA Harian' => 'Daily Toolbox Meeting & Pre-Start JSA',
        'Briefing keselamatan setiap pagi sebelum aktivitas dimulai untuk memetakan potensi bahaya, memastikan kelengkapan APD, dan menegaskan Stop Work Authority.' => 'Morning safety briefings prior to shift start to map hazards, verify PPE compliance, and reinforce Stop Work Authority.',
        'Area Konstruksi & Fabrikasi' => 'Construction & Fabrication Areas',

        // Team Members
        'DIREKTUR UTAMA' => 'PRESIDENT DIRECTOR',
        'PENANGGUNG JAWAB OPERASIONAL' => 'OPERATIONS IN-CHARGE (PJO)',
        'MANAGER' => 'MANAGER',
        'SUPERVISOR' => 'SUPERVISOR',

        // Client Partners
        'Pertambangan & Infrastruktur Strategis' => 'Mining & Strategic Infrastructure',
        'Pembangkit & Kelistrikan Industri' => 'Power Generation & Industrial Electrical',
        'Eksplorasi Geologi & Pertambangan' => 'Geological Exploration & Mining',
        'Pengembangan Masyarakat & Sosial' => 'Community & Social Development',
        'Pemerintahan & Infrastruktur Publik' => 'Government & Public Infrastructure',
        'Logistik & Pergudangan' => 'Logistics & Warehousing',
        'Kelistrikan & Energi' => 'Power & Energy',
        'Infrastruktur & Depot' => 'Infrastructure & Depot',
        'Infrastruktur Publik' => 'Public Infrastructure',

        // Equipments (6)
        'Alat Berat' => 'Heavy Equipment',
        'Fabrikasi & Las' => 'Fabrication & Welding',
        'Pengujian & QA/QC' => 'Testing & QA/QC',
        'Armada Logistik' => 'Logistics Fleet',
        'Tersertifikasi SILO' => 'SILO Certified',
        'Siap Operasi' => 'Ready for Operation',
        'Operasional Penuh' => 'Fully Operational',
        'Terkalibrasi' => 'Calibrated',
        'Terkalibrasi KAN' => 'KAN Calibrated',
        'Kapasitas Angkat 25 Ton • Jangkauan Boom 30 Meter' => '25-Ton Lifting Capacity • 30-Meter Boom Reach',
        'Mendukung pekerjaan ereksi struktur baja bentang lebar, pemasangan tiang gardu listrik, dan pemindahan material berat di site proyek.' => 'Supports wide-span steel erection, power pole installation, and heavy material handling at project sites.',
        'Bucket 0.9 m³ • Pemadatan Lapis Pondasi Jalan' => '0.9 m³ Bucket • Road Sub-Base Compaction',
        'Digunakan untuk pekerjaan cut & fill pematangan lahan, galian saluran drainase box culvert, dan pemadatan sub-base jalan rigid.' => 'Deployed for cut & fill land grading, box culvert trenching, and rigid road sub-base compaction.',
        'Workshop Fabrikasi Baja & Overhead Crane' => 'Steel Fabrication Workshop & Overhead Crane',
        'Luas 1.200 m² • Kapasitas Fabrikasi 150 Ton/Bulan' => '1,200 m² Area • 150 Tons/Month Fabrication Capacity',
        'Fasilitas workshop mandiri di Kuala Kencana dengan CNC plasma cutting, radial drill, serta area sandblasting & protective coating.' => 'Dedicated Kuala Kencana workshop equipped with CNC plasma cutting, radial drills, and sandblasting/coating bays.',
        'Mesin Las Industri SMAW / GMAW / GTAW & HDPE Butt Fusion' => 'Industrial Welding Machines SMAW / GMAW / GTAW & HDPE Butt Fusion',
        '400A–500A Multi-Process • Pipa HDPE s/d 450mm' => '400A–500A Multi-Process • HDPE Pipe up to 450mm',
        'Unit mesin las industri terkalibrasi untuk pengelasan struktur baja berat dan pipa bertekanan standar ASME Section IX.' => 'Calibrated industrial welding units for heavy steel structures and ASME Section IX pressurized piping.',
        'Perangkat Uji NDT, Megger & Hydrotest Pump' => 'NDT Testing Gear, Megger & Hydrotest Pump',
        'Ultrasonic Flaw Detector, Hydrotest s/d 40 Bar, Fluke 5kV' => 'Ultrasonic Flaw Detector, Hydrotest up to 40 Bar, Fluke 5kV',
        'Memastikan verifikasi mutu sambungan las, ketahanan tekanan pipeline, tahanan isolasi gardu 20kV, serta audit thermography.' => 'Verifies weld integrity, pipeline pressure endurance, 20kV substation insulation resistance, and thermography audits.',
        'Armada Dump Truck, Flatbed & Mobilisasi Lapangan' => 'Dump Truck, Flatbed & Field Mobilization Fleet',
        'Dump Truck 20 Ton, Flatbed Trailer & 4x4 Site Support' => '20-Ton Dump Trucks, Flatbed Trailers & 4x4 Site Support',
        'Menjamin ketepatan distribusi material baja fabrikasi, precast U-ditch, agregat beton, dan tim tanggap darurat 24/7.' => 'Ensures timely transport of fabricated steel, precast U-ditches, concrete aggregates, and 24/7 rapid response.',

        // Projects (14 Real Portfolios)
        'Pembangunan Core Rock Storage Eksplorasi Nusa Jaya (ENJ)' => 'Core Rock Storage Construction for Eksplorasi Nusa Jaya (ENJ)',
        'Konstruksi fasilitas penyimpanan inti batuan (core rock storage) berstruktur baja berat lengkap dengan sistem rak terklasifikasi dan perlindungan tahan cuaca.' => 'Heavy steel-framed core rock sample storage construction with classified racking and weatherproof protection.',
        'Pekerjaan konstruksi terpadu meliputi pematangan lahan, pengecoran pondasi beton bertulang dan lantai heavy-duty, fabrikasi serta ereksi portal frame baja WF, pemasangan rak penyimpanan sampel inti batuan kapasitas beban tinggi, serta instalasi atap cladding, pencahayaan industri, dan sistem drainase keliling bebas rembesan.' => 'Turnkey construction spanning site preparation, reinforced concrete foundations, heavy-duty flooring, WF steel portal frame fabrication and erection, high-load core racking installation, weatherproof cladding, industrial lighting, and perimeter drainage.',
        'Struktur Baja WF' => 'WF Steel Structure',
        'Lantai Heavy-Duty' => 'Heavy-Duty Flooring',

        'Pembangunan New ERG Office Kuala Kencana' => 'New ERG Office Construction Kuala Kencana',
        'Pembangunan gedung perkantoran baru Emergency Response Group (ERG) Kuala Kencana lengkap dengan ruang komando darurat, struktur kokoh, dan instalasi MEP modern.' => 'New Emergency Response Group (ERG) office construction in Kuala Kencana featuring an emergency command center, resilient framing, and modern MEP systems.',
        'Meliputi pekerjaan persiapan dan sipil pondasi beton bertulang, pembangunan dinding dan partisi akustik ruang komando siaga darurat, pemasangan atap baja ringan-zincalume, instalasi jaringan distribusi listrik, tata udara HVAC, sistem proteksi kebakaran, hingga penyelesaian arsitektural interior dan eksterior sesuai standar keselamatan kawasan.' => 'Covers reinforced concrete foundations, acoustic emergency command room partitions, light-steel zincalume roofing, power distribution, HVAC, fire protection systems, and full interior-exterior architectural finishing to site safety standards.',
        'Gedung Komando ERG' => 'ERG Command Center',
        'Sistem MEP Lengkap' => 'Full MEP Systems',

        'Office Renovation-ERG 400 Kuala Kencana' => 'Office Renovation — ERG 400 Kuala Kencana',
        'Renovasi menyeluruh gedung perkantoran ERG 400 Kuala Kencana guna meningkatkan ergonomi ruang operasional, keandalan utilitas MEP, dan kenyamanan kerja tim.' => 'Comprehensive renovation of the ERG 400 Kuala Kencana office enhancing workspace ergonomics, MEP reliability, and team comfort.',
        'Melaksanakan peremajaan tata ruang interior perkantoran, penggantian plafon, pelapisan ulang lantai dan dinding, perbaikan instalasi kelistrikan, pencahayaan LED hemat energi, pemeliharaan sistem pendingin ruangan (HVAC), serta penataan ruang briefing operasional tanpa mengganggu kesiapsiagaan harian unit ERG.' => 'Executed interior layout upgrades, ceiling replacement, wall and floor resurfacing, electrical wiring repairs, energy-efficient LED lighting, HVAC servicing, and briefing room upgrades without disrupting daily ERG readiness.',
        'Renovasi Interior' => 'Interior Renovation',
        'Upgrade Pencahayaan' => 'Lighting Upgrade',
        'Standar K3L' => 'HSE Standard',

        'Painting Gantri Crane PT. Kuala Pelabuhan Indonesia (KPI)' => 'Gantry Crane Protective Painting — PT. Kuala Pelabuhan Indonesia (KPI)',
        'Pekerjaan surface preparation dan pelapisan cat protektif anti-korosi berstandar kelautan untuk unit Gantri Crane PT Kuala Pelabuhan Indonesia.' => 'Marine-grade surface preparation and anti-corrosion protective coating for PT Kuala Pelabuhan Indonesia Gantry Cranes.',
        'Lingkup kerja mencakup pemasangan perancah kerja aman (scaffolding), pembersihan karat dan kontaminan garam laut menggunakan power tool / abrasive blasting, aplikasi cat primer zinc-rich, intermediate epoxy coat, hingga lapisan akhir polyurethane tahan UV dan korosi agresif area pelabuhan dengan inspeksi ketebalan cat (DFT) dan pengawasan bekerja di ketinggian.' => 'Scope includes safe scaffolding erection, rust and marine salt removal via power-tool/abrasive blasting, zinc-rich primer, intermediate epoxy coat, and UV-resistant polyurethane topcoat with DFT thickness inspection and strict working-at-height safety oversight.',
        'Coating Marine Grade' => 'Marine-Grade Coating',
        'Inspeksi DFT' => 'DFT Inspection',
        'Working at Height K3' => 'Working at Height HSE',

        'Pembangunan New Office IFRC For Olimpiade EP&R 400' => 'New IFRC Office Construction for EP&R 400 Olympiad',
        'Pembangunan fasilitas kantor operasional IFRC baru untuk menunjang koordinasi dan penyelenggaraan ajang Olimpiade Emergency Preparedness & Response (EP&R) 400.' => 'New IFRC operational office construction supporting coordination and execution of the Emergency Preparedness & Response (EP&R) 400 Olympiad.',
        'Mencakup pembangunan struktur bangunan operasional baru, penataan ruang administrasi dan sekretariat koordinasi komite, instalasi jaringan elektrikal, pencahayaan, penghawaan mekanis, serta pekerjaan finishing arsitektur luar-dalam yang selesai tepat waktu menjelang pelaksanaan agenda Olimpiade EP&R 400.' => 'Covers new operational building framing, committee coordination office layout, electrical distribution, lighting, mechanical ventilation, and interior-exterior architectural finishing delivered on time ahead of the EP&R 400 Olympiad.',
        'Konstruksi Cepat' => 'Fast-Track Build',
        'Ruang Komite EP&R' => 'EP&R Committee Hub',
        'Zero Incident' => 'Zero Incident',

        'Pekerjaan T4V CO-Working Space Pro' => 'T4V Co-Working Space Pro Fit-Out',
        'Penataan dan pembangunan ruang kerja kolaboratif T4V Co-Working Space Pro berkonsep modern dengan partisi fungsional, kelistrikan modular, dan jaringan utilitas terpadu.' => 'Modern collaborative workspace fit-out for T4V Co-Working Space Pro featuring functional partitions, modular power, and integrated utilities.',
        'Pengerjaan transformasi ruang kerja kolaboratif meliputi fabrikasi meja kerja kustom dan partisi kaca/akustik, penarikan jaringan listrik serta titik daya workstation, instalasi jalur kabel data terstruktur, peningkatan pencahayaan ruang kerja ergonomis, serta pemasangan sistem pendingin ruangan dan finishing interior profesional.' => 'Collaborative office transformation encompassing custom desks and glass/acoustic partitions, modular workstation power distribution, structured data cabling, ergonomic lighting, HVAC installation, and executive interior finishes.',
        'Workstation Modular' => 'Modular Workstations',
        'Jaringan Data & Daya' => 'Power & Data Network',
        'Interior Modern' => 'Modern Interior',

        'Pembuatan Photobooth di Alun-alun Kuala Kencana untuk Perayaan Hari Kemerdekaan 17 Agustus 2025' => 'Independence Day Photobooth Construction at Kuala Kencana Town Square (Aug 17, 2025)',
        'Desain, fabrikasi rangka struktur aman publik, dekorasi tematik kemerdekaan, serta instalasi pencahayaan photobooth di Alun-alun Kuala Kencana menyambut HUT RI ke-80 tahun 2025.' => 'Design, safe public frame fabrication, thematic Independence Day branding, and IP65 outdoor lighting at Kuala Kencana Town Square.',
        'Pekerjaan meliputi fabrikasi rangka besi/baja ringan yang kokoh dan aman bagi pengunjung umum, pemasangan panel grafis serta ornamen tematik kemerdekaan tahan cuaca hujan, penataan instalasi lampu sorot kelistrikan luar ruang berstandar IP65, hingga perakitan dan pembongkaran kembali secara tertib pasca-perayaan.' => 'Covers sturdy public-safe steel/light-frame fabrication, weather-resistant Independence Day graphic panels and ornaments, IP65 outdoor floodlighting electrical setup, on-site assembly, and orderly post-event dismantling.',
        'Rangka Baja Aman' => 'Safe Steel Framing',
        'Lampu IP65 Outdoor' => 'IP65 Outdoor Lighting',
        'HUT RI 17 Ags 2025' => 'RI Independence Aug 2025',

        'Perbaikan Ruangan Renovasi Office 2' => 'Office 2 Room Repair & Renovation',
        'Perbaikan struktural ringan dan penyegaran interior ruangan Office 2 meliputi plafon, pengecatan ulang, penggantian lantai, serta pemeliharaan utilitas kelistrikan.' => 'Interior refurbishment and light structural repairs for Office 2 covering ceilings, repainting, flooring replacement, and electrical utilities.',
        'Tim Facilities Management menangani perbaikan kebocoran atap dan plafon, pengisian retak dinding serta pengecatan ulang berkualitas interior, penggantian material lantai yang aus, perbaikan stopkontak, saklar, dan penerangan, serta penyetelan pintu maupun aksesori ruangan agar kembali nyaman digunakan.' => 'Our Facilities Management team resolved roof/ceiling leaks, patched and repainted walls, replaced worn flooring, repaired outlets, switches, and lighting fixtures, and tuned doors and hardware.',
        'Perbaikan Plafon & Cat' => 'Ceiling & Paint Repair',
        'Maintenance Listrik' => 'Electrical Maintenance',
        'Respon Cepat' => 'Rapid Response',

        'Support Penggantian Jendela Office Ruang 3, 4, 5 & 6 32BR' => '32BR Office Rooms 3, 4, 5 & 6 Window Replacement Support',
        'Pekerjaan pembongkaran dan penggantian unit jendela aluminium/kaca pada Ruang 3, 4, 5, dan 6 di area kantor 32BR untuk meningkatkan insulasi, kedap cuaca, dan keamanan.' => 'Removal and replacement of aluminum glass windows across Rooms 3, 4, 5, and 6 at 32BR Office for enhanced weatherproofing and security.',
        'Meliputi survei pengukuran presisi masing-masing bukaan jendela di Ruang 3, 4, 5, dan 6, pembongkaran kusen lama secara bertahap dan bersih, fabrikasi serta pemasangan kusen aluminium heavy-duty dan kaca safety, aplikasi sealant kedap air untuk mencegah rembesan hujan, serta penyetelan sistem penguncian jendela.' => 'Included precision opening measurements across Rooms 3–6, phased clean removal of old frames, heavy-duty aluminum and safety-glass installation, weatherproof silicone sealing, and latch calibration.',
        '4 Ruang Office (3–6)' => '4 Office Rooms (3–6)',
        'Kusen Aluminium' => 'Aluminum Frames',
        'Sealant Kedap Hujan' => 'Weatherproof Sealant',

        'Pekerjaan Pembuatan Gereja Kasih Putih - Portsite' => 'Gereja Kasih Putih Construction — Portsite',
        'Pembangunan fasilitas rumah ibadah Gereja Kasih Putih di kawasan Portsite meliputi struktur utama bangunan, atap, instalasi elektrikal-tata suara, dan penyelesaian interior.' => 'Construction of Gereja Kasih Putih worship facility at Portsite including main structural framing, roofing, electrical/acoustic systems, and interior finishes.',
        'Mencakup pekerjaan pondasi dan struktur bangunan utama, pemasangan rangka atap serta plafon akustik ruang ibadah, pengerjaan lantai keramik/granit dan altar, instalasi listrik, pencahayaan hangat, unit pendingin udara, serta pengecatan eksterior tahan cuaca pesisir Portsite dengan pengawasan mutu dan K3 ketat.' => 'Covered structural foundations and framing, roof trusses, acoustic sanctuary ceiling, granite/ceramic flooring and altar finishes, electrical and warm lighting, air conditioning, and coastal weatherproof exterior coating under strict HSE supervision.',
        'Struktur Tahan Pesisir' => 'Coastal-Resistant Structure',
        'Plafon Akustik' => 'Acoustic Ceiling',
        'Sistem MEP & AC' => 'MEP & AC Systems',

        'Pembuatan Area Smoking Barak Area Porsite' => 'Barracks Smoking Area Shelter Construction — Portsite',
        'Pembangunan shelter area merokok terpisah bagi penghuni barak di Area Portsite yang dilengkapi struktur baja ringan-atap, tempat duduk permanen, dan pembuangan abu tahan api.' => 'Dedicated steel-canopy smoking shelter construction for Portsite barracks featuring permanent seating and fire-safe ash receptacles.',
        'Pekerjaan meliputi pengecoran slab lantai beton, fabrikasi serta pemasangan rangka kanopi baja anti-korosi lengkap dengan atap pelindung hujan, pembuatan bangku duduk permanen dan wadah abu aman kebakaran (fire-safe ashtray), pemasangan rambu K3 area merokok, serta penerangan luar ruang yang tertata bersih.' => 'Included concrete slab pouring, anti-corrosion steel canopy fabrication and roofing, permanent seating benches, fire-safe ash bins, compliant HSE signage, and neat outdoor area lighting.',
        'Kanopi Baja Anti-Karat' => 'Anti-Corrosion Canopy',
        'Standar K3 Portsite' => 'Portsite HSE Compliance',
        'Slab Beton Permanen' => 'Permanent Concrete Slab',

        'Pembuatan Barrack G - Area Portsite' => 'Barrack G Accommodation Construction — Portsite',
        'Pembangunan gedung akomodasi karyawan Barrack G di Area Portsite lengkap dengan struktur tahan korosi pesisir, kamar fungsional, utilitas MEP, sanitasi, dan proteksi kebakaran.' => 'Construction of Barrack G staff accommodation at Portsite featuring coastal-resistant framing, functional rooms, MEP utilities, sanitation, and fire protection.',
        'Proyek pembangunan fasilitas akomodasi berkapasitas besar di Area Portsite meliputi pekerjaan sipil pondasi dan sloof beton bertulang, perakitan struktur bangunan utama, dinding partisi insulasi termal-akustik, instalasi jaringan air bersih, sanitasi kamar mandi, panel kelistrikan tiap zona, sistem deteksi asap & hidran darurat, serta finishing interior menyeluruh.' => 'Large-scale accommodation build at Portsite covering reinforced concrete foundations, primary structural framing, insulated acoustic/thermal partitions, potable water piping, restroom sanitation, zonal electrical panels, smoke detection/hydrant safety, and full interior finishing.',
        'Akomodasi Barrack G' => 'Barrack G Accommodation',
        'Sistem MEP & Sanitasi' => 'MEP & Sanitation Systems',
        'Proteksi Kebakaran' => 'Fire Protection',

        'Rebuild Sekolah Internasional mzskk' => 'MZSKK International School Rebuild',
        'Pembangunan kembali (rebuild) gedung pendidikan Sekolah Internasional MZSKK Kuala Kencana dengan standar struktur kokoh, ramah anak, dan utilitas ruang belajar modern.' => 'Rebuild of MZSKK International School educational facilities in Kuala Kencana to child-safe structural standards and modern classroom utilities.',
        'Meliputi pembongkaran selektif struktur lama, pembangunan ulang ruang kelas, laboratorium, dan area penunjang menggunakan material berkualitas tinggi sesuai standar keselamatan gedung pendidikan, pembaruan instalasi kelistrikan, pencahayaan kelas optimal, tata udara HVAC, jaringan air bersih, serta penataan koridor sekolah yang aman.' => 'Covers selective demolition, reconstruction of classrooms, laboratories, and support facilities with school-grade safety materials, upgraded electrical wiring, optimal classroom lighting, HVAC, clean water piping, and safe corridors.',
        'Standar Sekolah Internasional' => 'International School Standard',
        'Utilitas Kelas Modern' => 'Modern Classroom Utilities',
        'K3 Lingkungan Belajar' => 'Safe Campus HSE',

        'Pemasangan Pagar Razorwire Area LIP PGT MP 32' => 'Razorwire Perimeter Fence Installation — LIP PGT MP 32',
        'Pengadaan dan pemasangan sistem pagar pengaman perimeter lengkap dengan kawat berduri silet (razorwire) berstandar keamanan tinggi di Area LIP PGT MP 32.' => 'Supply and installation of a high-security perimeter fence and concertina razorwire system at LIP PGT MP 32.',
        'Pekerjaan pengamanan keliling kawasan meliputi pembersihan jalur perimeter, pengecoran umpak beton tiang pipa galvanis anti-karat, pemasangan pagar kawat pelindung beserta gulungan razorwire spiral berdiameter seragam dengan kawat pengikat baja, serta inspeksi kekencangan dan keselamatan area di seluruh lintasan LIP PGT MP 32.' => 'Perimeter security works covering line clearing, concrete footings for galvanized posts, protective wire fencing, uniform spiral razorwire coils anchored with steel tie wire, and full tension and safety inspection along the LIP PGT MP 32 boundary.',
        'Perimeter Security MP 32' => 'MP 32 Perimeter Security',
        'Tiang Galvanis & Umpak' => 'Galvanized Posts & Footings',
        'Razorwire Spiral' => 'Concertina Razorwire',
        'Tepat Jadwal' => 'On Schedule',

        // Articles Categories & Articles (6)
        'Teknologi' => 'Technology',
        'Bisnis' => 'Business',
        'Edukasi' => 'Education',
        'Penerapan Standar Pengelasan ASME IX dan Uji NDT pada Fabrikasi Pipeline Industri' => 'Applying ASME IX Welding Standards & NDT Inspection in Industrial Pipeline Fabrication',
        'Bagaimana kualifikasi WPS/PQR dan pemeriksaan Non-Destructive Testing menjamin integritas sambungan pipa bertekanan tinggi di lingkungan operasi berat.' => 'How WPS/PQR qualification and Non-Destructive Testing guarantee high-pressure pipeline joint integrity in harsh operating environments.',
        "Integritas sambungan las merupakan faktor penentu keamanan operasional pada jaringan pipeline industri dan struktur baja berat. Di PT Artha Buana Primacoal, setiap tahapan fabrikasi dimulai dengan penyusunan Welding Procedure Specification (WPS) yang telah melalui pengujian Procedure Qualification Record (PQR).\n\nJuru las yang bertugas wajib memiliki sertifikat kualifikasi aktif sesuai standar ASME Section IX sesuai posisi pengelasan dan jenis material pipa. Setelah proses pengelasan selesai, inspektor QA/QC melakukan pengujian visual serta metode Non-Destructive Testing (NDT) meliputi Ultrasonic Test (UT) dan Liquid Penetrant Test (PT) untuk mendeteksi cacat internal maupun permukaan.\n\nTahap akhir sebelum serah terima adalah pengujian tekanan hidrostatik (hydrotest) dengan margin keamanan sesuai ASME B31.3 guna memastikan nol kebocoran sepanjang jalur pipa." => "Weld joint integrity is critical to operational safety in industrial pipelines and heavy steel structures. At PT Artha Buana Primacoal, every fabrication stage begins with a Welding Procedure Specification (WPS) backed by verified Procedure Qualification Records (PQR).\n\nAssigned welders must hold active ASME Section IX certifications for the required welding position and pipe alloy. After welding, QA/QC inspectors conduct visual checks alongside Non-Destructive Testing (NDT) including Ultrasonic Testing (UT) and Liquid Penetrant Testing (PT) to detect internal or surface defects.\n\nThe final acceptance step is hydrostatic pressure testing with safety margins conforming to ASME B31.3, ensuring zero leaks along the entire line.",

        'Memahami Stop Work Authority: Mengapa Pekerja Berhak Menolak Kerja Jika Tidak Aman' => 'Understanding Stop Work Authority: Why Workers Must Refuse Unsafe Work',
        'Budaya keselamatan modern tidak hanya bergantung pada APD, tetapi juga keberanian setiap personel menghentikan aktivitas saat risiko belum terkendali.' => 'Modern safety culture depends not only on PPE, but on empowering every worker to halt tasks whenever hazards remain uncontrolled.',
        "Prinsip 'Menolak Kerja Jika Tidak Aman' atau Stop Work Authority (SWA) adalah kebijakan inti K3L yang diterapkan di seluruh proyek kami. Kebijakan ini menjamin bahwa setiap pekerja lapangan—tanpa memandang jabatan—memiliki wewenang menghentikan pekerjaan ketika ditemukan kondisi tidak aman.\n\nImplementasi SWA didukung dengan Job Safety Analysis (JSA) yang dibahas setiap pagi pada sesi Toolbox Meeting. Melalui pendekatan ini, potensi bahaya seperti kegagalan isolasi energi (LOTO), kondisi cuaca ekstrem, atau kelayakan alat angkat dapat ditangani sebelum insiden terjadi." => "The principle of refusing unsafe work—Stop Work Authority (SWA)—is a core HSE policy enforced across every project site. It guarantees every crew member, regardless of rank, has full authority to pause work whenever unsafe conditions arise.\n\nSWA is reinforced daily through Job Safety Analysis (JSA) reviewed during morning Toolbox Meetings, ensuring hazards such as LOTO energy isolation gaps, severe weather, or rigging issues are resolved before incidents occur.",

        'Strategi Efisiensi Biaya & Ketepatan Jadwal pada Proyek EPC di Indonesia Timur' => 'Cost Efficiency & Schedule Reliability Strategies for EPC Projects in Eastern Indonesia',
        'Tantangan logistik material konstruksi di wilayah Papua dapat diatasi melalui fabrikasi lokal di workshop terintegrasi dan perencanaan rantai pasok lebih dini.' => 'Construction material logistics challenges in Papua can be overcome through integrated local workshop fabrication and early supply-chain planning.',
        "Pelaksanaan proyek konstruksi dan infrastruktur di wilayah Indonesia Timur memiliki tantangan logistik tersendiri, terutama terkait waktu pengiriman material baja dan peralatan mekanikal elektrikal.\n\nDengan mengoperasikan workshop fabrikasi mandiri di Kuala Kencana, Timika, proses pemotongan, perakitan awal (pre-fabrication), serta coating struktur baja dapat dilakukan secara paralel saat pekerjaan pondasi berlangsung di site. Pendekatan ini terbukti memangkas durasi proyek hingga 20% sekaligus menekan risiko pembengkakan biaya." => "Executing infrastructure projects in Eastern Indonesia brings distinct logistical challenges, particularly around lead times for steel and MEP equipment.\n\nBy operating our own fabrication workshop in Kuala Kencana, Timika, steel cutting, pre-fabrication, and protective coating run in parallel with site foundation works—cutting project durations by up to 20% while mitigating cost overruns.",

        '5 Poin Penting Sebelum Memilih Kontraktor Spesialis Infrastruktur Jalan & Drainase' => '5 Key Criteria Before Selecting a Road & Drainage Infrastructure Contractor',
        'Pastikan mitra konstruksi Anda memiliki legalitas SBU LPJK aktif, riwayat pengujian mutu beton independen, serta pemahaman topografi curah hujan tinggi.' => 'Ensure your construction partner holds active LPJK SBU licensing, independent concrete QA records, and deep high-rainfall terrain expertise.',
        'Kualitas jalan akses dan drainase menentukan kelancaran distribusi operasional industri dalam jangka panjang. Sebelum menunjuk kontraktor pelaksana, pemilik proyek perlu memverifikasi lima aspek krusial: legalitas SBU Jasa Konstruksi, kepemilikan alat berat, metode pengendalian mutu beton (slump dan kuat tekan), rekam jejak proyek serupa, serta komitmen penerapan K3L.' => 'Access road and drainage quality determine long-term industrial logistics reliability. Before appointing a contractor, project owners should verify five essentials: active LPJK SBU licensing, owned heavy equipment, concrete quality control testing (slump and compressive strength), relevant project track record, and proven HSE compliance.',

        'Simulasi Tanggap Darurat & Audit K3L Semesteran Workshop Kuala Kencana' => 'Emergency Response Drill & Bi-Annual HSE Audit at Kuala Kencana Workshop',
        'Kegiatan pelatihan pemadaman api terpadu dan evaluasi kesiapan jalur evakuasi bersama seluruh tim fabrikasi dan manajemen proyek.' => 'Integrated firefighting exercises and evacuation route readiness audits conducted with workshop fabrication crews and project leadership.',
        'Sebagai bagian dari komitmen berkelanjutan terhadap standar SMK3, PT Artha Buana Primacoal sukses menyelenggarakan Fire Drill dan audit kesiapan fasilitas darurat di Workshop Kuala Kencana. Seluruh personel mengikuti praktik penggunaan APAR, prosedur pengamanan area kerja panas (hot work), serta koordinasi tim evakuasi.' => 'As part of our ongoing commitment to SMK3 safety standards, PT Artha Buana Primacoal successfully held a Fire Drill and emergency readiness audit at the Kuala Kencana Workshop, engaging all personnel in fire extinguisher handling, hot-work safety, and evacuation coordination.',

        'Audit Thermography Inframerah pada Preventive Maintenance Gardu Distribusi' => 'Infrared Thermography Audits in Distribution Substation Preventive Maintenance',
        'Deteksi dini hotspot pada terminal busbar dan breaker panel tegangan menengah tanpa memadamkan aliran listrik operasional.' => 'Early hotspot detection across busbar terminals and medium-voltage breakers without interrupting live power operations.',
        'Dalam layanan Facilities Management dan instalasi elektrikal, inspeksi thermography inframerah menjadi instrumen vital untuk mencegah gangguan kelistrikan mendadak. Dengan memindai suhu koneksi terminal panel dan transformator saat berbeban, teknisi dapat menjadwalkan pengencangan ulang atau penggantian komponen sebelum terjadi kegagalan sistem.' => 'Across our Facilities Management and electrical operations, infrared thermography provides vital early detection against unexpected outages. By scanning energized panel terminals and transformers under load, technicians can schedule preventive torqueing or component replacement before failures occur.',

        // Testimonials
        'Kepala Bidang Infrastruktur Jalan' => 'Head of Road Infrastructure',
        'Pengawas Teknis Pembangunan' => 'Construction Technical Supervisor',
        'General Manager Operasi' => 'General Manager of Operations',
        'Kerja sama kami dengan ArthaBuana Primacoal dalam proyek restrukturisasi hanggar logistik baja di Timika sangat memuaskan. Presisi ukuran baja yang dikerjakan di workshop mereka menghemat waktu instalasi di lokasi pertambangan hingga 5 hari lebih awal dari schedule.' => 'Our collaboration with ArthaBuana Primacoal on the steel logistics hangar restructuring in Timika was outstanding. The steel dimension accuracy fabricated in their workshop saved installation time at the mining site by 5 days ahead of schedule.',
        'Medan pegunungan dan curah hujan tinggi di Papua Tengah sering kali menjadi kendala kontraktor luar. Namun, koordinasi logistik lokal dan armada alat berat mandiri milik ArthaBuana Primacoal membuktikan bahwa proyek jalan raya penghubung distrik berhasil diaspal mulus tepat spesifikasi teknis.' => 'Mountainous terrain and heavy rainfall in Central Papua often challenge outside contractors. However, local logistics coordination and ArthaBuana Primacoal’s own heavy equipment fleet ensured the inter-district road paving met every technical specification smoothly.',
        'Fabrikasi dan instalasi pipeline HDPE water treatment mereka di distrik Kuala Kencana lolos uji ketahanan hydrotest 12 bar tanpa kendala pada percobaan pertama. Welder mereka sangat andal dan mengerti standar ketat kepatuhan ASME.' => 'Their HDPE water treatment pipeline fabrication and installation in Kuala Kencana passed the 12-bar hydrotest on the very first attempt without issue. Their welders are highly capable and well-versed in strict ASME compliance.',
        'Pekerjaan sipil dan perbaikan gedung pusat keterampilan berjalan profesional. Manajemen HSE mereka sangat rapi, seluruh pekerja disiplin mengenakan helm, sepatu safety, dan rompi reflektif sepanjang hari. Sangat menginspirasi standar K3 kontraktor lokal.' => 'Civil works and renovation of the skills training center were executed professionally. Their HSE management is thorough, with every worker consistently wearing hard hats, safety boots, and reflective vests—setting a strong safety benchmark for local contractors.',
        'Sistem instalasi jaringan elektrikal gardu trafo 20 kV yang dipasang oleh tim elektrikal ArthaBuana Primacoal beroperasi dengan stabil. Penataan kabel bawah tanah dan sinkronisasi panel distribusi berkelas industri. Menghadirkan ketenangan dalam kelangsungan sistem vital pabrik.' => 'The 20 kV transformer substation electrical network installed by ArthaBuana Primacoal operates with rock-solid stability. Underground cabling and distribution panel synchronization are industrial-grade, providing peace of mind for critical plant systems.',

        // FAQs (6)
        'Bagaimana alur pengajuan penawaran atau permintaan survei lokasi proyek?' => 'How do we request a project quotation or site technical survey?',
        'Anda dapat mengisi formulir pengajuan penawaran di bagian bawah halaman ini atau menghubungi hotline WhatsApp kami. Tim estimator akan menjadwalkan diskusi awal serta survei teknis lokasi dalam 1–2 hari kerja sebelum menyusun BOQ dan proposal penawaran resmi.' => 'Simply fill out the consultation form on this page or reach our WhatsApp hotline. Our estimating team will schedule an initial discussion and technical site survey within 1–2 business days prior to preparing a formal BoQ and proposal.',
        'Apakah PT Artha Buana Primacoal memiliki sertifikasi SBU LPJK dan standar K3 resmi?' => 'Does PT Artha Buana Primacoal hold official LPJK SBU and HSE certifications?',
        'Ya. Kami terdaftar resmi pada LPJK dengan Sertifikat Badan Usaha (SBU) Jasa Konstruksi untuk klasifikasi bangunan gedung dan sipil, menerapkan sistem manajemen mutu ISO 9001:2015, serta didukung Ahli K3 Umum bersertifikat Kemnaker dan welder ASME IX.' => 'Yes. We are officially registered with LPJK holding SBU construction licenses across building and civil works, certified under ISO 9001:2015 quality management, and supported by Ministry of Manpower OHS experts and ASME IX welders.',
        'Di wilayah mana saja cakupan layanan operasional perusahaan?' => 'Which operational regions does the company cover?',
        'Pusat operasional dan workshop fabrikasi kami berada di Kuala Kencana, Timika, Papua Tengah. Kami melayani proyek konstruksi dan pemeliharaan fasilitas di seluruh Kabupaten Mimika serta wilayah Indonesia Timur lainnya sesuai kesiapan mobilisasi proyek.' => 'Our operations base and fabrication workshop are located in Kuala Kencana, Timika, Central Papua. We serve construction and facility maintenance projects across Mimika Regency and wider Eastern Indonesia.',
        'Apakah perusahaan melayani kontrak kerja EPC penuh maupun sub-pekerjaan spesialis?' => 'Do you handle both full turnkey EPC contracts and specialized subcontract scopes?',
        'Kami fleksibel menangani paket kontrak Engineering, Procurement, and Construction (EPC) secara penuh (turnkey), maupun paket pekerjaan spesialis seperti fabrikasi struktur baja, instalasi gardu listrik, pekerjaan sipil drainase, dan kontrak pemeliharaan fasilitas tahunan.' => 'We flexibly execute full turnkey Engineering, Procurement, and Construction (EPC) contracts as well as specialized packages such as steel fabrication, substation installation, civil drainage, and annual facility maintenance contracts.',
        'Bagaimana pengendalian mutu dan garansi pemeliharaan setelah proyek selesai?' => 'How are quality control and post-handover maintenance warranties managed?',
        'Setiap pekerjaan disertai dokumen QA/QC (laporan pengujian material, NDT, slump test, atau commissioning elektrikal) serta gambar as-built. Kami memberikan masa retensi dan garansi pemeliharaan sesuai kesepakatan kontrak kerja.' => 'Every completed scope includes full QA/QC documentation (material certificates, NDT, slump tests, or electrical commissioning reports) plus as-built drawings, backed by contractual retention and maintenance warranties.',
        'Berapa estimasi waktu penyusunan RAB dan jadwal pelaksanaan konstruksi?' => 'What is the typical turnaround time for BoQ estimating and construction scheduling?',
        'Untuk proyek dengan dokumen gambar kerja atau Bill of Quantities (BoQ) yang sudah tersedia, tim estimator kami membutuhkan waktu 3–5 hari kerja untuk menyampaikan penawaran harga terperinci beserta rencana jadwal kurva-S.' => 'For projects with available shop drawings or a Bill of Quantities (BoQ), our estimators typically deliver a detailed quotation and S-curve execution schedule within 3–5 business days.',
        // Articles (Live Database Content)
        'Artikel' => 'Article',
        'PT Artha Buana Primacoal Rayakan Iduladha 1447 H dengan Semangat Kebersamaan' => 'PT Artha Buana Primacoal Celebrates Eid al-Adha 1447 H in the Spirit of Togetherness',
        'Dalam rangka memperingati Hari Raya Iduladha 1447 H, PT Artha Buana Primacoal melaksanakan kegiatan penyembelihan hewan kurban yang diikuti oleh seluruh crew dengan penuh semangat kebersamaan dan gotong royong. Kegiatan ini menjadi wujud rasa syukur sekaligus sarana mempererat tali silaturahmi antar karyawan. Melalui momentum Iduladha, PT Artha Buana Primacoal terus menanamkan nilai-nilai keikhlasan, kepedulian, dan kebersamaan sebagai bagian dari budaya perusahaan. Semoga semangat berbagi dan pengorbanan yang tercermin dalam ibadah kurban dapat membawa keberkahan serta memberikan manfaat bagi masyarakat dan seluruh pihak yang terlibat.' => 'In commemoration of Eid al-Adha 1447 H, PT Artha Buana Primacoal held a sacrificial animal (qurban) distribution activity attended by the entire crew with a strong spirit of togetherness and mutual cooperation. This initiative serves as an expression of gratitude as well as a moment to strengthen camaraderie among employees. Through the spirit of Eid al-Adha, PT Artha Buana Primacoal continues to foster values of sincerity, care, and unity as core pillars of our corporate culture. May the spirit of sharing and devotion reflected in qurban bring blessings and meaningful benefits to the community and all parties involved.',
        'Kolaborasi Tegakkan Keselamatan: Aksi Sweeping Bersama Panitia BK3N di Pos 400 Kuala Kencana' => 'Collaboration to Uphold Safety: Joint Sweeping Operation with the BK3N Committee at Post 400 Kuala Kencana',
        'Guna memperkuat pengawasan keselamatan di lapangan, tim gabungan dari MSD, SRM, IR, KPI, bersama Panitia BK3N melaksanakan apel dan kegiatan sweeping bersama di Pos 400 Kuala Kencana. Kegiatan preventif yang bertepatan dengan Bulan K3 Nasional (BK3N) ini berfokus pada pemeriksaan kepatuhan keselamatan kerja dan berkendara, sebagai bentuk kolaborasi aktif lintas departemen dalam menjaga keamanan seluruh personel perusahaan.' => 'To strengthen field safety oversight, a joint team from MSD, SRM, IR, and KPI, together with the National HSE Month (BK3N) Committee, conducted a safety briefing and joint sweeping inspection at Post 400 Kuala Kencana. Held in conjunction with National HSE Month (BK3N), this preventive initiative focused on inspecting occupational safety and safe driving compliance as an active cross-departmental collaboration to protect all company personnel.',
        // Struktur Tab (Shortened)
        'Struktur Komando & Koordinasi Terpadu' => 'Integrated Command & Coordination Structure',
        'Dipimpin oleh Komisaris (Abd. Rahman) dan Direktur (Irfandi Rahman) bersama PJO, Operation Manager, dan HR Admin Manager untuk memastikan kendali proyek dan keselamatan K3L yang terstruktur.' => 'Led by the Commissioner (Abd. Rahman) and Director (Irfandi Rahman) alongside the PJO, Operation Manager, and HR Admin Manager to ensure structured project control and HSE compliance.',
        'Pimpinan & PJO: Komisaris & Direktur berkoordinasi dengan PJO, Operation Manager, dan HR Admin Manager.' => 'Leadership & PJO: Commissioner & Director coordinate with PJO, Operation Manager, and HR Admin Manager.',
        'Safety & Logistik: Safety Officer memimpin tim SHE-Rep, Logistic, dan Driver untuk kepatuhan K3L.' => 'Safety & Logistics: Safety Officer leads SHE-Rep, Logistics, and Drivers for HSE compliance.',
        'Pelaksanaan Proyek: Project Manager mengarahkan Engineer, Arsitek, dan Pengawas tim teknis lapangan.' => 'Project Execution: Project Manager directs Engineers, Architects, and Supervisors for field technical teams.',
        'HR & Keuangan: HR Admin Manager mengelola bagian Perpajakan, Keuangan, dan Pembukuan.' => 'HR & Finance: HR Admin Manager oversees Tax, Finance, and Accounting units.',
        '“Sinergi garis komando dan koordinasi menghasilkan eksekusi proyek yang aman, tertib, dan berkualitas.”' => '"Synergy between command and coordination delivers safe, orderly, and high-quality project execution."',
        // Careers
        'Surat lamaran kerja' => 'Cover letter',
        'Surat lamaran' => 'Cover letter',
        'Daftar riwayat hidup' => 'Curriculum vitae',
        'Curriculum Vitae (CV)' => 'Curriculum Vitae (CV)',
        'Fotokopi KTP' => 'Copy of your Indonesian identity card (KTP)',
        'Fotokopi ijazah dan transkrip nilai' => 'Copies of your diploma and academic transcript',
        'Fotokopi ijazah terakhir' => 'Copy of your most recent diploma',
        'Transkrip nilai' => 'Academic transcript',
        'Pasfoto terbaru' => 'Recent passport photo',
        'Pas foto terbaru' => 'Recent passport photo',
        'Surat pengalaman kerja, apabila ada' => 'Employment reference letter, if available',
        'Sertifikat kompetensi pendukung, apabila ada' => 'Relevant competency certificates, if available',
        'Sertifikat kompetensi pendukung, apabila ad' => 'Relevant competency certificates, if available',
        'Admin HRD & IR' => 'HR & Industrial Relations Administrator',
        'Mengelola database dan dokumen administrasi karyawan.' => 'Manage employee records and administrative documents.',
        'Membantu proses rekrutmen, onboarding, dan administrasi pengakhiran hubungan kerja.' => 'Assist with recruitment, onboarding and employment termination paperwork.',
        'Menyiapkan dan memantau masa berlaku perjanjian kerja karyawan.' => 'Prepare employment contracts and track their expiry dates.',
        'Melakukan rekapitulasi absensi, lembur, cuti, dan data pendukung penggajian.' => 'Compile attendance, overtime, leave and payroll records.',
        'Mengurus administrasi kepesertaan BPJS.' => 'Manage BPJS enrollment records.',
        'Menyiapkan administrasi surat teguran, surat peringatan, mutasi, dan promosi karyawan.' => 'Prepare reprimands, warning letters, transfer documents and promotion paperwork.',
        'Membantu penanganan keluhan karyawan dan permasalahan hubungan industrial.' => 'Help resolve employee complaints and industrial relations issues.',
        'Mendukung penerapan peraturan perusahaan dan kepatuhan ketenagakerjaan.' => 'Support the implementation of company policies and compliance with employment regulations.',
        'Menyusun laporan HR dan IR secara berkala.' => 'Prepare regular HR and industrial relations reports.',
        'Berkoordinasi dengan manajemen dan tim operasional proyek.' => 'Coordinate with management and project operations teams.',
        'Pendidikan minimal D3/S1 Manajemen, Hukum, Administrasi, Psikologi, atau bidang lain yang relevan.' => 'Diploma (D3) or bachelor’s degree in management, law, administration, psychology or a related field.',
        'Memiliki pengalaman kerja minimal 1 tahun di bidang Human Resources (HR) dan Industrial Relations (IR).' => 'At least one year of experience in human resources (HR) and industrial relations (IR).',
        'Memahami administrasi kepegawaian dan hubungan industrial.' => 'Knowledge of personnel administration and industrial relations.',
        'Magang / OAP Training' => 'Internship / OAP Training',
        'Full-Time' => 'Full-Time',
        'CV terbaru' => 'Up-to-date CV',
        'Salinan ijazah terakhir' => 'Copy of your most recent diploma',
        'Engineering & Konstruksi' => 'Engineering & Construction',
        'HSE / K3L' => 'HSE / Safety',
        'Fabrikasi & Welding' => 'Fabrication & Welding',
        'Operasional Lapangan' => 'Field Operations',
        'HR & Administrasi' => 'HR & Administration',
        'Kontrak Proyek' => 'Project Contract',
        'Min. 1 Tahun' => 'Min. 1 Year',
        'Min. 2 Tahun' => 'Min. 2 Years',
        'Min. 3 Tahun' => 'Min. 3 Years',
        'Site Civil Engineer' => 'Site Civil Engineer',
        'Safety Officer / SHE-Rep (Ahli K3 Umum)' => 'Safety Officer / SHE-Rep (General HSE Certified)',
        'Welder Struktur & Pipeline (ASME IX)' => 'Structural & Pipeline Welder (ASME IX)',
        'Pengawas Proyek Lapangan (Supervisor)' => 'Field Project Supervisor',
        'Staf Administrasi, Keuangan & Perpajakan Proyek' => 'Project Admin, Finance & Tax Staff',
        'Mengawasi pelaksanaan konstruksi sipil & baja di lapangan, mengevaluasi shop drawing, serta memastikan kesesuaian mutu dan progres proyek.' => 'Supervise field civil and steel construction execution, evaluate shop drawings, and ensure quality compliance and project progress.',
        'Memimpin inspeksi keselamatan harian, penyusunan JSA, toolbox meeting, serta pengawasan kepatuhan APD dan izin kerja aman.' => 'Lead daily safety inspections, JSA preparation, toolbox meetings, and PPE/safe work permit compliance.',
        'Melaksanakan pengelasan rangka baja struktural, tangki, gantry, serta instalasi perpipaan sesuai prosedur WPS dan standar ASME.' => 'Execute structural steel frames, tanks, gantry welding, and pipeline installation according to WPS and ASME standards.',
        'Mengatur tenaga teknis lapangan (struktur, elektrikal, carpenter, mason, interior) agar pekerjaan selesai tepat jadwal dan mutu.' => 'Coordinate field technical trades (structural, electrical, carpenter, mason, interior) for on-schedule and high-quality delivery.',
        'Mengelola pembukuan biaya proyek, penagihan invoice termin, administrasi pajak (PPN/PPh), serta berkas kepegawaian lapangan.' => 'Manage project cost accounting, milestone invoicing, tax administration (VAT/Income Tax), and field crew HR documentation.',
        'Melakukan review gambar kerja (shop drawing), perhitungan volume BoQ, dan metode pelaksanaan di lapangan.' => 'Review shop drawings, BoQ volume take-offs, and field construction methodologies.',
        'Berkoordinasi langsung dengan Project Manager, Pengawas, dan klien terkait target progres harian maupun mingguan.' => 'Coordinate directly with the Project Manager, Supervisors, and clients on daily and weekly progress targets.',
        'Memastikan seluruh pekerjaan sipil, drainase, dan struktur memenuhi spesifikasi teknis dan standar K3L.' => 'Ensure all civil, drainage, and structural works meet technical specifications and HSE standards.',
        'Pendidikan minimal S1 Teknik Sipil / Konstruksi.' => 'Minimum Bachelor Degree (S1) in Civil / Construction Engineering.',
        'Berpengalaman minimal 2 tahun menangani proyek konstruksi bangunan, infrastruktur, atau fasilitas industri.' => 'Minimum 2 years of experience in building, infrastructure, or industrial facility construction.',
        'Menguasai AutoCAD, perhitungan RAB/BoQ, serta mampu membaca gambar teknik dengan teliti.' => 'Proficient in AutoCAD, BoQ/budget estimation, and accurate technical drawing interpretation.',
        'Bersedia ditempatkan di area operasional Kuala Kencana & Mimika, Papua Tengah.' => 'Willing to be placed in Kuala Kencana & Mimika operational sites, Central Papua.',
        'Menyelenggarakan Toolbox Meeting harian, penyusunan Job Safety Analysis (JSA), dan inspeksi jalur evakuasi serta APD pekerja.' => 'Conduct daily Toolbox Meetings, draft Job Safety Analysis (JSA), and inspect evacuation routes and worker PPE.',
        'Mengawasi penerapan Stop Work Authority dan melakukan investigasi serta pelaporan kondisi tidak aman.' => 'Enforce Stop Work Authority and conduct hazard reporting and incident investigations.',
        'Menyusun laporan berkala kinerja K3L (HSE) untuk manajemen dan mitra kerja.' => 'Prepare periodic HSE performance reports for management and client partners.',
        'Memiliki sertifikat Ahli K3 Umum (Kemnaker RI) yang masih berlaku.' => 'Hold a valid General HSE Expert (Ahli K3 Umum - Kemnaker RI) certificate.',
        'Pengalaman minimal 2 tahun di bidang HSE konstruksi, sipil, atau area pertambangan/industri.' => 'Minimum 2 years of HSE experience in civil construction, industrial, or mining sites.',
        'Komunikatif, tegas dalam penegakan aturan keselamatan, dan mampu bekerja lintas tim.' => 'Communicative, decisive in enforcing safety rules, and capable of cross-team coordination.',
        'Mengerjakan fabrikasi dan penyambungan struktur baja berat maupun jaringan pipa industri sesuai WPS.' => 'Perform heavy steel structure fabrication and industrial pipeline welding strictly per WPS.',
        'Melakukan persiapan sambungan las (fit-up) dengan presisi serta menjaga kerapian hasil pengelasan.' => 'Perform precise weld joint fit-up and maintain clean, defect-free weld quality.',
        'Mematuhi prosedur keselamatan kerja panas (hot work permit) dan penggunaan APD lengkap.' => 'Comply strictly with hot work permits and full PPE requirements.',
        'Memiliki sertifikat kualifikasi welder (SMAW / GTAW / GMAW 3G–6G atau ASME Section IX) lebih diutamakan.' => 'Hold welder qualification certification (SMAW / GTAW / GMAW 3G–6G or ASME Section IX) preferred.',
        'Berpengalaman di fabrikasi struktur baja, crane/gantry, atau instalasi pipa industri.' => 'Experienced in steel structure fabrication, crane/gantry works, or industrial piping.',
        'Diutamakan berdomisili di Kabupaten Mimika / putra-putri Papua.' => 'Preferably residing in Mimika Regency / Indigenous Papuan (OAP) talent.',
        'Mengkoordinasikan pembagian tugas harian tim tukang sipil, welding, elektrikal, carpenter, dan finishing.' => 'Coordinate daily work assignments across civil, welding, electrical, carpentry, and finishing crews.',
        'Memastikan ketersediaan material, peralatan kerja, serta laporan opname progres harian.' => 'Ensure material availability, tool readiness, and daily progress tracking reports.',
        'Menjaga ketertiban, kebersihan area proyek, dan kedisiplinan keselamatan di lokasi kerja.' => 'Maintain site orderliness, housekeeping, and safety discipline.',
        'Pendidikan minimal SMK Teknik Bangunan / D3 Teknik Sipil atau berpengalaman setara.' => 'Minimum Vocational Civil Engineering (SMK) / Diploma (D3) or equivalent experience.',
        'Minimal 3 tahun sebagai supervisor/pelaksana proyek gedung, renovasi office, atau perumahan.' => 'Minimum 3 years as site supervisor for building, office renovation, or housing projects.',
        'Memiliki kepemimpinan lapangan yang baik dan jujur.' => 'Strong field leadership and high integrity.',
        'Menyusun rekap pengeluaran proyek, verifikasi nota pembelian material, dan administrasi invoice klien.' => 'Compile project expense ledgers, verify material invoices, and prepare client billing documents.',
        'Membantu pelaporan perpajakan perusahaan (e-Faktur, PPh 21/23/4(2)) secara tertib dan tepat waktu.' => 'Assist with corporate tax filings (VAT e-Faktur, Withholding Tax) accurately and on schedule.',
        'Mengelola arsip absensi crew, kontrak kerja, dan kelengkapan administrasi HR.' => 'Maintain crew attendance records, employment contracts, and HR administration.',
        'Pendidikan minimal D3 / S1 Akuntansi, Manajemen Keuangan, atau Administrasi Bisnis.' => 'Minimum Diploma (D3) / Bachelor Degree in Accounting, Finance, or Business Administration.',
        'Menguasai Microsoft Excel dengan baik serta memahami dasar akuntansi dan perpajakan.' => 'Proficient in Microsoft Excel with solid accounting and tax fundamentals.',
        'Teliti, rapi, dan memiliki integritas tinggi.' => 'Detail-oriented, organized, and high integrity.',
    ];

    public static function translate(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        if (app()->getLocale() !== 'en') {
            return $text;
        }

        return self::english($text);
    }

    /** Use the same segments for the public site and the admin translation queue. */
    public static function english(string $text, ?callable $onMissing = null): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($text));
        $known = self::lookup($text);
        if ($known !== null) {
            return $known;
        }

        $lines = preg_split('/\n|(?<=\.)\h+(?=[-•]\h)/u', $text);
        foreach ($lines as &$line) {
            $line = trim($line);
            $source = self::listItem($line);
            $prefix = substr($line, 0, strlen($line) - strlen($source));
            if (! preg_match('/\p{L}/u', $source)) {
                continue;
            }
            $known = self::lookup($source);
            if ($known !== null) {
                $line = $prefix.$known;

                continue;
            }

            $key = hash('sha256', $source);
            $path = self::path($key);
            $disk = Storage::disk('local');
            if ($disk->exists($path)) {
                $line = $prefix.($disk->get($path) ?: $source);
            } elseif ($onMissing) {
                $onMissing($key, $source);
            }
        }

        return implode("\n", $lines);
    }

    public static function path(string $key): string
    {
        return "translations/en/{$key}.txt";
    }

    public static function listItem(string $line): string
    {
        return preg_replace('/^\h*(?:[-*•–—]|\d+[.)])\h+/u', '', ltrim($line));
    }

    private static function lookup(string $text): ?string
    {
        if (isset(self::EN_MAP[$text])) {
            return self::EN_MAP[$text];
        }

        static $index = null;
        if ($index === null) {
            $index = [];
            foreach (self::EN_MAP as $id => $en) {
                $index[mb_strtolower(rtrim($id, '.'))] = $en;
            }
        }

        $key = mb_strtolower(rtrim(preg_replace('/\h+/u', ' ', $text), '.'));
        if (isset($index[$key])) {
            $en = $index[$key];

            return str_ends_with($text, '.') && ! str_ends_with($en, '.') ? $en.'.' : $en;
        }
        if (preg_match('/^min\.? (\d+) tahun$/', $key, $match)) {
            return 'Min. '.$match[1].($match[1] === '1' ? ' Year' : ' Years');
        }

        return null;
    }
}
