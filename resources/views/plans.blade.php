@extends('layouts.app', ['title' => 'Subscription Plans - Healthy Bites'])

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Choose Your Perfect Plan</h1>
            <p>Flexible subscription options to fit your lifestyle and health goals</p>
        </div>
    </section>

    <section class="diet-plans-section">
        <div class="container">
            <h2 class="section-title">Specialized Diet Plans</h2>
            <div class="diet-plans-grid">
                <div class="diet-plan-card">
                    <div class="diet-icon">💧</div>
                    <h3>Dialysis Plan</h3>
                    <p>Specially designed for hemodialysis patients with controlled sodium, potassium, and phosphorus levels</p>
                    <ul class="diet-features">
                        <li>Low sodium (&lt; 2000mg)</li>
                        <li>Controlled potassium</li>
                        <li>Low phosphorus</li>
                        <li>High-quality protein</li>
                    </ul>
                </div>
                <div class="diet-plan-card">
                    <div class="diet-icon">🫘</div>
                    <h3>CKD Plan</h3>
                    <p>Kidney-friendly meals to help slow chronic kidney disease progression</p>
                    <ul class="diet-features">
                        <li>Protein controlled</li>
                        <li>Low sodium</li>
                        <li>Kidney-safe ingredients</li>
                        <li>Balanced nutrition</li>
                    </ul>
                </div>
                <div class="diet-plan-card">
                    <div class="diet-icon">💪</div>
                    <h3>Fitness Plan</h3>
                    <p>High-protein meals to support muscle building and athletic performance</p>
                    <ul class="diet-features">
                        <li>High protein (30-40g)</li>
                        <li>Complex carbohydrates</li>
                        <li>Optimal macros</li>
                        <li>Pre/post workout options</li>
                    </ul>
                </div>
                <div class="diet-plan-card">
                    <div class="diet-icon">🌿</div>
                    <h3>Wellness Plan</h3>
                    <p>Balanced, nutritious meals for overall health and wellbeing</p>
                    <ul class="diet-features">
                        <li>Balanced macros</li>
                        <li>Fresh ingredients</li>
                        <li>Variety of options</li>
                        <li>Sustainable eating</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="subscription-plans-section">
        <div class="container">
            <h2 class="section-title">Choose Your Subscription</h2>
            <div class="plans-grid">
                <div class="plan-card">
                    <div class="plan-badge">Most Flexible</div>
                    <h3>Weekly Basic</h3>
                    <div class="plan-price">
                        <span class="price">RM 85</span>
                        <span class="period">/week</span>
                    </div>
                    <p class="plan-description">Perfect for trying out our service or flexible schedules</p>
                    <ul class="plan-features">
                        <li>✓ 7 meals per week</li>
                        <li>✓ Choose any meals</li>
                        <li>✓ Free delivery</li>
                        <li>✓ Cancel anytime</li>
                        <li>✓ AI meal suggestions</li>
                        <li>✓ Nutrition tracking</li>
                    </ul>
                    <button class="btn-primary btn-select-plan" data-plan="weekly-basic" data-price="85">Select Plan</button>
                </div>

                <div class="plan-card">
                    <div class="plan-badge">Most Flexible</div>
                    <h3>Weekly Standard</h3>
                    <div class="plan-price">
                        <span class="price">RM 165</span>
                        <span class="period">/week</span>
                    </div>
                    <p class="plan-description">Perfect for trying out our service or flexible schedules</p>
                    <ul class="plan-features">
                        <li>✓ 7 meals per week</li>
                        <li>✓ Choose any meals</li>
                        <li>✓ Free delivery</li>
                        <li>✓ Cancel anytime</li>
                        <li>✓ AI meal suggestions</li>
                        <li>✓ Nutrition tracking</li>
                    </ul>
                    <button class="btn-primary btn-select-plan" data-plan="weekly-standard" data-price="165">Select Plan</button>
                </div>

                <div class="plan-card">
                    <h3>Monthly Regular</h3>
                    <div class="plan-price">
                        <span class="price">RM 319</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-description">Great value for consistent healthy eating</p>
                    <ul class="plan-features">
                        <li>✓ 20 meals per month</li>
                        <li>✓ 5 meals per week</li>
                        <li>✓ Free delivery</li>
                        <li>✓ Skip or pause anytime</li>
                        <li>✓ AI meal suggestions</li>
                        <li>✓ Nutrition tracking</li>
                        <li>✓ Save RM 59/month</li>
                    </ul>
                    <button class="btn-primary btn-select-plan" data-plan="monthly-regular" data-price="319">Select Plan</button>
                </div>

                <div class="plan-card plan-featured">
                    <div class="plan-badge">Best Value</div>
                    <h3>Monthly Premium</h3>
                    <div class="plan-price">
                        <span class="price">RM 449</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-description">Complete meal coverage for optimal health</p>
                    <ul class="plan-features">
                        <li>✓ 30 meals per month</li>
                        <li>✓ Full week coverage</li>
                        <li>✓ Priority delivery</li>
                        <li>✓ Skip or pause anytime</li>
                        <li>✓ AI meal suggestions</li>
                        <li>✓ Personal nutrition coach</li>
                        <li>✓ Advanced nutrition tracking</li>
                        <li>✓ Save RM 118/month</li>
                    </ul>
                    <button class="btn-primary btn-select-plan" data-plan="monthly-premium" data-price="449">Select Plan</button>
                </div>
            </div>
        </div>
    </section>

    <section class="delivery-section">
        <div class="container">
            <h2 class="section-title">How Delivery Works</h2>
            <div class="delivery-grid">
                <div class="delivery-step">
                    <div class="step-icon">📅</div>
                    <h3>Choose Your Schedule</h3>
                    <p>Select your preferred delivery days and time slots</p>
                </div>
                <div class="delivery-step">
                    <div class="step-icon">🚚</div>
                    <h3>Fresh Delivery</h3>
                    <p>Meals delivered fresh in insulated packaging to maintain quality</p>
                </div>
                <div class="delivery-step">
                    <div class="step-icon">🍽️</div>
                    <h3>Ready to Eat</h3>
                    <p>Meals are ready to eat or can be quickly heated up</p>
                </div>
                <div class="delivery-step">
                    <div class="step-icon">📱</div>
                    <h3>Track Your Order</h3>
                    <p>Real-time tracking just like your favorite food delivery app</p>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>Can I cancel or pause my subscription?</h4>
                    <p>Yes! You can cancel or pause your subscription at any time with no penalties. Just log into your account and manage your subscription.</p>
                </div>
                <div class="faq-item">
                    <h4>How fresh are the meals?</h4>
                    <p>All meals are prepared fresh daily and delivered within 24 hours. They're never frozen and use only high-quality, fresh ingredients.</p>
                </div>
                <div class="faq-item">
                    <h4>Can I customize my meals?</h4>
                    <p>Absolutely! You can customize ingredients, portion sizes, and even request special dietary accommodations through our AI meal planner.</p>
                </div>
                <div class="faq-item">
                    <h4>What areas do you deliver to?</h4>
                    <p>We currently deliver to all major cities in Malaysia. Enter your postcode during checkout to confirm delivery availability.</p>
                </div>
                <div class="faq-item">
                    <h4>Are meals suitable for dialysis patients?</h4>
                    <p>Yes! Our dialysis plan is specifically designed with input from renal dietitians to meet the nutritional needs of hemodialysis patients.</p>
                </div>
                <div class="faq-item">
                    <h4>How do I track my nutrition?</h4>
                    <p>Every meal comes with detailed nutrition information, and your account dashboard tracks your daily and weekly nutrient intake automatically.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Ready to Start Your Healthy Journey?</h2>
            <p>Choose your meals and subscribe today</p>
            <a href="{{ route('meals') }}" class="btn-primary btn-large">Find Meals</a>
        </div>
    </section>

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
    <script src="{{ asset('js/plans.js') }}"></script>
@endpush