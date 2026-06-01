// Meals page functionality

document.addEventListener('DOMContentLoaded', function() {
    // --- 1. CORE ELEMENT SELECTORS ---
    const filterButtons = document.querySelectorAll('.filter-btn');
    const mealCards = document.querySelectorAll('.meal-card');
    const dietFilter = document.getElementById('diet-filter');
    const searchInput = document.getElementById('meal-search');
    const selectedMealsCount = document.getElementById('selected-meals-count');

    // --- 2. LOCAL STORAGE CART MANAGEMENT ---
    // Defining addToCart directly within scope so your page logic runs cleanly
    window.addToCart = function(name, price) {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart.push({ name: name, price: parseFloat(price) });
        localStorage.setItem('cart', JSON.stringify(cart));
        
        updateSelectedCount();
        showNotification(`${name} has been added to your plan!`);
    };

    function updateSelectedCount() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        if (selectedMealsCount) {
            selectedMealsCount.textContent = cart.length;
        }
        // Update navigation cart display if it exists in the DOM header layout
        const globalCartCount = document.getElementById('cart-count');
        if (globalCartCount) {
            globalCartCount.textContent = cart.length;
        }
    }
    updateSelectedCount(); // Initialize count on page load

    // Global helper notification alert placeholder
    window.showNotification = function(message) {
        alert(message); // You can style this into a nice toast notification window box layout later!
    };

    // --- 3. FILTER FUNCTIONALITY ---
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            filterMeals();
        });
    });

    if (dietFilter) { dietFilter.addEventListener('change', filterMeals); }
    if (searchInput) { searchInput.addEventListener('input', filterMeals); }

    function filterMeals() {
        const activeCategory = document.querySelector('.filter-btn.active')?.dataset.category || 'all';
        const activeDiet = dietFilter?.value || 'all';
        const searchTerm = searchInput?.value.toLowerCase() || '';

        mealCards.forEach(card => {
            const cardCategory = card.dataset.category;
            const cardDiets = card.dataset.diet ? card.dataset.diet.split(' ') : [];
            const cardTitle = card.querySelector('h3').textContent.toLowerCase();
            const cardDescription = card.querySelector('.meal-description').textContent.toLowerCase();

            const matchesCategory = activeCategory === 'all' || cardCategory === activeCategory;
            const matchesDiet = activeDiet === 'all' || cardDiets.includes(activeDiet);
            const matchesSearch = searchTerm === '' || cardTitle.includes(searchTerm) || cardDescription.includes(searchTerm);

            if (matchesCategory && matchesDiet && matchesSearch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // --- 4. INTERACTION BUTTON LISTENERS ---
    const addToplanButtons = document.querySelectorAll('.btn-add-to-plan');
    addToplanButtons.forEach(button => {
        button.addEventListener('click', () => {
            const meal = button.dataset.meal;
            const price = button.dataset.price;
            addToCart(meal, price);
        });
    });

    const favoriteButtons = document.querySelectorAll('.favorite-btn');
    favoriteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.stopPropagation();
            if (button.textContent === '♡') {
                button.textContent = '♥';
                button.style.color = '#FF8C00';
            } else {
                button.textContent = '♡';
                button.style.color = '';
            }
        });
    });

    const customizeButtons = document.querySelectorAll('.btn-customize');
    customizeButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.stopPropagation();
            showNotification('Customization feature coming soon!');
        });
    });

    // --- 5. AI SUGGESTION MODAL ---
    const aiSuggestBtn = document.getElementById('ai-suggest-btn'); // Make sure your trigger button uses this ID!
    const aiModal = document.getElementById('ai-modal');
    const aiForm = document.getElementById('ai-form');
    const aiResults = document.getElementById('ai-results');
    const closeModal = document.querySelector('.modal .close');

    if (aiSuggestBtn) {
        aiSuggestBtn.addEventListener('click', () => {
            aiModal.classList.add('show');
        });
    }

    if (closeModal) {
        closeModal.addEventListener('click', () => {
            aiModal.classList.remove('show');
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === aiModal) {
            aiModal.classList.remove('show');
        }
    });

    if (aiForm) {
        aiForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const healthGoal = document.getElementById('health-goal').value;
            const calorieTarget = document.getElementById('calorie-target').value;
            const restrictions = Array.from(document.querySelectorAll('.checkbox-group input:checked'))
                .map(cb => cb.value);

            // If you have a results wrapper section block inside your template, show it
            if (aiResults) {
                aiResults.classList.remove('hidden');
            }
            
            const recommendations = getAIRecommendations(healthGoal, restrictions, calorieTarget);
            displayRecommendations(recommendations);
        });
    }

    function getAIRecommendations(goal, restrictions, calories) {
        const allMeals = [
            { name: 'Power Breakfast Bowl', category: 'breakfast', price: '6.90', diet: ['wellness', 'fitness'] },
            { name: 'Garden Fresh Salad', category: 'lunch', price: '14.99', diet: ['dialysis', 'ckd', 'wellness'] },
            { name: 'Omega-Rich Salmon', category: 'dinner', price: '18.99', diet: ['dialysis', 'ckd', 'wellness'] },
            { name: 'Protein Pancakes', category: 'breakfast', price: '11.99', diet: ['fitness', 'wellness'] },
            { name: 'Grilled Chicken Wrap', category: 'lunch', price: '9.90', diet: ['fitness', 'wellness'] },
            { name: 'Turkey Meatballs', category: 'dinner', price: '15.99', diet: ['dialysis', 'ckd', 'wellness'] }
        ];

        // FIXED: String options matched directly with your HTML Select input option values
        let recommended = allMeals.filter(meal => {
            if (goal === 'Hemodialysis Management') {
                return meal.diet.includes('dialysis');
            } else if (goal === 'Chronic Kidney Disease') {
                return meal.diet.includes('ckd');
            } else if (goal === 'Fitness & Muscle Building') {
                return meal.diet.includes('fitness');
            }
            return true;
        });

        return recommended.slice(0, 4);
    }

    function displayRecommendations(recommendations) {
        const recommendationsDiv = document.getElementById('ai-recommendations');
        if (!recommendationsDiv) return;
        
        recommendationsDiv.innerHTML = '';

        recommendations.forEach(meal => {
            const mealDiv = document.createElement('div');
            mealDiv.style.cssText = `
                background: #f5f5f5;
                padding: 1rem;
                margin-bottom: 1rem;
                border-radius: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            `;
            
            // Note: Window.addToCart works directly here now since we bound it globally
            mealDiv.innerHTML = `
                <div>
                    <h4 style="color: #2D5016; margin-bottom: 0.25rem;">${meal.name}</h4>
                    <p style="color: #666; font-size: 0.9rem;">${meal.category} • RM ${meal.price}</p>
                </div>
                <button class="btn-primary" onclick="window.addToCart('${meal.name}', '${meal.price}')">Add</button>
            `;
            
            recommendationsDiv.appendChild(mealDiv);
        });
    }

    // --- 6. AI FLOATING CHATBOT WIDGET TOGGLE ---
    const chatbotToggle = document.getElementById("chatbot-toggle");
    const chatbotWindow = document.getElementById("chatbot-window");
    const chatbotClose = document.getElementById("chatbot-close");

    if (chatbotToggle && chatbotWindow) {
        chatbotToggle.addEventListener("click", () => {
            chatbotWindow.classList.toggle("hidden");
        });

        if (chatbotClose) {
            chatbotClose.addEventListener("click", () => {
                chatbotWindow.classList.add("hidden");
            });
        }
    }
});