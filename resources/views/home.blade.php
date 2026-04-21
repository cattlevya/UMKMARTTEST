@extends('layouts.app')
@section('content')

{{-- ================================================ --}}
{{-- HERO — Full-width cinematic dengan overlay text  --}}
{{-- ================================================ --}}
<section class="px-6 max-w-screen-2xl mx-auto mb-20 mt-6 pt-24">
  <div class="relative rounded-3xl overflow-hidden aspect-[21/9] flex items-end group bg-brand-indigo">

    {{-- Hero image --}}
    <img src="{{ asset('images/dummy/hero_banyumas.png') }}"
         alt="UMKMart Hero"
         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-80"/>

    {{-- Gradient overlay --}}
    <div class="absolute inset-0 bg-gradient-to-t from-[#1a0f0a]/80 via-transparent to-transparent"></div>

    {{-- Text content --}}
    <div class="relative z-10 p-12 w-full max-w-3xl">
      <span class="inline-block px-4 py-1.5 rounded-full bg-[#f4e2ba]/20 backdrop-blur-md text-[#f4e2ba] font-bold text-xs uppercase tracking-[0.2em] mb-6 border border-[#f4e2ba]/30">
        Koleksi Unggulan Banyumas
      </span>
      <h1 class="font-['Epilogue'] text-6xl md:text-8xl text-white font-black tracking-tighter mb-8 leading-[0.9]">
        Warisan<br/>Rasa &amp; Karya.
      </h1>
      <a href="{{ route('catalog.index') }}"
         class="inline-flex items-center gap-3 bg-brand-brown text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-[#75390e] transition-all active:scale-95 border-none">
        Jelajahi Koleksi
        <span class="material-symbols-outlined">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

{{-- ================================================ --}}
{{-- BENTO GRID — Featured Products                   --}}
{{-- ================================================ --}}
<section class="px-6 max-w-screen-2xl mx-auto mb-32">
  <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
    <div>
      <p class="text-brand-brown font-bold uppercase tracking-widest text-xs mb-3">Pilihan Terkurasi</p>
      <h2 class="font-['Epilogue'] text-5xl font-black tracking-tighter text-brand-indigo">
        Produk Pilihan
      </h2>
    </div>
    <p class="max-w-md text-on-surface-variant text-lg font-['Manrope']">
      Seleksi tangan dari para pengrajin terbaik Banyumas yang mendefinisikan ulang produk lokal berkualitas tinggi.
    </p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
    {{-- Large feature card (7 cols) --}}
    @if($heroProducts->isNotEmpty())
    <div class="md:col-span-7 group cursor-pointer">
      <a href="{{ route('product.show', $heroProducts[0]->slug) }}">
        <div class="rounded-3xl overflow-hidden aspect-[4/3] mb-6 bg-surface-container-low">
          <img src="{{ $heroProducts[0]->primaryImageUrl }}"
               alt="{{ $heroProducts[0]->name }}"
               class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"/>
        </div>
        <div class="flex justify-between items-start">
          <div>
            <h3 class="font-['Epilogue'] text-3xl font-bold tracking-tight mb-2 text-brand-indigo">
              {{ $heroProducts[0]->name }}
            </h3>
            <p class="text-on-surface-variant font-medium">{{ $heroProducts[0]->store->store_name }}</p>
          </div>
          <span class="text-2xl font-black tracking-tighter text-brand-brown font-['Epilogue']">
            Rp {{ number_format($heroProducts[0]->price, 0, ',', '.') }}
          </span>
        </div>
      </a>
    </div>

    {{-- Vertical split (5 cols, 2 cards stacked) --}}
    <div class="md:col-span-5 flex flex-col gap-8">
      @foreach($heroProducts->slice(1, 2) as $product)
      <div class="group cursor-pointer">
        <a href="{{ route('product.show', $product->slug) }}">
          <div class="rounded-3xl overflow-hidden aspect-[16/10] mb-4 bg-surface-container-low">
            <img src="{{ $product->primaryImageUrl }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"/>
          </div>
          <div class="flex justify-between items-center">
            <h4 class="font-['Epilogue'] text-xl font-bold tracking-tight text-brand-indigo group-hover:text-brand-brown transition-colors">
              {{ $product->name }}
            </h4>
            <span class="text-sm font-bold text-brand-brown uppercase tracking-widest text-[10px]">Lihat Detail</span>
          </div>
        </a>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

