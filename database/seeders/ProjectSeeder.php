<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $fmtCategory = ProjectCategory::updateOrCreate(
            ['slug' => 'facilities-management-town'],
            [
                'name' => 'Facilities Management Town',
                'description' => 'Pemeliharaan gedung, jaringan utilitas, perumahan kawasan perkotaan (township), dan fasilitas publik terpadu.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $gcCategory = ProjectCategory::updateOrCreate(
            ['slug' => 'general-construction-and-special-project'],
            [
                'name' => 'General Construction and Special Project',
                'description' => 'Konstruksi struktur baja, gedung perkantoran, fasilitas industri, serta proyek konstruksi khusus.',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $projects = [
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pembangunan Core Rock Storage Eksplorasi Nusa Jaya (ENJ)',
                'slug' => 'pembangunan-core-rock-storage-eksplorasi-nusa-jaya-enj',
                'short_description' => 'Konstruksi fasilitas penyimpanan inti batuan (core rock storage) berstruktur baja berat lengkap dengan sistem rak terklasifikasi dan perlindungan tahan cuaca.',
                'description' => "Pekerjaan konstruksi terpadu meliputi pematangan lahan, pengecoran pondasi beton bertulang dan lantai heavy-duty, fabrikasi serta ereksi portal frame baja WF, pemasangan rak penyimpanan sampel inti batuan kapasitas beban tinggi, serta instalasi atap cladding, pencahayaan industri, dan sistem drainase keliling bebas rembesan.",
                'client_name' => 'PT Eksplorasi Nusa Jaya (ENJ)',
                'location' => 'Timika, Papua Tengah',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/gudang-baja-1.svg',
                'scope_highlights' => ['Struktur Baja WF', 'Lantai Heavy-Duty', 'Zero LTI'],
                'is_featured' => true,
                'sort_order' => 1,
                'gallery' => [
                    ['path' => 'images/projects/gudang-baja-1.svg', 'caption' => 'Ereksi struktur portal frame baja fasilitas Core Rock Storage ENJ'],
                    ['path' => 'images/projects/gudang-baja-2.svg', 'caption' => 'Pemasangan gording atap dan bracing rangka baja'],
                    ['path' => 'images/projects/gudang-baja-3.svg', 'caption' => 'Inspeksi QA/QC sambungan baut struktural dan las'],
                    ['path' => 'images/projects/gudang-baja-4.svg', 'caption' => 'Fasilitas Core Rock Storage siap operasional serah terima'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pembangunan New ERG Office Kuala Kencana',
                'slug' => 'pembangunan-new-erg-office-kuala-kencana',
                'short_description' => 'Pembangunan gedung perkantoran baru Emergency Response Group (ERG) Kuala Kencana lengkap dengan ruang komando darurat, struktur kokoh, dan instalasi MEP modern.',
                'description' => "Meliputi pekerjaan persiapan dan sipil pondasi beton bertulang, pembangunan dinding dan partisi akustik ruang komando siaga darurat, pemasangan atap baja ringan-zincalume, instalasi jaringan distribusi listrik, tata udara HVAC, sistem proteksi kebakaran, hingga penyelesaian arsitektural interior dan eksterior sesuai standar keselamatan kawasan.",
                'client_name' => 'Emergency Response Group (ERG)',
                'location' => 'Kuala Kencana, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/rehab-gedung-4.svg',
                'scope_highlights' => ['Gedung Komando ERG', 'Sistem MEP Lengkap', 'Tepat Jadwal'],
                'is_featured' => true,
                'sort_order' => 2,
                'gallery' => [
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Tampak depan gedung baru New ERG Office Kuala Kencana'],
                    ['path' => 'images/projects/rehab-gedung-1.svg', 'caption' => 'Pekerjaan rangka atap dan penutup atap pelindung cuaca'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Instalasi ducting HVAC, plafon akustik, dan ruang kerja'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Penataan panel distribusi kelistrikan dan penerangan LED'],
                ],
            ],
            [
                'project_category_id' => $fmtCategory->id,
                'title' => 'Office Renovation-ERG 400 Kuala Kencana',
                'slug' => 'office-renovation-erg-400-kuala-kencana',
                'short_description' => 'Renovasi menyeluruh gedung perkantoran ERG 400 Kuala Kencana guna meningkatkan ergonomi ruang operasional, keandalan utilitas MEP, dan kenyamanan kerja tim.',
                'description' => "Melaksanakan peremajaan tata ruang interior perkantoran, penggantian plafon, pelapisan ulang lantai dan dinding, perbaikan instalasi kelistrikan, pencahayaan LED hemat energi, pemeliharaan sistem pendingin ruangan (HVAC), serta penataan ruang briefing operasional tanpa mengganggu kesiapsiagaan harian unit ERG.",
                'client_name' => 'Emergency Response Group (ERG)',
                'location' => 'Kuala Kencana, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/rehab-gedung-2.svg',
                'scope_highlights' => ['Renovasi Interior', 'Upgrade Pencahayaan', 'Standar K3L'],
                'is_featured' => false,
                'sort_order' => 3,
                'gallery' => [
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Pembaruan plafon akustik dan tata udara ruang ERG 400'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Audit dan perapihan instalasi panel kelistrikan kantor'],
                    ['path' => 'images/projects/township-fmt-2.svg', 'caption' => 'Pengujian jaringan daya dan sistem penerangan darurat'],
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Kondisi gedung ERG 400 setelah selesai renovasi'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Painting Gantri Crane PT. Kuala Pelabuhan Indonesia (KPI)',
                'slug' => 'painting-gantri-crane-pt-kuala-pelabuhan-indonesia-kpi',
                'short_description' => 'Pekerjaan surface preparation dan pelapisan cat protektif anti-korosi berstandar kelautan untuk unit Gantri Crane PT Kuala Pelabuhan Indonesia.',
                'description' => "Lingkup kerja mencakup pemasangan perancah kerja aman (scaffolding), pembersihan karat dan kontaminan garam laut menggunakan power tool / abrasive blasting, aplikasi cat primer zinc-rich, intermediate epoxy coat, hingga lapisan akhir polyurethane tahan UV dan korosi agresif area pelabuhan dengan inspeksi ketebalan cat (DFT) dan pengawasan bekerja di ketinggian.",
                'client_name' => 'PT Kuala Pelabuhan Indonesia (KPI)',
                'location' => 'Portsite / Amamapare, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/gudang-baja-3.svg',
                'scope_highlights' => ['Coating Marine Grade', 'Inspeksi DFT', 'Working at Height K3'],
                'is_featured' => false,
                'sort_order' => 4,
                'gallery' => [
                    ['path' => 'images/projects/gudang-baja-3.svg', 'caption' => 'Inspeksi permukaan struktur baja dan pengujian ketebalan cat'],
                    ['path' => 'images/projects/gudang-baja-1.svg', 'caption' => 'Area struktur rangka crane pada tahap persiapan permukaan'],
                    ['path' => 'images/projects/gudang-baja-2.svg', 'caption' => 'Aplikasi lapisan protective epoxy pada bentang struktural'],
                    ['path' => 'images/projects/gudang-baja-4.svg', 'caption' => 'Penyelesaian akhir coating protektif tahan lingkungan pesisir'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pembangunan New Office IFRC For Olimpiade EP&R 400',
                'slug' => 'pembangunan-new-office-ifrc-olimpiade-epr-400',
                'short_description' => 'Pembangunan fasilitas kantor operasional IFRC baru untuk menunjang koordinasi dan penyelenggaraan ajang Olimpiade Emergency Preparedness & Response (EP&R) 400.',
                'description' => "Mencakup pembangunan struktur bangunan operasional baru, penataan ruang administrasi dan sekretariat koordinasi komite, instalasi jaringan elektrikal, pencahayaan, penghawaan mekanis, serta pekerjaan finishing arsitektur luar-dalam yang selesai tepat waktu menjelang pelaksanaan agenda Olimpiade EP&R 400.",
                'client_name' => 'Komite IFRC / EP&R 400',
                'location' => 'Kuala Kencana, Timika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/rehab-gedung-1.svg',
                'scope_highlights' => ['Konstruksi Cepat', 'Ruang Komite EP&R', 'Zero Incident'],
                'is_featured' => false,
                'sort_order' => 5,
                'gallery' => [
                    ['path' => 'images/projects/rehab-gedung-1.svg', 'caption' => 'Pemasangan struktur rangka atap kantor IFRC EP&R 400'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Penataan interior ruang sekretariat dan tata udara'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Instalasi pencahayaan dan panel daya perkantoran'],
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Fasad eksterior kantor IFRC siap digunakan untuk event'],
                ],
            ],
            [
                'project_category_id' => $fmtCategory->id,
                'title' => 'Pekerjaan T4V CO-Working Space Pro',
                'slug' => 'pekerjaan-t4v-co-working-space-pro',
                'short_description' => 'Penataan dan pembangunan ruang kerja kolaboratif T4V Co-Working Space Pro berkonsep modern dengan partisi fungsional, kelistrikan modular, dan jaringan utilitas terpadu.',
                'description' => "Pengerjaan transformasi ruang kerja kolaboratif meliputi fabrikasi meja kerja kustom dan partisi kaca/akustik, penarikan jaringan listrik serta titik daya workstation, instalasi jalur kabel data terstruktur, peningkatan pencahayaan ruang kerja ergonomis, serta pemasangan sistem pendingin ruangan dan finishing interior profesional.",
                'client_name' => 'Manajemen Operasional T4V',
                'location' => 'Timika, Papua Tengah',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/township-fmt-1.svg',
                'scope_highlights' => ['Workstation Modular', 'Jaringan Data & Daya', 'Interior Modern'],
                'is_featured' => false,
                'sort_order' => 6,
                'gallery' => [
                    ['path' => 'images/projects/township-fmt-1.svg', 'caption' => 'Penataan ruang kerja kolaboratif T4V Co-Working Space Pro'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Pekerjaan plafon akustik dan instalasi HVAC ruang rapat'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Penarikan jalur kelistrikan modular untuk tiap meja kerja'],
                    ['path' => 'images/projects/township-fmt-4.svg', 'caption' => 'Inspeksi akhir keamanan listrik dan tata ruang kerja'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pembuatan Photobooth di Alun-alun Kuala Kencana untuk Perayaan Hari Kemerdekaan 17 Agustus 2025',
                'slug' => 'pembuatan-photobooth-alun-alun-kuala-kencana-17-agustus-2025',
                'short_description' => 'Desain, fabrikasi rangka struktur aman publik, dekorasi tematik kemerdekaan, serta instalasi pencahayaan photobooth di Alun-alun Kuala Kencana menyambut HUT RI ke-80 tahun 2025.',
                'description' => "Pekerjaan meliputi fabrikasi rangka besi/baja ringan yang kokoh dan aman bagi pengunjung umum, pemasangan panel grafis serta ornamen tematik kemerdekaan tahan cuaca hujan, penataan instalasi lampu sorot kelistrikan luar ruang berstandar IP65, hingga perakitan dan pembongkaran kembali secara tertib pasca-perayaan.",
                'client_name' => 'Panitia HUT RI Kuala Kencana',
                'location' => 'Alun-alun Kuala Kencana',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/township-fmt-4.svg',
                'scope_highlights' => ['Rangka Baja Aman', 'Lampu IP65 Outdoor', 'HUT RI 17 Ags 2025'],
                'is_featured' => false,
                'sort_order' => 7,
                'gallery' => [
                    ['path' => 'images/projects/township-fmt-4.svg', 'caption' => 'Area fasilitas publik dan instalasi photobooth Alun-alun Kuala Kencana'],
                    ['path' => 'images/projects/gudang-baja-1.svg', 'caption' => 'Fabrikasi struktur rangka penyangga di workshop'],
                    ['path' => 'images/projects/gardu-listrik-2.svg', 'caption' => 'Pengamanan panel kelistrikan outdoor untuk lampu sorot'],
                    ['path' => 'images/projects/township-fmt-1.svg', 'caption' => 'Finishing dekorasi tematik kemerdekaan di lokasi publik'],
                ],
            ],
            [
                'project_category_id' => $fmtCategory->id,
                'title' => 'Perbaikan Ruangan Renovasi Office 2',
                'slug' => 'perbaikan-ruangan-renovasi-office-2',
                'short_description' => 'Perbaikan struktural ringan dan penyegaran interior ruangan Office 2 meliputi plafon, pengecatan ulang, penggantian lantai, serta pemeliharaan utilitas kelistrikan.',
                'description' => "Tim Facilities Management menangani perbaikan kebocoran atap dan plafon, pengisian retak dinding serta pengecatan ulang berkualitas interior, penggantian material lantai yang aus, perbaikan stopkontak, saklar, dan penerangan, serta penyetelan pintu maupun aksesori ruangan agar kembali nyaman digunakan.",
                'client_name' => 'Facility Operations Mimika',
                'location' => 'Timika, Papua Tengah',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/township-fmt-2.svg',
                'scope_highlights' => ['Perbaikan Plafon & Cat', 'Maintenance Listrik', 'Respon Cepat'],
                'is_featured' => false,
                'sort_order' => 8,
                'gallery' => [
                    ['path' => 'images/projects/township-fmt-2.svg', 'caption' => 'Perbaikan panel kelistrikan dan titik lampu ruangan Office 2'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Penggantian rangka plafon dan pengecatan ulang dinding'],
                    ['path' => 'images/projects/township-fmt-1.svg', 'caption' => 'Perapihan lantai dan pemeriksaan akses pintu kantor'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Pengecekan fungsi utilitas setelah perbaikan selesai'],
                ],
            ],
            [
                'project_category_id' => $fmtCategory->id,
                'title' => 'Support Penggantian Jendela Office Ruang 3, 4, 5 & 6 32BR',
                'slug' => 'support-penggantian-jendela-office-ruang-3-4-5-6-32br',
                'short_description' => 'Pekerjaan pembongkaran dan penggantian unit jendela aluminium/kaca pada Ruang 3, 4, 5, dan 6 di area kantor 32BR untuk meningkatkan insulasi, kedap cuaca, dan keamanan.',
                'description' => "Meliputi survei pengukuran presisi masing-masing bukaan jendela di Ruang 3, 4, 5, dan 6, pembongkaran kusen lama secara bertahap dan bersih, fabrikasi serta pemasangan kusen aluminium heavy-duty dan kaca safety, aplikasi sealant kedap air untuk mencegah rembesan hujan, serta penyetelan sistem penguncian jendela.",
                'client_name' => 'Manajemen Fasilitas 32BR',
                'location' => 'Area 32BR, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/rehab-gedung-3.svg',
                'scope_highlights' => ['4 Ruang Office (3–6)', 'Kusen Aluminium', 'Sealant Kedap Hujan'],
                'is_featured' => false,
                'sort_order' => 9,
                'gallery' => [
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Persiapan area kerja dan penggantian unit jendela ruang kantor 32BR'],
                    ['path' => 'images/projects/township-fmt-1.svg', 'caption' => 'Pemasangan kusen aluminium baru dan kaca safety Ruang 3 & 4'],
                    ['path' => 'images/projects/township-fmt-4.svg', 'caption' => 'Aplikasi sealant kedap air dan pemeriksaan kerapatan kusen'],
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Hasil akhir pemasangan jendela pada Ruang 3, 4, 5 & 6 32BR'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pekerjaan Pembuatan Gereja Kasih Putih - Portsite',
                'slug' => 'pekerjaan-pembuatan-gereja-kasih-putih-portsite',
                'short_description' => 'Pembangunan fasilitas rumah ibadah Gereja Kasih Putih di kawasan Portsite meliputi struktur utama bangunan, atap, instalasi elektrikal-tata suara, dan penyelesaian interior.',
                'description' => "Mencakup pekerjaan pondasi dan struktur bangunan utama, pemasangan rangka atap serta plafon akustik ruang ibadah, pengerjaan lantai keramik/granit dan area altar, instalasi listrik, pencahayaan hangat, unit pendingin udara, serta pengecatan eksterior tahan cuaca pesisir Portsite dengan pengawasan mutu dan K3 ketat.",
                'client_name' => 'Komunitas & Pengurus Gereja Kasih Putih',
                'location' => 'Area Portsite, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/rehab-gedung-4.svg',
                'scope_highlights' => ['Struktur Tahan Pesisir', 'Plafon Akustik', 'Sistem MEP & AC'],
                'is_featured' => false,
                'sort_order' => 10,
                'gallery' => [
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Tampilan gedung Gereja Kasih Putih di Area Portsite'],
                    ['path' => 'images/projects/rehab-gedung-1.svg', 'caption' => 'Pekerjaan konstruksi struktur utama dan rangka atap'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Pemasangan plafon ruang ibadah dan sistem tata udara'],
                    ['path' => 'images/projects/rehab-gedung-3.svg', 'caption' => 'Instalasi kelistrikan, pencahayaan, dan tata suara ruang utama'],
                ],
            ],
            [
                'project_category_id' => $fmtCategory->id,
                'title' => 'Pembuatan Area Smoking Barak Area Porsite',
                'slug' => 'pembuatan-area-smoking-barak-area-porsite',
                'short_description' => 'Pembangunan shelter area merokok terpisah bagi penghuni barak di Area Portsite yang dilengkapi struktur baja ringan-atap, tempat duduk permanen, dan pembuangan abu tahan api.',
                'description' => "Pekerjaan meliputi pengecoran slab lantai beton, fabrikasi serta pemasangan rangka kanopi baja anti-korosi lengkap dengan atap pelindung hujan, pembuatan bangku duduk permanen dan wadah abu aman kebakaran (fire-safe ashtray), pemasangan rambu K3 area merokok, serta penerangan luar ruang yang tertata bersih.",
                'client_name' => 'Pengelola Barak Area Portsite',
                'location' => 'Area Portsite, Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/township-fmt-3.svg',
                'scope_highlights' => ['Kanopi Baja Anti-Karat', 'Standar K3 Portsite', 'Slab Beton Permanen'],
                'is_featured' => false,
                'sort_order' => 11,
                'gallery' => [
                    ['path' => 'images/projects/township-fmt-3.svg', 'caption' => 'Area shelter barak dan penataan akses lingkungan Portsite'],
                    ['path' => 'images/projects/gudang-baja-1.svg', 'caption' => 'Fabrikasi rangka struktur kanopi smoking area'],
                    ['path' => 'images/projects/gudang-baja-2.svg', 'caption' => 'Pemasangan rangka atap dan pengelasan sambungan pelindung'],
                    ['path' => 'images/projects/township-fmt-4.svg', 'caption' => 'Kelengkapan rambu K3, tempat duduk, dan pencahayaan malam'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pembuatan Barrack G - Area Portsite',
                'slug' => 'pembuatan-barrack-g-area-portsite',
                'short_description' => 'Pembangunan gedung akomodasi karyawan Barrack G di Area Portsite lengkap dengan struktur tahan korosi pesisir, kamar fungsional, utilitas MEP, sanitasi, dan proteksi kebakaran.',
                'description' => "Proyek pembangunan fasilitas akomodasi berkapasitas besar di Area Portsite meliputi pekerjaan sipil pondasi dan sloof beton bertulang, perakitan struktur bangunan utama, dinding partisi insulasi termal-akustik, instalasi jaringan air bersih, sanitasi kamar mandi, panel kelistrikan tiap zona, sistem deteksi asap & hidran darurat, serta finishing interior menyeluruh.",
                'client_name' => 'Manajemen Fasilitas Portsite',
                'location' => 'Area Portsite, Mimika',
                'completion_year' => '2026',
                'status' => 'ongoing',
                'featured_image' => 'images/projects/pipeline-hydrant-2.svg',
                'scope_highlights' => ['Akomodasi Barrack G', 'Sistem MEP & Sanitasi', 'Proteksi Kebakaran'],
                'is_featured' => true,
                'sort_order' => 12,
                'gallery' => [
                    ['path' => 'images/projects/pipeline-hydrant-2.svg', 'caption' => 'Pekerjaan jaringan utilitas pipa pendukung fasilitas Barrack G'],
                    ['path' => 'images/projects/gudang-baja-1.svg', 'caption' => 'Konstruksi struktur bangunan dan pemasangan rangka utama'],
                    ['path' => 'images/projects/gardu-listrik-2.svg', 'caption' => 'Persiapan instalasi panel distribusi daya gedung akomodasi'],
                    ['path' => 'images/projects/township-fmt-1.svg', 'caption' => 'Tahap penyelesaian dinding partisi dan fasilitas hunian'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Rebuild Sekolah Internasional mzskk',
                'slug' => 'rebuild-sekolah-internasional-mzskk',
                'short_description' => 'Pembangunan kembali (rebuild) gedung pendidikan Sekolah Internasional MZSKK Kuala Kencana dengan standar struktur kokoh, ramah anak, dan utilitas ruang belajar modern.',
                'description' => "Meliputi pembongkaran selektif struktur lama, pembangunan ulang ruang kelas, laboratorium, dan area penunjang menggunakan material berkualitas tinggi sesuai standar keselamatan gedung pendidikan, pembaruan instalasi kelistrikan, pencahayaan kelas optimal, tata udara HVAC, jaringan air bersih, serta penataan koridor sekolah yang aman.",
                'client_name' => 'Mount Zaagkam School Kuala Kencana (MZSKK)',
                'location' => 'Kuala Kencana, Papua Tengah',
                'completion_year' => '2026',
                'status' => 'ongoing',
                'featured_image' => 'images/projects/jalan-drainase-1.svg',
                'scope_highlights' => ['Standar Sekolah Internasional', 'Utilitas Kelas Modern', 'K3 Lingkungan Belajar'],
                'is_featured' => false,
                'sort_order' => 13,
                'gallery' => [
                    ['path' => 'images/projects/jalan-drainase-1.svg', 'caption' => 'Pekerjaan pondasi beton dan pematangan area rebuild MZSKK'],
                    ['path' => 'images/projects/rehab-gedung-1.svg', 'caption' => 'Pemasangan rangka atap baru ruang kelas dan selasar sekolah'],
                    ['path' => 'images/projects/rehab-gedung-2.svg', 'caption' => 'Instalasi plafon akustik dan tata udara ruang belajar'],
                    ['path' => 'images/projects/rehab-gedung-4.svg', 'caption' => 'Progres arsitektur eksterior kawasan Sekolah Internasional MZSKK'],
                ],
            ],
            [
                'project_category_id' => $gcCategory->id,
                'title' => 'Pemasangan Pagar Razorwire Area LIP PGT MP 32',
                'slug' => 'pemasangan-pagar-razorwire-area-lip-pgt-mp-32',
                'short_description' => 'Pengadaan dan pemasangan sistem pagar pengaman perimeter lengkap dengan kawat berduri silet (razorwire) berstandar keamanan tinggi di Area LIP PGT MP 32.',
                'description' => "Pekerjaan pengamanan keliling kawasan meliputi pembersihan jalur perimeter, pengecoran umpak beton tiang pipa galvanis anti-karat, pemasangan pagar kawat pelindung beserta gulungan razorwire spiral berdiameter seragam dengan kawat pengikat baja, serta inspeksi kekencangan dan keselamatan area di seluruh lintasan LIP PGT MP 32.",
                'client_name' => 'Operasional Kawasan LIP PGT MP 32',
                'location' => 'MP 32, Kabupaten Mimika',
                'completion_year' => '2025',
                'status' => 'completed',
                'featured_image' => 'images/projects/jalan-drainase-4.svg',
                'scope_highlights' => ['Perimeter Security MP 32', 'Tiang Galvanis & Umpak', 'Razorwire Spiral'],
                'is_featured' => false,
                'sort_order' => 14,
                'gallery' => [
                    ['path' => 'images/projects/jalan-drainase-4.svg', 'caption' => 'Jalur akses dan penataan batas perimeter Area LIP PGT MP 32'],
                    ['path' => 'images/projects/jalan-drainase-2.svg', 'caption' => 'Pengecoran pondasi umpak beton dan penyiapan tiang pagar'],
                    ['path' => 'images/projects/pipeline-hydrant-4.svg', 'caption' => 'Inspeksi garis pengaman keliling dan penandaan batas kawasan'],
                    ['path' => 'images/projects/gardu-listrik-1.svg', 'caption' => 'Pemeriksaan akhir integritas pagar pengaman dan razorwire'],
                ],
            ],
        ];

        $keptIds = [];
        foreach ($projects as $data) {
            $gallery = $data['gallery'];
            unset($data['gallery']);

            $project = Project::updateOrCreate(['slug' => $data['slug']], $data);
            $keptIds[] = $project->id;

            $project->images()->delete();
            foreach ($gallery as $index => $img) {
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $img['path'],
                    'is_cover' => $index === 0,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Safely re-link testimonials pointing to old dummy project rows before deleting dummy projects
        if (! empty($keptIds)) {
            Testimonial::whereNotIn('project_id', $keptIds)->update(['project_id' => $keptIds[0]]);
            Project::whereNotIn('id', $keptIds)->delete();
        }
    }
}
