<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\HseActivity;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class HseController extends Controller
{
    /**
     * Dedicated Komitmen K3L (HSE & Quality Assurance) page.
     */
    public function index(): View
    {
        $settings = WebsiteSetting::getAllKeyed();
        $hseActivities = HseActivity::active()->ordered()->get();
        $certifications = Certification::active()
            ->whereIn('category', ['k3', 'mutu'])
            ->ordered()
            ->get();

        return view('frontend.pages.hse', compact('settings', 'hseActivities', 'certifications'));
    }
}