{{-- ================================================ --}}
{{-- EDITORIAL SPOTLIGHT — Kuliner Section            --}}
{{-- ================================================ --}}
<section class="bg-surface-container py-24 px-6 mb-32">
  <div class="max-w-screen-2xl mx-auto">
    {{-- Section header --}}
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
      <div>
        <p class="text-brand-brown font-bold uppercase tracking-widest text-xs mb-3 font-['Manrope']">Gastronomi</p>
        <h2 class="font-['Epilogue'] text-5xl font-black tracking-tighter text-brand-indigo">
          Cita Rasa Lokal
        </h2>
      </div>
      <a href="{{ route('catalog.index', ['category' => 'kuliner']) }}"
         class="flex items-center gap-2 text-sm font-bold text-brand-brown uppercase tracking-widest group">
        Lihat Semua Kuliner
        <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">north_east</span>
      </a>
    </div>

    {{-- Product grid — KULINER STYLE: Square (1:1), 4 kolom, inner card --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @foreach($kulineerProducts as $product)
      <div class="group cursor-pointer">
        <a href="{{ route('product.show', $product->slug) }}">
          <div class="relative aspect-[3/4] rounded-2xl overflow-hidden mb-6 bg-surface-container-lowest editorial-shadow">
            <img src="{{ $product->primaryImageUrl }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"/>
            {{-- Wishlist button on hover --}}
            <button class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/80 backdrop-blur-md
                           flex items-center justify-center text-on-surface shadow-lg
                           opacity-0 group-hover:opacity-100 transition-all active:scale-90 border-none outline-none">
              <span class="material-symbols-outlined text-xl">favorite</span>
            </button>
          </div>
          <div class="mt-6">
            <h3 class="font-['Epilogue'] text-xl font-bold tracking-tight text-brand-indigo group-hover:text-brand-brown transition-colors line-clamp-1">
              {{ $product->name }}
            </h3>
            <p class="text-on-surface-variant text-sm font-medium mt-1 font-['Manrope'] line-clamp-1">
              {{ $product->store->store_name }}
            </p>
            <span class="font-['Epilogue'] text-lg font-bold text-brand-brown block mt-3">
              Rp {{ number_format($product->price, 0, ',', '.') }}
            </span>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================================================ --}}
{{-- TRENDING — Wastra Section                         --}}
{{-- ================================================ --}}
<section class="px-6 max-w-screen-2xl mx-auto mb-32">
  <div class="text-center mb-16">
    <p class="text-brand-brown font-bold uppercase tracking-widest text-xs mb-3 font-['Manrope']">Wastra</p>
    <h3 class="font-['Epilogue'] text-4xl font-black tracking-tight text-brand-indigo mb-4">
      Tekstil & Kerajinan
    </h3>
    {{-- Category filter pills --}}
    <div class="flex justify-center gap-4 mt-6 flex-wrap">
      <a href="{{ route('catalog.index', ['category' => 'wastra']) }}"
         class="px-6 py-2 rounded-full bg-brand-indigo text-white font-bold text-sm">
        Semua Wastra
      </a>
      <a href="{{ route('catalog.index', ['category' => 'batik']) }}"
         class="px-6 py-2 rounded-full bg-surface-container-high hover:bg-surface-container transition-colors text-on-surface-variant font-bold text-sm cursor-pointer">
        Batik
      </a>
      <a href="{{ route('catalog.index', ['category' => 'tenun']) }}"
         class="px-6 py-2 rounded-full bg-surface-container-high hover:bg-surface-container transition-colors text-on-surface-variant font-bold text-sm cursor-pointer">
        Tenun
      </a>
    </div>
  </div>

  {{-- Grid — Portrait 3:4, staggered --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($wastraProducts as $product)
    <div class="group">
      <a href="{{ route('product.show', $product->slug) }}">
        <div class="relative aspect-[3/4] rounded-2xl overflow-hidden mb-6 bg-surface-container-lowest editorial-shadow">
          <img src="{{ $product->primaryImageUrl }}"
               alt="{{ $product->name }}"
               class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"/>
          <button class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/80 backdrop-blur-md
                         flex items-center justify-center text-on-surface shadow-lg
                         opacity-0 group-hover:opacity-100 transition-all active:scale-90 border-none outline-none">
            <span class="material-symbols-outlined text-xl">favorite</span>
          </button>
          @if($product->stock <= 5)
            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-brand-indigo text-white text-[10px] font-black uppercase tracking-widest">
              Sisa {{ $product->stock }}
            </span>
          @endif
        </div>
        <div class="mt-6">
          <h3 class="font-['Epilogue'] text-xl font-bold tracking-tight text-brand-indigo group-hover:text-brand-brown transition-colors line-clamp-1">
            {{ $product->name }}
          </h3>
          <p class="text-on-surface-variant text-sm font-medium mt-1 font-['Manrope'] line-clamp-1">
            {{ $product->store->store_name }}
          </p>
          <span class="font-['Epilogue'] text-lg font-bold text-brand-brown block mt-3">
            Rp {{ number_format($product->price, 0, ',', '.') }}
          </span>
        </div>
      </a>
    </div>
    @endforeach
  </div>
</section>
@endsection
