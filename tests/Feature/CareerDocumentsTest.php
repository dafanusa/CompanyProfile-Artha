<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CareerDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private const POSITION = [
        'title' => 'Teknisi',
        'department' => 'Workshop',
        'employment_type' => 'Full-Time',
        'location' => 'Timika',
        'summary' => 'Merawat peralatan workshop.',
        'is_active' => '1',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
    }

    public function test_super_admin_can_publish_a_document_list_above_the_summary(): void
    {
        $this->get(route('admin.careers.create'))->assertOk()
            ->assertSeeInOrder(['Persyaratan Berkas Lamaran', 'Ringkasan Pekerjaan', 'Kualifikasi'])
            ->assertDontSee('responsibilities_text');

        $this->post(route('admin.careers.store'), self::POSITION + [
            'application_documents_text' => " CV terbaru \r\n\r\n Surat lamaran kerja ",
            'requirements_text' => 'Pengalaman di bengkel',
        ])->assertRedirect(route('admin.careers.index'));

        $career = Career::sole();
        $this->assertSame(['CV terbaru', 'Surat lamaran kerja'], $career->application_documents);
        $this->get(route('admin.careers.edit', $career))->assertOk()
            ->assertSee("CV terbaru\nSurat lamaran kerja")
            ->assertDontSee('Tanggung Jawab Utama');

        $this->withSession(['locale' => 'id'])->get(route('careers.index'))->assertOk()
            ->assertSee('expandedId: null', false)
            ->assertSee('aria-controls="qualifications-'.$career->id.'"', false)
            ->assertSeeTextInOrder([
                'Persyaratan Berkas Lamaran', 'CV terbaru', 'Surat lamaran kerja',
                self::POSITION['summary'], 'Pengalaman di bengkel',
                'Posisi yang Dilamar', 'Persyaratan Berkas Lamaran', 'CV terbaru',
            ])
            ->assertDontSee('Tanggung Jawab Utama');

        $this->withSession(['locale' => 'en'])->get(route('careers.index'))->assertOk()
            ->assertSeeTextInOrder(['Required Application Documents', 'Up-to-date CV', 'Cover letter'])
            ->assertDontSee('Key Responsibilities');
    }

    public function test_editing_a_legacy_position_preserves_old_data_and_allows_clearing_documents(): void
    {
        $career = Career::create(self::POSITION + ['slug' => 'teknisi']);
        $legacy = json_encode(['Tugas lama']);
        DB::table('careers')->where('id', $career->id)->update(['responsibilities' => $legacy]);

        $this->get(route('careers.index'))->assertOk()
            ->assertDontSee('Tugas lama')
            ->assertDontSee('Persyaratan Berkas Lamaran');

        $this->put(route('admin.careers.update', $career), self::POSITION + [
            'application_documents_text' => 'Portofolio',
        ])->assertRedirect(route('admin.careers.index'));
        $this->assertSame(['Portofolio'], $career->refresh()->application_documents);

        $this->put(route('admin.careers.update', $career), self::POSITION + [
            'application_documents_text' => '',
        ])->assertRedirect(route('admin.careers.index'));
        $this->assertSame([], $career->refresh()->application_documents);
        $this->assertSame($legacy, $career->getRawOriginal('responsibilities'));
        $this->get(route('careers.index'))->assertOk()
            ->assertDontSee('Persyaratan Berkas Lamaran')
            ->assertDontSee('Portofolio')
            ->assertDontSee('aria-controls="qualifications-', false);
    }
}
