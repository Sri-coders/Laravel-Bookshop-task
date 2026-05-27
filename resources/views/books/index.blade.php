@extends('layouts.app')

@section('title', 'Browse Catalog - Sridhar Book Store')

@section('content')
<section class="py-12 bg-slate-900/20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Page Title & Header -->
        <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="font-heading text-4xl font-extrabold text-white">Sridhar Catalog</h1>
                <p class="text-sm text-slate-400 mt-1">Explore our vast library of technology guides and captivating storytelling.</p>
            </div>
            
            <!-- Quick Sort Selector (Visible on top of catalog grid) -->
            <div class="flex items-center gap-2 self-start md:self-auto">
                <span class="text-xs text-slate-400">Sort by</span>
                <select onchange="applySort(this.value)" class="rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2 text-xs font-semibold text-slate-300 focus:border-indigo-500 focus:outline-none">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest Releases</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="title_az" {{ request('sort') === 'title_az' ? 'selected' : '' }}>Title: A to Z</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
            <!-- Left Column: Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="glass-panel sticky top-24 rounded-2xl p-6 shadow-xl flex flex-col gap-6">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <h3 class="font-heading text-lg font-bold text-white">Filters</h3>
                        <a href="{{ route('books.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-colors">Clear All</a>
                    </div>

                    <!-- Main Filter Form -->
                    <form id="filterForm" action="{{ route('books.index') }}" method="GET" class="flex flex-col gap-6">
                        <!-- Keep search and sort query parameters -->
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif

                        <!-- Filter: Categories -->
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Category</label>
                            <div class="flex flex-col gap-1.5 mt-1">
                                <a href="{{ route('books.index', request()->except(['category', 'page'])) }}" 
                                   class="flex items-center justify-between text-sm rounded-lg px-3 py-2 transition-all duration-200 {{ !request('category') ? 'bg-indigo-500/10 text-indigo-400 font-semibold border border-indigo-500/20' : 'text-slate-400 hover:text-slate-200' }}">
                                    <span>All Categories</span>
                                </a>
                                @foreach($categories as $cat)
                                    <a href="{{ route('books.index', array_merge(request()->query(), ['category' => $cat->id, 'page' => 1])) }}" 
                                       class="flex items-center justify-between text-sm rounded-lg px-3 py-2 transition-all duration-200 {{ request('category') == $cat->id ? 'bg-indigo-500/10 text-indigo-400 font-semibold border border-indigo-500/20' : 'text-slate-400 hover:text-slate-200' }}">
                                        <span class="truncate pr-2">{{ $cat->category_name }}</span>
                                        <span class="rounded bg-slate-950 border border-slate-800 px-2 py-0.5 text-[10px] font-semibold text-slate-500">{{ $cat->books_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <!-- Save selected category for form inputs -->
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                        </div>

                        <!-- Filter: Availability / Stock -->
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Stock Availability</label>
                            <div class="flex flex-col gap-2.5 mt-2">
                                <label class="inline-flex items-center gap-2.5 text-sm text-slate-400 hover:text-slate-200 cursor-pointer">
                                    <input type="radio" name="stock" value="" class="h-4 w-4 border-slate-800 bg-slate-950 text-indigo-500 focus:ring-0 focus:ring-offset-0" {{ !request('stock') ? 'checked' : '' }} onchange="submitFilters()">
                                    All Books
                                </label>
                                <label class="inline-flex items-center gap-2.5 text-sm text-slate-400 hover:text-slate-200 cursor-pointer">
                                    <input type="radio" name="stock" value="in_stock" class="h-4 w-4 border-slate-800 bg-slate-950 text-indigo-500 focus:ring-0 focus:ring-offset-0" {{ request('stock') === 'in_stock' ? 'checked' : '' }} onchange="submitFilters()">
                                    In Stock Only
                                </label>
                                <label class="inline-flex items-center gap-2.5 text-sm text-slate-400 hover:text-slate-200 cursor-pointer">
                                    <input type="radio" name="stock" value="out_of_stock" class="h-4 w-4 border-slate-800 bg-slate-950 text-indigo-500 focus:ring-0 focus:ring-offset-0" {{ request('stock') === 'out_of_stock' ? 'checked' : '' }} onchange="submitFilters()">
                                    Out of Stock Only
                                </label>
                            </div>
                        </div>

                        <!-- Filter: Price Range -->
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Price Range</label>
                            <div class="grid grid-cols-2 gap-2 mt-2">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] text-slate-500">Min (₹)</span>
                                    <input type="number" name="price_min" value="{{ request('price_min') }}" min="0" placeholder="0" class="w-full rounded-lg border border-slate-800 bg-slate-950 p-2 text-xs text-white outline-none focus:border-indigo-500">
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] text-slate-500">Max (₹)</span>
                                    <input type="number" name="price_max" value="{{ request('price_max') }}" min="0" placeholder="1000" class="w-full rounded-lg border border-slate-800 bg-slate-950 p-2 text-xs text-white outline-none focus:border-indigo-500">
                                </div>
                            </div>
                            <button type="submit" class="mt-2 w-full rounded-xl bg-slate-900 border border-slate-800 hover:border-indigo-500 py-2.5 text-xs font-semibold text-slate-300 hover:text-white transition-all duration-200">
                                Apply Price
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Catalog Grid & Search -->
            <div class="lg:col-span-3 flex flex-col gap-8">
                
                <!-- Expanded Catalog Search -->
                <form action="{{ route('books.index') }}" method="GET" class="flex w-full items-center gap-2 rounded-2xl border border-slate-800 bg-slate-950/40 p-2 backdrop-blur-md focus-within:border-indigo-500 transition-colors">
                    <!-- Maintain filter parameters on search -->
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('stock'))
                        <input type="hidden" name="stock" value="{{ request('stock') }}">
                    @endif
                    @if(request('price_min'))
                        <input type="hidden" name="price_min" value="{{ request('price_min') }}">
                    @endif
                    @if(request('price_max'))
                        <input type="hidden" name="price_max" value="{{ request('price_max') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    
                    <div class="flex flex-grow items-center gap-2.5 px-3">
                        <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search across titles, categories, authors..." class="w-full bg-transparent text-sm text-white placeholder-slate-500 outline-none">
                    </div>
                    @if(request('search'))
                        <a href="{{ route('books.index', request()->except(['search', 'page'])) }}" class="text-xs text-slate-500 hover:text-slate-350 px-2">Clear</a>
                    @endif
                    <button type="submit" class="rounded-xl bg-indigo-500 px-6 py-2.5 text-xs font-semibold text-white hover:bg-indigo-600 transition-colors duration-200">
                        Search
                    </button>
                </form>

                <!-- Books Catalog Grid -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">
                    @forelse($books as $book)
                        <div class="group relative flex flex-col justify-between rounded-2xl bg-slate-950/20 p-4 border border-slate-800 hover:border-slate-700/80 transition-all duration-300 hover:-translate-y-1">
                            
                            <!-- Cover Image / Gradient -->
                            <div class="mb-4 aspect-[2/3] w-full overflow-hidden rounded-xl bg-slate-900">
                                @if($book->image)
                                    <img src="{{ asset('storage/books/' . $book->image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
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

                            <!-- Book details -->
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

                            <!-- Purchase / Navigation trigger -->
                            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between">
                                <span class="font-heading text-lg font-extrabold text-white">₹{{ number_format($book->price, 2) }}</span>
                                <a href="{{ route('books.show', $book->id) }}" class="rounded-lg bg-slate-900 border border-slate-800 hover:border-indigo-500 hover:bg-indigo-500/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-400 hover:text-white transition-all duration-200">
                                    Details
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 glass-panel rounded-2xl">
                            <svg class="mx-auto h-12 w-12 text-slate-650" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <h3 class="mt-4 font-heading text-base font-bold text-white">No Books Match Your Criteria</h3>
                            <p class="mt-1 text-sm text-slate-500 max-w-xs mx-auto">Try refining your search, clearing active categories, or resetting the price slider.</p>
                            <a href="{{ route('books.index') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-indigo-500/10 border border-indigo-500/20 hover:bg-indigo-500/20 px-4 py-2 text-xs font-semibold text-indigo-400 transition-colors">
                                Reset Filters
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Custom styled dark pagination container -->
                <div class="mt-8">
                    {{ $books->links() }}
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function submitFilters() {
        document.getElementById('filterForm').submit();
    }
    
    function applySort(val) {
        // Construct the URL with updated sort value
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort', val);
        // Reset page to 1 on sorting change
        urlParams.set('page', '1');
        window.location.search = urlParams.toString();
    }
</script>
@endsection
