<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Transaction::with(['member', 'category']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }
        if ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%{$search}%");
        }

        return TransactionResource::collection(
            $query->orderBy('date', 'desc')->orderBy('id', 'desc')->get()
        );
    }

    public function store(TransactionRequest $request): JsonResponse
    {
        $transaction = Transaction::create($request->validated());
        $transaction->load(['member', 'category']);
        return (new TransactionResource($transaction))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Transaction $transaction): TransactionResource
    {
        $transaction->load(['member', 'category']);
        return new TransactionResource($transaction);
    }

    public function update(TransactionRequest $request, Transaction $transaction): TransactionResource
    {
        $transaction->update($request->validated());
        $transaction->load(['member', 'category']);
        return new TransactionResource($transaction);
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        $transaction->delete();
        return response()->json(['message' => 'Transaction deleted'], 200);
    }

    public function summary(Request $request): JsonResponse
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

        $byCategory = Transaction::where('type', 'expense')
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->map(fn($t) => [
                'category_id' => $t->category_id,
                'category_name' => $t->category->name ?? 'Unknown',
                'category_color' => $t->category->color ?? '#6366f1',
                'total' => (float) $t->total,
            ]);

        return response()->json([
            'month' => $month,
            'total_income' => (float) $income,
            'total_expense' => (float) $expense,
            'balance' => (float) ($income - $expense),
            'by_category' => $byCategory,
        ]);
    }
}
