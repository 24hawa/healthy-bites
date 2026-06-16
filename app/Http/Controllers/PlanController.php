<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    // Display all available health plans
    public function index()
    {
        $plans = Plan::all();
        return view('plans.index', compact('plans'));
    }

    // Display specific details of a chosen plan
    public function show($id)
    {
        $plan = Plan::findOrFail($id);
        return view('plans.show', compact('plan'));
    }
}
