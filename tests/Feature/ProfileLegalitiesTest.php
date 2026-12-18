<?php

namespace Tests\Feature;

use App\Models\CompanyProfileTab;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Support\CompanyLegalities;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileLegalitiesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        WebsiteSetting::clearCache();
    }

    protected function tearDown(): void
    {
        WebsiteSetting::clearCache();
        parent::tearDown();
    }

    public function test_legal_information_follows_structure_in_both_languages(): void
    {
        foreach (['sejarah' => 'Sejarah', 'visi-misi' => 'Visi-Misi', 'struktur' => 'Struktur'] as $slug => $label) {
            CompanyProfileTab::create([
                'slug' => $slug, 'tab_label' => $label, 'title' => $label, 'narrative' => 'Profil',
            ]);
        }

        foreach (['id' => 'Legalitas Perusahaan', 'en' => 'Company Legal Information'] as $locale => $title) {
            $this->withSession(['locale' => $locale])->get(route('profile.index'))
                ->assertOk()
                ->assertSeeInOrder([
                    'aria-controls="profile-panel-sejarah"',
                    'aria-controls="profile-panel-visi-misi"',
                    'aria-controls="profile-panel-struktur"',
                    'aria-controls="profile-panel-legalitas"',
                ], false)
                ->assertSeeTextInOrder([
                    $title, 'Notaris PUSPO ADI Cahyono, SH., M.Kn', 'Notaris AJI SUSANTO, S.H., M.KN',
                    'AHU-AH.01.09-0365633 TAHUN 2025', '510/054-DPMPTSP/PB/2026', '1276000122694',
                    '050/SIUJK/DPMPSP/2026', '474.4/002/DW/2026', '74.277.430.0-953.000',
                ]);
        }
    }

    public function test_super_admin_can_add_edit_reorder_and_remove_legal_documents(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
        $index = route('admin.legalities.index');
        $this->get($index)->assertOk()->assertSeeText('Legalitas Perusahaan')
            ->assertSeeText('Tambah dokumen')->assertViewHas('legalities', fn ($rows) => count($rows) === 8);
        $rows = [
            ['label' => 'Izin Lokasi Usaha', 'value' => '001/TEST/2026'],
            ['label' => 'NIB', 'value' => '000042'],
            ['label' => 'Akte Pendirian', 'value' => 'Notaris A & B'],
        ];
        $this->put(route('admin.legalities.update'), ['legalities' => $rows])
            ->assertRedirect($index)->assertSessionHasNoErrors();
        $this->get($index)->assertViewHas('legalities', $rows);
        $this->get(route('profile.index', ['tab' => 'legalitas']))->assertOk()
            ->assertSeeTextInOrder(['Izin Lokasi Usaha', '001/TEST/2026', 'NIB', '000042', 'Akte Pendirian', 'Notaris A & B'])
            ->assertDontSeeText('050/SIUJK/DPMPSP/2026');

        $key = hash('sha256', 'Izin Lokasi Usaha');
        $url = route('admin.translations.index', 'legalities');
        $this->getJson($url)->assertExactJson([$key => 'Izin Lokasi Usaha']);
        $this->postJson($url, ['translations' => [$key => 'Business Location Permit']])->assertJson(['saved' => 1]);
        $this->withSession(['locale' => 'en'])->get(route('profile.index'))
            ->assertSeeTextInOrder(['Business Location Permit', '001/TEST/2026', 'NIB', '000042', 'Deed of Establishment', 'Notaris A & B']);

        $this->put(route('admin.settings.update'), ['settings' => [CompanyLegalities::KEY => 'invalid']]);
        $this->assertSame($rows, CompanyLegalities::rows());
        $this->put(route('admin.legalities.update'), ['clear_all' => '1'])->assertRedirect($index);
        $this->get(route('profile.index'))->assertOk()->assertDontSee('profile-panel-legalitas');
        $this->get($index)->assertViewHas('legalities', []);
    }

    public function test_invalid_input_and_restricted_admin_cannot_replace_the_legalities(): void
    {
        $index = route('admin.legalities.index');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
        $this->from($index)->put($index, ['legalities' => [['label' => 'NIB', 'value' => ' ']]])
            ->assertRedirect($index)->assertSessionHasErrors('legalities.0.value');
        $this->put($index, [])->assertSessionHasErrors('legalities');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
        $this->get($index)->assertForbidden();
        $this->put($index, ['clear_all' => '1'])->assertForbidden();
        $this->getJson(route('admin.translations.index', 'legalities'))->assertForbidden();
        $this->assertDatabaseMissing('website_settings', ['key' => CompanyLegalities::KEY]);
    }
}
