@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-start justify-between mb-10">
        <div>
            <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Seller Studio</p>
            <h1 class="font-display text-3xl text-espresso-deep">{{ $store->store_name }}</h1>
        </div>
        <a href="{{ route('seller.products.create') }}" class="bg-espresso text-cream px-6 py-2.5 text-[11px] uppercase tracking-[0.2em] hover:bg-espresso-deep transition-colors">
            + Produk Baru
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
        <div class="bg-cream-warm p-6">
            <p class="text-[10px] uppercase tracking-[0.2em] text-secondary-text mb-2">Pesanan Hari Ini</p>
            <p class="font-display text-3xl text-espresso-deep">{{ $stats['orders_today'] }}</p>
        </div>
        <div class="bg-cream-warm p-6">
            <p class="text-[10px] uppercase tracking-[0.2em] text-secondary-text mb-2">Pendapatan Bulan Ini</p>
            <p class="font-display text-2xl text-espresso-deep">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-cream-warm p-6">
            <p class="text-[10px] uppercase tracking-[0.2em] text-secondary-text mb-2">Produk Aktif</p>
            <p class="font-display text-3xl text-espresso-deep">{{ $stats['active_products'] }}</p>
        </div>
        <div class="bg-cream-warm p-6">
            <p class="text-[10px] uppercase tracking-[0.2em] text-secondary-text mb-2">Pesanan Pending</p>
            <p class="font-display text-3xl text-gold">{{ $stats['pending_orders'] }}</p>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="flex flex-wrap gap-3 mb-10">
        <a href="{{ route('seller.products.index') }}" class="border border-espresso-mid/20 px-5 py-2 text-[10px] uppercase tracking-wider text-espresso-mid hover:border-gold hover:text-gold transition-colors">Kelola Produk</a>
        <a href="{{ route('seller.orders.index') }}" class="border border-espresso-mid/20 px-5 py-2 text-[10px] uppercase tracking-wider text-espresso-mid hover:border-gold hover:text-gold transition-colors">Pesanan Masuk</a>
        <a href="{{ route('seller.reports.index') }}" class="border border-espresso-mid/20 px-5 py-2 text-[10px] uppercase tracking-wider text-espresso-mid hover:border-gold hover:text-gold transition-colors">Laporan Penjualan</a>
    </div>

    {{-- Recent Orders --}}
    <div>
        <h2 class="text-[11px] uppercase tracking-[0.2em] text-secondary-text mb-6">Pesanan Terbaru</h2>
        @if($recentOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-espresso-mid/20">
                        <th class="text-left py-3 text-[10px] uppercase tracking-wider text-secondary-text font-medium">Kode</th>
                        <th class="text-left py-3 text-[10px] uppercase tracking-wider text-secondary-text font-medium">Pembeli</th>
                        <th class="text-left py-3 text-[10px] uppercase tracking-wider text-secondary-text font-medium">Status</th>
                        <th class="text-right py-3 text-[10px] uppercase tracking-wider text-secondary-text font-medium">Total</th>
                        <th class="text-right py-3 text-[10px] uppercase tracking-wider text-secondary-text font-medium">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr class="border-b border-cream-mid hover:bg-cream-warm transition-colors">
                        <td class="py-3"><a href="{{ route('seller.orders.show', $order) }}" class="text-espresso-deep hover:text-gold font-medium">{{ $order->order_code }}</a></td>
                        <td class="py-3 text-secondary-text">{{ $order->buyer->name }}</td>
                        <td class="py-3">
                            <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider
                                @switch($order->status_color) @case('yellow') bg-yellow-50 text-yellow-700 @break @case('blue') bg-blue-50 text-blue-700 @break @case('green') bg-green-50 text-green-700 @break @case('red') bg-red-50 text-red-700 @break @default bg-gray-50 text-gray-700 @endswitch">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="py-3 text-right font-display italic">{{ $order->formatted_total }}</td>
                        <td class="py-3 text-right text-secondary-text text-[10px]">{{ $order->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-sm text-secondary-text">Belum ada pesanan.</p>
        @endif
    </div>
</div>
@endsection
