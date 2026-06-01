// Main JavaScript for Healthy Bites - Enhanced UI with animations

// API Configuration
const API_BASE_URL = window.location.origin;

// Chatbot functionality
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatbotMessages = document.getElementById('chatbot-messages');

    let conversationHistory = [];
    let isTyping = false;

    // Create backdrop
    const backdrop = document.createElement('div');
    backdrop.className = 'chatbot-backdrop';
    document.body.appendChild(backdrop);

    // Toggle chatbot with animation
    if (chatbotToggle) {
        chatbotToggle.addEventListener('click', () => {
            if (chatbotWindow.classList.contains('hidden')) {
                chatbotWindow.classList.remove('hidden');
                backdrop.classList.add('show');
                setTimeout(() => chatbotWindow.classList.add('show'), 10);
                // Animate mascot on open
                animateMascot();
            } else {
                closeChatbot();
            }
        });
    }

    function closeChatbot() {
        chatbotWindow.classList.remove('show');
        backdrop.classList.remove('show');
        setTimeout(() => chatbotWindow.classList.add('hidden'), 300);
    }

    if (chatbotClose) {
        chatbotClose.addEventListener('click', closeChatbot);
    }

    // Close on backdrop click
    backdrop.addEventListener('click', closeChatbot);

    // Mascot animation
    function animateMascot() {
        const mascot = document.querySelector('.chatbot-mascot');
        if (mascot) {
            mascot.style.animation = 'none';
            setTimeout(() => {
                mascot.style.animation = 'bounce 1s ease-in-out 2';
            }, 10);
        }
    }

    // Send message to backend
    async function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message || isTyping) return;

        // Add user message to chat
        addMessage(message, 'user');
        chatbotInput.value = '';

        // Show typing indicator with mascot animation
        isTyping = true;
        const typingIndicator = addTypingIndicator();
        animateMascot();

        try {
            // Call backend API
            const response = await fetch(`${API_BASE_URL}/api/chat`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    message: message,
                    conversationHistory: conversationHistory
                })
            });

            removeTypingIndicator(typingIndicator);

            if (!response.ok) {
                if (response.status === 429) {
                    await typeMessage('Too many requests. Please wait a moment before trying again.', 'bot');
                    isTyping = false;
                    return;
                }
                throw new Error('Failed to get response');
            }

            const data = await response.json();
            
            // Add to conversation history
            conversationHistory.push({
                role: 'user',
                content: message
            });
            conversationHistory.push({
                role: 'assistant',
                content: data.response
            });

            // Keep only last 10 messages
            if (conversationHistory.length > 10) {
                conversationHistory = conversationHistory.slice(-10);
            }

            // Type out the response with bold formatting
            await typeMessage(data.response, 'bot');
            
            // Show indicator if using mock mode
            if (data.mock) {
                addMessage('(Demo mode - configure Gemini API for full AI responses)', 'bot', true);
            }
            
            isTyping = false;
            
        } catch (error) {
            console.error('Chatbot error:', error);
            removeTypingIndicator(typingIndicator);
            await typeMessage('Sorry, I encountered an error. Please try again.', 'bot');
            isTyping = false;
        }
    }

    // Typing animation effect
    async function typeMessage(text, type, isSmall = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = type === 'user' ? 'user-message' : 'bot-message';
        
        const p = document.createElement('p');
        if (isSmall) {
            p.style.fontSize = '0.85rem';
            p.style.opacity = '0.7';
            p.style.fontStyle = 'italic';
        }
        
        messageDiv.appendChild(p);
        chatbotMessages.appendChild(messageDiv);
        
        // Parse and format text with bold
        const formattedText = formatTextWithBold(text);
        
        // Type out character by character
        let currentHtml = '';
        const typingSpeed = 15; // milliseconds per character
        
        for (let i = 0; i < formattedText.length; i++) {
            currentHtml += formattedText[i];
            p.innerHTML = currentHtml;
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            
            // Add slight randomness to typing speed
            await sleep(typingSpeed + Math.random() * 10);
        }
    }

    // Format text with **bold** syntax
    function formatTextWithBold(text) {
        // Replace **text** with <strong>text</strong>
        return text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    }

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    function addMessage(text, type, isSmall = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = type === 'user' ? 'user-message' : 'bot-message';
        messageDiv.style.animation = 'messageSlideIn 0.3s ease-out';
        
        const p = document.createElement('p');
        p.innerHTML = formatTextWithBold(text);
        if (isSmall) {
            p.style.fontSize = '0.85rem';
            p.style.opacity = '0.7';
            p.style.fontStyle = 'italic';
        }
        messageDiv.appendChild(p);
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function addTypingIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'bot-message typing-indicator';
        indicator.innerHTML = `
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        `;
        chatbotMessages.appendChild(indicator);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        return indicator;
    }

    function removeTypingIndicator(indicator) {
        if (indicator && indicator.parentNode) {
            indicator.parentNode.removeChild(indicator);
        }
    }

    if (chatbotSend) {
        chatbotSend.addEventListener('click', sendMessage);
    }

    if (chatbotInput) {
        chatbotInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !isTyping) {
                sendMessage();
            }
        });
    }

    // Cart count (simple localStorage implementation)
    updateCartCount();
});

function updateCartCount() {
    const cartCount = localStorage.getItem('cartCount') || '0';
    const cartCountElements = document.querySelectorAll('#cart-count');
    cartCountElements.forEach(el => {
        el.textContent = cartCount;
    });
}

function addToCart(meal, price) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.push({ meal, price, id: Date.now() });
    localStorage.setItem('cart', JSON.stringify(cart));
    localStorage.setItem('cartCount', cart.length.toString());
    updateCartCount();
    
    // Show notification
    showNotification(`${meal} added to your plan!`);
}

function showNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        background: #4CAF50;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Add enhanced CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    @keyframes messageSlideIn {
        from {
            transform: translateY(10px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-15px);
        }
    }
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    @keyframes typingDots {
        0%, 100% {
            opacity: 0.3;
        }
        50% {
            opacity: 1;
        }
    }
    
    .typing-dots {
        display: flex;
        gap: 0.3rem;
        padding: 0.5rem 0;
    }
    
    .typing-dots span {
        width: 8px;
        height: 8px;
        background: #666;
        border-radius: 50%;
        animation: typingDots 1.4s ease-in-out infinite;
    }
    
    .typing-dots span:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .typing-dots span:nth-child(3) {
        animation-delay: 0.4s;
    }
`;
document.head.appendChild(style);