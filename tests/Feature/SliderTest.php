<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Slide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SliderTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_only_visible_slides_and_brands_in_order(): void
    {
        Slide::create(['title' => 'Second slide', 'sort_order' => 2]);
        Slide::create(['title' => 'First slide', 'sort_order' => 1]);
        Slide::create(['title' => 'Hidden slide', 'status' => false]);
        Brand::create(['title' => 'Shown brand']);
        Brand::create(['title' => 'Hidden brand', 'status' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['First slide', 'Second slide', 'Shown brand'])
            ->assertDontSee('Hidden slide')
            ->assertDontSee('Hidden brand');
    }

    public function test_home_falls_back_to_default_banner_without_slides(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('assets/banner1.jpeg')
            ->assertDontSee('brand-logo-content');
    }

    public function test_admin_can_open_both_slider_pages(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get('/admin/slides')->assertOk();
        $this->actingAs($admin)->get('/admin/brands')->assertOk();
    }
}
