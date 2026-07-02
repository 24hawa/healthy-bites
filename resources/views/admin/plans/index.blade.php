@extends('layouts.app', ['title' => 'Manage Plans'])

@section('content')
<section class="page-header" style="background: #2D5016; padding: 2.5rem 0; color: #ffffff;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="margin: 0;">Subscription Packages</h1>
            <p style="color: #e8f5e9; margin: 0.5rem 0 0 0;">Review, modify, or expand your available member subscription tiers.</p>
        </div>
        <a href="{{ route('admin.plans.create') }}" style="background: #FF8C00; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <i class="bi bi-plus-lg"></i> Create New Plan
        </a>
    </div>
</section>

<section style="background: #f7fafc; padding: 3rem 0; min-height: 65vh;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem;">
        
        {{-- Success Notifications --}}
        @if(session('success'))
            <div style="background: #f0fff4; border-left: 4px solid #38a169; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #276749;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Main Table Container --}}
        <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; overflow: hidden;">
            @if($plans->isEmpty())
                <div style="text-align: center; padding: 4rem 2rem;">
                    <div style="color: #cbd5e0; font-size: 3.5rem; margin-bottom: 1rem;"><i class="bi bi-card-checklist"></i></div>
                    <h3 style="color: #4a5568; margin: 0 0 0.5rem 0;">No Plans Found</h3>
                    <p style="color: #718096; margin: 0 0 1.5rem 0;">You haven't created any subscription tiers yet.</p>
                    <a href="{{ route('admin.plans.create') }}" style="color: #FF8C00; font-weight: 600; text-decoration: none;">Create your first plan &rarr;</a>
                </div>
            @else
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #edf2f7; color: #4a5568; font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th style="padding: 1rem 1.5rem;">Plan Name</th>
                            <th style="padding: 1rem 1.5rem;">Slug</th>
                            <th style="padding: 1rem 1.5rem;">Price</th>
                            <th style="padding: 1rem 1.5rem;">Created At</th>
                            <th style="padding: 1rem 1.5rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="color: #2d3748; font-size: 0.95rem;">
                        @foreach($plans as $plan)
                            <tr style="border-bottom: 1px solid #edf2f7;">
                                <td style="padding: 1.25rem 1.5rem; font-weight: 600; color: #2d3748;">
                                    {{ $plan->name }}
                                </td>
                                <td style="padding: 1.25rem 1.5rem; color: #718096; font-family: monospace;">
                                    {{ $plan->slug }}
                                </td>
                                <td style="padding: 1.25rem 1.5rem; font-weight: 600; color: #2D5016;">
                                    RM {{ number_format($plan->price, 2) }}
                                </td>
                                <td style="padding: 1.25rem 1.5rem; color: #718096;">
                                    {{ $plan->created_at->format('M d, Y') }}
                                </td>
                                <td style="padding: 1.25rem 1.5rem; text-align: right;">
                                    {{-- Placeholder action links for editing/deleting down the road --}}
                                    <a href="#" style="color: #4a5568; text-decoration: none; margin-right: 1rem; font-size: 0.9rem;"><i class="bi bi-pencil-square"></i> Edit</a>
                                    <a href="#" style="color: #e53e3e; text-decoration: none; font-size: 0.9rem;"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</section>
@endsection