@extends('layouts.app', ['title' => 'Nutrition Guide - Healthy Bites'])

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Nutrition Guide</h1>
            <p>Understanding the science behind our specialized meal plans</p>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Nutrition for Hemodialysis Patients</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem; color: var(--text-light);">
                    Hemodialysis patients have unique nutritional needs. Our dialysis-friendly meals are specifically designed to help manage these requirements while still being delicious and satisfying.
                </p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Sodium Control</h3>
                        <p><strong>Target: &lt; 2000mg per day</strong></p>
                        <p>Excess sodium causes fluid retention and increases blood pressure. Our dialysis meals keep sodium levels low to reduce these risks.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Potassium Management</h3>
                        <p><strong>Target: 2000-3000mg per day</strong></p>
                        <p>High potassium levels can affect heart rhythm. We carefully control potassium content through ingredient selection and preparation methods.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Phosphorus Limits</h3>
                        <p><strong>Target: 800-1000mg per day</strong></p>
                        <p>Excess phosphorus weakens bones. Our meals limit phosphorus while maintaining nutritional balance.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Adequate Protein</h3>
                        <p><strong>Target: 1.2g per kg body weight</strong></p>
                        <p>Dialysis patients need more protein. We provide high-quality protein sources in appropriate amounts.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Fluid Management</h3>
                        <p><strong>Individualized limits</strong></p>
                        <p>Fluid intake is crucial. Our meals are designed to be satisfying while respecting fluid restrictions.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Calorie Adequacy</h3>
                        <p><strong>Target: 30-35 kcal per kg</strong></p>
                        <p>Adequate calories prevent muscle breakdown and maintain healthy body weight.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Nutrition for CKD Patients</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem; color: var(--text-light);">
                    Chronic Kidney Disease patients have different needs depending on their disease stage. Our CKD meals help slow disease progression and maintain quality of life.
                </p>
                
                <div class="diet-plans-grid">
                    <div class="diet-plan-card">
                        <h3 style="color: var(--primary-green); margin-bottom: 1rem;">Early Stage CKD</h3>
                        <ul class="diet-features">
                            <li>Moderate protein (0.8g/kg)</li>
                            <li>Limited sodium</li>
                            <li>Heart-healthy fats</li>
                            <li>High fiber intake</li>
                            <li>Blood pressure control</li>
                        </ul>
                    </div>
                    <div class="diet-plan-card">
                        <h3 style="color: var(--primary-green); margin-bottom: 1rem;">Advanced CKD</h3>
                        <ul class="diet-features">
                            <li>Lower protein (0.6-0.8g/kg)</li>
                            <li>Potassium restriction</li>
                            <li>Phosphorus control</li>
                            <li>Adequate calories</li>
                            <li>Vitamin D support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Fitness & Performance Nutrition</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem; color: var(--text-light);">
                    For fitness enthusiasts and athletes, proper nutrition is key to achieving your goals. Our fitness meals support muscle building, recovery, and optimal performance.
                </p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">High Protein</h3>
                        <p><strong>30-40g per meal</strong></p>
                        <p>Supports muscle growth and recovery. We use lean meats, fish, eggs, and plant proteins.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Complex Carbs</h3>
                        <p><strong>Energy for workouts</strong></p>
                        <p>Brown rice, quinoa, and sweet potatoes provide sustained energy for training.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Healthy Fats</h3>
                        <p><strong>Omega-3 rich sources</strong></p>
                        <p>Support recovery, reduce inflammation, and optimize hormone production.</p>
                    </div>
                    <div class="feature-card">
                        <h3 style="color: var(--primary-orange);">Micronutrients</h3>
                        <p><strong>Vitamins & minerals</strong></p>
                        <p>Colorful vegetables ensure you get all essential micronutrients for optimal health.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Understanding Macronutrients</h2>
            <div class="users-grid">
                <div class="user-card">
                    <h3 style="color: var(--primary-orange); margin-bottom: 0.5rem;">🍗 Protein</h3>
                    <p><strong>4 calories per gram</strong></p>
                    <p>Builds and repairs tissues, makes enzymes and hormones. Essential for muscle maintenance and immune function.</p>
                </div>
                <div class="user-card">
                    <h3 style="color: var(--primary-orange); margin-bottom: 0.5rem;">🍚 Carbohydrates</h3>
                    <p><strong>4 calories per gram</strong></p>
                    <p>Primary energy source for your body and brain. Choose complex carbs for sustained energy.</p>
                </div>
                <div class="user-card">
                    <h3 style="color: var(--primary-orange); margin-bottom: 0.5rem;">🥑 Fats</h3>
                    <p><strong>9 calories per gram</strong></p>
                    <p>Essential for hormone production, vitamin absorption, and cell health. Focus on healthy unsaturated fats.</p>
                </div>
                <div class="user-card">
                    <h3 style="color: var(--primary-orange); margin-bottom: 0.5rem;">💧 Water</h3>
                    <p><strong>0 calories</strong></p>
                    <p>Critical for all body functions. Needs vary based on activity level and health conditions.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Important Micronutrients</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="faq-grid">
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">Iron</h4>
                        <p>Essential for oxygen transport. Found in red meat, spinach, and fortified grains. Especially important for dialysis patients.</p>
                    </div>
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">Calcium</h4>
                        <p>Builds strong bones. Important to balance with phosphorus intake for kidney patients. Found in dairy, leafy greens.</p>
                    </div>
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">Vitamin D</h4>
                        <p>Supports bone health and immune function. Many people are deficient. We ensure adequate levels in our meals.</p>
                    </div>
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">B Vitamins</h4>
                        <p>Support energy metabolism and nerve function. Water-soluble, so dialysis patients need adequate intake.</p>
                    </div>
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">Vitamin C</h4>
                        <p>Antioxidant that supports immune health. Helps with iron absorption. Found in citrus, berries, peppers.</p>
                    </div>
                    <div class="faq-item">
                        <h4 style="color: var(--primary-green);">Magnesium</h4>
                        <p>Supports muscle and nerve function, blood pressure regulation. Important for heart health.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">How to Read Our Nutrition Labels</h2>
            <div style="max-width: 800px; margin: 0 auto;">
                <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-green); margin-bottom: 1.5rem;">Every meal comes with complete nutrition information:</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Calories:</strong> Total energy content of the meal
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Protein (g):</strong> Essential for tissue repair and muscle maintenance
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Carbohydrates (g):</strong> Your body's primary energy source
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Fat (g):</strong> Including breakdown of saturated vs unsaturated
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Sodium (mg):</strong> Critical for dialysis and CKD patients
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Potassium (mg):</strong> Monitored for kidney health
                        </td>
                        <li style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                            <strong style="color: var(--primary-orange);">Phosphorus (mg):</strong> Important for bone health
                        </td>
                        <li style="padding: 1rem;">
                            <strong style="color: var(--primary-orange);">Fiber (g):</strong> Supports digestive health
                        </td>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Ready for Nutritionist-Designed Meals?</h2>
            <p>Start your journey to better health with our specialized meal plans</p>
            <a href="{{ route('meals') }}" class="btn-primary btn-large">Browse Our Meals</a>
        </div>
    </section>
@endsection