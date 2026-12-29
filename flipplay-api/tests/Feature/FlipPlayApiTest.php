<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function loginAs(string $email): string
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => $email,
            'password' => 'password123',
        ]);

        return $response->json('token');
    }

    public function test_can_register_login_me_and_logout(): void
    {
        // Register
        $reg = $this->postJson('/api/auth/register', [
            'name' => 'New Creator',
            'email' => 'newcreator@flipplay.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'creator',
        ]);
        $reg->assertStatus(201)->assertJsonPath('user.role', 'creator');

        // Login
        $login = $this->postJson('/api/auth/login', [
            'email' => 'newcreator@flipplay.local',
            'password' => 'password123',
        ]);
        $login->assertStatus(200)->assertJsonStructure(['token']);
        $token = $login->json('token');

        // Me
        $me = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me');
        $me->assertStatus(200)->assertJsonPath('user.email', 'newcreator@flipplay.local');

        // Logout
        $logout = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/auth/logout');
        $logout->assertStatus(200);
    }

    public function test_protected_route_requires_authentication(): void
    {
        $this->getJson('/api/auth/me')->assertStatus(401);
        $this->postJson('/api/creator/media', [])->assertStatus(401);
    }

    public function test_user_role_cannot_access_creator_studio(): void
    {
        $token = $this->loginAs('siti@flipplay.local'); // role: user

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/creator/media', [
                'title' => 'Unauthorized Movie',
                'type' => 'Movie',
                'genre' => 'Action',
            ]);

        $response->assertStatus(403);
    }

    public function test_creator_can_store_media_with_cover_upload(): void
    {
        Storage::fake('public');
        $token = $this->loginAs('budi@flipplay.local'); // role: creator

        $file = UploadedFile::fake()->image('matrix_cover.jpg');

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/creator/media', [
                'title' => 'The Matrix',
                'type' => 'Movie',
                'genre' => 'Cyberpunk / Action',
                'release_year' => 1999,
                'duration_minutes' => 136,
                'rating' => 8.7,
                'cover' => $file,
            ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'The Matrix');

        $coverPath = $response->json('data.cover_path');
        $this->assertNotNull($coverPath);
        Storage::disk('public')->assertExists($coverPath);
    }

    public function test_public_can_list_and_show_media(): void
    {
        $this->getJson('/api/media?search=Inception')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Inception');

        $media = Media::where('title', 'Inception')->first();
        $this->getJson("/api/media/{$media->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Inception');
    }

    public function test_cannot_store_duplicate_media_title(): void
    {
        $token = $this->loginAs('budi@flipplay.local');

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/creator/media', [
                'title' => 'Inception',
                'type' => 'Movie',
                'genre' => 'Sci-Fi',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['title']]);
    }

    public function test_creator_can_update_and_delete_media(): void
    {
        $token = $this->loginAs('budi@flipplay.local');
        $media = Media::where('title', 'Inception')->first();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/creator/media/{$media->id}", [
                'genre' => 'Sci-Fi / Mind-Bender',
                'rating' => 9.2,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.rating', 9.2);

        $mediaToDelete = Media::where('title', 'The Joe Rogan Experience')->first();
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/creator/media/{$mediaToDelete->id}")
            ->assertStatus(200);
    }

    public function test_authenticated_user_can_manage_collection(): void
    {
        $token = $this->loginAs('demo@flipplay.local');
        $user = User::where('email', 'demo@flipplay.local')->first();
        $media = Media::where('title', 'Inception')->first();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/users/{$user->id}/collection", [
                'media_id' => $media->id,
                'status' => 'plan_to_watch',
                'notes' => 'Rekomendasi dari teman',
                'personal_rating' => 9,
            ])
            ->assertStatus(201);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/users/{$user->id}/collection")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data.collection');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/users/{$user->id}/collection/{$media->id}")
            ->assertStatus(200);
    }

    public function test_creator_cannot_access_user_collection(): void
    {
        $token = $this->loginAs('budi@flipplay.local'); // role: creator
        $creator = User::where('email', 'budi@flipplay.local')->first();
        $media = Media::where('title', 'Inception')->first();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/users/{$creator->id}/collection", [
                'media_id' => $media->id,
                'status' => 'watching',
            ])
            ->assertStatus(403);
    }
}
