<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Support\CompanyLegalities;
use App\Support\CompanyProfilePdf;
use Database\Seeders\CompanyContentSeeder;
use Database\Seeders\WebsiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class CompanyProfilePdfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['cache.stores.file.driver' => 'array']);
        WebsiteSetting::clearCache();
    }

    protected function tearDown(): void
    {
        WebsiteSetting::clearCache();
        parent::tearDown();
    }

    public function test_missing_dompdf_serves_a_current_summary_on_both_urls_without_caching_it_as_the_full_pdf(): void
    {
        $this->freezeTime();
        $profile = new class extends CompanyProfilePdf
        {
            public static function rendererAvailable(): bool
            {
                return false;
            }
        };
        $this->app->instance(CompanyProfilePdf::class, $profile);
        $category = ProjectCategory::create(['name' => 'Sipil', 'slug' => 'sipil']);
        foreach (range(1, 8) as $number) {
            $project = Project::create([
                'title' => "Proyek ($number)", 'slug' => "proyek-$number",
                'project_category_id' => $category->id,
                'short_description' => 'Gedung', 'is_active' => $number !== 8,
                'featured_image' => $number === 7 ? 'images/team/irfandy-rahman.jpg' : null,
            ]);
        }

        $pdf = $this->get(route('profile.pdf'))->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')->getContent();
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringEndsWith("%%EOF\n", $pdf);
        $this->assertStringContainsString('/Subtype /Image', $pdf);
        $this->assertStringContainsString('Proyek \(7\)', $pdf);
        $this->assertStringContainsString('Proyek \(2\)', $pdf);
        $this->assertStringNotContainsString('Proyek \(1\)', $pdf);
        $this->assertStringNotContainsString('Proyek \(8\)', $pdf);
        $this->assertStringNotContainsString('Dompdf', $pdf);
        $this->assertStringContainsString('PDF ringkas aktif', $profile->diagnosis());
        $this->assertFalse(cache()->store('file')->has('company-profile.pdf'));

        $project->update(['title' => 'Baru diterbitkan', 'is_active' => true]);
        $this->get('/docs/'.CompanyProfilePdf::FILENAME)->assertOk()->assertSee('Baru diterbitkan');
    }

    public function test_download_shows_six_most_recent_active_projects_even_when_not_featured(): void
    {
        $this->freezeTime();
        $category = ProjectCategory::create(['name' => 'Sipil', 'slug' => 'sipil']);
        foreach (range(1, 8) as $number) {
            $projects[$number] = Project::create([
                'title' => "Proyek $number",
                'slug' => "proyek-$number",
                'project_category_id' => $category->id,
                'short_description' => 'Pembangunan gedung',
                'sort_order' => $number,
                'is_active' => $number !== 8,
                'is_featured' => false,
            ]);
        }

        View::composer('pdf.company-profile', function ($view) use (&$titles) {
            $titles = $view->getData()['projects']->pluck('title')->all();
        });

        $response = $this->get(route('profile.pdf'))->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="'.CompanyProfilePdf::FILENAME.'"');
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertSame(['Proyek 7', 'Proyek 6', 'Proyek 5', 'Proyek 4', 'Proyek 3', 'Proyek 2'], $titles);
        $this->assertSame($response->getContent(), $this->get('/docs/'.CompanyProfilePdf::FILENAME)->assertOk()->getContent());

        $this->travel(1)->minute();
        $projects[1]->update(['title' => 'Pembaruan proyek', 'sort_order' => 999]);
        $projects[7]->update(['is_active' => false]);
        $projects[6]->delete();

        $updated = $this->get(route('profile.pdf'))->assertOk();
        $this->assertSame(['Pembaruan proyek', 'Proyek 5', 'Proyek 4', 'Proyek 3', 'Proyek 2'], $titles);
        $this->assertNotSame($response->getContent(), $updated->getContent());
    }

    public function test_download_rebuilds_for_legalities_settings_and_replaced_cover_at_the_same_path(): void
    {
        $disk = Storage::fake('public');
        $disk->put('projects/cover.jpg', file_get_contents(public_path('images/team/irfandy-rahman.jpg')));
        $project = Project::create([
            'title' => 'Gudang',
            'slug' => 'gudang',
            'project_category_id' => ProjectCategory::create(['name' => 'Baja', 'slug' => 'baja'])->id,
            'short_description' => 'Konstruksi baja',
        ]);
        $project->images()->create(['image_path' => 'storage/projects/cover.jpg', 'is_cover' => true]);

        $url = route('profile.pdf');
        $original = $this->get($url)->assertOk()->getContent();
        $disk->put('projects/cover.jpg', file_get_contents(public_path('images/team/yahya-nusa.jpg')));
        $updated = $this->get($url)->assertOk()->getContent();
        $this->assertNotSame($original, $updated);

        CompanyLegalities::save([['label' => 'Izin Usaha', 'value' => 'ABP-2026']]);
        $legal = $this->get($url)->assertOk()->getContent();
        $this->assertNotSame($updated, $legal);
        CompanyLegalities::save([]);
        $cleared = $this->get($url)->assertOk()->getContent();
        $this->assertNotSame($legal, $cleared);

        WebsiteSetting::create(['key' => 'contact_phone', 'label' => 'Kontak', 'value' => '081200001234']);
        $this->assertNotSame($cleared, $this->get($url)->assertOk()->getContent());
    }

    public function test_public_and_admin_buttons_ignore_old_uploaded_pdf(): void
    {
        WebsiteSetting::create([
            'key' => 'company_profile_pdf', 'label' => 'Company Profile', 'type' => 'file',
            'value' => 'storage/documents/old.pdf',
        ]);
        $this->get(route('profile.index'))->assertOk()
            ->assertSee(route('profile.pdf'))->assertDontSee('storage/documents/old.pdf');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
        $this->get(route('admin.settings.index'))->assertOk()
            ->assertSee(route('profile.pdf'))->assertSeeText('Salinan manual (opsional)');
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee(route('profile.pdf'))->assertDontSee('storage/documents/old.pdf');
    }

    public function test_command_and_download_follow_the_same_active_website_sections(): void
    {
        $this->seed([WebsiteSettingSeeder::class, CompanyContentSeeder::class]);
        $this->artisan('compro:generate-pdf')->expectsOutput('PDF utama siap.')->assertSuccessful();

        $url = route('profile.pdf');
        $original = $this->get($url)->assertOk()->getContent();
        $service = Service::create([
            'title' => 'Layanan tambahan', 'slug' => 'layanan-tambahan',
            'short_description' => 'Ringkasan', 'description' => 'Deskripsi layanan',
            'sort_order' => 999, 'is_active' => false,
        ]);
        $this->assertSame($original, $this->get($url)->assertOk()->getContent());

        $service->update(['is_active' => true]);
        $this->assertNotSame($original, $this->get($url)->assertOk()->getContent());
    }
}
