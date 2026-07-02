<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Plan; // Make sure to load your Plan Eloquent model definition
use Illuminate\Http\Request;

class AdminPlanController extends Controller
{

public function index()
    {
        // Fetch all plans from the database sorted by newest first
        $plans = \App\Models\Plan::latest()->get(); 

        // Pass them directly to our upcoming blade file
        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new plan.
     */
    public function create()
    {
        return view('admin.plans.create');
    }
    /**
     * Store a newly created plan in storage.
     */
    public function store(Request $request)
    {
        // 1. Rigorous Data Validation Validation Check
        $validatedData = $request->validate([
            'name'           => 'required|string|max:100|unique:plans,name',
            'slug'           => 'required|string|max:100|unique:plans,slug',
            'price'          => 'required|numeric|min:0',
            'billing_period' => 'required|in:week,month',
            'description'    => 'required|string|max:255',
            'features'       => 'required|array|min:1',
            'features.*'     => 'required|string|max:255',
        ]);

        // 2. Instantiate and Map Record Data Metrics 
        $plan = new Plan();
        $plan->name = $validatedData['name'];
        $plan->slug = $validatedData['slug'];
        $plan->price = $validatedData['price'];
        $plan->billing_period = $validatedData['billing_period'];
        $plan->description = $validatedData['description'];
        
        // Convert the structural features array into structural JSON for DB saving
        $plan->features = json_encode($validatedData['features']);

        // 3. Commit Database Save Operation
        $plan->save();

        // Redirect admin back to their master index overview tracking layout with a toast message
        return redirect()->route('admin.plans.index')
                         ->with('success', 'Subscription plan was successfully designed and published!');
    }
}