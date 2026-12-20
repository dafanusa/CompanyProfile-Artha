<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\CompanyProfileTab;
use App\Models\Equipment;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use App\Support\CompanyLegalities;
use App\Support\CompanyProfilePdf;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Dedicated multi-page Company Profile page (Sejarah, Visi-Misi, Struktur, Sertifikasi, & Workshop).
     */
    public function index(): View
    {
        $settings = WebsiteSetting::getAllKeyed();
        $profileTabs = CompanyProfileTab::active()->ordered()->get();
        $legalities = CompanyLegalities::rows();
        $certifications = Certification::active()->ordered()->get();
        $teamMembers = TeamMember::active()->ordered()->get();
        $equipments = Equipment::active()->ordered()->get();

        return view('frontend.pages.profile', compact(
            'settings',
            'profileTabs',
            'legalities',
            'certifications',
            'teamMembers',
            'equipments'
        ));
    }

    public function pdf(CompanyProfilePdf $profile): Response
    {
        try {
            $pdf = $profile->contents();
        } catch (Throwable $exception) {
            report($exception);

            return response('PDF profil perusahaan belum tersedia. Silakan coba lagi nanti.', 503, [
                'Cache-Control' => 'no-store',
                'Retry-After' => '60',
            ]);
        }

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.CompanyProfilePdf::FILENAME.'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
