<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GoalContributionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'financial_goal_id' => 'required|exists:financial_goals,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'note' => 'nullable|string|max:255',
        ];
    }
}
