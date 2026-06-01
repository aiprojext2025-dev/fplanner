<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member_id' => $this->member_id,
            'category_id' => $this->category_id,
            'amount' => (float) $this->amount,
            'type' => $this->type,
            'description' => $this->description,
            'date' => $this->date->format('Y-m-d'),
            'member' => new MemberResource($this->whenLoaded('member')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
