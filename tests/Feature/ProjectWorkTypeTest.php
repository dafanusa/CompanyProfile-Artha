<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectWorkTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
    }

    public function test_admin_can_choose_and_change_the_work_type_on_public_cards(): void
    {
        $this->get(route('admin.projects.create'))->assertOk()
            ->assertSee('value="project" selected', false)
            ->assertSeeTextInOrder(['Jenis Pekerjaan', 'Proyek', 'Renovasi', 'Pemeliharaan']);

        $data = [
            'project_category_id' => ProjectCategory::create(['name' => 'Gedung', 'slug' => 'gedung'])->id,
            'title' => 'Kantor Utama',
            'short_description' => 'Pekerjaan gedung kantor',
            'status' => 'completed',
            'is_featured' => 1,
        ];
        $this->post(route('admin.projects.store'), $data + ['work_type' => 'renovation'])
            ->assertSessionHasNoErrors()->assertRedirect();

        $project = Project::sole();
        $this->assertSame('renovation', $project->work_type);
        $this->get(route('admin.projects.edit', $project))->assertOk()
            ->assertSee('value="renovation" selected', false);
        $this->withSession(['locale' => 'id'])->get(route('projects.index'))->assertOk()
            ->assertSee('background-color: #fef08a')
            ->assertSeeTextInOrder(['Gedung', 'Renovasi', 'Selesai', 'Kantor Utama']);

        $this->put(route('admin.projects.update', $project), $data + ['work_type' => 'maintenance'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('maintenance', $project->fresh()->work_type);
        $this->get(route('admin.projects.index'))->assertOk()
            ->assertSee('background-color: #fee2e2')->assertSeeText('Pemeliharaan');
        foreach (['home', 'projects.index'] as $route) {
            $this->withSession(['locale' => 'id'])->get(route($route))->assertOk()
                ->assertSeeTextInOrder(['Gedung', 'Pemeliharaan', 'Selesai', 'Kantor Utama']);
            $this->withSession(['locale' => 'en'])->get(route($route))->assertOk()
                ->assertSee('background-color: #fee2e2')
                ->assertSeeTextInOrder(['Maintenance', 'Completed', 'Kantor Utama']);
        }
    }

    public function test_work_type_defaults_to_project_and_rejects_unknown_values(): void
    {
        $data = [
            'project_category_id' => ProjectCategory::create(['name' => 'Jalan', 'slug' => 'jalan'])->id,
            'title' => 'Jalan Utama',
            'short_description' => 'Pembangunan jalan',
            'status' => 'ongoing',
        ];
        $this->post(route('admin.projects.store'), $data)->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertSame('project', $project->work_type);
        $this->get(route('projects.index'))->assertOk()->assertSee('background-color: #eff6ff');
        $this->put(route('admin.projects.update', $project), $data + ['work_type' => 'other'])
            ->assertSessionHasErrors('work_type');
        $this->assertSame('project', $project->fresh()->work_type);
    }
}
