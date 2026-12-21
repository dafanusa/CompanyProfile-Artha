<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareerAttachmentTest extends TestCase
{
    use RefreshDatabase;

    private const POSITION = [
        'title' => 'Teknisi',
        'department' => 'Workshop',
        'employment_type' => 'Full-Time',
        'location' => 'Timika',
        'is_active' => '1',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
    }

    public function test_admin_can_publish_a_poster_replace_it_with_an_inline_pdf_and_clear_it(): void
    {
        $this->get(route('admin.careers.create'))->assertOk()
            ->assertSeeText('maksimal 50 MB')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="attachment"', false);

        $this->post(route('admin.careers.store'), self::POSITION + [
            'attachment' => UploadedFile::fake()->image('poster.png', 200, 300)->size(50 * 1024),
        ])->assertSessionHasNoErrors();
        $job = Career::sole();
        $poster = $job->attachment_path;
        $url = route('careers.attachment', $job);
        $edit = route('admin.careers.update', $job);
        $disk = Storage::disk('local');
        $disk->assertExists($poster);
        $this->get(route('careers.index'))->assertSeeInOrder(['<img src="'.$url.'"', '<h3', 'Teknisi'], false)
            ->assertDontSee('data-career-pdf');
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/webp');

        $this->put($edit, self::POSITION)->assertSessionHasNoErrors();
        $this->assertSame($poster, $job->refresh()->attachment_path);
        $this->put($edit, self::POSITION + [
            'attachment' => UploadedFile::fake()->create('info.pdf', 50 * 1024, 'application/pdf'),
            'application_documents_text' => 'Surat lamaran kerja',
            'summary' => 'Merawat peralatan workshop.',
            'requirements_text' => 'Pengalaman dua tahun',
        ])->assertSessionHasNoErrors();
        $pdf = $job->refresh()->attachment_path;
        $disk->assertMissing($poster)->assertExists($pdf);
        $this->get(route('admin.careers.edit', $job))->assertSee('Lihat PDF saat ini')->assertSeeText('maksimal 50 MB');
        $this->withSession(['locale' => 'id'])->get(route('careers.index'))->assertSeeInOrder([
            'data-career-pdf="'.$url.'"', '<h3', 'Teknisi', 'Workshop', 'Timika',
            'Persyaratan Berkas Lamaran', 'Surat lamaran kerja', 'Merawat peralatan workshop.',
            'Lihat Detail', 'Lamar Posisi Ini',
        ], false);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="teknisi.pdf"');

        $this->put($edit, self::POSITION + ['remove_attachment' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($job->refresh()->attachment_path);
        $disk->assertMissing($pdf);
        $this->get($url)->assertNotFound();
        $this->get(route('careers.index'))->assertDontSee($url);
    }

    public function test_invalid_replacements_leave_original_file_intact_and_deleting_job_removes_it(): void
    {
        $this->post(route('admin.careers.store'), self::POSITION + [
            'attachment' => UploadedFile::fake()->image('poster.jpg'),
        ])->assertSessionHasNoErrors();
        $job = Career::sole();
        $path = $job->attachment_path;
        $oversized = UploadedFile::fake()->create('large.pdf', 0, 'application/pdf');
        $oversized->sizeToReport = 50 * 1024 * 1024 + 1;
        $this->put(route('admin.careers.update', $job), self::POSITION + [
            'attachment' => $oversized,
        ])->assertSessionHasErrors(['attachment' => 'Ukuran poster atau PDF maksimal 50 MB.']);

        foreach ([
            UploadedFile::fake()->create('fake.pdf', 1, 'text/html'),
            UploadedFile::fake()->create('broken.jpg', 1, 'image/jpeg'),
        ] as $file) {
            $this->put(route('admin.careers.update', $job), self::POSITION + [
                'attachment' => $file,
            ])->assertSessionHasErrors('attachment');
        }
        $this->assertSame($path, $job->refresh()->attachment_path);
        Storage::disk('local')->assertExists($path);
        $this->delete(route('admin.careers.destroy', $job))->assertRedirect(route('admin.careers.index'));
        Storage::disk('local')->assertMissing($path);
    }

    public function test_visitors_can_only_read_attachments_of_active_jobs(): void
    {
        $this->post(route('admin.careers.store'), self::POSITION + [
            'attachment' => UploadedFile::fake()->image('poster.jpg'),
        ])->assertSessionHasNoErrors();
        $job = Career::sole();
        $url = route('careers.attachment', $job);
        $admin = auth()->user();
        auth()->logout();
        $this->get($url)->assertOk();
        $job->update(['is_active' => false]);
        $this->get($url)->assertNotFound();
        $this->get(route('careers.index'))->assertDontSee($url);
        $this->actingAs($admin)->get($url)->assertOk();
    }
}
