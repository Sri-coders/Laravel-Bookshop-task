<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900 text-slate-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sridhar Book Store')</title>
    <meta name="description" content="@yield('meta_description', 'Discover handpicked literary treasures and external computing classics. Explore our rich catalog of technology, sci-fi, fiction, and business books.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Custom Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .text-glow {
            text-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }

        .gradient-border {
            position: relative;
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(to bottom right, rgba(99, 102, 241, 0.5), rgba(168, 85, 247, 0.2), rgba(0, 0, 0, 0));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }
    </style>
    @yield('styles')
</head>

<body class="flex flex-col h-full font-sans antialiased text-slate-300 selection:bg-indigo-500 selection:text-white">

    <!-- Header Navigation -->
    <header class="sticky top-0 z-50 w-full border-b border-slate-800 bg-slate-950/80 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-indigo-500 to-violet-600 shadow-lg shadow-indigo-500/20 transition-transform duration-300 group-hover:scale-110">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="font-heading text-2xl font-bold tracking-tight text-white transition-colors duration-300 group-hover:text-indigo-400">Sridhar<span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent"> Book Store</span></span>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-semibold transition-colors duration-200 {{ request()->routeIs('home') ? 'text-indigo-400' : 'text-slate-300 hover:text-white' }}">Home</a>
                <a href="{{ route('books.index') }}" class="text-sm font-semibold transition-colors duration-200 {{ request()->routeIs('books.*') && !request()->is('admin*') ? 'text-indigo-400' : 'text-slate-300 hover:text-white' }}">Browse Catalog</a>

                @auth
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-400 border border-indigo-500/20 hover:bg-indigo-500/20 transition-all duration-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Admin Portal
                </a>
                @endif
                @endauth
            </nav>

            <!-- CTA / Admin Login -->
            <div class="flex items-center gap-4">
                <!-- Search Icon Shortcut (Mobile) -->
                <a href="{{ route('books.index') }}" class="p-2 text-slate-400 hover:text-white md:hidden">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </a>

                @auth
                <div class="hidden sm:flex items-center gap-3">
                    <span class="text-xs text-slate-400">Signed in as <strong class="text-slate-200">{{ auth()->user()->name }}</strong></span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800 hover:text-white transition-colors duration-200">
                            Log Out
                        </button>
                    </form>
                </div>
                @else
                <a href="{{ route('admin.login') }}">
                    Admin Login
                </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleMobileMenu()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-900 hover:text-white md:hidden focus:outline-none">
                    <svg class="h-6 w-6" id="mobile-menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="hidden border-b border-slate-800 bg-slate-950 px-4 py-4 md:hidden" id="mobile-menu">
            <nav class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="text-base font-medium py-1.5 transition-colors {{ request()->routeIs('home') ? 'text-indigo-400' : 'text-slate-300' }}">Home</a>
                <a href="{{ route('books.index') }}" class="text-base font-medium py-1.5 transition-colors {{ request()->routeIs('books.*') && !request()->is('admin*') ? 'text-indigo-400' : 'text-slate-300' }}">Browse Catalog</a>
                @auth
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="text-base font-medium py-1.5 text-indigo-400">Admin Dashboard</a>
                @endif
                <div class="mt-2 border-t border-slate-800 pt-4 flex flex-col gap-3">
                    <span class="text-xs text-slate-400">Signed in as <strong class="text-slate-200">{{ auth()->user()->name }}</strong></span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-center rounded-lg border border-slate-700 bg-slate-900 py-2.5 text-sm font-semibold text-slate-300 hover:bg-slate-850 transition-colors">
                            Log Out
                        </button>
                    </form>
                </div>
                @else
                <a href="{{ route('admin.login') }}">
                    Admin Login
                </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        <!-- System Notifications & Flash Messages -->
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-6">
            @if(session('success'))
            <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-emerald-400 shadow-lg backdrop-blur-md">
                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            @endif

            @if(session('error'))
            <div class="flex items-center gap-3 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-rose-400 shadow-lg backdrop-blur-md">
                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-rose-400 shadow-lg backdrop-blur-md">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <h4 class="text-sm font-semibold">Please correct the following errors:</h4>
                </div>
                <ul class="list-disc pl-9 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-800 bg-slate-950 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="flex flex-col gap-3">
                    <span class="font-heading text-xl font-bold text-white">Sridhar<span class="text-indigo-400"> Book Store</span></span>
                    <p class="text-sm text-slate-400 max-w-xs">An elegant digital sanctuary for book lovers, combining handpicked novels with world-class programming literature.</p>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-indigo-400 transition-colors">Home</a></li>
                        <li><a href="{{ route('books.index') }}" class="hover:text-indigo-400 transition-colors">Browse Catalog</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-indigo-400 transition-colors">Admin Login Portal</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-4">Technologies Powered</h4>
                    <p class="text-sm text-slate-400">Built using Laravel 11 MVC architecture, Tailwind CSS, Google Books API, and XAMPP MySQL.</p>
                </div>
            </div>
            <div class="mt-8 border-t border-slate-900 pt-8 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p>&copy; {{ date('Y') }} Sridhar Book Store. All rights reserved.</p>
                <div class="flex gap-4">
                    <span class="rounded bg-slate-900 px-2.5 py-1 font-mono text-[10px] text-indigo-400 border border-slate-800">Laravel v11.x</span>
                    <span class="rounded bg-slate-900 px-2.5 py-1 font-mono text-[10px] text-purple-400 border border-slate-800">Tailwind CDN</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('mobile-menu-icon');

            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />';
            } else {
                menu.classList.add('hidden');
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />';
            }
        }
    </script>
    @yield('scripts')
</body>

</html>