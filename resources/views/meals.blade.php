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
                        <option value="dialysis">Dialysis-Friendly</option>
                        <option value="ckd">CKD-Friendly</option>
                        <option value="fitness">Fitness</option>
                        <option value="wellness">Wellness</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <section class="meals-section">
        <div class="container">
            <div id="meals-grid" class="meals-grid">
                
                <div class="meal-card" data-category="breakfast" data-diet="wellness fitness">
                    <div class="meal-image">
                        <img src="{{ asset('images/power-breakfast-bowl.jpg') }}" alt="Power Breakfast Bowl" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22200%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22300%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2218%22 fill=%22%23666%22%3EPower Breakfast Bowl%3C/text%3E%3C/svg%3E'">
                        <button class="favorite-btn">♡</button>
                    </div>
                    <div class="meal-info">
                        <div class="meal-header">
                            <h3>Power Breakfast Bowl</h3>
                            <span class="meal-price">RM 6.90</span>
                        </div>
                        <p class="meal-description">Protein bowl with fresh fruits, nuts, and Greek yogurt</p>
                        <div class="meal-tags">
                            <span class="tag">Balanced</span>
                            <span class="tag">Gluten-Free</span>
                            <span class="tag">Vegetarian</span>
                        </div>
                        <div class="meal-nutrition">
                            <div class="nutrition-item"><span class="nutrition-value">206</span><span class="nutrition-label">cal</span></div>
                            <div class="nutrition-item"><span class="nutrition-value">8g</span><span class="nutrition-label">protein</span></div>
                            <div class="nutrition-item"><span class="nutrition-value">21g</span><span class="nutrition-label">carbs</span></div>
                            <div class="nutrition-item"><span class="nutrition-value">9g</span><span class="nutrition-label">fat</span></div>
                        </div>
                        <div class="meal-actions">
                            <button class="btn-secondary btn-customize">Customize</button>
                            <button class="btn-primary btn-add-to-plan" data-meal="Power Breakfast Bowl" data-price="6.90">Add to Plan</button>
                        </div>
                    </div>
                </div>

                </div>
        </div>
    </section>

    <section class="proceed-section">
        <div class="container">
            <div class="proceed-box">
                <h3>Ready to choose your subscription?</h3>
                <p>You have <span id="selected-meals-count">0</span> meals selected</p>
                <a href="{{ url('plans') }}" class="btn-primary btn-large">Choose Your Plan</a>
            </div>
        </div>
    </section>

    <div id="ai-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">🤖</div>
                <h2 style="margin-bottom: 0.5rem;">AI Meal Recommendations</h2>
                <p style="color: #666; font-size: 0.95rem;">Tell us about your health goals, and our AI will recommend the perfect meals for you!</p>
            </div>
            <form id="ai-form">
                @csrf <div class="form-group">
                    <label>What are your health goals? <span style="color: #dc3545;">*</span></label>
                    <select id="health-goal" required>
                        <option value="">Select your primary goal...</option>
                        <option value="Hemodialysis Management">🩺 Hemodialysis Management</option>
                        <option value="Chronic Kidney Disease">🫘 Chronic Kidney Disease</option>
                        <option value="Fitness & Muscle Building">💪 Fitness & Muscle Building</option>
                        <option value="Weight Loss">⚖️ Weight Loss</option>
                        <option value="General Wellness">🌿 General Wellness</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Dietary Requirements (Optional)</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" value="low-sodium"> 🧂 Low Sodium</label>
                        <label><input type="checkbox" value="low-potassium"> 🍌 Low Potassium</label>
                        <label><input type="checkbox" value="low-phosphorus"> 🥛 Low Phosphorus</label>
                        <label><input type="checkbox" value="vegetarian"> 🥗 Vegetarian</label>
                        <label><input type="checkbox" value="gluten-free"> 🌾 Gluten Free</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Daily Calorie Target (Optional)</label>
                    <input type="number" id="calorie-target" placeholder="e.g., 2000" min="1000" max="5000">
                    <small style="color: #666; display: block; margin-top: 0.25rem;">Typical range: 1500-3000 calories</small>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    💬 Get AI Recommendations
                </button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/meals.js') }}"></script>
@endsection