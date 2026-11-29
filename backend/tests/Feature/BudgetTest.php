<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_put_budget_with_invalid_data_returns_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/budgets', ['category' => 'Makan', 'month' => '2026-11', 'limit_amount' => 0])->assertStatus(422);
        $this->putJson('/api/budgets', ['category' => 'Tidak-ada', 'month' => '2026-11', 'limit_amount' => 500000])->assertStatus(422);
        $this->putJson('/api/budgets', ['category' => 'Makan', 'month' => '11-2026', 'limit_amount' => 500000])->assertStatus(422);
    }
    
    public function test_put_twice_updates_existing_budget_not_duplicate(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $payload = ['category' => 'Makan', 'month' => '2026-11', 'limit_amount' => 500000];

        $this->putJson('/api/budgets', $payload)->assertStatus(201);
        $this->putJson('/api/budgets', [...$payload, 'limit_amount' => 750000])->assertStatus(200);

        $this->assertSame(1, $user->budgets()->count());
        $this->assertSame(750000, $user->budgets()->first()->limit_amount);
    }
}