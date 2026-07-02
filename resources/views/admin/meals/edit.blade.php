@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 3rem 0; max-width: 600px;">
        <h2>Edit Meal: {{ $meal->name ?? 'Power Breakfast Bowl' }}</h2>
        <p style="color: var(--text-light); margin-bottom: 2rem;">Update the nutritional information, pricing, or
            categorization for this meal.</p>

        {{-- The action links directly to the update route with the meal ID --}}
        <form action="{{ route('admin.meals.update', $meal->id ?? 1) }}" method="POST" enctype="multipart/form-data"
            style="background: #fff; padding: 2rem; box-shadow: var(--shadow); border-radius: 8px;">
            @csrf
            {{-- CRITICAL: HTML forms only support GET/POST. This directive tells Laravel to treat it as a PUT request --}}
            @method('PUT')

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Name</label>
                <input type="text" name="name" value="{{ old('name', $meal->name ?? 'Power Breakfast Bowl') }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px;">
            </div>

            <div style="display: flex; gap: 1rem; margin-bottom: 1.25rem;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Price (RM)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $meal->price ?? '6.90') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px;">
                </div>
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Category</label>
                    <select name="category" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px;">
                        @php $currentCategory = old('category', $meal->category ?? 'breakfast'); @endphp
                        <option value="breakfast" {{ $currentCategory == 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                        <option value="lunch" {{ $currentCategory == 'lunch' ? 'selected' : '' }}>Lunch</option>
                        <option value="dinner" {{ $currentCategory == 'dinner' ? 'selected' : '' }}>Dinner</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Calories</label>
                    <input type="number" name="calories" value="{{ old('calories', $meal->calories ?? 206) }}"
                        style="width:100%; padding: 0.5rem;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Protein (g)</label>
                    <input type="number" name="protein" value="{{ old('protein', $meal->protein ?? 8) }}"
                        style="width:100%; padding: 0.5rem;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Carbs (g)</label>
                    <input type="number" name="carbs" value="{{ old('carbs', $meal->carbs ?? 21) }}"
                        style="width:100%; padding: 0.5rem;">
                </div>
                <div>
                    <label style="font-size: 0.85rem; font-weight: bold;">Fat (g)</label>
                    <input type="number" name="fat" value="{{ old('fat', $meal->fat ?? 9) }}"
                        style="width:100%; padding: 0.5rem;">
                </div>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Description</label>
                <textarea name="description" rows="3" required
                    placeholder="e.g., Protein bowl with fresh fruits, nuts, and Greek yogurt"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px; font-family: inherit;">{{ old('description', $meal->description ?? '') }}</textarea>
            </div>

            <div style="margin-bottom: 1.25rem;">
    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Meal Photo Cover</label>
    
    {{-- Show a small preview image if we are editing an existing item --}}
    @if(isset($meal) && $meal->image)
        <div style="margin-bottom: 0.5rem;">
            <img src="{{ asset('storage/' . $meal->image) }}" alt="Preview" style="width: 100px; height: auto; border-radius: 4px;">
        </div>
    @endif

    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 4px; background: #fafafa;">
    <small style="color: var(--text-light); display: block; margin-top: 0.25rem;">Supported formats: JPEG, PNG, JPG, WebP. Max size: 2MB.</small>
</div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Dietary Tags (Space
                    separated)</label>
                <input type="text" name="tags" value="{{ old('tags', $meal->tags ?? '') }}"
                    placeholder="e.g., Balanced Gluten-Free Vegetarian"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px;">
                <small style="color: var(--text-light); display: block; margin-top: 0.25rem;">Separate your badge tags with
                    spaces so the user interface can loop through them easily.</small>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn-primary" style="flex: 1; padding: 1rem;">Update Meal</button>
                <a href="{{ route('admin.meals.index') }}"
                    style="flex: 1; text-align: center; background: #eee; padding: 1rem; color: #333; text-decoration: none; border-radius: 4px;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
