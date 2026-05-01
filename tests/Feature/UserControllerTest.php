<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_all_users()
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /** @test */
    public function it_creates_user()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => '123456'
        ];

        $response = $this->postJson('/api/users', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'name' => 'John Doe',
                     'email' => 'john@example.com'
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com'
        ]);
    }

    /** @test */
    public function it_fails_validation_when_invalid_data()
    {
        $response = $this->postJson('/api/users', [
            'email' => 'invalid-email'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function it_can_show_user()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $user->id,
                     'email' => $user->email
                 ]);
    }

    /** @test */
    public function it_returns_404_if_user_not_found()
    {
        $response = $this->getJson('/api/users/999');

        $response->assertStatus(404);
    }

    /** @test */
    public function it_can_update_user_without_password()
    {
        $user = User::factory()->create([
            'password' => bcrypt('oldpassword')
        ]);

        $response = $this->putJson("/api/users/{$user->id}", [
            'name' => 'Updated Name'
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'name' => 'Updated Name'
                 ]);

        // Password should NOT change
        $this->assertTrue(
            password_verify('oldpassword', $user->fresh()->password)
        );
    }

    /** @test */
    public function it_can_update_user_with_password()
    {
        $user = User::factory()->create();

        $response = $this->putJson("/api/users/{$user->id}", [
            'password' => 'newpassword'
        ]);

        $response->assertStatus(200);

        $this->assertTrue(
            password_verify('newpassword', $user->fresh()->password)
        );
    }

    /** @test */
    public function it_validates_unique_email_on_update()
    {
        $user1 = User::factory()->create(['email' => 'a@test.com']);
        $user2 = User::factory()->create(['email' => 'b@test.com']);

        $response = $this->putJson("/api/users/{$user2->id}", [
            'email' => 'a@test.com'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function it_can_soft_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(204);

        $this->assertSoftDeleted('users', [
            'id' => $user->id
        ]);
    }
}
