<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Models\Courrier;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    // TES create
    public function test_can_create_courrier(): void
    {
        $payload = [
            'name' => 'John Doe',
            'level' => 3,
            'email' => 'john@example.com',
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ];

        $response = $this->postJson('/api/courriers', $payload);

        $response
            ->assertStatus(201)
            ->assertJson([
                'message' => 'Courrier created successfully',
            ]);

        $this->assertDatabaseHas('courriers', [
            'name' => 'John Doe',
            'level' => 3,
            'email' => 'john@example.com',
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ]);
    }

    // update
    public function test_can_update_courrier(): void
    {
        $courrier = Courrier::create([
            'name' => 'Old Name',
            'level' => 1,
            'email' => 'old@example.com',
            'phone' => '0811111111',
            'address' => 'Old Address',
        ]);

        $payload = [
            'name' => 'New Name',
            'level' => 5,
            'email' => 'new@example.com',
            'phone' => '0899999999',
            'address' => 'New Address',
        ];

        $response = $this->putJson(
            "/api/courriers/{$courrier->id}",
            $payload
        );

        $response
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Courrier updated successfully',
            ]);

        $this->assertDatabaseHas('courriers', [
            'id' => $courrier->id,
            'name' => 'New Name',
            'level' => 5,
            'email' => 'new@example.com',
            'phone' => '0899999999',
            'address' => 'New Address',
        ]);

        $this->assertDatabaseMissing('courriers', [
            'id' => $courrier->id,
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '0811111111',
            'address' => 'Old Address',
        ]);
    }

    // Tes destroy
    public function test_can_delete_courrier(): void
    {
        $courrier = Courrier::create([
            'name' => 'Delete Courrier',
            'level' => 2,
            'email' => 'delete@example.com',
            'phone' => '0822222222',
            'address' => 'Jakarta',
        ]);

        $response = $this->deleteJson(
            "/api/courriers/{$courrier->id}"
        );

        $response
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Courrier deleted successfully',
            ]);

        $this->assertDatabaseMissing('courriers', [
            'id' => $courrier->id,
        ]);
    }
}
