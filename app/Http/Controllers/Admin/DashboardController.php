<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Certification;
use App\Models\ClientPartner;
use App\Models\ContactInquiry;
use App\Models\Equipment;
use App\Models\Faq;
use App\Models\HseActivity;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use App\Support\CompanyProfilePdf;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $completedProjects = Project::where('status', 'completed')->count();
        $ongoingProjects = Project::where('status', 'ongoing')->count();
        $totalProjects = $completedProjects + $ongoingProjects;

        $stats = [
            'services' => Service::count(),
            'projects' => $totalProjects,
            'projects_completed' => $completedProjects,
            'projects_ongoing' => $ongoingProjects,
            'project_images' => ProjectImage::count(),
            'equipments' => Equipment::count(),
            'equipment_units' => (int) Equipment::sum('quantity'),
            'articles' => Article::count(),
            'article_views' => (int) Article::sum('views_count'),
            'team_members' => TeamMember::count(),
            'partners' => ClientPartner::count(),
            'certifications' => Certification::count(),
            'hse_activities' => HseActivity::count(),
            'testimonials' => Testimonial::count(),
            'faqs' => Faq::count(),
            'unread_inquiries' => ContactInquiry::whereNull('read_at')->count(),
            'total_inquiries' => ContactInquiry::count(),
            'subscribers' => NewsletterSubscriber::where('status', 'active')->count(),
        ];

        $projectCategories = ProjectCategory::ordered()->withCount('projects')->get();
        $articleCategories = ArticleCategory::ordered()->withCount('articles')->get();

        $topArticles = Article::with('category')
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $inquiryBreakdown = [
            'new' => ContactInquiry::where('status', 'new')->count(),
            'contacted' => ContactInquiry::where('status', 'contacted')->count(),
            'quoted' => ContactInquiry::where('status', 'quoted')->count(),
            'closed' => ContactInquiry::where('status', 'closed')->count(),
        ];

        $settings = WebsiteSetting::getAllKeyed();
        $readinessChecks = [
            ['label' => 'Logo & Identitas Brand', 'ok' => ! empty($settings['company_logo'])],
            ['label' => 'Foto Hero Beranda', 'ok' => ! empty($settings['hero_background_image'])],
            ['label' => 'Company Profile (PDF)', 'ok' => CompanyProfilePdf::rendererAvailable() && extension_loaded('gd')],
            ['label' => 'Video Company Profile', 'ok' => ! empty($settings['company_video_path'])],
            ['label' => 'Portofolio Proyek (≥ 3)', 'ok' => $totalProjects >= 3],
            ['label' => 'Mitra & Klien Strategis', 'ok' => $stats['partners'] >= 3],
            ['label' => 'Link Media Sosial (IG/LI/FB)', 'ok' => ! empty($settings['social_instagram_url']) && ! empty($settings['social_linkedin_url'])],
            ['label' => 'Sertifikasi & Standar Mutu', 'ok' => $stats['certifications'] >= 3],
        ];
        $readinessPassed = collect($readinessChecks)->where('ok', true)->count();
        $readinessPercent = (int) round(($readinessPassed / count($readinessChecks)) * 100);

        $recentInquiries = ContactInquiry::with('service')
            ->latest()
            ->take(5)
            ->get();

        $recentProjects = Project::with('category')
            ->withCount('images')
            ->latest('updated_at')
            ->take(4)
            ->get();

        $recentArticles = Article::with('category')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'projectCategories',
            'articleCategories',
            'topArticles',
            'inquiryBreakdown',
            'readinessChecks',
            'readinessPercent',
            'settings',
            'recentInquiries',
            'recentProjects',
            'recentArticles',
        ));
    }
}
