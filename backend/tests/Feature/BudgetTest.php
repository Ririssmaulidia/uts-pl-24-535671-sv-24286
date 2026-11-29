<?php

namespace Tests\Feature;

use App\Models\Expense;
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

    public function test_status_ignores_other_months_and_other_users(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Sanctum::actingAs($user);

        $user->budgets()->create(['category' => 'Makan', 'month' => '2026-11', 'limit_amount' => 100000]);

        Expense::factory()->create(['user_id' => $user->id, 'category' => 'Makan', 'amount' => 30000, 'spent_on' => '2026-11-03']);
        Expense::factory()->create(['user_id' => $user->id, 'category' => 'Makan', 'amount' => 20000, 'spent_on' => '2026-11-30']);
        Expense::factory()->create(['user_id' => $user->id, 'category' => 'Makan', 'amount' => 99999, 'spent_on' => '2026-10-31']);
        Expense::factory()->create(['user_id' => $other->id, 'category' => 'Makan', 'amount' => 77777, 'spent_on' => '2026-11-10']);

        $this->getJson('/api/budgets/2026-11')
            ->assertOk()
            ->assertJsonPath('data.0.spent', 50000)
            ->assertJsonPath('data.0.remaining', 50000)
            ->assertJsonPath('data.0.status', 'ok');
    }

    public function test_exceeded_budget_keeps_expense_and_reports_negative_remaining(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $user->budgets()->create(['category' => 'Makan', 'month' => '2026-11', 'limit_amount' => 100000]);

        $this->postJson('/api/expenses', [
            'title' => 'Makan besar', 'amount' => 150000, 'category' => 'Makan',
            'spent_on' => '2026-11-05', 'note' => null,
        ])->assertStatus(201);

        $this->getJson('/api/budgets/2026-11')
            ->assertOk()
            ->assertJsonPath('data.0.status', 'exceeded')
            ->assertJsonPath('data.0.remaining', -50000);
    }

    public function test_budget_status_without_token_returns_401(): void
    {
        $this->getJson('/api/budgets/2026-11')->assertStatus(401);
    }
}