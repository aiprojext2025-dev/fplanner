<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BudgetRequest;
use App\Http\Resources\BudgetResource;
use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BudgetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $month = $request->get('month', now()->startOfMonth()->format('Y-m-d'));

        return BudgetResource::collection(
            Budget::with('category')
                ->where('month', $month)
                ->get()
        );
    }

    public function store(BudgetRequest $request): JsonResponse
    {
        $budget = Budget::updateOrCreate(
            [
                'category_id' => $request->category_id,
                'month' => $request->month,
            ],
            ['amount' => $request->amount]
        );
        $budget->load('category');
        return (new BudgetResource($budget))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Budget $budget): BudgetResource
    {
        $budget->load('category');
        return new BudgetResource($budget);
    }

    public function update(BudgetRequest $request, Budget $budget): BudgetResource
    {
        $budget->update($request->validated());
        $budget->load('category');
        return new BudgetResource($budget);
    }

    public function destroy(Budget $budget): JsonResponse
    {
        $budget->delete();
        return response()->json(['message' => 'Budget deleted'], 200);
    }

    public function summary(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->startOfMonth()->format('Y-m-d'));
        $year = substr($month, 0, 4);
        $monthNum = substr($month, 5, 2);

        $budgets = Budget::with('category')
            ->where('month', $month)
            ->get();

        $summary = $budgets->map(function ($budget) use ($year, $monthNum) {
            $spent = Transaction::where('type', 'expense')
                ->where('category_id', $budget->category_id)
                ->whereYear('date', $year)
                ->whereMonth('date', $monthNum)
                ->sum('amount');

            $budgetAmount = (float) $budget->amount;
            $spentAmount = (float) $spent;
            $remaining = $budgetAmount - $spentAmount;
            $percentage = $budgetAmount > 0 ? round(($spentAmount / $budgetAmount) * 100, 1) : 0;

            return [
                'id' => $budget->id,
                'category_id' => $budget->category_id,
                'category_name' => $budget->category->name,
                'category_color' => $budget->category->color,
                'budget_amount' => $budgetAmount,
                'spent' => $spentAmount,
                'remaining' => $remaining,
                'percentage' => $percentage,
            ];
        });

        $totalBudget = (float) $budgets->sum('amount');
        $totalSpent = (float) $summary->sum('spent');

        return response()->json([
            'month' => $month,
            'total_budget' => $totalBudget,
            'total_spent' => $totalSpent,
            'total_remaining' => $totalBudget - $totalSpent,
            'items' => $summary,
        ]);
    }
}
