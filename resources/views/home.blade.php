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
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 4px 16px rgba(0, 0, 0, 0.15);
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
    {{-- Upgraded: Added flexbox centering properties to the main section --}}
    <section class="hero"
        style="
        background-image: url('{{ asset('images/hero-bg.png') }}'); 
        background-size: cover; 
        background-position: center; 
        position: relative;
        min-height: 80vh; {{-- Ensures the hero has a nice, tall vertical presence --}}
        display: flex;
        align-items: center;
    ">
        <div class="container" style="width: 100%;">
            {{-- Upgraded: Added 'margin: 0 auto' to shift the content block directly to the center --}}
            <div class="hero-content"
                style="
                max-width: 650px; 
                margin: 0 auto; {{-- This forces the box to center itself horizontally --}}
                background: rgba(255, 255, 255, 0.85); 
                backdrop-filter: blur(8px); 
                -webkit-backdrop-filter: blur(8px);
                padding: 3rem; 
                border-radius: 16px; 
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); 
                border: 1px solid rgba(255, 255, 255, 0.5);
                text-align: center; {{-- Optional: centers the typography inside the card too --}}
            ">
                <h1 style="margin-top: 0; color: #1a202c; line-height: 1.2;">Healthy Meals Made<br>Accessible For Everyone
                </h1>
                <p class="hero-subtitle" style="color: #4a5568; margin-bottom: 2rem; font-size: 1.1rem; line-height: 1.6;">
                    Personalized meal plans for all lifestyles — from health-conscious individuals to anyone seeking better
                    eating habits. Fast, fresh, and nutritionist-approved.
                </p>
                <div class="hero-buttons" style="display: flex; gap: 1rem; justify-content: center;">
                    {{-- Fixed named routes --}}
                    <a href="{{ route('meals.index') }}" class="btn-primary btn-large">Choose Your Meals</a>
                    <a href="{{ route('about') }}" class="btn-secondary btn-large">Learn More</a>
                </div>
            </div>
        </div>
    </section>


    <section class="stats-section" style="padding: 4rem 0; background: #ffffff;">
        <div class="container">
            {{-- Custom inline Grid fallback styling if your css/style.css grid isn't responsive --}}
            <div class="stats-grid"
                style="
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 2rem; 
            text-align: center;
        ">
                {{-- Stat 1: Happy Customers --}}
                <div class="stat-item" style="padding: 1.5rem; border-radius: 12px; transition: transform 0.2s;"
                    onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div
                        style="width: 50px; height: 50px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-number"
                        style="font-size: 2.25rem; font-weight: 800; color: #1a202c; margin-bottom: 0.25rem;">500+</div>
                    <div class="stat-label" style="font-size: 0.95rem; color: #718096; font-weight: 500;">Happy Customers
                    </div>
                </div>

                {{-- Stat 2: Healthy Meals --}}
                <div class="stat-item" style="padding: 1.5rem; border-radius: 12px; transition: transform 0.2s;"
                    onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div
                        style="width: 50px; height: 50px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                    <div class="stat-number"
                        style="font-size: 2.25rem; font-weight: 800; color: #1a202c; margin-bottom: 0.25rem;">50+</div>
                    <div class="stat-label" style="font-size: 0.95rem; color: #718096; font-weight: 500;">Healthy Meals
                    </div>
                </div>

                {{-- Stat 3: Nutritionist Approved --}}
                <div class="stat-item" style="padding: 1.5rem; border-radius: 12px; transition: transform 0.2s;"
                    onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div
                        style="width: 50px; height: 50px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <div class="stat-number"
                        style="font-size: 2.25rem; font-weight: 800; color: #1a202c; margin-bottom: 0.25rem;">100%</div>
                    <div class="stat-label" style="font-size: 0.95rem; color: #718096; font-weight: 500;">Nutritionist
                        Approved</div>
                </div>

                {{-- Stat 4: AI Support --}}
                <div class="stat-item" style="padding: 1.5rem; border-radius: 12px; transition: transform 0.2s;"
                    onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div
                        style="width: 50px; height: 50px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="stat-number"
                        style="font-size: 2.25rem; font-weight: 800; color: #1a202c; margin-bottom: 0.25rem;">24/7</div>
                    <div class="stat-label" style="font-size: 0.95rem; color: #718096; font-weight: 500;">AI Support</div>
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

    <section class="features" style="padding: 5rem 0; background: #f7fafc;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">Why
                Choose Healthy Bites?</h2>

            <div class="features-grid"
                style="
                display: grid; 
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
                gap: 2rem;
            ">
                {{-- Feature 1: AI-Powered Personalization --}}
                <div class="feature-card"
                    style="
                    background: #ffffff; 
                    padding: 2.5rem 2rem; 
                    border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
                    border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="feature-icon"
                        style="width: 60px; height: 60px; background: #fff4eb; color: #ff9f43; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">AI-Powered
                        Personalization</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Smart meal suggestions based
                        on your health conditions and preferences.</p>
                </div>

                {{-- Feature 2: Nutrient Controlled --}}
                <div class="feature-card"
                    style="
                    background: #ffffff; 
                    padding: 2.5rem 2rem; 
                    border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
                    border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="feature-icon"
                        style="width: 60px; height: 60px; background: #e8f5e9; color: #2e7d32; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Nutrient
                        Controlled</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Precise monitoring of
                        sodium, potassium, and macro balances built right in.</p>
                </div>

                {{-- Feature 3: Reliable Delivery --}}
                <div class="feature-card"
                    style="
                    background: #ffffff; 
                    padding: 2.5rem 2rem; 
                    border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
                    border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="feature-icon"
                        style="width: 60px; height: 60px; background: #fff4eb; color: #ff9f43; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Reliable
                        Delivery</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Fresh meals delivered
                        direct to your door right on schedule.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/meals.js') }}"></script>
@endpush
