<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DietPlan;
use App\Models\Plan;

class HealthyBitesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Specialized Diet Plans
        DietPlan::updateOrCreate(['slug' => 'dialysis-care'], [
            'name' => 'Dialysis Care Plan',
            'description' => 'High-quality protein with strict potassium, phosphorus, and sodium monitoring management rules.',
            'badge_color' => '#e53e3e',
            'icon' => 'bi bi-heart-pulse-fill',
            'features' => ['High Protein (30g+)', 'Low Potassium & Sodium', 'Renal Dietitian Reviewed', 'Fluid Control Optimization']
        ]);

        DietPlan::updateOrCreate(['slug' => 'ckd-management'], [
            'name' => 'CKD Non-Dialysis',
            'description' => 'Regulated protein density threshold designed specifically to reduce kidney workload overhead.',
            'badge_color' => '#3182ce',
            'icon' => 'bi bi-shield-plus',
            'features' => ['Controlled Protein (15g max)', 'Plant-focused Options', 'Staged Kidney Support', 'Low Phosphorus']
        ]);

        DietPlan::updateOrCreate(['slug' => 'fitness-athletic'], [
            'name' => 'Fitness & Athletic Recovery',
            'description' => 'Elevated protein concentrations and balanced energy carbs matching optimal muscle recovery thresholds.',
            'badge_color' => '#2f855a',
            'icon' => 'bi bi-lightning-charge-fill',
            'features' => ['High Lean Protein', 'Complex Carbohydrates', 'Calorie Dense Layouts', 'Muscle Repair Matrix']
        ]);

        DietPlan::updateOrCreate(['slug' => 'wellness-balanced'], [
            'name' => 'Baseline Wellness Balance',
            'description' => 'Evenly split macronutrient profile routed to baseline general health optimization.',
            'badge_color' => '#6b46c1',
            'icon' => 'bi bi-flower1',
            'features' => ['Balanced Macros Split', 'Whole Food Ingredients', 'Weight Management Support', 'Low Added Sugars']
        ]);

        // 2. Seed Dynamic Subscription Plans using your exact schema fields
        Plan::updateOrCreate(['slug' => 'weekly-basic'], [
            'name' => 'Weekly Basic',
            'price' => 85.00,
            'billing_period' => 'week', // 🌟 Matches your explicit schema name
            'description' => 'Perfect for trying out our service or flexible schedules.',
            'features' => ['7 meals per week', 'Choose any meals', 'Free delivery', 'Cancel anytime', 'AI meal suggestions', 'Nutrition tracking']
        ]);

        Plan::updateOrCreate(['slug' => 'weekly-standard'], [
            'name' => 'Weekly Standard',
            'price' => 165.00,
            'billing_period' => 'week',
            'description' => 'Perfect for trying out our service or flexible schedules.',
            'features' => ['14 meals per week', 'Choose any meals', 'Free delivery', 'Cancel anytime', 'AI meal suggestions', 'Nutrition tracking']
        ]);

        Plan::updateOrCreate(['slug' => 'monthly-regular'], [
            'name' => 'Monthly Regular',
            'price' => 319.00,
            'billing_period' => 'month',
            'description' => 'Great value for consistent healthy eating.',
            'features' => ['20 meals per month', '5 meals per week', 'Free delivery', 'Skip or pause anytime', 'AI meal suggestions', 'Nutrition tracking', 'Save RM 59/month']
        ]);

        Plan::updateOrCreate(['slug' => 'monthly-premium'], [
            'name' => 'Monthly Premium',
            'price' => 449.00,
            'billing_period' => 'month',
            'description' => 'Complete meal coverage for optimal health.',
            'features' => ['30 meals per month', 'Full week coverage', 'Priority delivery', 'Skip or pause anytime', 'AI meal suggestions', 'Personal nutrition coach', 'Advanced nutrition tracking', 'Save RM 118/month']
        ]);
    }
}