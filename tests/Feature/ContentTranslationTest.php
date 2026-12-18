<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Support\LocaleTranslator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentTranslationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
    }

    public function test_language_switch_uses_saved_translations_for_new_career_content(): void
    {
        $job = [
            'title' => 'Admin HRD & IR',
            'department' => 'HRD & IR',
            'location' => 'Timika',
            'employment_type' => 'Full-Time',
            'experience_level' => 'Min. 7 Tahun',
            'application_documents_text' => "- Surat lamaran kerja.\n- Surat izin dari pengawas.",
            'summary' => "- Mengelola database dan dokumen administrasi karyawan.\r\n- Memeriksa laporan harian teknisi.",
            'requirements_text' => '1. Menguasai pengelolaan arsip digital.',
            'is_active' => true,
        ];
        $this->post(route('admin.careers.store'), $job)->assertRedirect(route('admin.careers.index'));
        $this->get(route('admin.careers.index'))->assertOk()->assertSee('id="ab-translation"', false);
        $url = route('admin.translations.index', 'careers');
        $pending = $this->getJson($url)->assertOk()->json();
        $this->assertNotContains('Surat lamaran kerja.', $pending);
        $translations = [];
        foreach ([
            'Surat izin dari pengawas.' => 'Permission letter from the supervisor.',
            'Memeriksa laporan harian teknisi.' => 'Review daily technician reports.',
            'Menguasai pengelolaan arsip digital.' => 'Proficient in digital records management.',
        ] as $source => $english) {
            $key = hash('sha256', $source);
            $this->assertSame($source, $pending[$key]);
            $translations[$key] = $english;
        }
        $this->postJson($url, ['translations' => $translations])->assertOk()->assertJson(['saved' => 3]);

        $this->from(route('home'))->get(route('locale.switch', 'en'))->assertRedirect(route('home'));
        $this->get(route('careers.index'))->assertOk()
            ->assertSeeText('Cover letter.')->assertSeeText('Min. 7 Years')
            ->assertSeeText('Manage employee records and administrative documents.')
            ->assertSeeTextInOrder(array_values($translations))
            ->assertDontSeeText('Surat izin dari pengawas.');
        $this->get(route('locale.switch', 'id'));
        $this->get(route('careers.index'))->assertOk()->assertSeeText('Surat izin dari pengawas.')
            ->assertSeeText('Memeriksa laporan harian teknisi.')->assertDontSeeText('Review daily technician reports.');

        $job['summary'] = 'Menyusun jadwal teknisi.';
        $this->put(route('admin.careers.update', Career::firstOrFail()), $job)->assertSessionHasNoErrors();
        $pending = $this->getJson($url)->assertOk()->json();
        $this->assertContains($job['summary'], $pending);
        $this->assertNotContains('Surat izin dari pengawas.', $pending);
        $this->postJson($url, ['translations' => $translations])->assertJson(['saved' => 0]);
    }

    public function test_new_home_button_text_follows_the_visitor_language(): void
    {
        $text = 'Jelajahi layanan terbaru kami';
        $key = hash('sha256', $text);
        WebsiteSetting::updateOrCreate(['key' => 'hero_primary_cta_text'], ['label' => 'CTA', 'value' => $text]);
        $url = route('admin.translations.index', 'settings');
        $this->getJson($url)->assertOk()->assertJson([$key => $text]);
        $this->postJson($url, ['translations' => [$key => 'Explore our latest services']])
            ->assertOk()->assertJson(['saved' => 1]);

        auth()->logout();
        $this->get(route('home'))->assertOk()->assertSee(route('locale.switch', 'en'))->assertSeeText($text);
        $this->get(route('locale.switch', 'en'))->assertRedirect(route('home'));
        $this->get(route('home'))->assertOk()->assertSeeText('Explore our latest services')->assertDontSeeText($text);
        $this->get(route('locale.switch', 'id'))->assertRedirect(route('home'));
        $this->get(route('home'))->assertOk()->assertSeeText($text);
        WebsiteSetting::clearCache();
    }

    public function test_only_allowed_public_modules_and_active_sources_are_eligible(): void
    {
        Career::create([
            'slug' => 'internal', 'title' => 'Draf rahasia', 'department' => 'HR',
            'employment_type' => 'Full-Time', 'location' => 'Timika', 'is_active' => false,
        ]);
        foreach (['careers', 'services', 'projects', 'equipments', 'articles', 'categories', 'profile-tabs',
            'certifications', 'team-members', 'testimonials', 'faqs', 'hse-activities', 'partners', 'settings'] as $module) {
            $this->getJson(route('admin.translations.index', $module))->assertOk()->assertDontSee('Draf rahasia');
        }
        $key = hash('sha256', 'Draf rahasia');
        $this->postJson(route('admin.translations.store', 'careers'), ['translations' => [$key => 'Draft']])
            ->assertJson(['saved' => 0]);
        Storage::disk('local')->assertMissing(LocaleTranslator::path($key));
        $this->getJson(route('admin.translations.index', 'inquiries'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
        $this->getJson(route('admin.translations.index', 'careers'))->assertForbidden();
        $this->getJson(route('admin.translations.index', 'services'))->assertOk();
    }
}
