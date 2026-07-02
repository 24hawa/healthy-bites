// Plans page functionality

document.addEventListener('DOMContentLoaded', function() {
    const selectPlanButtons = document.querySelectorAll('.btn-select-plan');
    const planModal = document.getElementById('plan-modal');
    const closeModal = document.querySelector('#plan-modal .close');
    const checkoutForm = document.getElementById('checkout-form');

    let selectedPlan = null;

    // Select plan buttons
    selectPlanButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            // Check if global variable from blade identifies user as a guest
            if (typeof isAuthenticated !== 'undefined' && !isAuthenticated) {
                e.preventDefault();
                window.location.href = loginUrl;
                return;
            }

            selectedPlan = {
                name: button.dataset.plan,
                price: button.dataset.price
            };
            
            showPlanModal(selectedPlan);
        });
    });

    function showPlanModal(plan) {
        const planDetails = document.getElementById('plan-details');
        
        // Updated keys to match all your HTML dataset attributes precisely
        const planNames = {
            'weekly-basic': 'Weekly Basic Plan',
            'weekly-standard': 'Weekly Standard Plan',
            'weekly-premium': 'Weekly Premium Plan',
            'monthly-regular': 'Monthly Regular Plan',
            'monthly-premium': 'Monthly Premium Plan'
        };

        const planDescriptions = {
            'weekly-basic': '7 meals per week, standard selection options',
            'weekly-standard': '7 meals per week, standard selection options',
            'weekly-premium': '7 meals per week with full customization',
            'monthly-regular': '20 meals per month (5 meals/week)',
            'monthly-premium': '30 meals per month with priority delivery'
        };

        // Fallback safety string formatting if a new layout key gets introduced later
        const displayName = planNames[plan.name] || plan.name.replace('-', ' ').replace(/\b\w/g, c => c.toUpperCase());
        const displayDesc = planDescriptions[plan.name] || 'Healthy nutritionist curated meal mapping strategy';

        planDetails.innerHTML = `
            <div style="background: #f5f5f5; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <h3 style="color: #2D5016; margin-bottom: 0.5rem;">${displayName}</h3>
                <p style="color: #666; margin-bottom: 1rem;">${displayDesc}</p>
                <p style="font-size: 2rem; font-weight: bold; color: #FF8C00;">RM ${plan.price}</p>
            </div>
        `;

        planModal.classList.add('show');
        planModal.style.display = 'block'; // Inline display backup fallback override logic
    }
    

    if (closeModal) {
        closeModal.addEventListener('click', () => {
            hidePlanModal();
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === planModal) {
            hidePlanModal();
        }
    });

    function hidePlanModal() {
        if (planModal) {
            planModal.classList.remove('show');
            planModal.style.display = 'none';
        }
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Store subscription in localStorage
            const subscription = {
                plan: selectedPlan,
                address: e.target[1].value, // Offset key pointers by 1 to bypass the Laravel @csrf token hidden input field!
                city: e.target[2].value,
                postcode: e.target[3].value,
                phone: e.target[4].value,
                deliveryTime: e.target[5].value,
                date: new Date().toISOString()
            };

            localStorage.setItem('subscription', JSON.stringify(subscription));
            
            // Show success message
            alert(`Thank you for subscribing to ${selectedPlan.name}! Your subscription has been confirmed. You will receive a confirmation email shortly.`);
            
            // Redirect smoothly to your native Laravel meals application route endpoint
            window.location.href = 'meals'; 
        });
    }
});