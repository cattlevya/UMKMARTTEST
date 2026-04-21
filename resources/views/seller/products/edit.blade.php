@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Edit</p>
    <h1 class="font-display text-3xl text-espresso-deep mb-10">{{ $product->name }}</h1>

    <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="space-y-6">
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Kategori *</label>
                <select name="category_id" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Deskripsi *</label>
                <textarea name="description" rows="5" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="1000" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                </div>
                <div>
                    <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                </div>
            </div>
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Berat (gram)</label>
                <input type="number" name="weight" value="{{ old('weight', $product->weight) }}" min="1" class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
            </div>
            <div>
                <label class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="w-4 h-4 text-gold focus:ring-gold bg-cream-warm border-espresso-mid/30">
                    <span class="text-sm text-espresso-mid">Produk Aktif</span>
                </label>
            </div>

            {{-- Existing Images --}}
            @if($product->images->count() > 0)
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-3">Gambar Saat Ini</label>
                <div class="flex gap-3 flex-wrap">
                    @foreach($product->images as $img)
                    <div class="relative w-20 h-20">
                        <img src="{{ $img->url }}" class="w-full h-full object-cover {{ $img->is_primary ? 'ring-2 ring-gold' : '' }}">
                        <label class="absolute top-0 left-0 bg-red-600 text-white text-[8px] px-1 cursor-pointer">
                            <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="hidden"> ✕
                        </label>
                        @if($img->is_primary)<span class="absolute bottom-0 right-0 bg-gold text-[7px] px-1 text-espresso-deep">PRIMARY</span>@endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Tambah Gambar Baru</label>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-secondary-text file:mr-4 file:py-2 file:px-4 file:border-0 file:text-[10px] file:uppercase file:tracking-wider file:bg-espresso file:text-cream file:cursor-pointer hover:file:bg-espresso-deep">
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-1">Set Primary Image (ID)</label>
                <select name="primary_image" class="bg-cream-warm border border-cream-mid px-3 py-1.5 text-sm focus:border-gold focus:ring-0">
                    <option value="">Tidak berubah</option>
                    @foreach($product->images as $img)
                        <option value="{{ $img->id }}" {{ $img->is_primary ? 'selected' : '' }}>Gambar #{{ $img->id }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-10 flex gap-4">
            <button type="submit" class="bg-espresso text-cream px-8 py-3 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">Simpan Perubahan</button>
            <a href="{{ route('seller.products.index') }}" class="border border-espresso-mid/20 px-8 py-3 text-[11px] uppercase tracking-[0.2em] text-espresso-mid hover:border-gold hover:text-gold transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
