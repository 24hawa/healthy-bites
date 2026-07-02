<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of registered users.
     */
    public function index()
    {
        // Fetch all users with their associated plan, newest first
        $users = User::with('plan')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing the specified user's plan.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $plans = Plan::all(); // Get all plans to populate a dropdown menu
        
        return view('admin.users.edit', compact('user', 'plans'));
    }

    /**
     * Update the specified user's plan tier assignment.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'plan_id' => 'nullable|exists:plans,id'
        ]);

        $user->update([
            'plan_id' => $request->plan_id
        ]);

        return redirect()->route('admin.users.index')->with('success', "Updated assignment tier for {$user->name} successfully.");
    }

    /**
     * Remove the specified user account from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Safeguard Guardrail: Prevent the active logged-in administrator from deleting themselves
        if (auth()->id() == $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Action denied: You cannot delete your own active admin session account.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User account successfully expunged from records.');
    }
}