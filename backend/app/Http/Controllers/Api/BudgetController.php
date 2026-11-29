<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function upsert(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(Expense::CATEGORIES)],
            'month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'limit_amount' => ['required', 'integer', 'min:1'],
        ]);

        $budget = $request->user()->budgets()->updateOrCreate(
            ['category' => $data['category'], 'month' => $data['month']],
            ['limit_amount' => $data['limit_amount']],
        );

        return response()->json(['data' => $budget], $budget->wasRecentlyCreated ? 201 : 200);
    }
}