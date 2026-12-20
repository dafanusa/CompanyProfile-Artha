<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]));
    }

    private function project(): Project
    {
        $category = ProjectCategory::create(['name' => 'Test', 'slug' => 'test']);

        return Project::create([
            'project_category_id' => $category->id,
            'title' => 'Proyek Uji',
            'slug' => 'proyek-uji',
            'short_description' => 'Uji',
            'status' => 'ongoing',
        ]);
    }

    public function test_edit_form_shows_selected_cover_without_asking_for_another_upload(): void
    {
        $project = $this->project();
        $edit = route('admin.projects.edit', $project);
        $this->get(route('admin.projects.create'))->assertOk()
            ->assertSeeText('Foto pertama (opsional)')->assertSee('name="featured_image"', false);
        $this->get($edit)->assertOk()->assertDontSee('name="featured_image"', false)
            ->assertSeeText('Foto pertama otomatis menjadi cover.');

        foreach (['first.jpg', 'second.jpg'] as $name) {
            $this->post(route('admin.projects.images.store', $project), [
                'image' => UploadedFile::fake()->image($name),
            ])->assertSessionHasNoErrors();
        }
        [$first, $second] = $project->images;
        $this->get($edit)->assertOk()
            ->assertSee('src="'.asset($first->image_path).'" alt="Cover proyek saat ini"', false);
        $this->patch(route('admin.projects.images.cover', [$project, $second]))->assertRedirect($edit);

        $page = $this->get($edit)->assertOk()
            ->assertSee('src="'.asset($second->image_path).'" alt="Cover proyek saat ini"', false)
            ->assertDontSee('name="featured_image"', false)
            ->assertSee('href="#galeri-proyek"', false)
            ->assertSee('Mengunggah foto')
            ->assertSeeText('Tambah Foto')->assertSeeText('Ganti Foto')->assertSeeText('Jadikan Cover');
        $this->assertSame(1, substr_count($page->getContent(), 'function basicAdminPhoto('));
        $this->assertSame(3, substr_count($page->getContent(), 'handleFile($event, true)'));
        foreach (['tambah-foto' => 'Tambah Foto', "ganti-foto-{$first->id}" => 'Ganti Foto', "ganti-foto-{$second->id}" => 'Ganti Foto'] as $id => $label) {
            $this->assertMatchesRegularExpression('~<label for="'.$id.'"[^>]*>\s*<svg\b.*?</svg>\s*'.$label.'\s*</label>~s', $page->getContent());
            $page->assertSee('id="'.$id.'" type="file"', false);
        }
        $this->put(route('admin.projects.update', $project), [
            ...$project->only('title', 'project_category_id', 'status'),
            'short_description' => 'Ringkasan baru',
        ])->assertSessionHasNoErrors()->assertRedirect($edit);
        $this->assertSame($second->image_path, $project->fresh()->featured_image);
        $this->assertSame($second->id, $project->images()->where('is_cover', true)->sole()->id);
        $this->assertSame(2, $project->images()->count());
    }

    public function test_admin_can_add_and_replace_a_gallery_photo_at_the_size_limit(): void
    {
        $project = $this->project();
        $edit = route('admin.projects.edit', $project);
        $this->get($edit)->assertOk()->assertSee('100 MB')->assertSee('.heic')->assertSee('data-max-edge="2560"', false);

        $this->post(route('admin.projects.images.store', $project), [
            'image' => UploadedFile::fake()->image('foto.jfif', 3200, 800)->size(102400),
        ])->assertSessionHasNoErrors()->assertRedirect($edit);

        $photo = $project->images()->sole();
        $this->assertSame($photo->image_path, $project->fresh()->featured_image);
        $this->assertStringEndsWith('.webp', $photo->image_path);
        $disk = Storage::disk('public');
        $original = Str::after($photo->image_path, 'storage/');
        $info = getimagesizefromstring($disk->get($original));
        $this->assertSame([2560, 640, IMAGETYPE_WEBP], array_slice($info, 0, 3));

        $url = route('admin.projects.images.replace', [$project, $photo]);
        $this->from($edit)->patch($url, [
            'image' => UploadedFile::fake()->image('large.jpg')->size(102401),
        ])->assertSessionHasErrors(['image' => 'Ukuran foto maksimal 100 MB.']);
        $this->patch($url, [
            'image' => UploadedFile::fake()->createWithContent('fake.png', 'not an image'),
        ])->assertSessionHasErrors('image');
        $disk->assertExists($original);
        $this->assertSame($photo->image_path, $photo->fresh()->image_path);

        $this->patch($url, [
            'image' => UploadedFile::fake()->image('new.png', 50, 100),
        ])->assertSessionHasNoErrors()->assertRedirect($edit);
        $disk->assertMissing($original);
        $path = $photo->fresh()->image_path;
        $this->assertSame($path, $project->fresh()->featured_image);
        $info = getimagesizefromstring($disk->get(Str::after($path, 'storage/')));
        $this->assertSame([50, 100, IMAGETYPE_WEBP], array_slice($info, 0, 3));
    }

    public function test_replacing_the_first_photo_preserves_a_separate_gallery_cover(): void
    {
        $project = $this->project();
        $url = route('admin.projects.images.store', $project);
        foreach (['first.jpg', 'cover.jpg'] as $name) {
            $this->post($url, ['image' => UploadedFile::fake()->image($name)])->assertSessionHasNoErrors();
        }
        [$first, $cover] = $project->images;
        $coverUrl = route('admin.projects.images.cover', [$project, $cover]);
        $this->patch($coverUrl)->assertRedirect();
        $this->patch(route('admin.projects.images.replace', [$project, $first]), [
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])->assertSessionHasNoErrors();

        $disk = Storage::disk('public');
        $disk->assertExists(Str::after($cover->image_path, 'storage/'));
        $disk->assertMissing(Str::after($first->image_path, 'storage/'));
        $this->assertTrue($cover->fresh()->is_cover);
        $this->assertFalse($first->fresh()->is_cover);
        $this->assertSame($cover->image_path, $project->fresh()->featured_image);

        $this->put(route('admin.projects.update', $project), [
            ...$project->only('title', 'project_category_id', 'short_description', 'status'),
            'featured_image' => UploadedFile::fake()->image('thumbnail.jpg'),
        ])->assertSessionHasNoErrors();
        $disk->assertExists(Str::after($cover->image_path, 'storage/'));
        $this->assertSame($project->fresh()->featured_image, $first->fresh()->image_path);
    }

    public function test_chosen_cover_is_first_on_all_public_pages_without_reordering_the_admin_gallery(): void
    {
        $project = $this->project();
        $paths = [];
        foreach (range(1, 6) as $number) {
            $paths[] = $path = "storage/projects/photo-{$number}.webp";
            $project->images()->create([
                'image_path' => $path,
                'sort_order' => $number,
                'is_cover' => $number === 1,
            ]);
        }
        $project->update(['featured_image' => $paths[0], 'is_featured' => true]);
        $photos = $project->images;
        foreach ([3, 5] as $index) {
            $this->patch(route('admin.projects.images.cover', [$project, $photos[$index]]))
                ->assertRedirect(route('admin.projects.edit', $project));
            $this->assertSame($paths[$index], $project->fresh()->featured_image);
            $this->assertSame($paths, $project->images()->pluck('image_path')->all());
            $this->assertSame($paths[$index], $project->images()->where('is_cover', true)->sole()->image_path);

            foreach ([route('home'), route('projects.index'), route('projects.show', $project)] as $url) {
                $this->get($url)->assertOk()->assertSeeInOrder([
                    'src="'.asset($paths[$index]).'"',
                    'src="'.asset($paths[0]).'"',
                    'src="'.asset($paths[1]).'"',
                ], false);
            }
        }

        $this->delete(route('admin.projects.images.destroy', [$project, $photos[5]]))->assertRedirect();
        $this->assertSame($paths[0], $project->fresh()->featured_image);
        $this->get(route('projects.show', $project))->assertOk()->assertDontSee('photo-6.webp');
    }

    public function test_only_the_summary_is_editable_and_visible_and_legacy_text_is_preserved(): void
    {
        $project = $this->project();
        $project->update([
            'description' => 'Deskripsi tersimpan lama',
            'scope_highlights' => ['Catatan pencapaian lama'],
        ]);
        foreach ([route('admin.projects.create'), route('admin.projects.edit', $project)] as $url) {
            $this->get($url)->assertOk()->assertSee('name="short_description"', false)
                ->assertDontSee('name="description"', false)->assertDontSee('scope_highlights_text')
                ->assertDontSeeText('Deskripsi Lengkap')->assertDontSeeText('Highlight Pencapaian');
        }

        $this->put(route('admin.projects.update', $project), [
            ...$project->only('title', 'project_category_id', 'status'),
            'short_description' => 'Ringkasan yang diperbarui',
            'description' => 'Tidak disimpan',
            'scope_highlights_text' => 'Tidak disimpan',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $project->refresh();
        $this->assertSame('Deskripsi tersimpan lama', $project->description);
        $this->assertSame(['Catatan pencapaian lama'], $project->scope_highlights);
        $this->get(route('projects.show', $project))->assertOk()->assertSeeText('Ringkasan yang diperbarui')
            ->assertDontSee('Deskripsi tersimpan lama')->assertDontSee('Catatan pencapaian lama')
            ->assertDontSeeText('Highlight Pencapaian');
        $this->getJson(route('admin.translations.index', 'projects'))->assertOk()
            ->assertDontSee('Deskripsi tersimpan lama')->assertDontSee('Catatan pencapaian lama');
    }

    public static function formats(): array
    {
        return [['jpeg'], ['png'], ['bmp'], ['gif'], ['webp']];
    }

    #[DataProvider('formats')]
    public function test_thumbnail_is_converted_and_synced_to_the_gallery(string $format): void
    {
        $project = $this->project();
        $this->put(route('admin.projects.update', $project), [
            ...$project->only('title', 'project_category_id', 'short_description', 'status'),
            'featured_image' => UploadedFile::fake()->image('foto.'.$format)->size(20480),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $path = $project->fresh()->featured_image;
        $this->assertStringEndsWith('.webp', $path);
        $this->assertSame($path, $project->images()->sole()->image_path);
        Storage::disk('public')->assertExists(Str::after($path, 'storage/'));
    }

    public function test_settings_keep_logo_transparency_and_do_not_convert_the_pdf(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]));
        foreach (['company_logo' => 'image', 'hero_background_image' => 'image', 'company_profile_pdf' => 'file'] as $key => $type) {
            WebsiteSetting::create(['key' => $key, 'label' => $key, 'type' => $type, 'group' => 'general']);
        }
        $logo = imagecreatetruecolor(8, 8);
        imagealphablending($logo, false);
        imagesavealpha($logo, true);
        imagefill($logo, 0, 0, imagecolorallocatealpha($logo, 0, 0, 0, 127));
        ob_start();
        imagepng($logo);
        $png = ob_get_clean();

        $this->put(route('admin.settings.update'), ['files' => [
            'company_logo' => UploadedFile::fake()->createWithContent('logo.png', $png),
            'hero_background_image' => UploadedFile::fake()->image('hero.jpg')->size(102400),
            'company_profile_pdf' => UploadedFile::fake()->createWithContent('profile.pdf', '%PDF-1.4'),
        ]])->assertSessionHasNoErrors()->assertRedirect();

        $settings = WebsiteSetting::pluck('value', 'key');
        $this->assertStringEndsWith('.webp', $settings['hero_background_image']);
        $this->assertStringEndsWith('.webp', $settings['company_logo']);
        $this->assertNotSame($settings['hero_background_image'], $settings['company_logo']);
        $disk = Storage::disk('public');
        $image = imagecreatefromstring($disk->get(Str::after($settings['company_logo'], 'storage/')));
        $this->assertSame(127, imagecolorat($image, 0, 0) >> 24);
        $this->assertSame('%PDF-1.4', $disk->get(Str::after($settings['company_profile_pdf'], 'storage/')));
    }
}
