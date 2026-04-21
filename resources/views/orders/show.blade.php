@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Detail Pesanan</p>
    <h1 class="font-display text-3xl text-espresso-deep mb-2">{{ $order->order_code }}</h1>
    <p class="text-sm text-secondary-text mb-10">{{ $order->created_at->format('d M Y, H:i') }}</p>

    {{-- Status Badge --}}
    <div class="mb-8">
        <span class="px-4 py-2 text-[11px] uppercase tracking-wider font-medium
            @switch($order->status_color) @case('yellow') bg-yellow-50 text-yellow-700 @break @case('blue') bg-blue-50 text-blue-700 @break @case('indigo') bg-indigo-50 text-indigo-700 @break @case('purple') bg-purple-50 text-purple-700 @break @case('green') bg-green-50 text-green-700 @break @case('red') bg-red-50 text-red-700 @break @default bg-gray-50 text-gray-700 @endswitch">
            {{ $order->status_label }}
        </span>
    </div>

    {{-- Items --}}
    <div class="bg-cream-warm p-6 mb-8">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Produk</h2>
        @foreach($order->items as $item)
        <div class="flex items-center gap-4 py-3 border-b border-cream-mid last:border-0">
            <div class="w-14 h-14 bg-cream overflow-hidden flex-shrink-0">
                @if($item->product && $item->product->images->count())
                    <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-espresso-deep">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                <p class="text-[10px] text-secondary-text">{{ $item->store->store_name ?? '' }} · {{ $item->qty }}x</p>
            </div>
            <p class="text-sm font-display italic">{{ $item->formatted_subtotal }}</p>
        </div>
        @endforeach
        <div class="flex justify-between pt-4 mt-2 font-semibold">
            <span>Total</span>
            <span class="font-display text-lg italic">{{ $order->formatted_total }}</span>
        </div>
    </div>

    {{-- Shipping Address --}}
    <div class="bg-cream-warm p-6 mb-8">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-2">Alamat Pengiriman</h2>
        <p class="text-sm text-espresso-mid">{{ $order->shipping_address }}</p>
    </div>

    {{-- Payment Proof Upload --}}
    @if($order->status === \App\Models\Order::STATUS_MENUNGGU && $order->buyer_id === auth()->id())
    <div class="bg-cream-warm p-6 mb-8">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Upload Bukti Pembayaran</h2>
        <form action="{{ route('orders.upload-payment', $order) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="payment_proof" accept="image/jpeg,image/png" required
                   class="block w-full text-sm text-secondary-text file:mr-4 file:py-2 file:px-4 file:border-0 file:text-[10px] file:uppercase file:tracking-wider file:bg-espresso file:text-cream file:cursor-pointer hover:file:bg-espresso-deep mb-4">
            @error('payment_proof')
                <p class="text-red-600 text-xs mb-4">{{ $message }}</p>
            @enderror
            <button type="submit" class="bg-espresso text-cream py-3 px-8 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
                Upload & Konfirmasi
            </button>
        </form>
    </div>
    @endif

    @if($order->payment_proof)
    <div class="bg-cream-warm p-6 mb-8">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Bukti Pembayaran</h2>
        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti pembayaran" class="max-w-sm">
    </div>
    @endif

    <a href="{{ route('orders.index') }}" class="text-sm text-secondary-text hover:text-gold transition-colors">← Kembali ke Pesanan</a>
</div>
@endsection
