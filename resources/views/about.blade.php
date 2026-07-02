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
                    Kidney dialysis patients struggle to find fast, healthy meals with clear calorie and nutrient control
                    due to limited time and choices. We're here to change that.
                </p>
                <p style="font-size: 1.2rem; line-height: 1.8; color: var(--text-light);">
                    Healthy Bites provides a personalized meal subscription service that delivers fast, calorie and
                    nutrient-controlled meals specifically designed for hemodialysis patients, CKD patients, and
                    health-conscious individuals.
                </p>
            </div>
        </div>
    </section>

    <section class="challenges" style="background: var(--bg-light, #f7fafc); padding: 5rem 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">The
                Challenge We're Solving</h2>

            <div class="features-grid"
                style="
                display: grid; 
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
                gap: 2rem;
            ">
                {{-- Challenge 1: Limited Time --}}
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
                        style="width: 60px; height: 60px; background: #fff5f5; color: #e53e3e; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Limited Time
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Hemodialysis patients spend
                        hours at treatment centers multiple times per week, leaving little time for meal preparation.</p>
                </div>

                {{-- Challenge 2: Limited Choices --}}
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
                        style="width: 60px; height: 60px; background: #fff5f5; color: #e53e3e; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Limited Choices
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Finding restaurant or
                        delivery options that meet strict dietary requirements is nearly impossible.</p>
                </div>

                {{-- Challenge 3: Nutrient Tracking --}}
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
                        style="width: 60px; height: 60px; background: #fff5f5; color: #e53e3e; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-activity"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Nutrient
                        Tracking</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Monitoring sodium,
                        potassium, phosphorus, and protein intake requires constant vigilance and expertise.</p>
                </div>

                {{-- Challenge 4: Caregiver Burden --}}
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
                        style="width: 60px; height: 60px; background: #fff5f5; color: #e53e3e; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Caregiver
                        Burden</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Family members often lack
                        the knowledge or time to prepare specialized kidney-friendly meals.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="solutions" style="padding: 5rem 0; background: #ffffff;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">Our
                Solution</h2>

            <div class="steps-grid"
                style="
                display: grid; 
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
                gap: 2rem;
            ">
                {{-- Solution 1: AI-Enhanced Service --}}
                <div class="step-card"
                    style="
                    background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    text-align: center; transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-number"
                        style="width: 55px; height: 55px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">AI-Enhanced
                        Service</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Our AI personalization
                        engine learns your preferences and suggests meals that match your health profile and taste
                        preferences.</p>
                </div>

                {{-- Solution 2: Specialized Diet Plans --}}
                <div class="step-card"
                    style="
                    background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    text-align: center; transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-number"
                        style="width: 55px; height: 55px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Specialized Diet
                        Plans</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Pre-set plans for dialysis,
                        CKD, fitness, and wellness - each designed by certified nutritionists.</p>
                </div>

                {{-- Solution 3: Convenient Delivery --}}
                <div class="step-card"
                    style="
                    background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    text-align: center; transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-number"
                        style="width: 55px; height: 55px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Convenient
                        Delivery</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Fresh, healthy meals
                        delivered to your doorstep, just like your favorite food delivery app.</p>
                </div>

                {{-- Solution 4: 24/7 AI Support --}}
                <div class="step-card"
                    style="
                    background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    text-align: center; transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-number"
                        style="width: 55px; height: 55px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">24/7 AI Support
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Get instant answers to
                        questions about food science, nutrition, and health concerns from our AI assistant.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="who-we-serve" style="background: var(--bg-light, #f7fafc); padding: 5rem 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">Who We
                Serve</h2>

            <div class="users-grid"
                style="
                display: grid; 
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
                gap: 2rem;
            ">
                {{-- User 1: Hemodialysis Patients --}}
                <div class="user-card"
                    style="
                    background: #ffffff; padding: 2.5rem 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)';" onmouseout="this.style.transform='none';">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #2e7d32;">
                        <i class="bi bi-heart-pulse" style="font-size: 1.5rem;"></i>
                        <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0; font-weight: 700;">Hemodialysis Patients
                        </h3>
                    </div>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Our primary focus. Meals
                        with controlled sodium (&lt; 2000mg), limited potassium and phosphorus, and appropriate protein
                        levels.</p>
                </div>

                {{-- User 2: Chronic Kidney Disease Patients --}}
                <div class="user-card"
                    style="
                    background: #ffffff; padding: 2.5rem 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)';" onmouseout="this.style.transform='none';">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #ff9f43;">
                        <i class="bi bi-shield-plus" style="font-size: 1.5rem;"></i>
                        <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0; font-weight: 700;">CKD Patients</h3>
                    </div>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Kidney-friendly meals to
                        help slow disease progression and maintain quality of life.</p>
                </div>

                {{-- User 3: Fitness Enthusiasts --}}
                <div class="user-card"
                    style="
                    background: #ffffff; padding: 2.5rem 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)';" onmouseout="this.style.transform='none';">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #2e7d32;">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 1.5rem;"></i>
                        <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0; font-weight: 700;">Fitness Enthusiasts
                        </h3>
                    </div>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">High-protein, balanced
                        meals to support muscle building and athletic performance.</p>
                </div>

                {{-- User 4: Busy Professionals --}}
                <div class="user-card"
                    style="
                    background: #ffffff; padding: 2.5rem 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    transition: all 0.3s ease;
                "
                    onmouseover="this.style.transform='translateY(-8px)';" onmouseout="this.style.transform='none';">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: #ff9f43;">
                        <i class="bi bi-briefcase-fill" style="font-size: 1.5rem;"></i>
                        <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0; font-weight: 700;">Busy Professionals
                        </h3>
                    </div>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Health-conscious
                        individuals who want nutritious meals without the time investment of cooking.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="commitments" style="padding: 5rem 0; background: #ffffff;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title" style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">Our Commitment</h2>
            
            <div class="features-grid" style="
                display: grid; 
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
                gap: 2rem;
            ">
                {{-- Commitment 1: Quality Ingredients --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #2e7d32; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Quality Ingredients</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">We use only fresh, high-quality ingredients sourced from trusted suppliers.</p>
                    </div>
                </div>

                {{-- Commitment 2: Expert Nutrition --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #ff9f43; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Expert Nutrition</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">Every meal is designed and reviewed by certified nutritionists and renal dietitians.</p>
                    </div>
                </div>

                {{-- Commitment 3: Scientifically Backed --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #2e7d32; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-journal-medical"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Scientifically Backed</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">Our meal plans are based on the latest research in renal nutrition and health science.</p>
                    </div>
                </div>

                {{-- Commitment 4: Sustainable --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #ff9f43; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-flower1"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Sustainable</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">We're committed to sustainable practices and minimizing our environmental impact.</p>
                    </div>
                </div>

                {{-- Commitment 5: Transparent --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #2e7d32; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-bar-chart-line-fill"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Transparent</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">Complete nutritional information for every meal, clearly displayed and easy to understand.</p>
                    </div>
                </div>

                {{-- Commitment 6: Customer-Focused --}}
                <div class="feature-card" style="
                    background: #ffffff; padding: 2rem; border-radius: 16px; 
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; 
                    display: flex; gap: 1.25rem; transition: all 0.3s ease;
                " onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
                    <div style="color: #ff9f43; font-size: 1.75rem; flex-shrink: 0;"><i class="bi bi-heart-fill"></i></div>
                    <div>
                        <h3 style="font-size: 1.15rem; color: #2d3748; margin: 0 0 0.5rem 0; font-weight: 700;">Customer-Focused</h3>
                        <p style="color: #718096; margin: 0; line-height: 1.5; font-size: 0.9rem;">Your health and satisfaction are our top priorities. We're always here to help.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div style="max-width: 800px; margin: 0 auto;">
                <div style="display: flex; align-items: center; margin-bottom: 2rem; gap: 2rem;">
                    <div
                        style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">
                        1</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Visit Our Website</h3>
                        <p style="color: var(--text-light);">Browse our menu and explore meal options tailored to your
                            needs.</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 2rem; gap: 2rem;">
                    <div
                        style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">
                        2</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Select Your Plan</h3>
                        <p style="color: var(--text-light);">Choose a subscription cycle that aligns best with your health
                            targets.</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 2rem;">
                    <div
                        style="flex-shrink: 0; width: 60px; height: 60px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">
                        3</div>
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">Freshly Delivered</h3>
                        <p style="color: var(--text-light);">Enjoy custom nutrient-controlled dishes delivered straight to
                            your home.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
