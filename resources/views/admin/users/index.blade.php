@extends('layouts.app', ['title' => 'Manage Users'])

@section('content')
<section class="page-header" style="background: #2D5016; padding: 2.5rem 0; color: #ffffff;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem;">
        <h1 style="margin: 0;">User Management Station</h1>
        <p style="color: #e8f5e9; margin: 0.5rem 0 0 0;">Monitor registrations, view assigned active plans, and modify subscription metrics.</p>
    </div>
</section>

<section style="background: #f7fafc; padding: 3rem 0; min-height: 65vh;">
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1rem;">
        
        {{-- Success & Error Banner Alerts --}}
        @if(session('success'))
            <div style="background: #f0fff4; border-left: 4px solid #38a169; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #276749;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background: #fff5f5; border-left: 4px solid #e53e3e; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #c53030;">
                {{ session('error') }}
            </div>
        @endif

        <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #edf2f7; color: #4a5568; font-weight: 700; font-size: 0.9rem; text-transform: uppercase;">
                        <th style="padding: 1rem 1.5rem;">User Details</th>
                        <th style="padding: 1rem 1.5rem;">Account Type</th>
                        <th style="padding: 1rem 1.5rem;">Assigned Plan</th>
                        <th style="padding: 1rem 1.5rem;">Join Date</th>
                        <th style="padding: 1rem 1.5rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody style="color: #2d3748; font-size: 0.95rem;">
                    @foreach($users as $u)
                        <tr style="border-bottom: 1px solid #edf2f7;">
                            <td style="padding: 1.25rem 1.5rem;">
                                <div style="font-weight: 600;">{{ $u->name }}</div>
                                <div style="color: #718096; font-size: 0.85rem;">{{ $u->email }}</div>
                            </td>
                            <td style="padding: 1.25rem 1.5rem;">
                                @if($u->is_admin)
                                    <span style="background: #e2e8f0; color: #4a5568; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">Administrator</span>
                                @else
                                    <span style="background: #ebf8ff; color: #2b6cb0; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">Customer</span>
                                @endif
                            </td>
                            <td style="padding: 1.25rem 1.5rem; font-weight: 600; color: #2D5016;">
                                {{ $u->plan ? $u->plan->name : 'No Active Plan' }}
                            </td>
                            <td style="padding: 1.25rem 1.5rem; color: #718096;">
                                {{ $u->created_at->format('M d, Y') }}
                            </td>
                            <td style="padding: 1.25rem 1.5rem; text-align: right;">
                                <a href="{{ route('admin.users.edit', $u->id) }}" style="color: #4a5568; text-decoration: none; margin-right: 1rem; font-size: 0.9rem;"><i class="bi bi-pencil-square"></i> Change Plan</a>
                                
                                @if(auth()->id() !== $u->id)
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you absolutely certain you want to permanently delete this user account? This action is irreversible.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: #e53e3e; cursor: pointer; padding: 0; font-size: 0.9rem;"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection