@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
    <div class="mb-8">
        <div class="w-16 h-16 bg-green-50 flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" /></svg>
        </div>
        <h1 class="font-display text-3xl text-espresso-deep mb-3">Pesanan Berhasil!</h1>
        <p class="text-secondary-text">Kode pesanan Anda:</p>
        <p class="font-display text-2xl text-gold mt-2">{{ $order->order_code }}</p>
    </div>

    <div class="bg-cream-warm p-8 mb-8 text-left">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Detail Pesanan</h2>
        @foreach($order->items as $item)
        <div class="flex justify-between py-2 border-b border-cream-mid text-sm">
            <span>{{ $item->product->name }} × {{ $item->qty }}</span>
            <span class="font-display italic">{{ $item->formatted_subtotal }}</span>
        </div>
        @endforeach
        <div class="flex justify-between py-3 mt-2 font-semibold">
            <span>Total</span>
            <span class="font-display italic text-lg">{{ $order->formatted_total }}</span>
        </div>
    </div>

    <div class="bg-cream-warm p-8 mb-8 text-left">
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-4">Instruksi Pembayaran</h2>
        <p class="text-sm text-secondary-text leading-relaxed mb-4">Silakan transfer ke rekening berikut dan upload bukti pembayaran:</p>
        <div class="bg-cream p-4 text-sm space-y-1">
            <p><strong>Bank BCA</strong></p>
            <p>No. Rek: 1234-5678-90</p>
            <p>a.n. UMKMart Indonesia</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('orders.show', $order) }}" class="inline-block bg-espresso text-cream px-8 py-3 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
            Upload Bukti Transfer
        </a>
        <a href="{{ route('catalog.index') }}" class="inline-block border border-espresso-mid/30 text-espresso px-8 py-3 text-[11px] uppercase tracking-[0.2em] hover:border-gold hover:text-gold transition-colors">
            Lanjut Belanja
        </a>
    </div>
</div>
@endsection
