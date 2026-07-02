<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display the personalized dashboard for the subscriber.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // 🌟 If the user hasn't selected a health plan yet, show them general healthy meals
        if (!$user->diet_plan_id) {
            $meals = Meal::whereNull('diet_plan_id')->get();
            $assignedPlan = null;
        } else {
            // 🌟 Boom! Fetch ONLY the meals that match the admin's AI-assigned diet plan
            $meals = Meal::where('diet_plan_id', $user->diet_plan_id)->get();
            $assignedPlan = $user->dietPlan; // Load the DietPlan relationship details
        }

        return view('customer.dashboard', compact('meals', 'assignedPlan'));
    }
}