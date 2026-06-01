@extends('layouts.app')

@section('title', 'About Us - Healthy Bites')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>About Healthy Bites</h1>
            <p>Revolutionizing nutrition for hemodialysis patients and health-conscious individuals</p>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h2 class="section-title">Our Mission</h2>
                <p style="font-size: 1.2rem; line-height: 1.8; color: var(--text-light); margin-bottom: 2rem;">
                    Kidney dialysis patients struggle to find fast, healthy meals with clear calorie and nutrient control due to limited time and choices. We're here to change that.
                </p>
                <p style="font-size: 1.2rem; line-height: 1.8; color: var(--text-light);">
                    Healthy Bites provides a personalized meal subscription service that delivers fast, calorie and nutrient-controlled meals specifically designed for hemodialysis patients, CKD patients, and health-conscious individuals.
                </p>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">The Challenge We're Solving</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⏰</div>
                    <h3>Limited Time</h3>
                    <p>Hemodialysis patients spend hours at treatment centers multiple times per week, leaving little time for meal preparation.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h3>Limited Choices</h3>
                    <p>Finding restaurant or delivery options that meet strict dietary requirements is nearly impossible.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Nutrient Tracking</h3>
                    <p>Monitoring sodium, potassium, phosphorus, and protein intake requires constant vigilance and expertise.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍👩‍👧‍👦</div>
                    <h3>Caregiver Burden</h3>
                    <p>Family members often lack the knowledge or time to prepare specialized kidney-friendly meals.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Our Solution</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">🤖</div>
                    <h3>AI-Enhanced Service</h3>
                    <p>Our AI personalization engine learns your preferences and suggests meals that match your health profile and taste preferences.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">🥗</div>
                    <h3>Specialized Diet Plans</h3>
                    <p>Pre-set plans for dialysis, CKD, fitness, and wellness - each designed by certified nutritionists.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">🚚</div>
                    <h3>Convenient Delivery</h3>
                    <p>Fresh, healthy meals delivered to your doorstep, just like your favorite food delivery app.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">💬</div>
                    <h3>24/7 AI Support</h3>
                    <p>Get instant answers to questions about food science, nutrition, and health concerns from our AI assistant.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Who We Serve</h2>
            <div class="users-grid">
                <div class="user-card">
                    <h3>🩺 Hemodialysis Patients</h3>
                    <p>Our primary focus. Meals with controlled sodium (&lt; 2000mg), limited potassium and phosphorus, and appropriate protein levels.</p>
                </div>
                <div class="user-card">
                    <h3>🫘 Chronic Kidney Disease Patients</h3>
                    <p>Kidney-friendly meals to help slow disease progression and maintain quality of life.</p>
                </div>
                <div class="user-card">
                    <h3>💪 Fitness Enthusiasts</h3>
                    <p>High-protein, balanced meals to support muscle building and athletic performance.</p>
                </div>
                <div class="user-card">
                    <h3>👔 Busy Professionals</h3>
                    <p>Health-conscious individuals who want nutritious meals without the time investment of cooking.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">Our Commitment</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h3>Quality Ingredients</h3>
                    <p>We use only fresh, high-quality ingredients sourced from trusted suppliers.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍⚕️</div>
                    <h3>Expert Nutrition</h3>
                    <p>Every meal is designed and reviewed by certified nutritionists and renal dietitians.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔬</div>
                    <h3>Scientifically Backed</h3>
                    <p>Our meal plans are based on the latest research in renal nutrition and health science.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌱</div>
                    <h3>Sustainable</h3>
                    <p>We're committed to sustainable practices and minimizing our environmental impact.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Transparent</h3>
                    <p>Complete nutritional information for every meal, clearly displayed and easy to understand.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">❤️</div>
                    <h3>Customer-Focused</h3>
                    <p>Your health and satisfaction are our top priorities. We're always here to help.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div style="max-width: 800px; margin: 0 auto;">
                <div style="display: flex; align-items: center; margin-bottom: 2rem; gap: 2rem;">
                    <div style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">1</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Visit Our Website</h3>
                        <p style="color: var(--text-light);">Browse our menu and explore meal options tailored to your needs.</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 2rem; gap: 2rem;">
                    <div style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">2</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Select Your Plan</h3>
                        <p style="color: var(--text-light);">Choose a subscription cycle that aligns best with your health targets.</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 2rem;">
                    <div style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">3</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Freshly Delivered</h3>
                        <p style="color: var(--text-light);">Enjoy custom nutrient-controlled dishes delivered straight to your home.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection