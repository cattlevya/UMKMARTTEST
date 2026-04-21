@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Keranjang</p>
    <h1 class="font-display text-3xl text-espresso-deep mb-10">Shopping Bag</h1>

    @if(count($cartItems) > 0)
        <div class="space-y-6">
            @foreach($cartItems as $productId => $item)
            <div class="flex gap-4 md:gap-6 pb-6 border-b border-cream-mid">
                {{-- Product Image --}}
                <div class="w-20 h-20 md:w-28 md:h-28 bg-cream-warm flex-shrink-0 overflow-hidden">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                </div>

                {{-- Product Info --}}
                <div class="flex-1">
                    <a href="{{ route('product.show', $item['slug'] ?? '#') }}" class="text-sm font-medium text-espresso-deep hover:text-gold transition-colors">
                        {{ $item['name'] }}
                    </a>
                    <p class="text-sm text-secondary-text mt-1 font-display italic">
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </p>
                    @if(isset($item['store_name']))
                        <p class="text-[10px] text-secondary-text mt-1">{{ $item['store_name'] }}</p>
                    @endif

                    {{-- Qty Controls --}}
                    <div class="flex items-center gap-4 mt-3">
                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-espresso-mid/20">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="product_id" value="{{ $productId }}">
                            <button type="submit" name="qty" value="{{ max(1, $item['qty'] - 1) }}" class="px-2 py-1 text-espresso-mid hover:text-gold text-sm">−</button>
                            <span class="px-3 py-1 text-sm border-x border-espresso-mid/20">{{ $item['qty'] }}</span>
                            <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}" class="px-2 py-1 text-espresso-mid hover:text-gold text-sm">+</button>
                        </form>

                        <form action="{{ route('cart.remove', $productId) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[10px] uppercase tracking-wider text-red-600/70 hover:text-red-600 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>

                {{-- Subtotal --}}
                <div class="text-right">
                    <p class="text-sm font-medium text-espresso-deep font-display italic">
                        Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Cart Summary --}}
        <div class="mt-10 pt-6 border-t border-espresso-mid/20">
            <div class="flex items-center justify-between mb-8">
                <p class="text-[11px] uppercase tracking-[0.2em] text-secondary-text">Total</p>
                <p class="font-display text-2xl text-espresso-deep italic">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
            </div>

            @auth
                <a href="{{ route('checkout.index') }}" class="block w-full bg-espresso text-cream text-center py-4 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
                    Lanjut ke Checkout
                </a>
            @else
                <a href="{{ route('login') }}" class="block w-full bg-espresso text-cream text-center py-4 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
                    Login untuk Checkout
                </a>
            @endauth

            <a href="{{ route('catalog.index') }}" class="block w-full text-center mt-4 text-sm text-secondary-text hover:text-gold transition-colors">
                ← Lanjut Belanja
            </a>
        </div>
    @else
        <div class="text-center py-20">
            <p class="text-secondary-text mb-4">Keranjang belanja Anda kosong.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block bg-espresso text-cream px-8 py-3 text-[11px] uppercase tracking-[0.2em] hover:bg-espresso-deep transition-colors">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
