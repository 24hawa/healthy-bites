@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    
    <div style="background: #ffffff; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; margin-bottom: 2rem;">
        <h1 style="color: #2d3748; margin: 0 0 0.5rem 0; font-size: 1.75rem; display: flex; align-items: center; gap: 0.75rem;">
            <i class="bi bi-person-circle" style="color: #4a5568;"></i> 
            Welcome back, {{ Auth::user()->name }}
        </h1>
        
        @if($assignedPlan)
            <p style="color: #718096; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                Your current active meal category is: 
                <span style="background: {{ $assignedPlan->badge_color }}15; color: {{ $assignedPlan->badge_color }}; padding: 0.25rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                    <i class="{{ $assignedPlan->icon }}"></i> {{ $assignedPlan->name }}
                </span>
            </p>
        @else
            <p style="color: #e53e3e; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                You haven't chosen a specialized health path yet. Showing our baseline menu items.
            </p>
        @endif
    </div>

    <h2 style="font-size: 1.5rem; color: #2d3748; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
        <i class="bi bi-journal-text" style="color: #6f42c1;"></i> 
        Your Tailored Menu Recommendations
    </h2>
    
    @if($meals->isEmpty())
        <div style="text-align: center; padding: 4rem 2rem; background: #ffffff; border-radius: 12px; border: 1px dashed #cbd5e0;">
            <i class="bi bi-egg-fried" style="font-size: 3rem; color: #a0aec0; display: block; margin-bottom: 1rem;"></i>
            <p style="color: #718096; margin: 0;">Our chefs are currently curating new dynamic dishes for this specific tier. Check back soon!</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
            @foreach($meals as $meal)
                <div style="background: #ffffff; border-radius: 12px; border: 1px solid #edf2f7; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    
                    <div style="background: #edf2f7; height: 180px; width: 100%; display: flex; align-items: center; justify-content: center; color: #a0aec0;">
                        @if($meal->image)
                            <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <i class="bi bi-camera" style="font-size: 2.5rem;"></i>
                        @endif
                    </div>
                    
                    <div style="padding: 1.5rem;">
                        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.15rem; color: #2d3748;">{{ $meal->name }}</h3>
                        <p style="color: #718096; font-size: 0.9rem; line-height: 1.5; margin-bottom: 1rem; height: 65px; overflow: hidden;">
                            {{ $meal->description }}
                        </p>
                        
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; text-align: center; background: #f7fafc; padding: 10px; border-radius: 8px; font-size: 0.75rem; color: #4a5568;">
                            <div>
                                <i class="bi bi-lightning-charge" style="color: #ffc107;"></i><br>
                                <strong>{{ $meal->calories }}</strong><br><span style="color: #a0aec0;">Cals</span>
                            </div>
                            <div>
                                <i class="bi bi-egg" style="color: #4ade80;"></i><br>
                                <strong>{{ $meal->protein }}g</strong><br><span style="color: #a0aec0;">Prot</span>
                            </div>
                            <div>
                                <i class="bi bi-moisture" style="color: #60a5fa;"></i><br>
                                <strong>{{ $meal->carbs }}g</strong><br><span style="color: #a0aec0;">Carbs</span>
                            </div>
                            <div>
                                <i class="bi bi-droplet" style="color: #f87171;"></i><br>
                                <strong>{{ $meal->fat }}g</strong><br><span style="color: #a0aec0;">Fat</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection