@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
<section class="page-header" style="background: #2D5016; padding: 3rem 0; color: #ffffff;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem;">
        <h1>Admin Control Panel</h1>
        <p style="color: #e8f5e9; margin: 0.5rem 0 0 0;">Manage your dynamic meal plans, subscriptions, and menus.</p>
    </div>
</section>

<section style="background: #f7fafc; padding: 4rem 0; min-height: 60vh;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem;">
        
        {{-- Session Success/Error Toasts --}}
        @if(session('error'))
            <div style="background: #fff5f5; border-left: 4px solid #e53e3e; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #c53030;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Welcome Banner --}}
        <div style="background: #ffffff; border-radius: 16px; padding: 2rem; margin-bottom: 2.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7;">
            <h2 style="margin: 0 0 0.5rem 0; color: #2d3748;">Welcome Back, {{ auth()->user()->name }}!</h2>
            <p style="margin: 0; color: #718096;">Select a management module below to update your live application options.</p>
        </div>

        {{-- Grid Grid Action Panels --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            
            {{-- Meals Management Card --}}
            <div style="background: #ffffff; border-radius: 16px; border: 1px solid #edf2f7; padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="color: #2D5016; font-size: 2.5rem; margin-bottom: 1rem;"><i class="bi bi-egg-fried"></i></div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #2d3748; font-size: 1.35rem;">Menu & Meal Items</h3>
                    <p style="color: #718096; line-height: 1.5; font-size: 0.95rem; margin-bottom: 1.5rem;">Add fresh recipes, tweak nutritional metrics (calories, protein, macros), or update meal imagery catalogs.</p>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <a href="{{ route('admin.meals.index') }}" style="background: #2D5016; color: white; padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; flex: 1; text-align: center;">View Menu</a>
                    <a href="{{ route('admin.meals.create') }}" style="background: #f7fafc; border: 1px solid #cbd5e0; color: #4a5568; padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; text-align: center;"><i class="bi bi-plus-lg"></i></a>
                </div>
            </div>

            {{-- Plans Management Card --}}
            <div style="background: #ffffff; border-radius: 16px; border: 1px solid #edf2f7; padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="color: #FF8C00; font-size: 2.5rem; margin-bottom: 1rem;"><i class="bi bi-card-checklist"></i></div>
                    <h3 style="margin: 0 0 0.5rem 0; color: #2d3748; font-size: 1.35rem;">Subscription Packages</h3>
                    <p style="color: #718096; line-height: 1.5; font-size: 0.95rem; margin-bottom: 1.5rem;">Configure weekly or monthly sub tiers, tier pricing formats, and custom descriptive plan checklist traits.</p>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <a href="{{ route('admin.plans.index') }}" style="background: #FF8C00; color: white; padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; flex: 1; text-align: center;">View Plans</a>
                    <a href="{{ route('admin.plans.create') }}" style="background: #f7fafc; border: 1px solid #cbd5e0; color: #4a5568; padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; text-align: center;"><i class="bi bi-plus-lg"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection