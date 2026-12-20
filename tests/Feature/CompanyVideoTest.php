<?php

namespace Tests\Feature;

use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyVideoTest extends TestCase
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

    public function test_home_and_all_menu_banners_use_the_same_two_clips(): void
    {
        foreach (['home', 'profile.index', 'services.index', 'equipments.index', 'projects.index',
            'hse.index', 'articles.index', 'careers.index', 'contact.index'] as $route) {
            $response = $this->get(route($route))->assertOk()
                ->assertSeeInOrder(['data-cut-at="35"', ab_video_url('videos/video artha.mp4'), ab_video_url('videos/Video Artha 2.mp4')], false);

            $this->assertSame(2, substr_count($response->getContent(), '<video '), $route);
            if ($route === 'home') {
                $response->assertSee('id="ab-hero-photo"', false)->assertDontSee('data-video-sound aria-pressed', false);
            } else {
                $response->assertSee('data-video-sound aria-pressed="false"', false)->assertDontSee('id="ab-hero-photo"', false);
            }
        }
    }

    public function test_missing_first_clip_leaves_the_second_clip_without_the_time_limit(): void
    {
        WebsiteSetting::create(['key' => 'company_video_path', 'label' => 'Video', 'value' => 'videos/missing.mp4']);

        foreach (['home', 'projects.index'] as $route) {
            $this->get(route($route))->assertOk()
                ->assertSee(ab_video_url('videos/Video Artha 2.mp4'), false)
                ->assertDontSee('data-cut-at="35"', false);
        }
    }
}
