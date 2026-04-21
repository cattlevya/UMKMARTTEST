<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;

    public function __construct(CartService $cartService, CheckoutService $checkoutService)
    {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    public function index()
    {
        $cartItems = $this->cartService->getCartItems();
        $cartTotal = $this->cartService->getCartTotal();

        if (empty($cartItems)) {
            return redirect()->route('catalog.index')
                ->with('warning', 'Keranjang belanja kosong.');
        }

        return view('checkout.index', compact('cartItems', 'cartTotal'));
    }

    public function process(CheckoutRequest $request)
    {
        try {
            $order = $this->checkoutService->processCheckout(
                $request->user(),
                $request->shipping_address
            );

            return redirect()->route('checkout.success', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function success(\App\Models\Order $order)
    {
        // Pastikan pembeli hanya bisa lihat pesanannya sendiri
        if ($order->buyer_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product.images', 'items.store');

        return view('checkout.success', compact('order'));
    }
}
