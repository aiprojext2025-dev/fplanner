<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialGoal extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'target_amount', 'current_amount', 'target_date', 'priority', 'status', 'color', 'icon', 'notes'];

    protected $casts = ['target_date' => 'date', 'target_amount' => 'decimal:2', 'current_amount' => 'decimal:2'];

    public function contributions()
    {
        return $this->hasMany(GoalContribution::class);
    }
}
