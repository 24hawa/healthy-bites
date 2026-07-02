<?php



namespace Database\Seeders;



use Illuminate\Database\Seeder;

use App\Models\Meal;

use App\Models\DietPlan;



class MealSeeder extends Seeder

{

    public function run(): void

    {

        // 1. Fetch current plan configurations to dynamically match foreign keys safely

       $dialysis = DietPlan::where('slug', 'dialysis-plan')->first();
$ckd      = DietPlan::where('slug', 'ckd-plan')->first();
$fitness  = DietPlan::where('slug', 'fitness-plan')->first();
$wellness = DietPlan::where('slug', 'wellness-plan')->first();



        // 2. Clear out legacy entries before re-inserting tracking items

        Meal::truncate();



        $dataset = [

            // --- Breakfast Category ---

            [

                'name' => 'Power Breakfast Bowl',

                'description' => 'Protein bowl with fresh fruits, nuts, and Greek yogurt',

                'category' => 'breakfast',

                'price' => 6.90,

                'calories' => 206,

                'protein' => 8,

                'carbs' => 21,

                'fat' => 9,

                'diet_plan_id' => $wellness?->id,

                'image' => 'meals/breakfast_bowl.jpg', // 🌟 Added

            ],

            [

                'name' => 'Low-Potassium Egg Scramble',

                'description' => 'Egg whites scrambled with localized target bell peppers and side sourdough toast.',

                'category' => 'breakfast',

                'price' => 8.50,

                'calories' => 240,

                'protein' => 14,

                'carbs' => 18,

                'fat' => 7,

                'diet_plan_id' => $dialysis?->id,

                'image' => 'meals/egg_scramble.jpg', // 🌟 Added

            ],

            [

                'name' => 'High-Protein Almond Oats',

                'description' => 'Rolled oats soaked in almond milk, fortified with whey isolate and organic chia seeds.',

                'category' => 'breakfast',

                'price' => 9.90,

                'calories' => 410,

                'protein' => 28,

                'carbs' => 45,

                'fat' => 8,

                'diet_plan_id' => $fitness?->id,

                'image' => 'meals/almond_oats.jpg', // 🌟 Added

            ],



            // --- Lunch Category ---

            [

                'name' => 'Baked Sesame Salmon',

                'description' => 'Fresh omega-dense salmon paired with restricted steamed asparagus and basmati rice.',

                'category' => 'lunch',

                'price' => 14.50,

                'calories' => 380,

                'protein' => 26,

                'carbs' => 30,

                'fat' => 12,

                'diet_plan_id' => $ckd?->id,

                'image' => 'meals/sesame_salmon.jpg', // 🌟 Added

            ],

            [

                'name' => 'Lean Citrus Turkey Breast',

                'description' => 'Oven-roasted lean turkey breast slices served alongside quinoa salad.',

                'category' => 'lunch',

                'price' => 12.00,

                'calories' => 520,

                'protein' => 42,

                'carbs' => 40,

                'fat' => 10,

                'diet_plan_id' => $fitness?->id,

                'image' => 'meals/turkey_breast.jpg', // 🌟 Added

            ],



            // --- Dinner Category ---

            [

                'name' => 'Low-Sodium Herb Chicken',

                'description' => 'Skinless chicken breast pan-seared with olive oil, rosemary, and zero-salt garlic mash.',

                'category' => 'dinner',

                'price' => 11.80,

                'calories' => 310,

                'protein' => 24,

                'carbs' => 25,

                'fat' => 6,

                'diet_plan_id' => $dialysis?->id,

                'image' => 'meals/herb_chicken.jpg', // 🌟 Added

            ],

            [

                'name' => 'Mediterranean Macro Bowl',

                'description' => 'Roasted chickpeas, fresh cucumber, kalamata olives, and house avocado dressing paste.',

                'category' => 'dinner',

                'price' => 10.50,

                'calories' => 340,

                'protein' => 11,

                'carbs' => 48,

                'fat' => 11,

                'diet_plan_id' => $wellness?->id,

                'image' => 'meals/macro_bowl.jpg', // 🌟 Added

            ]

        ];

        foreach ($dataset as $mealData) {

            Meal::create($mealData);
        }
    }
}
