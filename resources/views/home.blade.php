@extends('layouts.app')

@section('title', 'Sridhar Book Store')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden py-20 lg:py-32">
    <!-- Mesh Gradient Backgrounds -->
    <div class="absolute top-0 left-1/4 -z-10 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-500/10 blur-[120px]"></div>
    <div class="absolute bottom-0 right-1/4 -z-10 h-[400px] w-[400px] translate-x-1/2 rounded-full bg-purple-500/10 blur-[150px]"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:items-center">
            <!-- Hero Left: Text & Action -->
            <div class="flex flex-col gap-6 text-center lg:text-left">
                <span class="inline-flex self-center lg:self-start items-center gap-1.5 rounded-full bg-indigo-500/10 px-4 py-1.5 text-xs font-semibold text-indigo-400 border border-indigo-500/20">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-400 animate-pulse"></span>
                    Discover the Sridhar Collection
                </span>
                <h1 class="font-heading text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.1]">
                    Your Digital Sanctuary for <span class="bg-gradient-to-r from-indigo-400 via-violet-400 to-purple-400 bg-clip-text text-transparent">Exceptional Books</span>
                </h1>
                <p class="text-base text-slate-400 max-w-lg mx-auto lg:mx-0">
                    Immerse yourself in our curated shelves, featuring timeless classics, inspiring modern novels, and high-impact technology guides.
                </p>

                <!-- Quick Search Bar -->
                <form action="{{ route('books.index') }}" method="GET" class="mt-4 flex w-full max-w-md mx-auto lg:mx-0 items-center gap-2 rounded-2xl border border-slate-800 bg-slate-950/50 p-2 backdrop-blur-md focus-within:border-indigo-500 transition-colors">
                    <div class="flex flex-grow items-center gap-2 px-3">
                        <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" placeholder="Search by title or author..." class="w-full bg-transparent text-sm text-white placeholder-slate-500 outline-none">
                    </div>
                    <button type="submit" class="rounded-xl bg-indigo-500 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-600 transition-all duration-200">
                        Explore
                    </button>
                </form>

                <!-- Stats Badges -->
                <div class="mt-4 flex flex-wrap justify-center lg:justify-start gap-8 border-t border-slate-800/60 pt-8">
                    <div>
                        <p class="font-heading text-2xl font-bold text-white">5,000+</p>
                        <p class="text-xs text-slate-500">Premium Books</p>
                    </div>
                    <div>
                        <p class="font-heading text-2xl font-bold text-white">100%</p>
                        <p class="text-xs text-slate-500">Secure Checkout</p>
                    </div>
                    <div>
                        <p class="font-heading text-2xl font-bold text-white">24/7</p>
                        <p class="text-xs text-slate-500">Expert Support</p>
                    </div>
                </div>
            </div>


            <!-- Hero Right: Premium Image Slider -->
            <div class="relative flex justify-center lg:justify-end">
                <div class="relative h-[400px] w-full max-w-[340px] overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/40 p-1.5 shadow-2xl backdrop-blur-md">
                    <!-- Slides Container -->
                    <div class="relative h-full w-full overflow-hidden rounded-2xl" id="slider-container">
                        <!-- Slide 1 -->
                        <div class="slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out z-10">
                            <img src="{{ asset('storage/books/qdJ1aiVLPWrlgI9u3zUPC48f4E3Yn9GyhWjOlkZ0.jpg') }}" alt="Featured Book 1" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 z-20">
                                <span class="rounded bg-indigo-500/80 px-2 py-0.5 text-[10px] font-bold text-white uppercase tracking-wider backdrop-blur-sm">Exclusive</span>
                                <h3 class="font-heading text-lg font-bold text-white mt-1.5 leading-snug">Technology Masterpieces</h3>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out">
                            <img src="{{ asset('storage/books/oGioMzLZiABqlGlLhbZ8x9lLJyuQnVO4WCHlcIe9.png') }}" alt="Featured Book 2" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 z-20">
                                <span class="rounded bg-purple-500/80 px-2 py-0.5 text-[10px] font-bold text-white uppercase tracking-wider backdrop-blur-sm">Trending</span>
                                <h3 class="font-heading text-lg font-bold text-white mt-1.5 leading-snug">Timeless Literature</h3>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out">
                            <img src="{{ asset('storage/books/GKXmmiQsDaa0qY7r9gyaJLMRHSYKVvVkuuUjqnk6.jpg') }}" alt="Featured Book 3" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 z-20">
                                <span class="rounded bg-emerald-500/80 px-2 py-0.5 text-[10px] font-bold text-white uppercase tracking-wider backdrop-blur-sm">Best Seller</span>
                                <h3 class="font-heading text-lg font-bold text-white mt-1.5 leading-snug">Science Fiction Gems</h3>
                            </div>
                        </div>

                        <!-- Slide 4 -->
                        <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out">
                            <img src="{{ asset('storage/books/5zIdOspEvIHFTWObCI2QRleyuKRFkQl57zcuLJsJ.jpg') }}" alt="Featured Book 4" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 z-20">
                                <span class="rounded bg-rose-500/80 px-2 py-0.5 text-[10px] font-bold text-white uppercase tracking-wider backdrop-blur-sm">New In</span>
                                <h3 class="font-heading text-lg font-bold text-white mt-1.5 leading-snug">Business Growth Guides</h3>
                            </div>
                        </div>

                        <!-- Navigation Controls -->
                        <!-- Prev -->
                        <button onclick="prevSlide()" class="absolute left-3 top-1/2 -translate-y-1/2 z-30 flex h-8 w-8 items-center justify-center rounded-full bg-slate-950/60 text-white border border-white/10 hover:bg-indigo-500/80 hover:border-indigo-400 transition-all focus:outline-none">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <!-- Next -->
                        <button onclick="nextSlide()" class="absolute right-3 top-1/2 -translate-y-1/2 z-30 flex h-8 w-8 items-center justify-center rounded-full bg-slate-950/60 text-white border border-white/10 hover:bg-indigo-500/80 hover:border-indigo-400 transition-all focus:outline-none">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Dots Indicators -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex gap-2">
                            <button onclick="goToSlide(0)" class="dot h-1.5 w-1.5 rounded-full bg-white/40 hover:bg-white transition-colors focus:outline-none"></button>
                            <button onclick="goToSlide(1)" class="dot h-1.5 w-1.5 rounded-full bg-white/40 hover:bg-white transition-colors focus:outline-none"></button>
                            <button onclick="goToSlide(2)" class="dot h-1.5 w-1.5 rounded-full bg-white/40 hover:bg-white transition-colors focus:outline-none"></button>
                            <button onclick="goToSlide(3)" class="dot h-1.5 w-1.5 rounded-full bg-white/40 hover:bg-white transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Books (Local Database) -->
