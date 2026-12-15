<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Faq;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Dedicated Hubungi Kami, FAQ, Google Maps & Form Pengajuan Penawaran page.
     */
    public function index(): View
    {
        $settings = WebsiteSetting::getAllKeyed();
        $services = Service::active()->ordered()->get();
        $certifications = Certification::active()->ordered()->take(4)->get();
        $faqs = Faq::active()->ordered()->get();

        return view('frontend.pages.contact', compact('settings', 'services', 'certifications', 'faqs'));
    }
}
