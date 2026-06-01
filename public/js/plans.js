// Plans page functionality

document.addEventListener('DOMContentLoaded', function() {
    const selectPlanButtons = document.querySelectorAll('.btn-select-plan');
    const planModal = document.getElementById('plan-modal');
    const closeModal = document.querySelector('#plan-modal .close');
    const checkoutForm = document.getElementById('checkout-form');

    let selectedPlan = null;

    // Select plan buttons
    selectPlanButtons.forEach(button => {
        button.addEventListener('click', () => {
            selectedPlan = {
                name: button.dataset.plan,
                price: button.dataset.price
            };
            
            showPlanModal(selectedPlan);
        });
    });

    function showPlanModal(plan) {
        const planDetails = document.getElementById('plan-details');
        
        const planNames = {
            'weekly-premium': 'Weekly Premium Plan',
            'monthly-regular': 'Monthly Regular Plan',
            'monthly-premium': 'Monthly Premium Plan'
        };

        const planDescriptions = {
            'weekly-premium': '7 meals per week with full customization',
            'monthly-regular': '20 meals per month (5 meals/week)',
            'monthly-premium': '30 meals per month with priority delivery'
        };

        planDetails.innerHTML = `
            <div style="background: #f5f5f5; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <h3 style="color: #2D5016; margin-bottom: 0.5rem;">${planNames[plan.name]}</h3>
                <p style="color: #666; margin-bottom: 1rem;">${planDescriptions[plan.name]}</p>
                <p style="font-size: 2rem; font-weight: bold; color: #FF8C00;">RM ${plan.price}</p>
            </div>
        `;

        planModal.classList.add('show');
    }
    

    if (closeModal) {
        closeModal.addEventListener('click', () => {
            planModal.classList.remove('show');
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === planModal) {
            planModal.classList.remove('show');
        }
    });

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Store subscription in localStorage
            const subscription = {
                plan: selectedPlan,
                address: e.target[0].value,
                city: e.target[1].value,
                postcode: e.target[2].value,
                phone: e.target[3].value,
                deliveryTime: e.target[4].value,
                date: new Date().toISOString()
            };

            localStorage.setItem('subscription', JSON.stringify(subscription));
            
            // Show success message
            alert(`Thank you for subscribing to ${selectedPlan.name}! Your subscription has been confirmed. You will receive a confirmation email shortly.`);
            
            // Redirect to meals page
            window.location.href = 'meals.html';
        });
    }
});