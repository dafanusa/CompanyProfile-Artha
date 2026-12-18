<?php

namespace Tests\Feature;

use App\Models\CompanyProfileTab;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileLegalitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_information_follows_structure_in_both_languages(): void
    {
        $this->withoutVite();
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
}
