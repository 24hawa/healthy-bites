@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 3rem 0; max-width: 600px; margin: 0 auto;">
        <h2>Add New Healthy Meal</h2>
        <p style="color: var(--text-light); margin-bottom: 2rem;">Fill out the nutrition details and diet targets for the catalog interface.</p>

        {{-- Validation Error Logger Display Alert Block --}}
        @if ($errors->any())
            <div style="background: #fff5f5; color: #c53030; border-left: 4px solid #e53e3e; padding: 1rem; margin-bottom: 1.5rem; border-radius: 6px;">
                <strong style="display: block; margin-bottom: 0.5rem;"><i class="bi bi-exclamation-triangle-fill"></i> Please resolve the following inputs:</strong>
                <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.9rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.meals.store') }}" method="POST" enctype="multipart/form-data"
            style="background: #fff; padding: 2rem; box-shadow: var(--shadow, 0 4px 6px rgba(0,0,0,0.05)); border-radius: 8px; border: 1px solid #e2e8f0;">
            @csrf

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Power Breakfast Bowl" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px;">
            </div>

            <div style="display: flex; gap: 1rem; margin-bottom: 1.25rem;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Price (RM)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="6.90" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px;">
                </div>
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Category</label>
                    <select name="category" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px; background-color: #fff;">
                        <option value="breakfast" {{ old('category') == 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                        <option value="lunch" {{ old('category') == 'lunch' ? 'selected' : '' }}>Lunch</option>
                        <option value="dinner" {{ old('category') == 'dinner' ? 'selected' : '' }}>Dinner</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Calories</label>
                    <input type="number" name="calories" value="{{ old('calories', 0) }}" style="width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Protein (g)</label>
                    <input type="number" name="protein" value="{{ old('protein', 0) }}" style="width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Carbs (g)</label>
                    <input type="number" name="carbs" value="{{ old('carbs', 0) }}" style="width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Fat (g)</label>
                    <input type="number" name="fat" value="{{ old('fat', 0) }}" style="width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px;">
                </div>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Description</label>
                <textarea name="description" rows="3" required
                    placeholder="e.g., Protein bowl with fresh fruits, nuts, and Greek yogurt"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px; font-family: inherit;">{{ old('description') }}</textarea>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Photo Cover</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px; background: #fafafa;">
                <small style="color: var(--text-light, #718096); display: block; margin-top: 0.25rem;">Supported formats: JPEG, PNG, JPG, WebP. Max size: 2MB.</small>
            </div> {{-- 🌟 FIXED: Added previously unclosed code block wrapper --}}

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Dietary Tags (Space separated)</label>
                <input type="text" name="tags" value="{{ old('tags') }}" placeholder="e.g., Balanced Gluten-Free Vegetarian"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color, #cbd5e0); border-radius: 4px;">
                <small style="color: var(--text-light, #718096); display: block; margin-top: 0.25rem;">Separate your badge tags with spaces so the user interface can loop through them easily.</small>
            </div>

            <div style="margin-bottom: 1.5rem; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px dashed #cbd5e0;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">
                    Target Diet Plan Category
                </label>
                
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <select id="diet_plan_select" name="diet_plan_id" style="flex: 1; padding: 0.75rem; border-radius: 6px; border: 1px solid #cbd5e0; font-size: 1rem; background: #fff;">
                        <option value="">-- General Menu (No Specific Medical Constraints) --</option>
                        @foreach(\App\Models\DietPlan::all() as $dietPlan)
                            <option value="{{ $dietPlan->id }}" {{ old('diet_plan_id') == $dietPlan->id ? 'selected' : '' }}>{{ $dietPlan->name }}</option>
                        @endforeach
                    </select>
                    
                    <button type="button" id="ai_analyze_btn" style="background: #6f42c1; color: white; border: none; padding: 0.75rem 1.25rem; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; transition: background 0.2s;">
                        <i class="bi bi-cpu-fill"></i> AI Suggest Diet
                    </button>
                </div>
                
                <p id="ai_feedback_log" style="margin: 0; font-size: 0.85rem; color: #718096; display: none; font-style: italic;"></p>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn-primary" style="flex: 1; padding: 1rem; font-weight: 600;">Save Meal</button>
                <a href="{{ route('admin.meals.index') }}"
                    style="flex: 1; text-align: center; background: #eee; padding: 1rem; color: #333; text-decoration: none; border-radius: 4px; font-weight: 600;">Cancel</a>
            </div>
        </form>
    </div>
@endsection

{{-- 🌟 FIXED: Wrapped script execution scope safely inside matching layouts stack --}}
@section('scripts')
<script>
document.getElementById('ai_analyze_btn').addEventListener('click', function() {
    const btn = this;
    const feedback = document.getElementById('ai_feedback_log');
    
    const payload = {
        calories: document.querySelector('input[name="calories"]')?.value || 0,
        protein: document.querySelector('input[name="protein"]')?.value || 0,
        carbs: document.querySelector('input[name="carbs"]')?.value || 0,
        fat: document.querySelector('input[name="fat"]')?.value || 0,
        category: document.querySelector('select[name="category"]')?.value || '',
    };

    btn.disabled = true;
    btn.style.background = '#4b2a85';
    btn.innerHTML = `<i class="bi bi-hourglass-split"></i> Processing Metrics...`;
    feedback.style.display = 'block';
    feedback.style.color = '#718096';
    feedback.innerText = "Analyzing macronutrient layout parameters...";

    fetch("{{ route('admin.meals.ai-analyze') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.style.background = '#6f42c1';
        btn.innerHTML = `<i class="bi bi-cpu-fill"></i> AI Suggest Diet`;

        if (data.success && data.diet_plan_id) {
            document.getElementById('diet_plan_select').value = data.diet_plan_id;
            feedback.style.color = '#276749';
            feedback.innerHTML = `<i class="bi bi-check-circle-fill"></i> <strong>AI Recommendation:</strong> ${data.reason}`;
        } else {
            feedback.style.color = '#c53030';
            feedback.innerText = "AI categorization completed but could not pinpoint an exact tier threshold match.";
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.style.background = '#6f42c1';
        btn.innerHTML = `<i class="bi bi-cpu-fill"></i> AI Suggest Diet`;
        feedback.style.color = '#c53030';
        feedback.innerText = "Network data submission error during structural analysis.";
        console.error(err);
    });
});
</script>
@endsection