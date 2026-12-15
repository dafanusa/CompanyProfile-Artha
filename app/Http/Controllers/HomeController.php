<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ClientPartner;
use App\Models\CompanyProfileTab;
use App\Models\Equipment;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the streamlined executive corporate landing page.
     */
    public function index(): View
    {
        $settings = WebsiteSetting::getAllKeyed();

        $leadProfile = CompanyProfileTab::active()->where('slug', 'sejarah')->first()
            ?? CompanyProfileTab::active()->ordered()->first();

        $services = Service::active()
            ->where('is_featured', true)
            ->ordered()
            ->take(3)
            ->get();

        if ($services->isEmpty()) {
            $services = Service::active()->ordered()->take(3)->get();
        }

        $totalServicesCount = Service::active()->count();

        $projects = Project::active()
            ->with(['category', 'images'])
            ->withCount('images')
            ->where('is_featured', true)
            ->ordered()
            ->take(3)
            ->get();

        $clientPartners = ClientPartner::active()->ordered()->get();
        $equipments = Equipment::active()->ordered()->take(3)->get();
        $testimonials = Testimonial::active()->ordered()->get();

        $latestArticles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.home', compact(
            'settings',
            'leadProfile',
            'services',
            'totalServicesCount',
            'projects',
            'clientPartners',
            'equipments',
            'testimonials',
            'latestArticles',
        ));
    }
}
