<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartService
{
    public function getCart(Request $request): Cart
    {
        $sessionId = $request->session()->getId();

        return Cart::firstOrCreate(
            ['session_id' => $sessionId]
        )->load('items');
    }

    public function addItem(Request $request, string $mealName, float $price, int $quantity = 1, ?string $notes = null): CartItem
    {
        $cart = $this->getCart($request);

        $existing = $cart->items()->where('meal_name', $mealName)->first();

        if ($existing) {
            $existing->increment('quantity', $quantity);
            return $existing->fresh();
        }

        return $cart->items()->create([
            'meal_name' => $mealName,
            'price'     => $price,
            'quantity'  => $quantity,
            'notes'     => $notes,
        ]);
    }

    public function removeItem(Request $request, int $cartItemId): void
    {
        $cart = $this->getCart($request);
        $cart->items()->findOrFail($cartItemId)->delete();
    }

    public function clearCart(Request $request): void
    {
        $cart = $this->getCart($request);
        $cart->items()->delete();
    }
}