<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HseCertificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_hse_reflects_changes_to_certifications_in_all_categories(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));

        foreach (['mutu', 'k3', 'kompetensi', 'badan_usaha', 'mutu'] as $index => $category) {
            $this->post(route('admin.certifications.store'), [
                'name' => "Sertifikat uji $index",
                'category' => $category,
                'sort_order' => 5 - $index,
                'is_active' => '1',
            ])->assertRedirect(route('admin.certifications.index'));
        }

        $this->get(route('hse.index'))->assertOk()->assertSeeTextInOrder([
            'Sertifikat uji 4', 'Sertifikat uji 3', 'Sertifikat uji 2',
            'Sertifikat uji 1', 'Sertifikat uji 0',
        ]);

        $sbu = Certification::where('category', 'badan_usaha')->sole();
        $this->get(route('admin.certifications.edit', $sbu))->assertOk()
            ->assertSeeInOrder(['name="is_active" value="0"', 'name="is_active" value="1"'], false);

        $changes = ['name' => 'SBU diperbarui', 'category' => 'badan_usaha', 'sort_order' => 0];
        $this->put(route('admin.certifications.update', $sbu), $changes + ['is_active' => '1'])
            ->assertRedirect(route('admin.certifications.index'));
        $this->get(route('hse.index'))->assertOk()
            ->assertSeeTextInOrder(['SBU diperbarui', 'Sertifikat uji 4'])
            ->assertDontSee('Sertifikat uji 3');

        $this->put(route('admin.certifications.update', $sbu), $changes + ['is_active' => '0'])
            ->assertRedirect(route('admin.certifications.index'));
        $this->delete(route('admin.certifications.destroy', Certification::where('category', 'kompetensi')->sole()))
            ->assertRedirect(route('admin.certifications.index'));

        $this->get(route('hse.index'))->assertOk()
            ->assertDontSee('SBU diperbarui')
            ->assertDontSee('Sertifikat uji 2')
            ->assertSeeText('Sertifikat uji 4');
    }
}
