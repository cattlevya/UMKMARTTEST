@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Checkout</p>
    <h1 class="font-display text-3xl text-espresso-deep mb-10">Konfirmasi Pesanan</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        {{-- Order Summary --}}
        <div class="mb-10">
            <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Ringkasan Pesanan</h2>
            <div class="space-y-4">
                @foreach($cartItems as $productId => $item)
                <div class="flex items-center justify-between pb-4 border-b border-cream-mid">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-cream-warm overflow-hidden flex-shrink-0">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-sm font-medium text-espresso-deep">{{ $item['name'] }}</p>
                            <p class="text-[10px] text-secondary-text">{{ $item['qty'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-espresso-deep font-display italic">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between mt-6 pt-4 border-t border-espresso-mid/20">
                <p class="text-[11px] uppercase tracking-[0.2em] font-semibold">Total Pembayaran</p>
                <p class="font-display text-xl text-espresso-deep italic">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Shipping Address --}}
        <div class="mb-10">
            <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Alamat Pengiriman</h2>
            <textarea name="shipping_address" rows="4" required
                      class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0 placeholder-secondary-text/50"
                      placeholder="Masukkan alamat lengkap pengiriman...">{{ old('shipping_address', auth()->user()->address) }}</textarea>
            @error('shipping_address')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm --}}
        <button type="submit" class="w-full bg-espresso text-cream py-4 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
            Buat Pesanan
        </button>
    </form>
</div>
@endsection
