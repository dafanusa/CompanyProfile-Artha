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
        $this->withSession(['locale' => 'id'])->get(route('careers.index'))
            ->assertSeeInOrder(['<img src="'.$url.'"', 'aria-haspopup="dialog"', 'Lihat Poster', '<dialog', '<h3', 'Teknisi'], false)
            ->assertDontSee('href="'.$url.'"', false)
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
            'data-career-pdf="'.$url.'"', 'career-pdf-scroll', 'Lihat PDF', '<dialog', 'data-career-pdf="'.$url.'"',
            '<h3', 'Teknisi', 'Workshop', 'Timika',
            'Persyaratan Berkas Lamaran', 'Surat lamaran kerja', 'Merawat peralatan workshop.',
            'Lihat Detail', 'Lamar Posisi Ini',
        ], false)->assertDontSee('href="'.$url.'"', false);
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

    public function test_admin_can_publish_a_standalone_pdf_without_any_job_details(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
        $this->get(route('admin.careers.create'))->assertSeeText('Hanya poster/PDF');
        $this->post(route('admin.careers.store'), [
            'file_only' => '1',
            'attachment' => UploadedFile::fake()->create('We Are Hiring.pdf', 51200, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.careers.create'));

        $announcement = Career::sole();
        $this->assertTrue($announcement->isFileOnly());
        $this->assertTrue($announcement->is_active);
        $this->assertSame('', $announcement->department);
        $this->get(route('admin.careers.edit', $announcement))->assertForbidden();

        auth()->logout();
        $this->withSession(['locale' => 'id'])->get(route('careers.index'))->assertOk()
            ->assertSee('data-career-pdf="'.route('careers.attachment', $announcement).'"', false)
            ->assertDontSeeText('Semua Divisi')
            ->assertDontSeeText('Saat ini belum ada posisi spesifik')
            ->assertDontSeeText('Lamar Posisi Ini')
            ->assertDontSee('name="career_id"', false)
            ->assertSee('name="position_title"', false);
        $this->post(route('careers.apply'), ['career_id' => $announcement->id])->assertSessionHasErrors('career_id');
    }

    public function test_file_only_posts_require_an_attachment_and_can_be_replaced_or_hidden(): void
    {
        $store = route('admin.careers.store');
        $this->post($store, ['file_only' => '1'])->assertSessionHasErrors('attachment')
            ->assertSessionDoesntHaveErrors(['title', 'department', 'location', 'employment_type']);
        $this->post($store, ['file_only' => '0', 'attachment' => UploadedFile::fake()->image('poster.png')])
            ->assertSessionHasErrors(['title', 'department', 'location', 'employment_type']);
        $this->assertDatabaseCount('careers', 0);

        $this->post($store, ['attachment' => UploadedFile::fake()->image('poster.jpg')])->assertSessionHasNoErrors();
        $announcement = Career::sole();
        $poster = $announcement->attachment_path;
        $url = route('careers.attachment', $announcement);
        $edit = route('admin.careers.update', $announcement);
        $this->get(route('admin.careers.index'))->assertOk()->assertSeeText('Poster lowongan #'.$announcement->id);
        $this->get(route('admin.careers.edit', $announcement))->assertOk()->assertDontSee('name="remove_attachment"', false);
        $this->put($edit, ['remove_attachment' => '1'])->assertSessionHasErrors('remove_attachment');
        Storage::disk('local')->assertExists($poster);

        $this->post($store, self::POSITION)->assertSessionHasNoErrors();
        $this->get(route('careers.index'))->assertOk()
            ->assertSeeInOrder(['<img src="'.$url.'"', '<h3', 'Teknisi'], false)
            ->assertDontSee('<option value="'.$announcement->id.'">', false);
        $this->put($edit, [
            'attachment' => UploadedFile::fake()->create('notice.pdf', 1, 'application/pdf'),
            'is_active' => '0',
        ])->assertSessionHasNoErrors();
        $this->assertTrue($announcement->refresh()->hasPdfAttachment());
        Storage::disk('local')->assertMissing($poster);
        $this->get(route('careers.index'))->assertDontSee($url);
    }
}
