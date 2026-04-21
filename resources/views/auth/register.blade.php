<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register — UMKMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;700;800;900&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .artisan-gradient {
            background: linear-gradient(135deg, #191c3c 0%, #2e3152 100%);
        }
    </style>
</head>
<body class="bg-surface font-body text-brand-indigo">
    <main class="min-h-screen flex flex-col md:flex-row overflow-hidden">
        <!-- Left Side: Editorial Art Canvas -->
        <section class="hidden md:flex md:w-5/12 lg:w-1/2 bg-brand-indigo relative flex-col justify-between p-12 overflow-hidden">
            <div class="absolute inset-0 opacity-40 mix-blend-overlay">
                <img alt="Batik pattern" class="w-full h-full object-cover" src="{{ asset('images/auth-bg.png') }}"/>
            </div>
            <div class="relative z-10">
                <div class="mb-12">
                    <span class="font-headline text-4xl font-black tracking-tighter text-surface uppercase">UMKMart</span>
                </div>
                <div class="max-w-md">
                    <h2 class="font-headline text-6xl font-extrabold text-surface tracking-tighter leading-[0.9] mb-6">BECOME A<br/>CUSTODIAN.</h2>
                    <p class="text-surface border-l-2 border-brand-ochre pl-4 font-medium text-lg leading-relaxed opacity-90">Join an exclusive network of collectors and artisans preserving the soul of Banyumasan craftsmanship.</p>
                </div>
            </div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="h-[1px] w-12 bg-surface opacity-30"></div>
                <span class="font-label text-xs uppercase tracking-[0.2em] text-surface/80">Est. 2024 • Banyumas, Central Java</span>
            </div>
        </section>

        <!-- Right Side: Registration Form -->
        <section class="flex-1 flex flex-col justify-center items-center px-6 py-12 md:px-16 lg:px-24 bg-surface relative">
            <!-- Mobile Brand Logo -->
            <div class="md:hidden absolute top-8 left-8">
                <span class="font-headline text-xl font-black tracking-tighter text-brand-indigo uppercase">UMKMart</span>
            </div>
            
            <div class="w-full max-w-md">
                <header class="mb-12">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-label text-xs font-extrabold text-brand-ochre uppercase tracking-[0.15em]">Registration</span>
                        <div class="h-[1px] flex-1 bg-outline-variant opacity-20"></div>
                    </div>
                    <h1 class="font-headline text-4xl font-bold text-brand-indigo tracking-tight">Create your account</h1>
                    <p class="text-on-surface-variant mt-2">Already have an account? 
                        <a class="text-brand-ochre font-bold hover:underline decoration-2 underline-offset-4 transition-all" href="{{ route('login') }}">Login here</a>
                    </p>
                </header>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    <!-- Name Input -->
                    <div class="space-y-2">
                        <label class="font-label text-xs font-bold text-brand-indigo uppercase tracking-widest" for="name">Full Name</label>
                        <div class="relative">
                            <input class="w-full bg-transparent border-0 border-b-2 border-outline-variant/30 focus:border-brand-ochre focus:ring-0 px-0 py-3 transition-colors placeholder:text-on-surface-variant/40 font-medium text-brand-indigo" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="E.g. Raden Mas" type="text"/>
                        </div>
                        @error('name') <p class="text-error text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email Input -->
                    <div class="space-y-2">
                        <label class="font-label text-xs font-bold text-brand-indigo uppercase tracking-widest" for="email">Email Address</label>
                        <div class="relative">
                            <input class="w-full bg-transparent border-0 border-b-2 border-outline-variant/30 focus:border-brand-ochre focus:ring-0 px-0 py-3 transition-colors placeholder:text-on-surface-variant/40 font-medium text-brand-indigo" id="email" name="email" value="{{ old('email') }}" required placeholder="name@domain.com" type="email"/>
                        </div>
                        @error('email') <p class="text-error text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Grid for Passwords -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password Input -->
                        <div class="space-y-2">
                            <label class="font-label text-xs font-bold text-brand-indigo uppercase tracking-widest" for="password">Password</label>
                            <div class="relative">
                                <input class="w-full bg-transparent border-0 border-b-2 border-outline-variant/30 focus:border-brand-ochre focus:ring-0 px-0 py-3 transition-colors placeholder:text-on-surface-variant/40 font-medium text-brand-indigo" id="password" name="password" required placeholder="••••••••" type="password"/>
                            </div>
                            @error('password') <p class="text-error text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Confirm Password Input -->
                        <div class="space-y-2">
                            <label class="font-label text-xs font-bold text-brand-indigo uppercase tracking-widest" for="password_confirmation">Confirm</label>
                            <div class="relative">
                                <input class="w-full bg-transparent border-0 border-b-2 border-outline-variant/30 focus:border-brand-ochre focus:ring-0 px-0 py-3 transition-colors placeholder:text-on-surface-variant/40 font-medium text-brand-indigo" id="password_confirmation" name="password_confirmation" required placeholder="••••••••" type="password"/>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button class="bg-brand-indigo w-full py-5 text-surface font-headline font-bold uppercase tracking-[0.2em] text-sm hover:opacity-90 active:scale-[0.98] transition-all shadow-xl shadow-brand-indigo/20" type="submit">
                            Create Account
                        </button>
                    </div>
                </form>

                <!-- Footer Footnote -->
                <footer class="mt-16 text-center">
                    <p class="font-label text-[10px] text-on-surface-variant/40 uppercase tracking-[0.25em]">Curating the finest Banyumasan textiles since the digital era.</p>
                </footer>
            </div>
        </section>
    </main>

    <!-- Heritage Decorative Element (Asymmetry) -->
    <div class="fixed top-0 right-0 p-8 pointer-events-none hidden lg:block">
        <div class="w-24 h-24 border-t border-r border-brand-ochre/20"></div>
    </div>
    <div class="fixed bottom-0 left-0 p-8 pointer-events-none hidden lg:block">
        <div class="w-24 h-24 border-b border-l border-brand-ochre/20"></div>
    </div>
</body>
</html>
