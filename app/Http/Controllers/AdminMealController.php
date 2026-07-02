<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;
use App\Models\DietPlan;
use Illuminate\Support\Facades\Storage;

class AdminMealController extends Controller
{
    /**
     * Display a listing of the meals.
     */
    public function index()
    {
        // 🌟 FIXED: Pulling real data from the DB along with its related diet plan badge
        $meals = Meal::with('dietPlan')->get();
        
        return view('admin.meals.index', compact('meals'));
    }

    /**
     * Show the form for creating a new meal.
     */
    public function create()
    {
        // 🌟 FIXED: Pulled DietPlan instead of Plan to match your new form selection loop
        $dietPlans = DietPlan::all();
        
        return view('admin.meals.create', compact('dietPlans'));
    }

    /**
     * Store a newly created meal in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name'         => 'required|string|max:255',
        'price'        => 'required|numeric|min:0',
        'category'     => 'required|in:breakfast,lunch,dinner',
        'calories'     => 'nullable|integer|min:0',
        'protein'      => 'nullable|integer|min:0',
        'carbs'        => 'nullable|integer|min:0',
        'fat'          => 'nullable|integer|min:0',
        'description'  => 'required|string',
        'tags'         => 'nullable|string', // Validated as string representation from form
        'diet_plan_id' => 'nullable|exists:diet_plans,id',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('meals', 'public');
    }

    // 🌟 FIXED FOR POSTGRES: Convert "Balanced Gluten-Free" into ["Balanced", "Gluten-Free"]
    if (!empty($validated['tags'])) {
        // Explodes string by spaces and filters out any accidental duplicate spaces
        $validated['tags'] = array_values(array_filter(explode(' ', $validated['tags'])));
    } else {
        $validated['tags'] = []; // Keep it an empty array structure if blank
    }

    Meal::create($validated);

    return redirect()->route('admin.meals.index')->with('success', 'Meal created and registered successfully!');
}
    /**
     * Show the form for editing the specified meal.
     */
    public function edit($id)
    {
        $meal = Meal::findOrFail($id);
        $dietPlans = DietPlan::all(); // 🌟 Updated to provide options for your edit view

        return view('admin.meals.edit', compact('meal', 'dietPlans'));
    }

    /**
     * Update the specified meal in storage.
     */
   public function update(Request $request, $id)
{
    $meal = Meal::findOrFail($id);

    $validated = $request->validate([
        'name'         => 'required|string|max:255',
        'price'        => 'required|numeric|min:0',
        'category'     => 'required|in:breakfast,lunch,dinner',
        'calories'     => 'nullable|integer|min:0',
        'protein'      => 'nullable|integer|min:0',
        'carbs'        => 'nullable|integer|min:0',
        'fat'          => 'nullable|integer|min:0',
        'description'  => 'required|string',
        'tags'         => 'nullable|string',
        'diet_plan_id' => 'nullable|exists:diet_plans,id',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
        if ($meal->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($meal->image);
        }
        $validated['image'] = $request->file('image')->store('meals', 'public');
    }

    // 🌟 FIXED FOR POSTGRES: Handle space extraction transformation rules here too!
    if (!empty($validated['tags'])) {
        $validated['tags'] = array_values(array_filter(explode(' ', $validated['tags'])));
    } else {
        $validated['tags'] = [];
    }

    $meal->update($validated);

    return redirect()->route('admin.meals.index')->with('success', 'Meal updated successfully!');
}
    /**
     * Remove the specified meal from storage.
     */
    public function destroy($id)
    {
        // 🌟 FIXED: Cleans up file system footprints automatically during deletions
        $meal = Meal::findOrFail($id);
        
        if ($meal->image) {
            Storage::disk('public')->delete($meal->image);
        }
        
        $meal->delete();

        return redirect()->route('admin.meals.index')->with('success', 'Meal deleted safely!');
    }

    /**
     * Analyze macronutrients using the internal rule system matrix.
     */
    public function analyzePlan(Request $request)
    {
        $calories = (int) $request->input('calories', 0);
        $protein  = (int) $request->input('protein', 0);
        $carbs    = (int) $request->input('carbs', 0);
        $fat      = (int) $request->input('fat', 0);
        $category = strtolower($request->input('category', ''));

        $dietPlans = DietPlan::all();
        
        if ($dietPlans->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No diet plans found in the system matrix.']);
        }

        $suggestedDietPlanId = null;
        $confidenceReason = "Standard Wellness Balance Match";

        // 1. Dialysis Rule
        if ($category === 'dialysis' || ($protein >= 30 && str_contains($category, 'renal'))) {
            $target = $dietPlans->first(fn($p) => str_contains($p->slug, 'dialysis'));
            if ($target) {
                $suggestedDietPlanId = $target->id;
                $confidenceReason = "High-quality protein with strict renal profile constraints matched Dialysis parameters.";
            }
        }

        // 2. CKD Rule
        if (!$suggestedDietPlanId && ($category === 'ckd' || ($protein > 0 && $protein <= 15))) {
            $target = $dietPlans->first(fn($p) => str_contains($p->slug, 'ckd'));
            if ($target) {
                $suggestedDietPlanId = $target->id;
                $confidenceReason = "Regulated protein density threshold detected. Tailored specifically for CKD management.";
            }
        }

        // 3. Fitness Rule
        if (!$suggestedDietPlanId && $protein >= 30) {
            $target = $dietPlans->first(fn($p) => str_contains($p->slug, 'fitness') || str_contains($p->slug, 'athletic'));
            if ($target) {
                $suggestedDietPlanId = $target->id;
                $confidenceReason = "Elevated protein concentration matching optimal muscle mass recovery thresholds.";
            }
        }

        // 4. Default Fallback
        if (!$suggestedDietPlanId) {
            $defaultPlan = $dietPlans->first(fn($p) => str_contains($p->slug, 'wellness') || str_contains($p->slug, 'balanced')) ?: $dietPlans->first();
            $suggestedDietPlanId = $defaultPlan ? $defaultPlan->id : null;
            $confidenceReason = "Evenly balanced macronutrient split profile. Routed to baseline Wellness Diet Plan.";
        }

        return response()->json([
            'success'      => true,
            'diet_plan_id' => $suggestedDietPlanId,
            'reason'       => $confidenceReason
        ]);
    }
}