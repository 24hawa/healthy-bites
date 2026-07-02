@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Choose Your Perfect Meals</h1>
            <p>Each meal is carefully crafted by our nutritionists to support your health goals</p>
        </div>
    </section>

    <section class="filters-section">
        <div class="container">
            <div class="filters-bar">
                <div class="search-box">
                    <input type="text" id="meal-search" placeholder="Search meals...">
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-category="all">All</button>
                    <button class="filter-btn" data-category="breakfast">Breakfast</button>
                    <button class="filter-btn" data-category="lunch">Lunch</button>
                    <button class="filter-btn" data-category="dinner">Dinner</button>
                </div>
                <div class="diet-filters">
                    <select id="diet-filter">
                        <option value="all">All Diets</option>
                        @foreach (\App\Models\DietPlan::all() as $dietPlan)
                            <option value="{{ $dietPlan->slug }}">{{ $dietPlan->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </section>

    <section class="meals-section">
        <div class="container">
            <div id="meals-grid" class="meals-grid">

                @forelse(\App\Models\Meal::with('dietPlan')->get() as $meal)
                    <div class="meal-card" data-category="{{ strtolower($meal->category) }}"
                        data-diet="{{ $meal->dietPlan ? $meal->dietPlan->slug : '' }}">
                        <div class="meal-image" style="position: relative;">
                            @if ($meal->image)
                                <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}">
                            @else
                                <img src="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22200%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22300%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2218%22 fill=%22%23666%22%3E{{ urlencode($meal->name) }}%3C/text%3E%3C/svg%3E"
                                    alt="{{ $meal->name }}">
                            @endif

                            <button class="favorite-btn" style="position: absolute; top: 1rem; right: 1rem; z-index: 10;">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="meal-info">
                            <div class="meal-header">
                                <h3>{{ $meal->name }}</h3>
                                <span class="meal-price">RM {{ number_format($meal->price ?? 6.9, 2) }}</span>
                            </div>
                            <p class="meal-description">{{ $meal->description }}</p>

                            <div class="meal-tags">
                                @if ($meal->dietPlan)
                                    <span class="tag"
                                        style="background: {{ $meal->dietPlan->badge_color }}15; color: {{ $meal->dietPlan->badge_color }}; font-weight: 600;">
                                        <i class="{{ $meal->dietPlan->icon }}"></i> {{ $meal->dietPlan->name }}
                                    </span>
                                @endif
                                <span class="tag">{{ ucfirst($meal->category) }}</span>
                            </div>

                            <div class="meal-nutrition">
                                <div class="nutrition-item"><span class="nutrition-value">{{ $meal->calories }}</span><span
                                        class="nutrition-label">cal</span></div>
                                <div class="nutrition-item"><span class="nutrition-value">{{ $meal->protein }}g</span><span
                                        class="nutrition-label">protein</span></div>
                                <div class="nutrition-item"><span class="nutrition-value">{{ $meal->carbs }}g</span><span
                                        class="nutrition-label">carbs</span></div>
                                <div class="nutrition-item"><span class="nutrition-value">{{ $meal->fat }}g</span><span
                                        class="nutrition-label">fat</span></div>
                            </div>

                            <div class="meal-actions">
                                <button class="btn-secondary btn-customize" data-id="{{ $meal->id }}"
                                    data-name="{{ $meal->name }}">Customize</button>
                                <button class="btn-primary btn-add-to-plan" data-id="{{ $meal->id }}"
                                    data-meal="{{ $meal->name }}" data-price="{{ $meal->price ?? 6.9 }}">Add to
                                    Plan</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        style="text-align: center; width: 100%; grid-column: 1 / -1; padding: 4rem 2rem; background: #ffffff; border-radius: 12px; border: 1px dashed #cbd5e0;">
                        <i class="bi bi-egg-fried"
                            style="font-size: 3rem; color: #a0aec0; display: block; margin-bottom: 1rem;"></i>
                        <p style="color: #718096; margin: 0;">No dynamic meals compiled inside the menu dashboard database
                            yet.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <section class="proceed-section">
        <div class="container">
            <div class="proceed-box">
                <h3>Ready to choose your subscription?</h3>
                <p>You have <span id="selected-meals-count" style="font-weight: 700; color: #6f42c1;">0</span> meals
                    selected</p>
                <a href="{{ url('plans') }}" class="btn-primary btn-large">Choose Your Plan</a>
            </div>
        </div>
    </section>

    {{-- AI Modal Structure --}}
    <div id="ai-modal" class="modal">
        <div class="modal-content" style="border-radius: 20px; padding: 2.5rem;">
            <span class="close">&times;</span>
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 2.5rem; color: #6f42c1; margin-bottom: 0.5rem;"><i class="bi bi-cpu-fill"></i></div>
                <h2 style="margin-bottom: 0.5rem; font-weight: 800;">AI Meal Recommendations</h2>
                <p style="color: #666; font-size: 0.95rem;">Tell us about your health goals, and our AI will recommend the
                    perfect meals for you!</p>
            </div>
            <form id="ai-form">
                @csrf
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">What are your health goals?
                        <span style="color: #dc3545;">*</span></label>
                    <select id="health-goal" required
                        style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0;">
                        <option value="">Select your primary goal...</option>
                        <option value="Hemodialysis Management">Hemodialysis Management</option>
                        <option value="Chronic Kidney Disease">Chronic Kidney Disease</option>
                        <option value="Fitness & Muscle Building">Fitness & Muscle Building</option>
                        <option value="Weight Loss">Weight Loss</option>
                        <option value="General Wellness">General Wellness</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Dietary Requirements
                        (Optional)</label>
                    <div class="checkbox-group"
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;"><input
                                type="checkbox" value="low-sodium"> Low Sodium</label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;"><input
                                type="checkbox" value="low-potassium"> Low Potassium</label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;"><input
                                type="checkbox" value="low-phosphorus"> Low Phosphorus</label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;"><input
                                type="checkbox" value="vegetarian"> Vegetarian</label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;"><input
                                type="checkbox" value="gluten-free"> Gluten Free</label>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Daily Calorie Target
                        (Optional)</label>
                    <input type="number" id="calorie-target" placeholder="e.g., 2000" min="1000" max="5000"
                        style="width: 100%; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #cbd5e0;">
                    <small style="color: #666; display: block; margin-top: 0.25rem;">Typical range: 1500-3000
                        calories</small>
                </div>
                <button type="submit" class="btn-primary"
                    style="width: 100%; padding: 1rem; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-weight: 700;">
                    <i class="bi bi-chat-left-dots-fill"></i> Get AI Recommendations
                </button>
            </form>
        </div>
    </div>

    {{-- Customize Remark Modal --}}
    <div id="customize-modal" class="modal"
        style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
        <div class="modal-content"
            style="background: #ffffff; border-radius: 16px; padding: 2rem; max-width: 500px; width: 90%; margin: auto; position: relative;">
            <span class="close-customize"
                style="position: absolute; top: 1rem; right: 1.25rem; font-size: 1.5rem; cursor: pointer; color: #a0aec0;">&times;</span>
            <div style="margin-bottom: 1.5rem;">
                <h2 id="customize-title"
                    style="font-size: 1.35rem; font-weight: 800; color: #2d3748; margin-bottom: 0.5rem;">Customize Your
                    Meal</h2>
                <p style="color: #718096; font-size: 0.9rem; margin: 0;">Specify details like ingredients to remove or
                    preparation notes below.</p>
            </div>
            <input type="hidden" id="customize-meal-id">
            <input type="hidden" id="customize-meal-name">
            <input type="hidden" id="customize-meal-price">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Special Preparation
                    Notes / Remarks</label>
                <textarea id="custom-remark" rows="4"
                    placeholder="e.g., No salt, swap to extra broccoli, allergy adjustments..."
                    style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #cbd5e0; font-family: inherit; font-size: 0.95rem; resize: none;"></textarea>
            </div>
            <button id="save-custom-btn" class="btn-primary"
                style="width: 100%; padding: 0.85rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-weight: 600;">
                <i class="bi bi-check-lg"></i> Apply Customization & Add
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const isAuthenticated = @json(Auth::check());
        const loginUrl = "{{ route('login') }}";

        document.addEventListener('DOMContentLoaded', function() {
            const customizeModal = document.getElementById('customize-modal');
            const closeCustomize = document.querySelector('.close-customize');
            const saveCustomBtn = document.getElementById('save-custom-btn');

            updateCartBadgeCount();

            // Intercept Customize Click Event 
            document.querySelectorAll('.btn-customize').forEach(button => {
                button.addEventListener('click', function() {
                    const mealId = this.getAttribute('data-id');
                    const mealName = this.getAttribute('data-name');
                    const mealCard = this.closest('.meal-card');

                    // 🌟 Defensive Fallback Adjustment Added
                    const rawPrice = mealCard.querySelector('.btn-add-to-plan').getAttribute(
                        'data-price');
                    const mealPrice = parseFloat(rawPrice) || 6.90;

                    document.getElementById('customize-meal-id').value = mealId;
                    document.getElementById('customize-meal-name').value = mealName;
                    document.getElementById('customize-meal-price').value = mealPrice;
                    document.getElementById('customize-title').innerHTML =
                        `<i class="bi bi-sliders" style="color: #6f42c1;"></i> Customize ${mealName}`;
                    document.getElementById('custom-remark').value = '';

                    customizeModal.style.display = 'flex';
                });
            });

            if (closeCustomize) {
                closeCustomize.addEventListener('click', () => {
                    customizeModal.style.display = 'none';
                });
            }

            saveCustomBtn.addEventListener('click', function() {
                const id = document.getElementById('customize-meal-id').value;
                const name = document.getElementById('customize-meal-name').value;
                const price = document.getElementById('customize-meal-price').value;
                const remark = document.getElementById('custom-remark').value.trim();

                addMealToCartStorage({
                    id,
                    name,
                    price,
                    remark
                });
                customizeModal.style.display = 'none';
            });

            document.querySelectorAll('.btn-add-to-plan').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id') || 'legacy';
                    const name = this.getAttribute('data-meal');
                    const price = this.getAttribute('data-price');

                    addMealToCartStorage({
                        id,
                        name,
                        price,
                        remark: ''
                    });
                });
            });

            function addMealToCartStorage(item) {
                let cart = JSON.parse(localStorage.getItem('healthy_bites_cart')) || [];

                // 🌟 FIXED: Tracking item properties from the configuration object correctly
                cart.push({
                    id: item.id,
                    name: item.name,
                    price: parseFloat(item.price) || 6.90,
                    remark: item.remark || null,
                    timestamp: new Date().getTime()
                });

                localStorage.setItem('healthy_bites_cart', JSON.stringify(cart));
                updateCartBadgeCount();

                // Optional UI Feedback sanity check
                alert(`${item.name} successfully added to your meal plan!`);
            }

            function updateCartBadgeCount() {
                let cart = JSON.parse(localStorage.getItem('healthy_bites_cart')) || [];
                const counterElement = document.getElementById('selected-meals-count');
                if (counterElement) {
                    counterElement.innerText = cart.length;
                }
            }
        });
    </script>
    {{-- This file below handles searching & tabs filtering only. Clean segregation! --}}
    <script src="{{ asset('js/meals.js') }}"></script>
@endpush
