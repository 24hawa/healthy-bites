@extends('layouts.app', ['title' => 'Modify User Subscription'])

@section('content')
<div class="container" style="padding: 60px 0; max-width: 600px; margin: auto;">
    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #edf2f7;">
        
        <h2 style="color: #2D5016; margin-top: 0; margin-bottom: 0.5rem;">Modify User Plan</h2>
        <p style="color: #718096; margin-bottom: 2rem;">Updating package subscription rules for <strong>{{ $user->name }}</strong> ({{ $user->email }}).</p>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Select Assigned Tier Package</label>
                <select name="plan_id" style="width: 100%; padding: 0.75rem; border-radius: 6px; border: 1px solid #cbd5e0; font-size: 1rem; color: #2d3748;">
                    <option value="">-- No Active Plan (Unsubscribed) --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ $user->plan_id == $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} — RM {{ number_format($plan->price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" style="background: #2D5016; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; flex: 1;">Save Changes</button>
                <a href="{{ route('admin.users.index') }}" style="background: #edf2f7; color: #4a5568; padding: 0.75rem 1.5rem; border-radius: 6px; font-weight: 600; text-decoration: none; text-align: center;">Cancel</a>
            </div>
        </form>

    </div>
</div>
@endsection