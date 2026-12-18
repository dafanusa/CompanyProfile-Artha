<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $careers = [
            [
                'title' => 'Site Civil Engineer',
                'slug' => 'site-civil-engineer',
                'department' => 'Engineering & Konstruksi',
                'employment_type' => 'Full-Time',
                'location' => 'Kuala Kencana, Timika',
                'experience_level' => 'Min. 2 Tahun',
                'summary' => 'Mengawasi pelaksanaan konstruksi sipil & baja di lapangan, mengevaluasi shop drawing, serta memastikan kesesuaian mutu dan progres proyek.',
                'requirements' => [
                    'Pendidikan minimal S1 Teknik Sipil / Konstruksi.',
                    'Berpengalaman minimal 2 tahun menangani proyek konstruksi bangunan, infrastruktur, atau fasilitas industri.',
                    'Menguasai AutoCAD, perhitungan RAB/BoQ, serta mampu membaca gambar teknik dengan teliti.',
                    'Bersedia ditempatkan di area operasional Kuala Kencana & Mimika, Papua Tengah.',
                ],
                'closing_date' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Safety Officer / SHE-Rep (Ahli K3 Umum)',
                'slug' => 'safety-officer-she-rep',
                'department' => 'HSE / K3L',
                'employment_type' => 'Full-Time',
                'location' => 'Kuala Kencana & Portsite, Mimika',
                'experience_level' => 'Min. 2 Tahun',
                'summary' => 'Memimpin inspeksi keselamatan harian, penyusunan JSA, toolbox meeting, serta pengawasan kepatuhan APD dan izin kerja aman.',
                'requirements' => [
                    'Memiliki sertifikat Ahli K3 Umum (Kemnaker RI) yang masih berlaku.',
                    'Pengalaman minimal 2 tahun di bidang HSE konstruksi, sipil, atau area pertambangan/industri.',
                    'Komunikatif, tegas dalam penegakan aturan keselamatan, dan mampu bekerja lintas tim.',
                ],
                'closing_date' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Welder Struktur & Pipeline (ASME IX)',
                'slug' => 'welder-struktur-pipeline-asme-ix',
                'department' => 'Fabrikasi & Welding',
                'employment_type' => 'Kontrak Proyek',
                'location' => 'Workshop Kuala Kencana & Site',
                'experience_level' => 'Min. 2 Tahun',
                'summary' => 'Melaksanakan pengelasan rangka baja struktural, tangki, gantry, serta instalasi perpipaan sesuai prosedur WPS dan standar ASME.',
                'requirements' => [
                    'Memiliki sertifikat kualifikasi welder (SMAW / GTAW / GMAW 3G–6G atau ASME Section IX) lebih diutamakan.',
                    'Berpengalaman di fabrikasi struktur baja, crane/gantry, atau instalasi pipa industri.',
                    'Diutamakan berdomisili di Kabupaten Mimika / putra-putri Papua.',
                ],
                'closing_date' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Pengawas Proyek Lapangan (Supervisor)',
                'slug' => 'pengawas-proyek-lapangan',
                'department' => 'Operasional Lapangan',
                'employment_type' => 'Full-Time',
                'location' => 'Area Kerja Mimika, Papua Tengah',
                'experience_level' => 'Min. 3 Tahun',
                'summary' => 'Mengatur tenaga teknis lapangan (struktur, elektrikal, carpenter, mason, interior) agar pekerjaan selesai tepat jadwal dan mutu.',
                'requirements' => [
                    'Pendidikan minimal SMK Teknik Bangunan / D3 Teknik Sipil atau berpengalaman setara.',
                    'Minimal 3 tahun sebagai supervisor/pelaksana proyek gedung, renovasi office, atau perumahan.',
                    'Memiliki kepemimpinan lapangan yang baik dan jujur.',
                ],
                'closing_date' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Staf Administrasi, Keuangan & Perpajakan Proyek',
                'slug' => 'staf-administrasi-keuangan-perpajakan',
                'department' => 'HR & Administrasi',
                'employment_type' => 'Full-Time',
                'location' => 'Head Office Kuala Kencana, Timika',
                'experience_level' => 'Min. 1 Tahun',
                'summary' => 'Mengelola pembukuan biaya proyek, penagihan invoice termin, administrasi pajak (PPN/PPh), serta berkas kepegawaian lapangan.',
                'requirements' => [
                    'Pendidikan minimal D3 / S1 Akuntansi, Manajemen Keuangan, atau Administrasi Bisnis.',
                    'Menguasai Microsoft Excel dengan baik serta memahami dasar akuntansi dan perpajakan.',
                    'Teliti, rapi, dan memiliki integritas tinggi.',
                ],
                'closing_date' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($careers as $item) {
            Career::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
