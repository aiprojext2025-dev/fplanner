<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\FinancialGoal;
use App\Models\GoalContribution;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Members
        $ayah = Member::create(['name' => 'Ayah', 'color' => '#4f46e5']);
        $ibu = Member::create(['name' => 'Ibu', 'color' => '#ec4899']);
        $anak = Member::create(['name' => 'Raka', 'color' => '#f59e0b']);

        // Income categories
        $gaji = Category::create(['name' => 'Gaji', 'type' => 'income', 'color' => '#22c55e', 'icon' => 'briefcase']);
        $freelance = Category::create(['name' => 'Freelance', 'type' => 'income', 'color' => '#10b981', 'icon' => 'laptop']);
        $investasi = Category::create(['name' => 'Investasi', 'type' => 'income', 'color' => '#06b6d4', 'icon' => 'trending-up']);
        $bonus = Category::create(['name' => 'Bonus', 'type' => 'income', 'color' => '#8b5cf6', 'icon' => 'gift']);

        // Expense categories
        $makanan = Category::create(['name' => 'Makanan & Minuman', 'type' => 'expense', 'color' => '#ef4444', 'icon' => 'utensils']);
        $transport = Category::create(['name' => 'Transportasi', 'type' => 'expense', 'color' => '#f97316', 'icon' => 'car']);
        $utilities = Category::create(['name' => 'Listrik & Air', 'type' => 'expense', 'color' => '#facc15', 'icon' => 'zap']);
        $internet = Category::create(['name' => 'Internet & Pulsa', 'type' => 'expense', 'color' => '#3b82f6', 'icon' => 'wifi']);
        $hiburan = Category::create(['name' => 'Hiburan', 'type' => 'expense', 'color' => '#a855f7', 'icon' => 'film']);
        $belanja = Category::create(['name' => 'Belanja', 'type' => 'expense', 'color' => '#ec4899', 'icon' => 'shopping-bag']);
        $kesehatan = Category::create(['name' => 'Kesehatan', 'type' => 'expense', 'color' => '#14b8a6', 'icon' => 'heart']);
        $pendidikan = Category::create(['name' => 'Pendidikan', 'type' => 'expense', 'color' => '#6366f1', 'icon' => 'book']);

        $members = [$ayah, $ibu, $anak];
        $expenseCats = [$makanan, $transport, $utilities, $internet, $hiburan, $belanja, $kesehatan, $pendidikan];

        // Transactions for last 3 months
        foreach (range(0, 2) as $monthsAgo) {
            $month = Carbon::now()->subMonths($monthsAgo);

            // Monthly salary
            Transaction::create([
                'member_id' => $ayah->id,
                'category_id' => $gaji->id,
                'amount' => 15000000,
                'type' => 'income',
                'description' => 'Gaji Bulanan',
                'date' => $month->copy()->day(1)->format('Y-m-d'),
            ]);

            // Freelance income
            Transaction::create([
                'member_id' => $ibu->id,
                'category_id' => $freelance->id,
                'amount' => rand(2000000, 5000000),
                'type' => 'income',
                'description' => 'Proyek freelance',
                'date' => $month->copy()->day(15)->format('Y-m-d'),
            ]);

            // Expenses spread across the month
            foreach ($expenseCats as $cat) {
                $amount = match ($cat->name) {
                    'Makanan & Minuman' => rand(300000, 700000),
                    'Transportasi' => rand(150000, 400000),
                    'Listrik & Air' => rand(400000, 600000),
                    'Internet & Pulsa' => rand(200000, 350000),
                    'Hiburan' => rand(100000, 500000),
                    'Belanja' => rand(200000, 800000),
                    'Kesehatan' => rand(50000, 300000),
                    'Pendidikan' => rand(300000, 1000000),
                    default => rand(100000, 500000),
                };

                Transaction::create([
                    'member_id' => $members[array_rand($members)]->id,
                    'category_id' => $cat->id,
                    'amount' => max(0, $amount + rand(-50000, 50000)),
                    'type' => 'expense',
                    'description' => $cat->name . ' ' . $month->format('M Y'),
                    'date' => $month->copy()->day(rand(1, 28))->format('Y-m-d'),
                ]);
            }
        }

        // Budgets for current month
        $currentMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        foreach ($expenseCats as $cat) {
            Budget::create([
                'category_id' => $cat->id,
                'amount' => match ($cat->name) {
                    'Makanan & Minuman' => 4000000,
                    'Transportasi' => 1500000,
                    'Listrik & Air' => 800000,
                    'Internet & Pulsa' => 500000,
                    'Hiburan' => 1000000,
                    'Belanja' => 2000000,
                    'Kesehatan' => 500000,
                    'Pendidikan' => 2000000,
                    default => 1000000,
                },
                'month' => $currentMonth,
            ]);
        }

        // Financial goals
        $danaDarurat = FinancialGoal::create([
            'name' => 'Dana Darurat 6 Bulan',
            'target_amount' => 30000000,
            'current_amount' => 15000000,
            'target_date' => Carbon::now()->addMonths(12),
            'priority' => 'high',
            'status' => 'active',
            'color' => '#ef4444',
            'icon' => 'shield',
            'notes' => 'Target dana darurat 6 bulan pengeluaran',
        ]);

        $liburan = FinancialGoal::create([
            'name' => 'Liburan ke Bali',
            'target_amount' => 20000000,
            'current_amount' => 5000000,
            'target_date' => Carbon::now()->addMonths(6),
            'priority' => 'medium',
            'status' => 'active',
            'color' => '#f59e0b',
            'icon' => 'plane',
            'notes' => 'Liburan keluarga akhir tahun',
        ]);

        $dpRumah = FinancialGoal::create([
            'name' => 'DP Rumah',
            'target_amount' => 150000000,
            'current_amount' => 35000000,
            'target_date' => Carbon::now()->addMonths(24),
            'priority' => 'high',
            'status' => 'active',
            'color' => '#6366f1',
            'icon' => 'home',
            'notes' => 'Tabungan DP rumah baru',
        ]);

        // Contributions to goals
        GoalContribution::create(['financial_goal_id' => $danaDarurat->id, 'amount' => 2000000, 'date' => Carbon::now()->subDays(30), 'note' => 'Setoran rutin']);
        GoalContribution::create(['financial_goal_id' => $danaDarurat->id, 'amount' => 3000000, 'date' => Carbon::now()->subDays(15), 'note' => 'Bonus tambahan']);
        GoalContribution::create(['financial_goal_id' => $liburan->id, 'amount' => 1000000, 'date' => Carbon::now()->subDays(20), 'note' => 'Setoran awal']);
        GoalContribution::create(['financial_goal_id' => $dpRumah->id, 'amount' => 5000000, 'date' => Carbon::now()->subDays(25), 'note' => 'Tabungan DP']);
        GoalContribution::create(['financial_goal_id' => $dpRumah->id, 'amount' => 10000000, 'date' => Carbon::now()->subDays(5), 'note' => 'Bonus tahunan']);
    }
}