<section class="py-16 border-t border-slate-800 bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="font-heading text-3xl font-extrabold text-white">Featured Books</h2>
                <p class="text-sm text-slate-400 mt-1">Discover literary gems and technical masterpieces recommended by our curators.</p>
            </div>
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition-colors">
                Browse Full Catalog
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @forelse($featuredBooks as $book)
            <div class="group relative flex flex-col justify-between rounded-2xl bg-slate-950/40 p-4 border border-slate-800 hover:border-slate-700/80 transition-all duration-300 hover:-translate-y-1">

                <!-- Cover Image / Fallback Gradient -->
                <div class="mb-4 aspect-[2/3] w-full overflow-hidden rounded-xl bg-slate-900">
                    @if($book->image)
                    <!-- File based image upload exists -->
                    <img src="{{ asset('storage/books/' . $book->image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                    <!-- Exquisite Gradient Book Cover Fallback -->
                    @php
                    $gradients = [
                    'from-indigo-600 to-purple-800',
                    'from-emerald-600 to-teal-800',
                    'from-blue-600 to-cyan-800',
                    'from-rose-600 to-purple-900',
                    'from-violet-700 to-indigo-900'
                    ];
                    $grad = $gradients[$book->id % count($gradients)];
                    @endphp
                    <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $grad }} p-4 shadow-inner">
                        <div class="flex flex-col gap-1">
                            <span class="text-[9px] font-bold uppercase tracking-widest text-white/70">{{ $book->category->category_name ?? 'Special Edition' }}</span>
                            <h3 class="font-heading text-sm font-extrabold leading-tight text-white mt-1 line-clamp-3">{{ $book->title }}</h3>
                        </div>
                        <div class="flex flex-col gap-1 border-t border-white/20 pt-2">
                            <span class="text-[10px] text-white/90 font-medium line-clamp-1">by {{ $book->author }}</span>
                            <span class="font-mono text-[8px] text-white/50 tracking-wider">SRIDHAR EDITIONS</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Book info -->
                <div class="flex flex-col gap-2.5 flex-grow">
                    <div class="flex justify-between items-start gap-1">
                        <span class="rounded bg-slate-900 px-2 py-0.5 text-[9px] font-medium text-slate-400 border border-slate-800">{{ $book->category->category_name ?? 'General' }}</span>
                        <span class="text-xs font-semibold {{ $book->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $book->availability_status }}
                        </span>
                    </div>
                    <a href="{{ route('books.show', $book->id) }}" class="group-hover:text-indigo-400 transition-colors">
                        <h3 class="font-heading text-base font-bold text-white line-clamp-1 leading-snug">{{ $book->title }}</h3>
                    </a>
                    <p class="text-xs text-slate-400">by <strong class="text-slate-300 font-medium">{{ $book->author }}</strong></p>
                </div>

                <!-- Buy / Details trigger -->
                <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between">
                    <span class="font-heading text-lg font-extrabold text-white">₹{{ number_format($book->price, 2) }}</span>
                    <a href="{{ route('books.show', $book->id) }}" class="rounded-lg bg-slate-900 border border-slate-800 hover:border-indigo-500 hover:bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-400 hover:text-white transition-all duration-200">
                        Details
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 glass-panel rounded-2xl">
                <p class="text-sm text-slate-400">No books found in the local catalog. Please check back later.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

@section('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    let autoplayTimer;

    function showSlide(index) {
        if (slides.length === 0) return;
        
        // Reset old active
        slides[currentSlide].classList.remove('opacity-100', 'z-10');
        slides[currentSlide].classList.add('opacity-0');
        dots[currentSlide].classList.remove('bg-white');
        dots[currentSlide].classList.add('bg-white/40');

        // Update index
        currentSlide = (index + slides.length) % slides.length;

        // Show new active
        slides[currentSlide].classList.remove('opacity-0');
        slides[currentSlide].classList.add('opacity-100', 'z-10');
        dots[currentSlide].classList.remove('bg-white/40');
        dots[currentSlide].classList.add('bg-white');
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
        resetAutoplay();
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
        resetAutoplay();
    }

    function goToSlide(index) {
        showSlide(index);
        resetAutoplay();
    }

    function startAutoplay() {
        autoplayTimer = setInterval(() => {
            showSlide(currentSlide + 1);
        }, 4000);
    }

    function resetAutoplay() {
        clearInterval(autoplayTimer);
        startAutoplay();
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        if (slides.length > 0) {
            // Set first dot active
            dots[0].classList.remove('bg-white/40');
            dots[0].classList.add('bg-white');
            startAutoplay();
        }
    });
</script>
@endsection

@endsection