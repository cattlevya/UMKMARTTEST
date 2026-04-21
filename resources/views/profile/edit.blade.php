@extends('layouts.app')
@section('content')

<main class="pt-24 pb-32 max-w-screen-2xl mx-auto px-6">
  {{-- 1. Profile Hero Section --}}
  <section class="mb-16 mt-8">
    <div class="flex flex-col md:flex-row items-end gap-8">
      <div class="relative group">
        {{-- Custom placeholder avatar --}}
        <div class="w-32 h-32 md:w-48 md:h-48 rounded-xl overflow-hidden bg-brand-indigo flex items-center justify-center shadow-lg editorial-shadow">
          <span class="text-6xl font-black font-['Epilogue'] text-white">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </span>
        </div>
        <button class="absolute bottom-2 right-2 bg-brand-brown text-white p-2 rounded-lg shadow-xl hover:scale-105 transition-transform border-none outline-none">
          <span class="material-symbols-outlined text-sm">edit</span>
        </button>
      </div>

      <div class="flex-1">
        <div class="flex items-center gap-3 mb-2">
          <span class="px-3 py-1 bg-brand-ochre text-white text-[10px] font-bold uppercase tracking-[0.2em] rounded-full font-['Manrope']">
            @if(auth()->user()->role === 'penjual') Artisan @else Member @endif
          </span>
          <span class="text-on-surface-variant text-xs font-semibold uppercase tracking-widest italic font-['Manrope']">
            Bergabung {{ auth()->user()->created_at->format('Y') }}
          </span>
        </div>
        <h1 class="text-5xl md:text-7xl font-black tracking-tighter text-brand-indigo mb-2 font-['Epilogue']">
          {{ auth()->user()->name }}
        </h1>
        <p class="text-on-surface-variant max-w-lg font-medium opacity-80 font-['Manrope']">
          {{ auth()->user()->email }} @if(auth()->user()->role === 'penjual') | Artisan di ekosistem UMKMart @endif
        </p>
      </div>

      <div class="flex gap-4">
        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit"
                  class="bg-error text-white px-8 py-4 rounded-xl font-bold tracking-tight hover:opacity-90 transition-all shadow-lg active:scale-95 border-none cursor-pointer font-['Epilogue']">
            Sign Out
          </button>
        </form>
      </div>
    </div>
  </section>

  {{-- 2. Stats Bento Grid --}}
  <section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <div class="md:col-span-1 bg-surface-container-low p-8 rounded-xl border border-outline-variant/30 editorial-shadow">
      <span class="text-on-surface-variant text-[11px] font-bold uppercase tracking-widest block mb-4 font-['Manrope']">Total Transaksi</span>
      <p class="text-3xl font-black tracking-tighter text-brand-indigo font-['Epilogue']">
        12
      </p>
      <div class="mt-4 flex items-center text-brand-brown font-bold text-xs font-['Manrope']">
        <span class="material-symbols-outlined text-sm mr-1">check_circle</span> Sukses
      </div>
    </div>

    <div class="md:col-span-1 bg-surface-container-low p-8 rounded-xl border border-outline-variant/30 editorial-shadow">
      <span class="text-on-surface-variant text-[11px] font-bold uppercase tracking-widest block mb-4 font-['Manrope']">Wishlist</span>
      <p class="text-3xl font-black tracking-tighter text-brand-indigo font-['Epilogue']">8</p>
      <div class="mt-4 flex items-center text-brand-brown font-bold text-xs font-['Manrope']">
        <span class="material-symbols-outlined text-sm mr-1">favorite</span> Tersimpan
      </div>
    </div>

    @if(auth()->user()->role !== 'penjual')
    <div class="md:col-span-2 bg-brand-indigo text-white p-8 rounded-xl relative overflow-hidden flex flex-col justify-between shadow-xl editorial-shadow">
      <div class="relative z-10">
        <span class="text-[#f4e2ba] text-[11px] font-bold uppercase tracking-widest block mb-2 opacity-80 font-['Manrope']">Peluang Usaha</span>
        <h3 class="text-2xl font-bold tracking-tight leading-tight max-w-xs font-['Epilogue']">
          Ingin karya Anda dipajang di UMKMart?
        </h3>
      </div>
      <a href="{{ route('seller.register') }}" class="relative z-10 w-fit bg-[#f4e2ba] text-brand-indigo px-6 py-2 rounded-lg font-bold text-sm mt-4 active:scale-95 transition-all text-center">
        Daftar Sebagai Artisan
      </a>
      <span class="material-symbols-outlined absolute -right-8 -bottom-8 text-[150px] opacity-10">palette</span>
    </div>
    @else
    <div class="md:col-span-2 bg-brand-brown text-white p-8 rounded-xl relative overflow-hidden flex flex-col justify-between shadow-xl editorial-shadow">
      <div class="relative z-10">
        <span class="text-[#ffdcbe] text-[11px] font-bold uppercase tracking-widest block mb-2 opacity-80 font-['Manrope']">Workspace</span>
        <h3 class="text-2xl font-bold tracking-tight leading-tight max-w-xs font-['Epilogue']">
          Akses Studio Anda.
        </h3>
      </div>
      <a href="{{ route('seller.dashboard') }}" class="relative z-10 w-fit bg-[#ffdcbe] text-brand-brown px-6 py-2 rounded-lg font-bold text-sm mt-4 active:scale-95 transition-all text-center">
        Masuk Dashboard Artisan
      </a>
      <span class="material-symbols-outlined absolute -right-8 -bottom-8 text-[150px] opacity-10">storefront</span>
    </div>
    @endif
  </section>

  {{-- 3. Purchases & Settings Tabs --}}
  <section class="grid grid-cols-1 lg:grid-cols-3 gap-16 border-t border-outline-variant/30 pt-16">

    {{-- Recent Purchases --}}
    <div class="lg:col-span-2">
      <div class="flex justify-between items-center mb-8">
        <h3 class="text-2xl font-bold tracking-tight text-brand-indigo font-['Epilogue']">Riwayat Pesanan</h3>
        <a href="{{ route('orders.index') }}" class="text-sm font-bold text-brand-brown hover:underline font-['Manrope'] tracking-widest uppercase">Lihat Semua</a>
      </div>
      
      <div class="space-y-4">
        {{-- Dummy placeholder order since orders might be empty temporarily --}}
        <div class="bg-surface-container-low hover:bg-surface-container-highest transition-colors p-6 rounded-xl flex items-center gap-6 border border-outline-variant/10 editorial-shadow">
          <div class="w-20 h-20 bg-surface-container rounded-lg overflow-hidden shrink-0 flex items-center justify-center text-outline">
            <span class="material-symbols-outlined text-4xl">inventory_2</span>
          </div>
          <div class="flex-1">
            <div class="flex justify-between mb-1">
              <p class="font-bold text-brand-indigo font-['Epilogue']">Koleksi Wastra Premium</p>
              <p class="font-black text-brand-brown">Rp 450.000</p>
            </div>
            <div class="flex gap-4 text-xs font-semibold text-on-surface-variant uppercase tracking-widest font-['Manrope']">
              <span>Order #UMK-2342</span>
              <span>•</span>
              <span class="text-green-700">Selesai</span>
            </div>
          </div>
          <button class="bg-surface-bright px-4 py-2 rounded-lg text-xs font-bold border border-outline hover:bg-brand-indigo hover:text-white transition-all font-['Manrope']">
            Detail
          </button>
        </div>
        
        <div class="bg-surface-container-low p-6 rounded-xl border border-dashed border-outline-variant/50 text-center text-outline font-['Manrope']">
          Belum ada pesanan lain
        </div>
      </div>
    </div>

    {{-- Settings Sidebar (Breeze Integration) --}}
    <div class="lg:col-span-1 border-l border-outline-variant/30 pl-0 lg:pl-16">
      <h3 class="text-2xl font-bold tracking-tight mb-8 text-brand-indigo font-['Epilogue']">Pengaturan Akun</h3>
      
      <div class="space-y-8">
        {{-- Include Breeze Forms seamlessly --}}
        <div class="bg-surface-container-low p-6 rounded-2xl editorial-shadow">
            <p class="font-bold text-sm text-brand-indigo mb-4 font-['Epilogue'] uppercase tracking-widest">Informasi Dasar</p>
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-surface-container-low p-6 rounded-2xl editorial-shadow">
            <p class="font-bold text-sm text-error mb-4 font-['Epilogue'] uppercase tracking-widest">Keamanan</p>
            @include('profile.partials.update-password-form')
        </div>
        
        <div class="pt-8 border-t border-outline-variant/30">
            @include('profile.partials.delete-user-form')
        </div>
      </div>
    </div>
  </section>
</main>

@endsection
