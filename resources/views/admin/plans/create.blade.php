@extends('layouts.app', ['title' => 'Admin - Create Subscription Plan'])

@section('content')
<section class="page-header" style="background: #2D5016; padding: 3rem 0; color: #ffffff;">
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 0 1rem;">
        <h1>Management Console</h1>
        <p style="color: #e8f5e9; margin: 0.5rem 0 0 0;">Create and publish new subscription packages</p>
    </div>
</section>

<section class="admin-form-section" style="background: #f7fafc; padding: 4rem 0; min-height: 60vh;">
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 0 1rem;">
        
        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div style="background: #fff5f5; border-left: 4px solid #e53e3e; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                <ul style="margin: 0; padding-left: 1.25rem; color: #c53030; font-size: 0.95rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background: #ffffff; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; padding: 2.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem; border-bottom: 2px solid #edf2f7; padding-bottom: 1rem;">
                <span style="font-size: 1.5rem; color: #FF8C00;"><i class="bi bi-plus-circle-fill"></i></span>
                <h2 style="margin: 0; font-size: 1.5rem; color: #2d3748; font-weight: 800;">Plan Specifications</h2>
            </div>

            <form action="{{ route('admin.plans.store') }}" method="POST" id="create-plan-form">
                @csrf

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    {{-- Plan Name --}}
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">Plan Display Name <span style="color: #dc3545;">*</span></label>
                        <input type="text" name="name" id="plan-name" required value="{{ old('name') }}" placeholder="e.g., Weekly Premium" style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 1rem;">
                    </div>

                    {{-- Plan Identifier Slug --}}
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">System Key (Slug) <span style="color: #dc3545;">*</span></label>
                        <input type="text" name="slug" id="plan-slug" readonly required value="{{ old('slug') }}" placeholder="e.g., weekly-premium" style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0; background: #f7fafc; font-size: 1rem; color: #718096; cursor: not-allowed;">
                        <small style="color: #718096; display: block; margin-top: 0.25rem;">Generated automatically for internal JS operations</small>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    {{-- Price Field --}}
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">Pricing (RM) <span style="color: #dc3545;">*</span></label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <span style="position: absolute; left: 1rem; font-weight: bold; color: #a0aec0;">RM</span>
                            <input type="number" name="price" step="0.01" min="1" required value="{{ old('price') }}" placeholder="0.00" style="width: 100%; padding: 0.75rem 1rem 0.75rem 3rem; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 1rem; font-weight: 600;">
                        </div>
                    </div>

                    {{-- Billing Period --}}
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">Billing Cycle <span style="color: #dc3545;">*</span></label>
                        <select name="billing_period" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 1rem; background: #fff;">
                            <option value="week" {{ old('billing_period') == 'week' ? 'selected' : '' }}>Per Week (/week)</option>
                            <option value="month" {{ old('billing_period') == 'month' ? 'selected' : '' }}>Per Month (/month)</option>
                        </select>
                    </div>
                </div>

                {{-- Short Description --}}
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">Plan Description <span style="color: #dc3545;">*</span></label>
                    <input type="text" name="description" required value="{{ old('description') }}" placeholder="Summarize what this meal track achieves..." style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 1rem;">
                </div>

                {{-- Dynamic Features Management Panel --}}
                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #4a5568;">Plan Features & Benefits <span style="color: #dc3545;">*</span></label>
                    <div id="features-container" style="display: grid; gap: 0.5rem; margin-bottom: 0.75rem;">
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" name="features[]" required placeholder="e.g., 7 nutritionist curated meals" style="flex: 1; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0;">
                            <button type="button" class="btn-remove-feature" style="background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; border-radius: 8px; padding: 0 1rem; cursor: pointer;" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" id="btn-add-feature" style="background: #f7fafc; border: 1px dashed #cbd5e0; color: #4a5568; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
                        <i class="bi bi-plus-lg"></i> Append Additional Feature
                    </button>
                </div>

                {{-- Action Ribbons --}}
                <div style="display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid #edf2f7; padding-top: 1.5rem;">
                    <a href="{{ route('admin.plans.index') }}" style="background: #ffffff; border: 1px solid #cbd5e0; color: #4a5568; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;">Cancel</a>
                    <button type="submit" class="btn-primary" style="background: #2D5016; border: none; color: white; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#1e360f'" onmouseout="this.style.background='#2D5016'">Publish Plan</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const planNameInput = document.getElementById('plan-name');
        const planSlugInput = document.getElementById('plan-slug');
        const btnAddFeature = document.getElementById('btn-add-feature');
        const featuresContainer = document.getElementById('features-container');

        // Automatic URL slug generator based on Plan Name text typing
        planNameInput.addEventListener('input', function() {
            planSlugInput.value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // strip special chars
                .replace(/\s+/g, '-')         // exchange spaces for hyphens
                .replace(/-+/g, '-');         // remove duplicates
        });

        // Appends a fresh feature listing input group inside form panel
        btnAddFeature.addEventListener('click', function() {
            const row = document.createElement('div');
            row.style.display = 'flex';
            row.style.gap = '0.5rem';
            row.innerHTML = `
                <input type="text" name="features[]" required placeholder="Describe another benefit..." style="flex: 1; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0;">
                <button type="button" style="background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; border-radius: 8px; padding: 0 1rem; cursor: pointer;" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button>
            `;
            featuresContainer.appendChild(row);
        });
    });
</script>
@endpush