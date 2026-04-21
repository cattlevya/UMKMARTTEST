<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — UMKMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;700;800;900&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bg-batik-mesh {
            background-color: #fbfbe2;
            background-image: radial-gradient(at 0% 0%, #efefd7 0px, transparent 50%),
                              radial-gradient(at 100% 100%, #e4e4cc 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body min-h-screen flex flex-col">
    <!-- Top Bar Placeholder (Branding Anchor only, Nav suppressed for login) -->
    <header class="w-full px-8 py-10 flex justify-center md:justify-start items-center">
        <a href="{{ route('home') }}" class="text-2xl font-black text-primary tracking-tighter uppercase font-headline">UMKMart</a>
    </header>
    <main class="flex-grow flex flex-col md:flex-row-reverse items-stretch w-full">
        <!-- Visual Section (Editorial Sidebar) -->
        <section class="hidden md:flex md:w-1/2 lg:w-3/5 bg-surface-container-low p-12 justify-center items-center relative overflow-hidden">
            <div class="absolute inset-0 z-0 bg-batik-mesh opacity-50"></div>
            <div class="relative z-10 w-full max-w-2xl aspect-[4/5] bg-surface shadow-2xl p-4 md:p-8 transform rotate-1">
                <div class="w-full h-full relative overflow-hidden bg-surface-container-high">
                    <img class="w-full h-full object-cover grayscale-[20%] sepia-[10%]" data-alt="Detailed close-up of traditional Javanese batik textile with intricate indigo and ochre patterns in a workshop setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC8IpV-tFUMnOJcuJk4j7ororfL2DZ2rZe0OUaTEJjshBGugpjVMhg1Wwj1L5Mu6bKlDMfVL07DwzIhyetOUX-S-XA88L-HuVPwKXpHC2a3nCPzFoNG73opx8PvR1G9uJULuqQTTsxVsm5-2wGSQ3n-n74ZppCT_LVZCF8p68s4gA6FP_mjpXN5ig5pKGRxYMWEJLoH_z6I_5SS0JWrbQhd_Cpqrct2f8eLVzj1RkVTsBCmKFBikct5oTMEW8kX_6qWsGVQRNrWmdA" alt="Batik"/>
                    <div class="absolute bottom-0 left-0 right-0 p-8 bg-gradient-to-t from-primary/80 to-transparent">
                        <p class="font-headline text-surface font-bold text-4xl leading-tight tracking-tighter uppercase">
                            Preserving the Soul <br/>of Banyumas.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Decorative Asymmetric Element -->
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-secondary/10 rounded-full blur-3xl"></div>
        </section>

        <!-- Login Form Section -->
        <section class="flex-grow flex items-center justify-center px-6 py-12 md:px-16 lg:px-24">
            <div class="w-full max-w-md space-y-10">
                <!-- Headline Stack -->
                <div class="space-y-2">
                    <div class="flex items-center gap-4">
                        <span class="text-secondary font-label text-sm font-bold tracking-[0.2em] uppercase">Authentication</span>
                        <div class="h-[1px] w-12 bg-outline-variant/30"></div>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-headline font-extrabold text-primary tracking-tighter">Welcome back.</h2>
                    <p class="text-on-surface-variant opacity-80 max-w-xs">Access your curated collection and artisan insights.</p>
                </div>
                
                @if(session('status'))
                    <div class="bg-primary-container text-primary p-4 rounded-lg text-sm">{{ session('status') }}</div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div class="space-y-4">
                        <div class="group">
                            <label class="block text-[10px] font-bold text-primary uppercase tracking-widest mb-1" for="email">Email Address</label>
                            <input class="w-full bg-transparent border-b border-outline-variant/50 border-t-0 border-x-0 px-0 py-3 focus:ring-0 focus:border-secondary transition-colors font-body text-primary placeholder:text-outline-variant" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="artisan@heritage.id" type="email"/>
                            @error('email') <p class="text-error text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="group">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-[10px] font-bold text-primary uppercase tracking-widest" for="password">Password</label>
                                @if (Route::has('password.request'))
                                    <a class="text-[10px] font-bold text-secondary uppercase tracking-widest hover:underline" href="{{ route('password.request') }}">Forgot?</a>
                                @endif
                            </div>
                            <input class="w-full bg-transparent border-b border-outline-variant/50 border-t-0 border-x-0 px-0 py-3 focus:ring-0 focus:border-secondary transition-colors font-body text-primary placeholder:text-outline-variant" id="password" name="password" required autocomplete="current-password" placeholder="••••••••" type="password"/>
                            @error('password') <p class="text-error text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-primary bg-transparent border-outline-variant rounded focus:ring-primary focus:ring-2">
                        <label for="remember_me" class="ml-2 text-sm font-medium text-on-surface-variant font-label tracking-wide">Remember me</label>
                    </div>

                    <button class="w-full bg-primary text-surface font-headline font-bold uppercase tracking-widest py-5 rounded-lg hover:bg-primary-container active:scale-[0.98] transition-all flex justify-center items-center gap-3" type="submit">
                        Enter Gallery
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </button>
                </form>

                <!-- Footer Link -->
                <div class="pt-8 text-center">
                    <p class="text-on-surface-variant font-body text-sm">
                        New to UMKMart? 
                        <a class="text-secondary font-bold hover:underline ml-1" href="{{ route('register') }}">Create an account</a>
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- Simple Footer Anchor -->
    <footer class="w-full px-8 py-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-surface text-on-surface-variant/60">
        <div class="font-label text-[10px] font-bold uppercase tracking-widest">
            © 2024 UMKMart Banyumasan
        </div>
        <div class="flex gap-6">
            <a class="font-label text-[10px] font-bold uppercase tracking-widest hover:text-secondary" href="#">Privacy</a>
            <a class="font-label text-[10px] font-bold uppercase tracking-widest hover:text-secondary" href="#">Terms</a>
            <a class="font-label text-[10px] font-bold uppercase tracking-widest hover:text-secondary" href="#">Support</a>
        </div>
    </footer>
</body>
</html>
