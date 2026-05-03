<?php

namespace Tests\Feature\Api;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BlogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_access_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'access_token',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_user_can_login_and_receive_access_token(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'accessToken',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_authorized_user_can_create_post(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', [
            'title' => 'My title',
            'text' => 'My text',
        ]);

        $response->assertCreated()
            ->assertJsonPath('title', 'My title');
    }

    public function test_posts_list_supports_sorting_and_limit_offset(): void
    {
        $user = User::factory()->create();

        Post::query()->create([
            'user_id' => $user->id,
            'title' => 'B title',
            'text' => 'text',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        Post::query()->create([
            'user_id' => $user->id,
            'title' => 'A title',
            'text' => 'text',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->getJson('/api/posts?sort_by=title&sort_direction=asc&limit=1&offset=0');

        $response->assertOk()
            ->assertJsonPath('pagination.limit', '1')
            ->assertJsonPath('data.0.title', 'A title');
    }

    public function test_authorized_user_can_get_only_own_posts(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        Post::query()->create([
            'user_id' => $owner->id,
            'title' => 'Owner post',
            'text' => 'text',
        ]);

        Post::query()->create([
            'user_id' => $other->id,
            'title' => 'Other post',
            'text' => 'text',
        ]);

        Sanctum::actingAs($owner);

        $response = $this->getJson('/api/posts/my');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Owner post');
    }
}
