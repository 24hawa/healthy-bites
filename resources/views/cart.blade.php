@extends('layouts.app')

@section('title', 'Your Cart - Healthy Bites')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Your Selected Meals</h1>
            <p>Review your choices and proceed to select a subscription plan</p>
        </div>
    </section>

    <section style="padding: 4rem 0; min-height: 60vh;">
        <div class="container">
            <div style="max-width: 1000px; margin: 0 auto;">
                <div id="cart-items" style="margin-bottom: 2rem;">
                    </div>

                <div id="cart-empty" style="text-align: center; padding: 4rem 0; display: none;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🍽️</div>
                    <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Your cart is empty</h2>
                    <p style="color: var(--text-light); margin-bottom: 2rem;">Browse our delicious, healthy meals and start building your perfect meal plan!</p>
                    <a href="{{ route('meals') }}" class="btn-primary btn-large">Browse Meals</a>
                </div>

                <div id="cart-summary" style="background: var(--bg-light); padding: 2rem; border-radius: 12px;">
                    <h3 style="color: var(--primary-green); margin-bottom: 1rem;">Cart Summary</h3>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Total Meals:</span>
                        <strong id="total-meals">0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border-color);">
                        <span>Subtotal:</span>
                        <strong style="font-size: 1.5rem; color: var(--primary-orange);" id="subtotal">RM 0.00</strong>
                    </div>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.9rem;">
                        * Proceed to select a subscription plan for the best value
                    </p>
                    <div style="display: flex; gap: 1rem;">
                        <button onclick="clearCart()" class="btn-secondary" style="flex: 1;">Clear Cart</button>
                        <a href="{{ route('plans') }}" class="btn-primary" style="flex: 2; text-align: center;">Choose Subscription Plan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // Cart page specific functionality
        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const cartItems = document.getElementById('cart-items');
            const cartEmpty = document.getElementById('cart-empty');
            const cartSummary = document.getElementById('cart-summary');

            if (cart.length === 0) {
                cartEmpty.style.display = 'block';
                cartItems.style.display = 'none';
                cartSummary.style.display = 'none';
                return;
            }

            cartEmpty.style.display = 'none';
            cartItems.style.display = 'block';
            cartSummary.style.display = 'block';

            let total = 0;
            cartItems.innerHTML = '';

            cart.forEach((item, index) => {
                total += parseFloat(item.price);
                
                const itemDiv = document.createElement('div');
                itemDiv.style.cssText = `
                    background: white;
                    padding: 1.5rem;
                    border-radius: 12px;
                    margin-bottom: 1rem;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    box-shadow: var(--shadow);
                `;
                
                itemDiv.innerHTML = `
                    <div>
                        <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">${item.meal}</h3>
                        <p style="color: var(--text-light);">Nutritionist-crafted meal</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 2rem;">
                        <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary-orange);">RM ${item.price}</span>
                        <button onclick="removeFromCart(${item.id})" style="background: #f44336; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">Remove</button>
                    </div>
                `;
                
                cartItems.appendChild(itemDiv);
            });

            document.getElementById('total-meals').textContent = cart.length;
            document.getElementById('subtotal').textContent = `RM ${total.toFixed(2)}`;
        }

        function removeFromCart(itemId) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            cart = cart.filter(item => item.id !== itemId);
            localStorage.setItem('cart', JSON.stringify(cart));
            localStorage.setItem('cartCount', cart.length.toString());
            
            // Checks if global navigation counter script functions exist before invoking
            if (typeof updateCartCount === "function") {
                updateCartCount();
            }
            
            loadCart();
            
            if (typeof showNotification === "function") {
                showNotification('Item removed from cart');
            }
        }

        function clearCart() {
            if (confirm('Are you sure you want to clear your cart?')) {
                localStorage.setItem('cart', '[]');
                localStorage.setItem('cartCount', '0');
                
                if (typeof updateCartCount === "function") {
                    updateCartCount();
                }
                
                loadCart();
                
                if (typeof showNotification === "function") {
                    showNotification('Cart cleared');
                }
            }
        }

        // Load cart details when DOM is fully loaded
        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
@endsection