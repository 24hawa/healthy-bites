<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    /**
     * Show cart page — matches existing route: Route::view('/cart', 'cart')
     * Replace that route with: Route::get('/cart', [CartController::class, 'index'])
     */
    public function index(Request $request): View
    {
        $cart = $this->cartService->getCart($request);
        return view('cart', compact('cart'));
    }

    /**
     * POST /cart/add
     * Called from meals page "Add to Plan" button
     */
    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'meal'     => ['required', 'string', 'max:200'],
            'price'    => ['required', 'numeric', 'min:0'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:99'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ]);

        $item = $this->cartService->addItem(
            request:  $request,
            mealName: $data['meal'],
            price:    $data['price'],
            quantity: $data['quantity'] ?? 1,
            notes:    $data['notes'] ?? null,
        );

        $cart = $this->cartService->getCart($request);

        return response()->json([
            'message'    => $item->meal_name . ' added to your plan!',
            'item_count' => $cart->item_count,
            'subtotal'   => number_format($cart->subtotal, 2),
        ]);
    }

    /**
     * DELETE /cart/remove/{id}
     */
    public function remove(Request $request, int $id): JsonResponse
    {
        $this->cartService->removeItem($request, $id);
        $cart = $this->cartService->getCart($request);

        return response()->json([
            'message'    => 'Item removed.',
            'item_count' => $cart->item_count,
            'subtotal'   => number_format($cart->subtotal, 2),
        ]);
    }

    /**
     * DELETE /cart/clear
     */
    public function clear(Request $request): JsonResponse
    {
        $this->cartService->clearCart($request);
        return response()->json(['message' => 'Cart cleared.']);
    }
}