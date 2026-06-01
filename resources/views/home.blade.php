@extends('layouts.app')

@section('title', 'Healthy Bites - Home')

{{-- Use push if your master layout uses @stack('styles') --}}
@push('styles')
<style>
    :root {
        --primary-orange: #FF8C00;
        --primary-green: #2D5016;
        --light-orange: #FFA726;
        --light-green: #4A7C2C;
        --bg-light: #F5F5F5;
        --text-dark: #333;
        --text-light: #666;
        --white: #fff;
        --border-color: #E0E0E0;
        --shadow: 0 2px 8px rgba(0,0,0,0.1);
        --shadow-hover: 0 4px 16px rgba(0,0,0,0.15);
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--text-dark);
        background-color: var(--white);
        overflow-x: hidden;
    }
</style>
@endpush

@section('content')
    <section class="hero" style="background-image: url('{{ asset('images/hero-bg.png') }}');">
        <div class="container">
            <div class="hero-content">
                <h1>Healthy Meals Made<br>Accessible For Everyone</h1>
                <p class="hero-subtitle">
                    Personalized meal plans for all lifestyles — from health-conscious individuals to anyone seeking better eating habits. Fast, fresh, and nutritionist-approved.
                </p>
                <div class="hero-buttons">
                    {{-- Fixed named routes --}}
                    <a href="{{ route('meals') }}" class="btn-primary btn-large">Choose Your Meals</a>
                    <a href="{{ route('about') }}" class="btn-secondary btn-large">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Healthy Meals</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Nutritionist Approved</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">AI Support</div>
                </div>
            </div>
        </div>
    </section>

    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How Healthy Bites Works</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Browse Our Menu</h3>
                    <p>Explore nutritionist-crafted meals designed for your specific health goals</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Let AI Suggest</h3>
                    <p>Our AI personalisation engine recommends perfect meals based on your health profile</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Pick Your Plan</h3>
                    <p>Choose weekly premium, monthly regular, or monthly premium subscriptions</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Enjoy Delivery</h3>
                    <p>Fresh, healthy meals delivered to your doorstep on your schedule</p>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2 class="section-title">Why Choose Healthy Bites?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🤖</div>
                    <h3>AI-Powered Personalization</h3>
                    <p>Smart meal suggestions based on your health conditions and preferences</p>
                </div>
                {{-- Added a couple placeholder cards so your layout grid doesn't look empty --}}
                <div class="feature-card">
                    <div class="feature-icon">🥗</div>
                    <h3>Nutrient Controlled</h3>
                    <p>Precise monitoring of sodium, potassium, and macro balances built right in</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3>Reliable Delivery</h3>
                    <p>Fresh meals delivered direct to your door right on schedule</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/meals.js') }}"></script>
@endpush