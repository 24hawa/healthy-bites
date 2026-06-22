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

                @if($cart->items->isEmpty())
                    <div style="text-align: center; padding: 4rem 0;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">🍽️</div>
                        <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Your cart is empty</h2>
                        <p style="color: var(--text-light); margin-bottom: 2rem;">Browse our delicious, healthy meals and start building your perfect meal plan!</p>
                        <a href="{{ route('meals') }}" class="btn-primary btn-large">Browse Meals</a>
                    </div>
                @else
                    {{-- Cart Items --}}
                    <div style="margin-bottom: 2rem;">
                        @foreach($cart->items as $item)
                            <div class="cart-item-row" id="cart-item-{{ $item->id }}"
                                style="background: white; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <div>
                                    <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;">{{ $item->meal_name }}</h3>
                                    <p style="color: var(--text-light);">Nutritionist-crafted meal</p>
                                    @if($item->notes)
                                        <p style="color: var(--text-light); font-size: 0.85rem; margin-top: 0.25rem;">Note: {{ $item->notes }}</p>
                                    @endif
                                </div>
                                <div style="display: flex; align-items: center; gap: 2rem;">
                                    {{-- Quantity controls --}}
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <button onclick="updateQty({{ $item->id }}, {{ $item->quantity - 1 }})"
                                            style="width: 28px; height: 28px; border-radius: 50%; border: 1px solid #ddd; background: white; cursor: pointer; font-size: 1rem; display:flex; align-items:center; justify-content:center;">−</button>
                                        <span style="font-weight: 600; min-width: 20px; text-align:center;">{{ $item->quantity }}</span>
                                        <button onclick="updateQty({{ $item->id }}, {{ $item->quantity + 1 }})"
                                            style="width: 28px; height: 28px; border-radius: 50%; border: 1px solid #ddd; background: white; cursor: pointer; font-size: 1rem; display:flex; align-items:center; justify-content:center;">+</button>
                                    </div>
                                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary-orange);">
                                        RM {{ number_format($item->line_total, 2) }}
                                    </span>
                                    <button onclick="removeItem({{ $item->id }})"
                                        style="background: #f44336; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Cart Summary --}}
                    <div style="background: var(--bg-light); padding: 2rem; border-radius: 12px;">
                        <h3 style="color: var(--primary-green); margin-bottom: 1rem;">Cart Summary</h3>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span>Total Meals:</span>
                            <strong>{{ $cart->item_count }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border-color);">
                            <span>Subtotal:</span>
                            <strong style="font-size: 1.5rem; color: var(--primary-orange);">RM {{ number_format($cart->subtotal, 2) }}</strong>
                        </div>
                        <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.9rem;">
                            * Proceed to select a subscription plan for the best value
                        </p>
                        <div style="display: flex; gap: 1rem;">
                            <button onclick="clearCart()" class="btn-secondary" style="flex: 1;">Clear Cart</button>
                            <a href="{{ route('plans') }}" class="btn-primary" style="flex: 2; text-align: center;">Choose Subscription Plan</a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';

    function removeItem(id) {
        fetch(`/cart/remove/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('cart-item-' + id)?.remove();
            updateNavCount(data.item_count);
            if (data.item_count === 0) location.reload();
            showNotification('Item removed from cart');
        });
    }

    function updateQty(id, qty) {
        if (qty <= 0) { removeItem(id); return; }
        // reload page to reflect updated quantity
        fetch('/cart/remove/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(() => location.reload());
    }

    function clearCart() {
        if (!confirm('Are you sure you want to clear your cart?')) return;
        fetch('/cart/clear', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(() => {
            updateNavCount(0);
            location.reload();
        });
    }

    function updateNavCount(count) {
        const el = document.querySelector('.nav-cart-count');
        if (el) el.textContent = count;
    }
</script>
@endsection