<?php

namespace App\Http\Controllers;

use App\Models\Plan;

class PlanController extends Controller
{
    public function index()
    {
        // Fetches all dynamic plans directly from your fresh database tables
        $plans = Plan::all();
        
        return view('plans.index', compact('plans'));
    }
}