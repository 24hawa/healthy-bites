@extends('layouts.app')

@section('content')
<div class="container" style="padding: 3rem 0; max-width: 1000px; margin: 0 auto;">
    
    {{-- Header Layout --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="margin: 0; color: #2d3748; font-size: 1.75rem;">Admin Meal Management</h2>
            <p style="margin: 0.25rem 0 0 0; color: #718096; font-size: 0.95rem;">Create, update, or remove meals from the customer catalog.</p>
        </div>
        {{-- 🌟 Fixed route name targeting pattern --}}
        <a href="{{ route('admin.meals.create') }}" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.25rem; font-weight: 600;">
            <i class="bi bi-plus-lg"></i> Add New Meal
        </a>
    </div>

    {{-- Alert Banner --}}
    @if(session('success'))
        <div style="background: #e6fffa; color: #234e52; border-left: 4px solid #319795; padding: 1rem; margin-bottom: 1.5rem; border-radius: 6px; font-weight: 500; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: inline-flex; align-items: center; gap: 0.5rem; width: 100%;">
            <i class="bi bi-check-circle-fill" style="color: #319795;"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Main Admin Card Wrapper --}}
    <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f7fafc; border-bottom: 2px solid #edf2f7; color: #4a5568; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700;">Image</th>
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700;">Meal Name</th>
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700;">Category</th>
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700;">Price</th>
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700;">Calories</th>
                        <th style="padding: 1.25rem 1.5rem; font-weight: 700; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody style="color: #4a5568; font-size: 0.95rem;">
                    
                    {{-- 🌟 Dynamic Database Collection Engine --}}
                    @forelse($meals as $meal)
                        <tr style="border-bottom: 1px solid #edf2f7; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                            
                            {{-- Image Thumbnail Column --}}
                            <td style="padding: 1rem 1.5rem; vertical-align: middle;">
                                <div style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden; background: #edf2f7; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                    @if($meal->image)
                                        <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <i class="bi bi-egg-fried" style="font-size: 1.5rem; color: #a0aec0;"></i>
                                    @endif
                                </div>
                            </td>

                            {{-- Name Column --}}
                            <td style="padding: 1rem 1.5rem; font-weight: 600; color: #1a202c; vertical-align: middle;">
                                {{ $meal->name }}
                                @if($meal->dietPlan)
                                    <span style="display: block; font-size: 0.75rem; color: {{ $meal->dietPlan->badge_color }}; margin-top: 0.25rem; font-weight: 500;">
                                        <i class="{{ $meal->dietPlan->icon }}"></i> {{ $meal->dietPlan->name }}
                                    </span>
                                @endif
                            </td>
                            
                            {{-- Category Badge Column --}}
                            <td style="padding: 1rem 1.5rem; vertical-align: middle;">
                                <span style="background: #ebf8ff; color: #2b6cb0; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 600; text-transform: capitalize;">
                                    {{ $meal->category }}
                                </span>
                            </td>
                            
                            {{-- Price Column --}}
                            <td style="padding: 1rem 1.5rem; font-weight: 600; color: #2d3748; vertical-align: middle;">
                                RM {{ number_format($meal->price, 2) }}
                            </td>
                            
                            {{-- Calories Column --}}
                            <td style="padding: 1rem 1.5rem; color: #718096; vertical-align: middle;">
                                {{ $meal->calories }} cal
                            </td>
                            
                            {{-- Dynamic Action Forms Column --}}
                            <td style="padding: 1rem 1.5rem; text-align: center; vertical-align: middle; white-space: nowrap;">
                                <a href="{{ route('admin.meals.edit', $meal->id) }}" style="display: inline-flex; align-items: center; gap: 0.35rem; color: #3182ce; font-weight: 600; text-decoration: none; margin-right: 1.25rem; font-size: 0.9rem; transition: color 0.2s;" onmouseover="this.style.color='#2b6cb0'" onmouseout="this.style.color='#3182ce'">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.meals.destroy', $meal->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this option?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #e53e3e; font-weight: 600; cursor: pointer; padding: 0; font-family: inherit; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.35rem; transition: color 0.2s;" onmouseover="this.style.color='#c53030'" onmouseout="this.style.color='#e53e3e'">
                                        <i class="bi bi-trash3-fill"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        {{-- Clean Fallback Empty State --}}
                        <tr>
                            <td colspan="6" style="padding: 3rem; text-align: center; color: #a0aec0;">
                                <i class="bi bi-inbox" style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;"></i>
                                No items found in the meal catalog. Click "Add New Meal" to begin.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection