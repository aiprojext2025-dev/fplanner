<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\FinancialGoal;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function overview(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->format('Y-m'));

        $income = Transaction::where('type', 'income')
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->sum('amount');

        $expense = Transaction::where('type', 'expense')
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->sum('amount');

        $budgetTotal = Budget::where('month', "{$month}-01")->sum('amount');

        $activeGoals = FinancialGoal::where('status', 'active')->count();
        $completedGoals = FinancialGoal::where('status', 'completed')->count();

        $recentTransactions = Transaction::with(['member', 'category'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        $goalsProgress = FinancialGoal::with('contributions')
            ->where('status', 'active')
            ->orderBy('target_date')
            ->limit(4)
            ->get()
            ->map(fn($g) => [
                'id' => $g->id,
                'name' => $g->name,
                'target' => (float) $g->target_amount,
                'current' => (float) $g->current_amount,
                'percentage' => $g->target_amount > 0
                    ? round(($g->current_amount / $g->target_amount) * 100, 1)
                    : 0,
                'color' => $g->color,
            ]);

        return response()->json([
            'month' => $month,
            'total_income' => (float) $income,
            'total_expense' => (float) $expense,
            'balance' => (float) ($income - $expense),
            'budget_total' => (float) $budgetTotal,
            'active_goals' => $activeGoals,
            'completed_goals' => $completedGoals,
            'recent_transactions' => $recentTransactions->map(fn($t) => [
                'id' => $t->id,
                'amount' => (float) $t->amount,
                'type' => $t->type,
                'description' => $t->description,
                'date' => $t->date->format('Y-m-d'),
                'member_name' => $t->member->name,
                'category_name' => $t->category->name,
                'category_color' => $t->category->color,
            ]),
            'goals_progress' => $goalsProgress,
        ]);
    }

    public function charts(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->format('Y-m'));
        $year = substr($month, 0, 4);

        $monthlyTrend = Transaction::selectRaw(
                "DATE_FORMAT(date, '%Y-%m') as month, type, SUM(amount) as total"
            )
            ->whereYear('date', $year)
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get()
            ->groupBy('month')
            ->map(fn($items) => [
                'income' => (float) ($items->firstWhere('type', 'income')->total ?? 0),
                'expense' => (float) ($items->firstWhere('type', 'expense')->total ?? 0),
            ]);

        $expenseByCategory = Transaction::where('type', 'expense')
            ->whereYear('date', $year)
            ->whereMonth('date', substr($month, 5, 2))
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->map(fn($t) => [
                'name' => $t->category->name ?? 'Unknown',
                'value' => (float) $t->total,
                'color' => $t->category->color ?? '#6366f1',
            ]);

        return response()->json([
            'monthly_trend' => $monthlyTrend,
            'expense_by_category' => $expenseByCategory,
        ]);
    }
}
