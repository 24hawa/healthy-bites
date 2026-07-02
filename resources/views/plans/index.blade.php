@extends('layouts.app', ['title' => 'Subscription Plans - Healthy Bites'])

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Choose Your Perfect Plan</h1>
            <p>Flexible subscription options to fit your lifestyle and health goals</p>
        </div>
    </section>

    {{-- 1. Specialized Diet Plans Section --}}
    <section class="diet-plans-section" style="background: #ffffff; padding: 5rem 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">
                Specialized Diet Plans
            </h2>

            <div class="diet-plans-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem;">
                @foreach (\App\Models\DietPlan::all() as $dietPlan)
                    <div class="diet-plan-card"
                        style="background: #ffffff; padding: 2.5rem 1.75rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                        onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">

                        <div class="diet-icon"
                            style="width: 55px; height: 55px; background: {{ $dietPlan->badge_color }}15; color: {{ $dietPlan->badge_color }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.5rem;">
                            <i class="{{ $dietPlan->icon }}"></i>
                        </div>

                        <h3 style="font-size: 1.25rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">
                            {{ $dietPlan->name }}</h3>
                        <p style="color: #718096; line-height: 1.6; font-size: 0.95rem; margin-bottom: 1.5rem;">
                            {{ $dietPlan->description }}</p>

                        <ul class="diet-features"
                            style="list-style: none; padding: 0; margin: 0; color: #4a5568; font-size: 0.9rem; display: grid; gap: 0.5rem;">
                            @foreach ($dietPlan->features as $feature)
                                <li>
                                    <i class="bi bi-check2"
                                        style="color: {{ $dietPlan->badge_color }}; margin-right: 0.5rem; font-weight: bold;"></i>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ... inside your subscription-plans-section ... --}}
    <section class="subscription-plans-section">
        <div class="container">
            <h2 class="section-title">Choose Your Subscription</h2>
            <div class="plans-grid">
                @foreach ($plans as $plan)
                    {{-- 🌟 Dynamic UI: Adds plan-featured if it is the premium slug option --}}
                    <div class="plan-card {{ $plan->slug === 'monthly-premium' ? 'plan-featured' : '' }}">

                        {{-- 🌟 Dynamic UI: Safely mimics badges based on structural tier levels --}}
                        @if ($plan->slug === 'weekly-basic' || $plan->slug === 'weekly-standard')
                            <div class="plan-badge">Most Flexible</div>
                        @elseif($plan->slug === 'monthly-premium')
                            <div class="plan-badge">Best Value</div>
                        @endif

                        <h3>{{ $plan->name }}</h3>

                        <div class="plan-price">
                            <span class="price">RM {{ number_format($plan->price, 0) }}</span>
                            <span class="period">/{{ $plan->billing_period }}</span> {{-- 🌟 Uses billing_period --}}
                        </div>

                        <p class="plan-description">{{ $plan->description }}</p>

                        <ul class="plan-features">
                            @foreach ($plan->features as $feature)
                                <li>✓ {{ $feature }}</li>
                            @endforeach
                        </ul>

                        <button class="btn-primary btn-select-plan" data-plan="{{ $plan->slug }}"
                            data-price="{{ $plan->price }}">
                            Select Plan
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Delivery Step Section --}}
    <section class="delivery-section" style="background: var(--bg-light, #f7fafc); padding: 5rem 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 class="section-title"
                style="text-align: center; font-size: 2rem; color: #1a202c; margin-bottom: 3rem; font-weight: 800;">How
                Delivery Works</h2>

            <div class="delivery-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem;">
                <div class="delivery-step"
                    style="background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; text-align: center; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-icon"
                        style="width: 55px; height: 55px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-calendar-event"></i></div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Choose Your
                        Schedule</h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Select your preferred
                        delivery days and time slots.</p>
                </div>

                <div class="delivery-step"
                    style="background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; text-align: center; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-icon"
                        style="width: 55px; height: 55px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-truck"></i></div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Fresh Delivery
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Meals delivered fresh in
                        insulated packaging to maintain high quality.</p>
                </div>

                <div class="delivery-step"
                    style="background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; text-align: center; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-number"
                        style="width: 55px; height: 55px; background: #fff4eb; color: #ff9f43; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-egg-fried"></i></div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Ready to Eat
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Meals are ready to enjoy
                        immediately or can be quickly heated up.</p>
                </div>

                <div class="delivery-step"
                    style="background: #ffffff; padding: 2.5rem 1.5rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; text-align: center; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    <div class="step-icon"
                        style="width: 55px; height: 55px; background: #e8f5e9; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                        <i class="bi bi-phone"></i></div>
                    <h3 style="font-size: 1.2rem; color: #2d3748; margin: 0 0 0.75rem 0; font-weight: 700;">Track Your Order
                    </h3>
                    <p style="color: #718096; margin: 0; line-height: 1.6; font-size: 0.95rem;">Real-time tracking just like
                        your favorite food delivery app.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. FAQ Section --}}
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>Can I cancel or pause my subscription?</h4>
                    <p>Yes! You can cancel or pause your subscription at any time with no penalties. Just log into your
                        account and manage your subscription.</p>
                </div>
                <div class="faq-item">
                    <h4>How fresh are the meals?</h4>
                    <p>All meals are prepared fresh daily and delivered within 24 hours. They're never frozen and use only
                        high-quality, fresh ingredients.</p>
                </div>
                <div class="faq-item">
                    <h4>Can I customize my meals?</h4>
                    <p>Absolutely! You can customize ingredients, portion sizes, and even request special dietary
                        accommodations through our AI meal planner.</p>
                </div>
                <div class="faq-item">
                    <h4>What areas do you deliver to?</h4>
                    <p>We currently deliver to all major cities in Malaysia. Enter your postcode during checkout to confirm
                        delivery availability.</p>
                </div>
                <div class="faq-item">
                    <h4>Are meals suitable for dialysis patients?</h4>
                    <p>Yes! Our dialysis plan is specifically designed with input from renal dietitians to meet the
                        nutritional needs of hemodialysis patients.</p>
                </div>
                <div class="faq-item">
                    <h4>How do I track my nutrition?</h4>
                    <p>Every meal comes with detailed nutrition information, and your account dashboard tracks your daily
                        and weekly nutrient intake automatically.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. CTA Section --}}
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Start Your Healthy Journey?</h2>
            <p>Choose your meals and subscribe today</p>
            <a href="{{ route('meals.index') }}" class="btn-primary btn-large">Find Meals</a>
        </div>
    </section>

    {{-- 6. Checkout Modal Block --}}
