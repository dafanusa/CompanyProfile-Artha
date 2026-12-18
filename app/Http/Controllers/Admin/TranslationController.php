<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models;
use App\Support\CompanyLegalities;
use App\Support\LocaleTranslator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class TranslationController extends Controller
{
    // Only public copy. Keep names of people, credentials, form submissions and files out.
    private const SOURCES = [
        'careers' => [Models\Career::class => ['title', 'department', 'employment_type', 'location', 'experience_level', 'application_documents', 'summary', 'requirements']],
        'services' => [Models\Service::class => ['title', 'category_label', 'short_description', 'description', 'scope_of_work', 'technical_standards']],
        'projects' => [Models\Project::class => ['title', 'location', 'short_description', 'description', 'scope_highlights']],
        'equipments' => [Models\Equipment::class => ['name', 'category', 'capacity_spec', 'condition_status', 'description']],
        'articles' => [Models\Article::class => ['title', 'content']],
        'categories' => [Models\ArticleCategory::class => ['name'], Models\ProjectCategory::class => ['name']],
        'profile-tabs' => [Models\CompanyProfileTab::class => ['tab_label', 'highlight_metric', 'highlight_subtitle', 'title', 'narrative', 'achievements', 'quote_caption']],
        'certifications' => [Models\Certification::class => ['name', 'issuer', 'description']],
        'team-members' => [Models\TeamMember::class => ['position', 'bio']],
        'testimonials' => [Models\Testimonial::class => ['client_position', 'quote']],
        'faqs' => [Models\Faq::class => ['category', 'question', 'answer']],
        'hse-activities' => [Models\HseActivity::class => ['title', 'badge_label', 'description', 'location']],
        'partners' => [Models\ClientPartner::class => ['sector', 'divisions']],
        'settings' => [],
        'legalities' => [],
    ];

    public function index(Request $request, string $module): JsonResponse
    {
        return response()->json($this->pending($request, $module))->header('Cache-Control', 'no-store');
    }

    public function store(Request $request, string $module): JsonResponse
    {
        $data = $request->validate([
            'translations' => ['required', 'array', 'max:30'],
            'translations.*' => ['required', 'string', 'max:30000'],
        ]);

        // Recheck the source after translation. Ignore deleted, edited or already handled text.
        $pending = $this->pending($request, $module);
        $translations = array_intersect_key($data['translations'], $pending);
        foreach ($translations as $key => $value) {
            abort_unless(Storage::disk('local')->put(LocaleTranslator::path($key), $value), 500);
        }

        return response()->json(['saved' => count($translations)]);
    }

    private function pending(Request $request, string $module): array
    {
        abort_unless(isset(self::SOURCES[$module]) && $request->user()->canAccessAdminModule($module), 403);
        $pending = [];
        $collect = static function (string $key, string $text) use (&$pending) {
            if (count($pending) < 30) {
                $pending[$key] = $text;
            }
        };

        foreach ($this->texts($module) as $text) {
            if (is_string($text) && trim($text) !== '') {
                LocaleTranslator::english($text, $collect);
            }
            if (count($pending) >= 30) {
                break;
            }
        }

        return $pending;
    }

    private function texts(string $module): iterable
    {
        foreach (self::SOURCES[$module] as $model => $fields) {
            $query = $model === Models\Article::class ? $model::published() : $model::active();
            foreach ($query->select($fields)->latest('updated_at')->orderByDesc('id')->cursor() as $record) {
                yield from Arr::flatten($record->only($fields));
            }
        }

        if ($module === 'legalities') {
            yield from array_column(CompanyLegalities::rows(), 'label');
        }

        if ($module === 'settings') {
            $settings = Models\WebsiteSetting::getAllKeyed();
            yield from Arr::only($settings, [
                'hero_badge', 'hero_headline', 'hero_subheadline', 'hero_primary_cta_text', 'hero_secondary_cta_text',
                'certifications_eyebrow', 'certifications_title', 'certifications_description', 'company_video_title',
                'services_cta_title', 'services_cta_subtitle', 'services_cta_button', 'faq_help_title', 'faq_help_description',
                'k3l_badge', 'k3l_title', 'k3l_description', 'k3l_quote', 'k3l_quote_subtext', 'operational_region',
                'office_address', 'footer_description', 'footer_copyright', 'footer_sbu_badge',
                'topbar_certification_badge', 'whatsapp_prefill_message',
            ]);
            foreach (['hero_feature_cards', 'kpi_stats', 'workshop_equipments'] as $key) {
                foreach ((array) ($settings[$key] ?? []) as $row) {
                    yield from Arr::only((array) $row, ['title', 'description', 'label', 'sublabel', 'name', 'capacity']);
                }
            }
        }
    }
}
