@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-start justify-between mb-10">
        <div>
            <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Produk</p>
            <h1 class="font-display text-3xl text-espresso-deep">Kelola Produk</h1>
        </div>
        <a href="{{ route('seller.products.create') }}" class="bg-espresso text-cream px-6 py-2.5 text-[11px] uppercase tracking-[0.2em] hover:bg-espresso-deep transition-colors">+ Tambah Produk</a>
    </div>

    @if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-cream-warm group">
            <div class="aspect-square overflow-hidden bg-cream">
                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
            </div>
            <div class="p-4">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h3 class="text-sm font-medium text-espresso-deep">{{ $product->name }}</h3>
                        <p class="text-sm text-secondary-text font-display italic">{{ $product->formatted_price }}</p>
                    </div>
                    <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <p class="text-[10px] text-secondary-text mb-3">Stok: {{ $product->stock }} · {{ $product->category->name ?? '' }}</p>
                <div class="flex gap-2">
                    <a href="{{ route('seller.products.edit', $product) }}" class="flex-1 text-center border border-espresso-mid/20 py-1.5 text-[10px] uppercase tracking-wider text-espresso-mid hover:border-gold hover:text-gold transition-colors">Edit</a>
                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full border border-red-200 py-1.5 text-[10px] uppercase tracking-wider text-red-600/70 hover:border-red-400 hover:text-red-600 transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-10">{{ $products->links() }}</div>
    @else
    <div class="text-center py-20">
        <p class="text-secondary-text mb-4">Belum ada produk. Mulai tambahkan produk Anda!</p>
        <a href="{{ route('seller.products.create') }}" class="inline-block bg-espresso text-cream px-8 py-3 text-[11px] uppercase tracking-[0.2em]">+ Tambah Produk</a>
    </div>
    @endif
</div>
@endsection