<div id="plan-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Complete Your Subscription</h2>
        <div id="plan-details"></div>
        <form id="checkout-form" method="POST" action="#">
            @csrf
            
            <div class="form-group">
                <label>Delivery Address</label>
                <input type="text" name="address" required placeholder="Street address">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" required placeholder="City">
                </div>
                <div class="form-group">
                    <label>Postcode</label>
                    <input type="text" name="postcode" required placeholder="Postcode">
                </div>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" required placeholder="+60 12-345 6789">
            </div>

            {{-- 🌟 NEW FIELD: Choose Diet Plan --}}
            <div class="form-group">
                <label>Dietary Goal / Plan Type</label>
                <select name="diet_plan_id" required>
                    <option value="">Select a diet plan...</option>
                    {{-- Option A: If your controller passes a $dietPlans variable --}}
                    @if(isset($dietPlans) && $dietPlans->count() > 0)
                        @foreach($dietPlans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                        @endforeach
                    @else
                        {{-- Option B: Hardcoded fallback matching your seeders just in case --}}
                        <option value="1">Hemodialysis Management Plan</option>
                        <option value="2">Chronic Kidney Disease (CKD) Plan</option>
                        <option value="3">Fitness & Muscle Building Plan</option>
                        <option value="4">General Wellness & Balance Plan</option>
                    @endif
                </select>
            </div>

            <div class="form-group">
                <label>Preferred Delivery Time</label>
                <select name="delivery_time" required>
                    <option value="">Select time...</option>
                    <option value="morning">Morning (8am - 12pm)</option>
                    <option value="afternoon">Afternoon (12pm - 5pm)</option>
                    <option value="evening">Evening (5pm - 9pm)</option>
                </select>
            </div>
            
            <button type="submit" class="btn-primary btn-large">Proceed to Payment</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const isAuthenticated = @json(Auth::check());
        const loginUrl = "{{ route('login') }}";
    </script>
    <script src="{{ asset('js/plans.js') }}"></script>
@endpush
