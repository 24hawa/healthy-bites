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
                    <div style="font-size: 4rem; margin-bottom: 1rem; color: var(--primary-green);">
                        <i class="bi bi-cart-x"></i>
                    </div>
                    <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Your cart is empty</h2>
                    <p style="color: var(--text-light); margin-bottom: 2rem;">Browse our delicious, healthy meals and start building your perfect meal plan!</p>
                    <a href="{{ route('meals.index') }}" class="btn-primary btn-large">Browse Meals</a>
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
                        <a href="{{ route('plans.index') }}" class="btn-primary" style="flex: 2; text-align: center;">Choose Subscription Plan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

{{-- 🌟 FIXED: Changed from @section('scripts') to @push('scripts') to ensure injection --}}
@push('scripts')
    <script>
        const CART_STORAGE_KEY = 'healthy_bites_cart';

        function loadCart() {
            const cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
            const cartItems = document.getElementById('cart-items');
            const cartEmpty = document.getElementById('cart-empty');
            const cartSummary = document.getElementById('cart-summary');

            if (!cartItems || !cartEmpty || !cartSummary) return;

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
                const itemPrice = parseFloat(item.price) || 0.00;
                total += itemPrice;
                
                let remarkRowHtml = '';
                if (item.remark) {
                    remarkRowHtml = `
                        <div style="margin-top: 0.5rem; background: #f8fafc; border-left: 3px solid #6f42c1; padding: 0.5rem 0.75rem; border-radius: 0 6px 6px 0; font-size: 0.85rem; color: #4a5568;">
                            <i class="bi bi-sliders" style="color: #6f42c1;"></i> <strong>Note:</strong> ${escapeHtml(item.remark)}
                        </div>
                    `;
                }
                
                const itemDiv = document.createElement('div');
                itemDiv.style.cssText = `
                    background: white;
                    padding: 1.5rem;
                    border-radius: 12px;
                    margin-bottom: 1rem;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
                    border: 1px solid #edf2f7;
                `;
                
                itemDiv.innerHTML = `
                    <div style="flex: 1; padding-right: 1.5rem;">
                        <h3 style="color: #2d3748; margin-bottom: 0.25rem; font-size: 1.2rem;">${item.name}</h3>
                        <p style="color: #718096; margin: 0; font-size: 0.9rem;">Nutritionist-crafted meal</p>
                        ${remarkRowHtml}
                    </div>
                    <div style="display: flex; align-items: center; gap: 2rem;">
                        <span style="font-size: 1.35rem; font-weight: bold; color: #e53e3e; white-space: nowrap;">RM ${itemPrice.toFixed(2)}</span>
                        <button onclick="removeFromCart(${index})" style="background: #dc3545; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <i class="bi bi-trash3"></i> Remove
                        </button>
                    </div>
                `;
                
                cartItems.appendChild(itemDiv);
            });

            document.getElementById('total-meals').textContent = cart.length;
            document.getElementById('subtotal').textContent = `RM ${total.toFixed(2)}`;
            
            if (typeof updateCartCount === "function") {
                localStorage.setItem('cartCount', cart.length.toString());
                updateCartCount();
            }
        }

        function removeFromCart(index) {
            let cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
            cart.splice(index, 1);
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
            localStorage.setItem('cartCount', cart.length.toString());
            
            if (typeof updateCartCount === "function") {
                updateCartCount();
            }
            
            loadCart();
        }

        function clearCart() {
            if (confirm('Are you sure you want to clear your cart?')) {
                localStorage.setItem(CART_STORAGE_KEY, '[]');
                localStorage.setItem('cartCount', '0');
                
                if (typeof updateCartCount === "function") {
                    updateCartCount();
                }
                
                loadCart();
            }
        }

        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
@endpush