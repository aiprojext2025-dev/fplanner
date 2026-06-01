<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinancialGoalRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'target_amount' => 'required|numeric|min:0.01',
            'current_amount' => 'nullable|numeric|min:0',
            'target_date' => 'required|date|after:today',
            'priority' => 'nullable|in:low,medium,high',
            'status' => 'nullable|in:active,completed,cancelled',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ];
    }
}
