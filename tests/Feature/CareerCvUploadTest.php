<?php

namespace Tests\Feature;

use App\Services\GoogleDriveUploader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareerCvUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_cv_upload_accepts_ten_megabytes_and_rejects_one_extra_byte(): void
    {
        Mail::fake();
        Storage::fake('public');
        $this->mock(GoogleDriveUploader::class)->shouldReceive('upload')->once()->andReturnNull();
        $this->withoutVite();
        $this->withSession(['locale' => 'en'])->get(route('careers.index'))->assertSeeText('Max 10 MB');
        $this->withSession(['locale' => 'id'])->get(route('careers.index'))->assertSeeText('Maks. 10 MB');

        $application = [
            'position_title' => 'Teknisi',
            'full_name' => 'Pelamar Uji',
            'phone' => '081234567890',
            'email' => 'pelamar@example.com',
            'experience_summary' => 'Teknisi workshop',
        ];
        $pdf = str_pad("%PDF-1.4\n", 10 * 1024 * 1024, ' ');

        $this->post(route('careers.apply'), $application + [
            'cv' => UploadedFile::fake()->createWithContent('cv.pdf', $pdf),
        ])->assertSessionHasNoErrors()->assertSessionHas('career_success');

        $this->post(route('careers.apply'), $application + [
            'cv' => UploadedFile::fake()->createWithContent('large.pdf', $pdf.' '),
        ])->assertSessionHasErrors(['cv' => 'Ukuran file CV maksimal 10 MB.']);

        $this->assertDatabaseCount('career_applications', 1);
        $files = Storage::disk('public')->files('cv');
        $this->assertCount(1, $files);
        $this->assertSame(10 * 1024 * 1024, Storage::disk('public')->size($files[0]));
        Storage::disk('public')->delete($files[0]);
    }
}
