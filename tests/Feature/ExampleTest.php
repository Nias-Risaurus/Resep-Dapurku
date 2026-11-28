<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_returns_a_successful_response(): void
    {
        $user = User::factory()->create();
        Post::create([
            'user_id' => $user->id,
            'title' => 'Rendang Daging Minang',
            'category' => 'Makanan Berat',
            'description' => 'Rendang empuk khas Sumatra Barat.',
            'content' => 'Rendang empuk khas Sumatra Barat.',
            'ingredients' => '1 kg daging sapi',
            'steps' => '1. Masak santan dan bumbu.',
            'cooking_time' => 180,
            'difficulty' => 'Sulit',
            'servings' => 6,
            'image' => '/images/recipes/rendang.jpg',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Landing')
            ->has('recipes', 1)
            ->has('spotlightPosts', 1)
            ->has('categorySummaries', 1)
            ->where('stats.totalPosts', 1)
            ->where('stats.totalCategories', 1)
        );
    }

    public function test_public_can_view_recipes_index(): void
    {
        $response = $this->get('/posts?category=Jajanan&q=klepon');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Post/Index')
            ->has('posts')
            ->has('categories')
            ->has('stats')
            ->where('filters.category', 'Jajanan')
            ->where('filters.q', 'klepon')
        );
    }

    public function test_authenticated_dashboard_redirects_to_recipes_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('posts.index'));
    }
}
