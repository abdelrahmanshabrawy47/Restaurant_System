<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_is_public_and_displays_the_menu_heading(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Restaurant Menu');
    }

    public function test_management_pages_redirect_guests_to_login(): void
    {
        $this->get(route('categories.index'))->assertRedirect(route('login'));
        $this->get(route('meals.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_a_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Starters',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Starters']);
    }

    public function test_category_validation_errors_are_returned(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('categories.index'))
            ->post(route('categories.store'), ['name' => '']);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHasErrors('name');
    }

    public function test_authenticated_user_can_create_a_meal(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Main Courses']);

        $response = $this->actingAs($user)->post(route('meals.store'), [
            'name' => 'Grilled Chicken',
            'price' => 12.50,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('meals.index'));
        $this->assertDatabaseHas('meals', [
            'name' => 'Grilled Chicken',
            'price' => 12.50,
            'category_id' => $category->id,
        ]);
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
