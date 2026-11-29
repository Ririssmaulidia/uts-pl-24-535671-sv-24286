<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Carbon;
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

    public function show(Request $request, string $month): JsonResponse
    {
        validator(['month' => $month], [
            'month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ])->validate();

        $user = $request->user();
        $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $spentByCategory = $user->expenses()
            ->whereBetween('spent_on', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $data = $user->budgets()
            ->where('month', $month)
            ->orderBy('category')
            ->get()
            ->map(function ($budget) use ($spentByCategory) {
                $spent = (int) ($spentByCategory[$budget->category] ?? 0);

                return [
                    'category' => $budget->category,
                    'month' => $budget->month,
                    'limit_amount' => $budget->limit_amount,
                    'spent' => $spent,
                    'remaining' => $budget->limit_amount - $spent,
                    'status' => $spent > $budget->limit_amount ? 'exceeded' : 'ok',
                ];
            });

        return response()->json(['data' => $data]);
    }
}