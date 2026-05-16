<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    private function activeUser(UserRole $role = UserRole::USER): User
    {
        return User::create([
            'name' => 'U',
            'email' => $role->value . '@example.com',
            'password' => 'secret',
            'role' => $role,
            'status' => UserStatus::ACTIVE,
        ]);
    }

    public function test_listing_items_requires_auth(): void
    {
        $this->getJson('/api/v1/items')->assertStatus(401);
    }

    public function test_authenticated_user_can_list_items(): void
    {
        Sanctum::actingAs($this->activeUser());

        Item::create([
            'name' => 'Sample',
            'description' => 'Desc',
            'file_name' => 'sample.png',
            'content_type' => 'image/png',
            'file_path' => 'sample.png',
            'file_size' => 100,
        ]);

        $this->getJson('/api/v1/items')
            ->assertOk()
            ->assertJsonPath('0.name', 'Sample');
    }

    public function test_non_admin_cannot_delete_item(): void
    {
        Sanctum::actingAs($this->activeUser(UserRole::USER));

        $item = Item::create([
            'name' => 'Sample',
            'description' => 'Desc',
            'file_name' => 'sample.png',
            'content_type' => 'image/png',
            'file_path' => 'sample.png',
            'file_size' => 100,
        ]);

        $this->deleteJson('/api/v1/items/admin/' . $item->uid)->assertStatus(403);
    }

    public function test_admin_can_delete_item(): void
    {
        Sanctum::actingAs($this->activeUser(UserRole::ADMIN));

        $item = Item::create([
            'name' => 'Sample',
            'description' => 'Desc',
            'file_name' => 'sample.png',
            'content_type' => 'image/png',
            'file_path' => 'sample.png',
            'file_size' => 100,
        ]);

        $this->deleteJson('/api/v1/items/admin/' . $item->uid)->assertOk();
        $this->assertDatabaseMissing('items', ['uid' => $item->uid]);
    }
}
