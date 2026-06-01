<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FinancialGoalRequest;
use App\Http\Requests\GoalContributionRequest;
use App\Http\Resources\FinancialGoalResource;
use App\Http\Resources\GoalContributionResource;
use App\Models\FinancialGoal;
use App\Models\GoalContribution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FinancialGoalController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return FinancialGoalResource::collection(
            FinancialGoal::with('contributions')->orderBy('target_date')->get()
        );
    }

    public function store(FinancialGoalRequest $request): JsonResponse
    {
        $goal = FinancialGoal::create($request->validated());
        return (new FinancialGoalResource($goal))
            ->response()
            ->setStatusCode(201);
    }

    public function show(FinancialGoal $financialGoal): FinancialGoalResource
    {
        $financialGoal->load('contributions');
        return new FinancialGoalResource($financialGoal);
    }

    public function update(FinancialGoalRequest $request, FinancialGoal $financialGoal): FinancialGoalResource
    {
        $financialGoal->update($request->validated());
        return new FinancialGoalResource($financialGoal);
    }

    public function destroy(FinancialGoal $financialGoal): JsonResponse
    {
        $financialGoal->delete();
        return response()->json(['message' => 'Goal deleted'], 200);
    }

    public function addContribution(GoalContributionRequest $request, FinancialGoal $financialGoal): JsonResponse
    {
        $contribution = $financialGoal->contributions()->create($request->validated());
        $financialGoal->current_amount += $contribution->amount;
        $financialGoal->save();
        return (new GoalContributionResource($contribution))
            ->response()
            ->setStatusCode(201);
    }

    public function removeContribution(FinancialGoal $financialGoal, GoalContribution $contribution): JsonResponse
    {
        if ($contribution->financial_goal_id !== $financialGoal->id) {
            return response()->json(['message' => 'Contribution does not belong to this goal'], 404);
        }
        $financialGoal->current_amount -= $contribution->amount;
        $financialGoal->save();
        $contribution->delete();
        return response()->json(['message' => 'Contribution removed'], 200);
    }
}
