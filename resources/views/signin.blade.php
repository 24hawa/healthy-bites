@extends('layouts.app', ['title' => 'Sign In - Healthy Bites'])

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Ermm... Oh no...<br>Logging In is not available yet...</h1>
                <p class="hero-subtitle">This is a testing model and Minimum Viable Product for demonstration and validation. Comeback when we are launched officially!</p>
                <div class="hero-buttons">
                    <a href="{{ route('home') }}" class="btn-primary btn-large">Back Home</a>
                    <a href="{{ route('about') }}" class="btn-secondary btn-large">Learn More</a>
                </div>
            </div>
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
@endsection