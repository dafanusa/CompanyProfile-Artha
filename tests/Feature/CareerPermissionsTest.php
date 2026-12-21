<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareerPermissionsTest extends TestCase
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
    }

    public function test_admin_can_only_add_jobs_even_when_they_created_the_job(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
        $create = route('admin.careers.create');
        $this->get($create)->assertOk()
            ->assertSee('href="'.$create.'"', false)
            ->assertSee('name="attachment"', false)
            ->assertDontSee('href="'.route('admin.careers.index').'"', false);

        $this->post(route('admin.careers.store'), self::POSITION + [
            'attachment' => UploadedFile::fake()->image('poster.png'),
        ])->assertRedirect($create)->assertSessionHas('success');

        $job = Career::sole();
        Storage::disk('local')->assertExists($job->attachment_path);
        $application = $this->applyTo($job);
        $this->get(route('admin.careers.index'))->assertForbidden();
        $this->get(route('admin.careers.edit', $job))->assertForbidden();
        $this->put(route('admin.careers.update', $job), ['title' => 'Diubah'] + self::POSITION)->assertForbidden();
        $this->patch(route('admin.careers.update', $job), self::POSITION)->assertForbidden();
        $this->delete(route('admin.careers.destroy', $job))->assertForbidden();
        $this->patch(route('admin.careers.applications.update', $application), ['status' => 'rejected'])->assertForbidden();
        $this->delete(route('admin.careers.applications.destroy', $application))->assertForbidden();
        $this->assertSame('Teknisi', $job->refresh()->title);
        $this->assertSame('new', $application->refresh()->status);
    }

    public function test_super_admin_retains_full_access_to_jobs_and_applications(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
        $index = route('admin.careers.index');
        $this->post(route('admin.careers.store'), self::POSITION)->assertRedirect($index);
        $job = Career::sole();
        $application = $this->applyTo($job);
        $this->get($index)->assertOk()->assertSeeText($application->full_name)
            ->assertSee(route('admin.careers.edit', $job));
        $this->get(route('admin.careers.edit', $job))->assertOk();
        $this->put(route('admin.careers.update', $job), ['title' => 'Teknisi Senior'] + self::POSITION)
            ->assertRedirect($index);
        $this->assertSame('Teknisi Senior', $job->refresh()->title);
        $this->patch(route('admin.careers.applications.update', $application), ['status' => 'reviewed'])->assertRedirect();
        $this->assertSame('reviewed', $application->refresh()->status);
        $this->delete(route('admin.careers.applications.destroy', $application))->assertRedirect();
        $this->assertModelMissing($application);
        $this->delete(route('admin.careers.destroy', $job))->assertRedirect($index);
        $this->assertModelMissing($job);
    }

    private function applyTo(Career $job): CareerApplication
    {
        return $job->applications()->create([
            'position_title' => $job->title,
            'full_name' => 'Pelamar Uji',
            'phone' => '08123456789',
            'email' => 'pelamar@example.test',
            'experience_summary' => 'Perawatan mesin',
        ]);
    }
}
