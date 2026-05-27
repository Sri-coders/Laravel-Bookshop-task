@extends('layouts.app')

@section('title')
    {{ $book->title }} - Sridhar Book Store
@endsection

@section('content')
<section class="py-12 bg-slate-900/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Back Navigation Link -->
        <div class="mb-8">
            <a href="{{ route('books.index') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-slate-400 hover:text-white transition-colors duration-250">
                <svg class="h-5 w-5 transition-transform duration-250 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Catalogue
            </a>
        </div>

        <!-- Book Detail Container -->
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <!-- Left Side: Large Book Cover -->
            <div class="lg:col-span-4 flex justify-center lg:justify-start">
                <div class="w-full max-w-[340px] aspect-[2/3] overflow-hidden rounded-2xl bg-slate-950 border border-slate-800 shadow-2xl relative shadow-indigo-500/5">
                    @if($book->image)
                        <img src="{{ asset('storage/books/' . $book->image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                    @else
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
                        <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $grad }} p-8 shadow-inner">
                            <div class="flex flex-col gap-2">
                                <span class="text-xs font-bold uppercase tracking-widest text-white/80">{{ $book->category->category_name ?? 'Special Edition' }}</span>
                                <h2 class="font-heading text-2xl font-extrabold leading-tight text-white mt-2">{{ $book->title }}</h2>
                            </div>
                            <div class="flex flex-col gap-1 border-t border-white/20 pt-4">
                                <span class="text-sm text-white/90 font-semibold">by {{ $book->author }}</span>
                                <span class="font-mono text-[9px] text-white/40 tracking-wider">SRIDHAR EDITIONS</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Side: Specs, Summary, Add to Cart Mock -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                
                <!-- Category and Availability -->
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded bg-indigo-500/10 px-3 py-1 text-xs font-bold text-indigo-400 border border-indigo-500/20">{{ $book->category->category_name ?? 'General' }}</span>
                    <span class="rounded px-3 py-1 text-xs font-semibold {{ $book->stock > 0 ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }}">
                        {{ $book->availability_status }} ({{ $book->stock }} remaining)
                    </span>
                </div>

                <!-- Title & Author -->
                <div class="flex flex-col gap-1">
                    <h1 class="font-heading text-4xl font-extrabold tracking-tight text-white sm:text-5xl leading-tight">{{ $book->title }}</h1>
                    <p class="text-base text-slate-400">Written by <span class="font-semibold text-slate-350">{{ $book->author }}</span></p>
                </div>

                <!-- Price Panel -->
                <div class="glass-panel rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-slate-500 uppercase tracking-wider block">Price</span>
                        <span class="font-heading text-4xl font-extrabold text-white">₹{{ number_format($book->price, 2) }}</span>
                    </div>
                    <div>
                        @if($book->stock > 0)
                            <button class="w-full sm:w-auto rounded-xl bg-indigo-500 hover:bg-indigo-650 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition-all duration-200">
                                Purchase Copy
                            </button>
                        @else
                            <button disabled class="w-full sm:w-auto rounded-xl bg-slate-800 px-8 py-3 text-sm font-semibold text-slate-500 border border-slate-700 cursor-not-allowed">
                                Out of Stock
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Description Block -->
                <div class="flex flex-col gap-2">
                    <h3 class="font-heading text-lg font-bold text-white">Summary</h3>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">
                        {{ $book->description ?: 'No description available for this book cover selection.' }}
                    </p>
                </div>

                <!-- Spec Table -->
                <div class="flex flex-col gap-3 mt-4">
                    <h3 class="font-heading text-lg font-bold text-white">Product Specifications</h3>
                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/20 max-w-md">
                        <table class="min-w-full divide-y divide-slate-800/80 text-sm">
                            <tbody class="divide-y divide-slate-850">
                                <tr class="flex justify-between p-3.5">
                                    <td class="font-semibold text-slate-400">Publisher</td>
                                    <td class="text-slate-300 text-right">Sridhar Editions</td>
                                </tr>
                                <tr class="flex justify-between p-3.5">
                                    <td class="font-semibold text-slate-400">Language</td>
                                    <td class="text-slate-300 text-right">English (United States)</td>
                                </tr>
                                <tr class="flex justify-between p-3.5">
                                    <td class="font-semibold text-slate-400">Format</td>
                                    <td class="text-slate-300 text-right">Hardcover / EPUB</td>
                                </tr>
                                <tr class="flex justify-between p-3.5">
                                    <td class="font-semibold text-slate-400">Published Date</td>
                                    <td class="text-slate-300 text-right">{{ $book->created_at->format('M Y') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Related Reads Shelf -->
        @if($relatedBooks->count() > 0)
            <div class="mt-20 border-t border-slate-800/80 pt-16">
                <h3 class="font-heading text-2xl font-extrabold text-white mb-8">Related Reads</h3>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($relatedBooks as $relBook)
                        <div class="group relative flex flex-col justify-between rounded-xl bg-slate-950/20 p-4 border border-slate-800 hover:border-slate-700/80 transition-all duration-300">
                            
                            <!-- Cover -->
                            <div class="mb-4 aspect-[2/3] w-full overflow-hidden rounded-lg bg-slate-900">
                                @if($relBook->image)
                                    <img src="{{ asset('storage/books/' . $relBook->image) }}" alt="{{ $relBook->title }}" class="h-full w-full object-cover">
                                @else
                                    @php
                                        $relGrad = $gradients[$relBook->id % count($gradients)];
                                    @endphp
                                    <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $relGrad }} p-4 shadow-inner">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-[8px] font-bold uppercase tracking-wider text-white/70">{{ $relBook->category->category_name ?? 'Collection' }}</span>
                                            <h4 class="font-heading text-xs font-extrabold leading-tight text-white mt-1 line-clamp-3">{{ $relBook->title }}</h4>
                                        </div>
                                        <div class="flex flex-col gap-0.5 border-t border-white/20 pt-1.5">
                                            <span class="text-[9px] text-white/90 font-medium">by {{ $relBook->author }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Details -->
                            <div class="flex flex-col gap-1.5">
                                <a href="{{ route('books.show', $relBook->id) }}" class="group-hover:text-indigo-400 transition-colors">
                                    <h4 class="font-heading text-sm font-bold text-white line-clamp-1 leading-snug">{{ $relBook->title }}</h4>
                                </a>
                                <p class="text-xs text-slate-400">by {{ $relBook->author }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
