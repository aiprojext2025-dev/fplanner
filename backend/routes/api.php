<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\FinancialGoalController;
use App\Http\Controllers\Api\DashboardController;

Route::apiResource('members', MemberController::class);

Route::apiResource('categories', CategoryController::class);

Route::apiResource('transactions', TransactionController::class);
Route::get('transactions/summary/data', [TransactionController::class, 'summary']);

Route::apiResource('budgets', BudgetController::class);
Route::get('budgets/summary/data', [BudgetController::class, 'summary']);

Route::apiResource('goals', FinancialGoalController::class);
Route::post('goals/{financial_goal}/contributions', [FinancialGoalController::class, 'addContribution']);
Route::delete('goals/{financial_goal}/contributions/{contribution}', [FinancialGoalController::class, 'removeContribution']);

Route::get('dashboard/overview', [DashboardController::class, 'overview']);
Route::get('dashboard/charts', [DashboardController::class, 'charts']);
