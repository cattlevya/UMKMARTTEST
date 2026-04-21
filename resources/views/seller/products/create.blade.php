@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <p class="text-[11px] uppercase tracking-[0.3em] text-gold mb-3">Produk Baru</p>
    <h1 class="font-display text-3xl text-espresso-deep mb-10">Tambah Produk</h1>

    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-6">
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Kategori *</label>
                <select name="category_id" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Deskripsi *</label>
                <textarea name="description" rows="5" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" min="1000" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                    @error('price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
                    @error('stock') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Berat (gram)</label>
                <input type="number" name="weight" value="{{ old('weight') }}" min="1" class="w-full bg-cream-warm border border-cream-mid px-4 py-3 text-sm focus:border-gold focus:ring-0">
            </div>

            {{-- Image Upload --}}
            <div>
                <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-2">Gambar Produk * (1-5 gambar, JPEG/PNG/WebP, maks 2MB)</label>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required
                       class="block w-full text-sm text-secondary-text file:mr-4 file:py-2 file:px-4 file:border-0 file:text-[10px] file:uppercase file:tracking-wider file:bg-espresso file:text-cream file:cursor-pointer hover:file:bg-espresso-deep"
                       id="image-input" onchange="previewImages(this)">
                @error('images') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror

                {{-- Preview --}}
                <div id="image-preview" class="flex gap-3 mt-4 flex-wrap"></div>

                <div class="mt-2">
                    <label class="text-[10px] uppercase tracking-[0.2em] text-secondary-text block mb-1">Gambar Utama (Index, mulai dari 0)</label>
                    <input type="number" name="primary_image" value="0" min="0" max="4"
                           class="w-24 bg-cream-warm border border-cream-mid px-3 py-1.5 text-sm focus:border-gold focus:ring-0">
                </div>
            </div>
        </div>

        <div class="mt-10 flex gap-4">
            <button type="submit" class="bg-espresso text-cream px-8 py-3 text-[11px] uppercase tracking-[0.2em] font-semibold hover:bg-espresso-deep transition-colors">
                Simpan Produk
            </button>
            <a href="{{ route('seller.products.index') }}" class="border border-espresso-mid/20 px-8 py-3 text-[11px] uppercase tracking-[0.2em] text-espresso-mid hover:border-gold hover:text-gold transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImages(input) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    if (input.files) {
        Array.from(input.files).forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'w-20 h-20 overflow-hidden bg-cream-mid relative';
                div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover"><span class="absolute bottom-0 right-0 bg-espresso text-cream text-[8px] px-1">${i}</span>`;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}
</script>
@endpush
@endsection
