<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_all_posts_with_author()
    {
        Post::factory()->count(3)->create();

        $response = $this->getJson('/api/posts');

        $response->assertStatus(200)
                 ->assertJsonCount(3)
                 ->assertJsonStructure([
                     '*' => ['id', 'title', 'content', 'author']
                 ]);
    }

    /** @test */
    public function it_creates_post_successfully()
    {
        $user = User::factory()->create();

        $data = [
            'title' => 'Test title',
            'content' => 'Test content',
            'author_id' => $user->id
        ];

        $response = $this->postJson('/api/posts', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'title' => 'Test title',
                     'author_id' => $user->id
                 ]);

        $this->assertDatabaseHas('posts', $data);
    }

    /** @test */
    public function it_fails_when_validation_errors()
    {
        $response = $this->postJson('/api/posts', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'title',
                     'content',
                     'author_id'
                 ]);
    }

    /** @test */
    public function it_fails_if_author_not_exists()
    {
        $data = [
            'title' => 'Test',
            'content' => 'Test content',
            'author_id' => 999
        ];

        $response = $this->postJson('/api/posts', $data);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['author_id']);
    }

    /** @test */
    public function it_can_show_post()
    {
        $post = Post::factory()->create();

        $response = $this->getJson("/api/posts/{$post->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $post->id,
                     'title' => $post->title
                 ]);
    }

    /** @test */
    public function it_returns_404_if_post_not_found()
    {
        $response = $this->getJson('/api/posts/999');

        $response->assertStatus(404);
    }

    /** @test */
    public function it_can_update_post()
    {
        $post = Post::factory()->create();

        $data = [
            'title' => 'Updated title',
            'content' => 'Updated content',
            'author_id' => $post->author_id
        ];

        $response = $this->putJson("/api/posts/{$post->id}", $data);

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'title' => 'Updated title'
                 ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated title'
        ]);
    }

    /** @test */
    public function it_can_soft_delete_post()
    {
        $post = Post::factory()->create();

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(204);

        $this->assertSoftDeleted('posts', [
            'id' => $post->id
        ]);
    }
}
