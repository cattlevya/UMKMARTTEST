<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CheckoutService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Proses checkout dengan atomic transaction + pessimistic locking
     *
     * KRITIS: Seluruh proses dibungkus DB::transaction() dengan lockForUpdate()
     * untuk mencegah race condition pada stok produk
     */
    public function processCheckout(User $buyer, string $shippingAddress): Order
    {
        $cartItems = $this->cartService->getCartItems();

        if (empty($cartItems)) {
            throw new \RuntimeException('Keranjang belanja kosong.');
        }

        return DB::transaction(function () use ($cartItems, $buyer, $shippingAddress) {
            $totalAmount = 0;
            $orderItemsData = [];

            // 1. Re-validasi stok dengan pessimistic locking
            foreach ($cartItems as $productId => $item) {
                $product = Product::lockForUpdate()->find($productId);

                if (!$product) {
                    throw new \RuntimeException("Produk '{$item['name']}' tidak ditemukan.");
                }

                if (!$product->is_active) {
                    throw new \RuntimeException("Produk '{$product->name}' sudah tidak aktif.");
                }

                if ($product->stock < $item['qty']) {
                    throw new \RuntimeException(
                        "Stok produk '{$product->name}' tidak mencukupi. " .
                        "Tersedia: {$product->stock}, Diminta: {$item['qty']}"
                    );
                }

                // 2. Atomic stock decrement
                $product->decrement('stock', $item['qty']);

                $subtotal = $product->price * $item['qty'];
                $totalAmount += $subtotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'store_id' => $product->store_id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            // 3. Generate order_code unik: UMKM-YYYYMMDD-XXXXX
            $orderCode = $this->generateOrderCode();

            // 4. Buat order record
            $order = Order::create([
                'order_code' => $orderCode,
                'buyer_id' => $buyer->id,
                'total_amount' => $totalAmount,
                'shipping_address' => $shippingAddress,
                'status' => Order::STATUS_MENUNGGU,
            ]);

            // 5. Batch insert order items
            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            // 6. Kosongkan keranjang
            $this->cartService->clearCart();

            return $order;
        }, 3); // retry 3 kali jika deadlock
    }

    /**
     * Generate kode order unik: UMKM-YYYYMMDD-XXXXX
     */
    private function generateOrderCode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -5));
        $code = "UMKM-{$date}-{$random}";

        // Pastikan unik
        while (Order::where('order_code', $code)->exists()) {
            $random = strtoupper(substr(uniqid(), -5));
            $code = "UMKM-{$date}-{$random}";
        }

        return $code;
    }
}
