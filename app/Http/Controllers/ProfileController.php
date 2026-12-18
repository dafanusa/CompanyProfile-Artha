<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\CompanyProfileTab;
use App\Models\Equipment;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use App\Support\CompanyLegalities;
use Illuminate\View\View;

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
}
