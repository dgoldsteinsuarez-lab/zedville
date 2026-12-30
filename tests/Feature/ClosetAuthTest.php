<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The closet's older catalogue is the same for every school, and its addresses have no middleware of the Admin: the controller
 * itself leaves it to the Owner (Daniel, 2026-12-30). An account without a role (0), which used to open the Admin, opens nothing.
 */
class ClosetAuthTest extends TestCase
{
    use RefreshDatabase;

    private function add(int $role)
    {
        return $this->actingAs(User::factory()->create(['role' => $role]))->postJson('/closet/catalog', [
            'name' => 'Test Item',
            'category' => 'tech',
            'icon' => '📱',
            'priceZeds' => 100,
            'lifespanYears' => 3,
        ]);
    }

    public function test_the_owner_writes_the_closet_catalogue(): void
    {
        $this->add(User::ROLE_OWNER)->assertStatus(201);
    }

    public function test_nobody_else_writes_it(): void
    {
        foreach ([0, User::ROLE_SCHOOL_ADMIN, User::ROLE_TUTOR, User::ROLE_STUDENT, User::ROLE_SUPER_ADMIN] as $role) {
            $this->add($role)->assertStatus(403);
        }
    }
}
