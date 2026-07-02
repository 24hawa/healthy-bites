<?php

namespace Database\Seeders;

use App\Models\DietPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DietPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dietPlans = [
            [
                'name' => 'Dialysis Plan',
                'icon' => 'bi-droplet-half',
                'badge_color' => '#ff9f43',
                'description' => 'Specially designed for hemodialysis patients with controlled sodium, potassium, and phosphorus levels.',
                'features' => ['Low sodium (< 2000mg)', 'Controlled potassium', 'Low phosphorus', 'High-quality protein']
            ],
            [
                'name' => 'CKD Plan',
                'icon' => 'bi-heart-pulse',
                'badge_color' => '#2e7d32',
                'description' => 'Kidney-friendly meals to help slow chronic kidney disease progression.',
                'features' => ['Protein controlled', 'Low sodium', 'Kidney-safe ingredients', 'Balanced nutrition']
            ],
            [
                'name' => 'Fitness Plan',
                'icon' => 'bi-lightning-fill',
                'badge_color' => '#ff9f43',
                'description' => 'High-protein meals to support muscle building and athletic performance.',
                'features' => ['High protein (30-40g)', 'Complex carbohydrates', 'Optimal macros', 'Pre/post workout']
            ],
            [
                'name' => 'Wellness Plan',
                'icon' => 'bi-flower2',
                'badge_color' => '#2e7d32',
                'description' => 'Balanced, nutritious meals for overall health and wellbeing.',
                'features' => ['Balanced macros', 'Fresh ingredients', 'Variety of options', 'Sustainable eating']
            ]
        ];

        foreach ($dietPlans as $dp) {
            DietPlan::updateOrCreate(
                ['slug' => Str::slug($dp['name'])],
                [
                    'name' => $dp['name'],
                    'icon' => $dp['icon'],
                    'badge_color' => $dp['badge_color'],
                    'description' => $dp['description'],
                    'features' => $dp['features'],
                ]
            );
        }
    }
}