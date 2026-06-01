<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinancialGoalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'target_amount' => (float) $this->target_amount,
            'current_amount' => (float) $this->current_amount,
            'target_date' => $this->target_date->format('Y-m-d'),
            'priority' => $this->priority,
            'status' => $this->status,
            'color' => $this->color,
            'icon' => $this->icon,
            'notes' => $this->notes,
            'progress_percentage' => $this->target_amount > 0
                ? round(($this->current_amount / $this->target_amount) * 100, 1)
                : 0,
            'contributions' => GoalContributionResource::collection($this->whenLoaded('contributions')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
