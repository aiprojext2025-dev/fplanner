<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoalContribution extends Model
{
    use HasFactory;

    protected $fillable = ['financial_goal_id', 'amount', 'date', 'note'];

    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];

    public function financialGoal()
    {
        return $this->belongsTo(FinancialGoal::class);
    }
}
