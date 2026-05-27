@extends('layouts.app')

@section('title', 'Administrator Dashboard - Sridhar Book Store')

@section('content')
<section class="py-12 bg-slate-900/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Control Panel</span>
                <h1 class="font-heading text-4xl font-extrabold text-white mt-1">Dashboard</h1>
                <p class="text-sm text-slate-400 mt-1">Hello, <strong class="text-slate-200">{{ auth()->user()->name }}</strong>. Welcome back to store administration.</p>
            </div>
            
            <!-- Quick Actions Header -->
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-500 hover:bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-indigo-500/20 transition-all duration-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Book
                </a>
                <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2.5 text-xs font-semibold text-slate-200 border border-slate-700/80 transition-all duration-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    Manage Books Catalog
                </a>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-10">
            <!-- Metric 1: Total Books -->
            <div class="glass-panel rounded-2xl p-6 shadow-md flex items-center gap-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 shadow-inner">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold block">Total Books</span>
                    <span class="font-heading text-2xl font-extrabold text-white">{{ $totalBooks }}</span>
                </div>
            </div>

            <!-- Metric 2: Total Categories -->
            <div class="glass-panel rounded-2xl p-6 shadow-md flex items-center gap-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 shadow-inner">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold block">Categories</span>
                    <span class="font-heading text-2xl font-extrabold text-white">{{ $totalCategories }}</span>
                </div>
            </div>

            <!-- Metric 3: In Stock Books -->
            <div class="glass-panel rounded-2xl p-6 shadow-md flex items-center gap-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-inner">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold block">Available</span>
                    <span class="font-heading text-2xl font-extrabold text-white">{{ $inStockBooks }}</span>
                </div>
            </div>

            <!-- Metric 4: Out of Stock -->
            <div class="glass-panel rounded-2xl p-6 shadow-md flex items-center gap-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-500/10 text-rose-400 border border-rose-500/20 shadow-inner">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold block">Out of Stock</span>
                    <span class="font-heading text-2xl font-extrabold text-white text-rose-455">{{ $outOfStockBooks }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Left Side: Table of Recent Book Uploads -->
            <div class="lg:col-span-2 flex flex-col gap-5">
                <h3 class="font-heading text-xl font-bold text-white">Recently Added Books</h3>
                
                <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/20 shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-800/80 text-left text-sm text-slate-350">
                            <thead class="bg-slate-900/40 text-xs font-bold uppercase tracking-wider text-slate-400">
                                <tr>
                                    <th class="p-4">Title / Author</th>
                                    <th class="p-4">Category</th>
                                    <th class="p-4">Price</th>
                                    <th class="p-4">Stock</th>
                                    <th class="p-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-850">
                                @forelse($recentBooks as $book)
                                    <tr class="hover:bg-slate-900/20 transition-colors">
                                        <!-- Title -->
                                        <td class="p-4">
                                            <div class="flex flex-col gap-0.5 max-w-[200px]">
                                                <span class="font-semibold text-white truncate" title="{{ $book->title }}">{{ $book->title }}</span>
                                                <span class="text-xs text-slate-500 truncate">by {{ $book->author }}</span>
                                            </div>
                                        </td>
                                        <!-- Category -->
                                        <td class="p-4">
                                            <span class="rounded bg-slate-900 border border-slate-800 px-2 py-0.5 text-xs text-slate-400">{{ $book->category->category_name ?? 'N/A' }}</span>
                                        </td>
                                        <!-- Price -->
                                        <td class="p-4 font-mono font-semibold text-white">
                                            ₹{{ number_format($book->price, 2) }}
                                        </td>
                                        <!-- Stock -->
                                        <td class="p-4">
                                            <span class="text-xs font-semibold {{ $book->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                                {{ $book->stock > 0 ? $book->stock . ' In Stock' : 'Out of Stock' }}
                                            </span>
                                        </td>
                                        <!-- Actions -->
                                        <td class="p-4">
                                            <div class="flex gap-2">
                                                <a href="{{ route('admin.books.edit', $book->id) }}" class="rounded bg-slate-800 hover:bg-indigo-500 border border-slate-700 hover:border-indigo-400 px-2.5 py-1 text-xs font-semibold text-slate-300 hover:text-white transition-all duration-200">
                                                    Edit
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-slate-500">
                                            No books seeded yet. Click "Add New Book" to start!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Administrator Quick Actions Guide -->
            <div class="lg:col-span-1">
                <div class="glass-panel rounded-2xl p-6 shadow-xl flex flex-col gap-6">
                    <h3 class="font-heading text-lg font-bold text-white border-b border-slate-800 pb-3">Administrative Panel Guide</h3>
                    
                    <div class="flex flex-col gap-5 text-sm">
                        <div class="flex gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-500/10 text-xs font-bold text-indigo-400 border border-indigo-500/20 shrink-0">1</span>
                            <p class="text-slate-400"><strong class="text-slate-200">Create new listings</strong> complete with titles, authors, precise dynamic pricing, category linking, and high-res uploaded JPG/PNG cover images.</p>
                        </div>
                        <div class="flex gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-500/10 text-xs font-bold text-indigo-400 border border-indigo-500/20 shrink-0">2</span>
                            <p class="text-slate-400"><strong class="text-slate-200">Track and update stock</strong> counts directly inside the admin catalog table to update public availability banners in real-time.</p>
                        </div>
                        <div class="flex gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-500/10 text-xs font-bold text-indigo-400 border border-indigo-500/20 shrink-0">3</span>
                            <p class="text-slate-400"><strong class="text-slate-200">Delete obsolete books</strong> cleanly, automatically clearing old cover file attachments from your storage space.</p>
                        </div>
                    </div>

                    <a href="{{ route('books.index') }}" target="_blank" class="mt-2 w-full text-center rounded-xl bg-slate-900 border border-slate-800 hover:border-indigo-500 py-3 text-xs font-semibold text-indigo-455 hover:text-white transition-all duration-200 inline-flex items-center justify-center gap-1.5">
                        Browse Public Catalogue
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
