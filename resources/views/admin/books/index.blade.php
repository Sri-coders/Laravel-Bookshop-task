@extends('layouts.app')

@section('title', 'Manage Books Catalog - Sridhar Book Store')

@section('content')
<section class="py-12 bg-slate-900/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-350 transition-colors mb-2">
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Dashboard
                </a>
                <h1 class="font-heading text-3xl font-extrabold text-white">Books Catalogue</h1>
                <p class="text-sm text-slate-400 mt-1">Full control over listing titles, prices, stock levels, and cover images.</p>
            </div>
            
            <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-500 hover:bg-indigo-650 px-4.5 py-2.5 text-xs font-semibold text-white shadow-lg shadow-indigo-500/20 transition-all duration-200 self-start sm:self-auto">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Add New Book
            </a>
        </div>

        <!-- Filter & Search Bar -->
        <div class="mb-8 flex flex-col md:flex-row gap-4 justify-between items-center bg-slate-950/40 p-4 border border-slate-800 rounded-2xl backdrop-blur-md">
            <form action="{{ route('admin.books.index') }}" method="GET" class="flex items-center gap-2 rounded-xl border border-slate-800 bg-slate-950 px-3 py-2 w-full md:max-w-md focus-within:border-indigo-500 transition-colors">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or author..." class="w-full bg-transparent text-xs text-white placeholder-slate-600 outline-none">
                @if(request('search'))
                    <a href="{{ route('admin.books.index') }}" class="text-[11px] text-slate-500 hover:text-slate-350">Clear</a>
                @endif
            </form>
            <div class="text-xs text-slate-500">
                Showing <strong class="text-slate-300">{{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }}</strong> of <strong class="text-slate-300">{{ $books->total() }}</strong> total books
            </div>
        </div>

        <!-- Catalog Listing Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/20 shadow-xl">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800/80 text-left text-sm text-slate-350">
                    <thead class="bg-slate-900/40 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="p-4 w-16">Cover</th>
                            <th class="p-4">Title / Author</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-850">
                        @forelse($books as $book)
                            <tr class="hover:bg-slate-900/10 transition-colors">
                                <!-- Thumbnail Cover -->
                                <td class="p-4">
                                    <div class="h-14 w-10 overflow-hidden rounded border border-slate-800 bg-slate-900 shadow-sm shrink-0">
                                        @if($book->image)
                                            <img src="{{ asset('storage/books/' . $book->image) }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <!-- Mini Gradient Fallback Cover -->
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
                                            <div class="h-full w-full bg-gradient-to-br {{ $grad }} flex items-center justify-center p-1">
                                                <span class="font-heading text-[6px] font-black text-white leading-none text-center truncate select-none">SRIDHAR</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <!-- Title / Author -->
                                <td class="p-4">
                                    <div class="flex flex-col gap-0.5 max-w-[280px]">
                                        <span class="font-semibold text-white truncate" title="{{ $book->title }}">{{ $book->title }}</span>
                                        <span class="text-xs text-slate-550 truncate">by {{ $book->author }}</span>
                                    </div>
                                </td>
                                <!-- Category -->
                                <td class="p-4">
                                    <span class="rounded bg-slate-900 border border-slate-800 px-2 py-0.5 text-xs text-slate-400 font-medium">
                                        {{ $book->category->category_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <!-- Price -->
                                <td class="p-4 font-mono font-semibold text-white">
                                    ₹{{ number_format($book->price, 2) }}
                                </td>
                                <!-- Stock Level -->
                                <td class="p-4">
                                    <span class="text-xs font-semibold {{ $book->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                        {{ $book->stock > 0 ? $book->stock . ' In Stock' : 'Out of Stock' }}
                                    </span>
                                </td>
                                <!-- Actions CRUD -->
                                <td class="p-4 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        <a href="{{ route('books.show', $book->id) }}" target="_blank" class="rounded bg-slate-900 hover:bg-slate-800 border border-slate-800 px-2.5 py-1.5 text-xs font-semibold text-slate-400 hover:text-slate-200 transition-all duration-200">
                                            View
                                        </a>
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="rounded bg-indigo-500/10 hover:bg-indigo-500 border border-indigo-500/25 hover:border-indigo-400 px-2.5 py-1.5 text-xs font-semibold text-indigo-400 hover:text-white transition-all duration-200">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete &quot;{{ $book->title }}&quot;? This action cannot be undone.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-rose-500/10 hover:bg-rose-500 border border-rose-500/25 hover:border-rose-455 px-2.5 py-1.5 text-xs font-semibold text-rose-400 hover:text-white transition-all duration-200">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-500">
                                    No books match your criteria. Add a book to get started!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>

    </div>
</section>
@endsection
