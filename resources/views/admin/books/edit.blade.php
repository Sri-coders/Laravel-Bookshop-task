@extends('layouts.app')

@section('title')
    Edit "{{ $book->title }}" - Sridhar Book Store
@endsection

@section('content')
<section class="py-12 bg-slate-900/10">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-10 flex flex-col gap-2 border-b border-slate-800 pb-6">
            <a href="{{ route('admin.books.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-350 transition-colors mb-2">
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Books Catalogue
            </a>
            <h1 class="font-heading text-3xl font-extrabold text-white">Edit Book Listing</h1>
            <p class="text-sm text-slate-400 mt-1">Make adjustments to the selected book listing, price parameters, or cover asset.</p>
        </div>

        <!-- Form Card -->
        <div class="glass-panel gradient-border rounded-3xl p-8 shadow-2xl backdrop-blur-md">
            
            <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Title -->
                    <div class="flex flex-col gap-1.5">
                        <label for="title" class="text-xs font-bold uppercase tracking-wider text-slate-450">Book Title <span class="text-indigo-400">*</span></label>
                        <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors">
                            <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                        </div>
                        @error('title')
                            <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div class="flex flex-col gap-1.5">
                        <label for="author" class="text-xs font-bold uppercase tracking-wider text-slate-450">Author Name <span class="text-indigo-400">*</span></label>
                        <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors">
                            <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                        </div>
                        @error('author')
                            <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Category Selection -->
                    <div class="flex flex-col gap-1.5">
                        <label for="category_id" class="text-xs font-bold uppercase tracking-wider text-slate-450">Category <span class="text-indigo-400">*</span></label>
                        <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors overflow-hidden">
                            <select id="category_id" name="category_id" required class="w-full bg-slate-950 px-4 py-3 text-sm text-white outline-none cursor-pointer">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('category_id')
                            <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Price & Stock Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Price -->
                        <div class="flex flex-col gap-1.5">
                            <label for="price" class="text-xs font-bold uppercase tracking-wider text-slate-450">Price (₹) <span class="text-indigo-400">*</span></label>
                            <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors">
                                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $book->price) }}" required class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                            </div>
                            @error('price')
                                <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div class="flex flex-col gap-1.5">
                            <label for="stock" class="text-xs font-bold uppercase tracking-wider text-slate-450">Stock Quantity <span class="text-indigo-400">*</span></label>
                            <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors">
                                <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" required class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none">
                            </div>
                            @error('stock')
                                <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="flex flex-col gap-1.5">
                    <label for="description" class="text-xs font-bold uppercase tracking-wider text-slate-450">Description</label>
                    <div class="rounded-xl border border-slate-800 bg-slate-950 focus-within:border-indigo-500 transition-colors">
                        <textarea id="description" name="description" rows="4" class="w-full bg-transparent px-4 py-3 text-sm text-white placeholder-slate-650 outline-none resize-none">{{ old('description', $book->description) }}</textarea>
                    </div>
                    @error('description')
                        <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Cover Image Upload & Live Preview Section -->
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-450">Cover Image Attachment</label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 items-center mt-1">
                        <!-- File input box -->
                        <div class="md:col-span-2 relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-800 hover:border-indigo-500 bg-slate-950/20 px-6 py-8 transition-colors cursor-pointer group">
                            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <svg class="h-8 w-8 text-slate-500 group-hover:text-indigo-400 transition-colors mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs font-semibold text-slate-350 group-hover:text-indigo-300 transition-colors">Choose New Cover Image</span>
                            <span class="text-[10px] text-slate-550 mt-1">Leave empty to keep current</span>
                        </div>

                        <!-- Current Image Display -->
                        <div class="md:col-span-1 flex flex-col items-center justify-center gap-1.5">
                            <span class="text-[10px] text-slate-500 uppercase font-semibold">Current Cover</span>
                            <div class="h-28 w-20 overflow-hidden rounded-xl border border-slate-800 bg-slate-950 flex items-center justify-center shadow-md">
                                @if($book->image)
                                    <img src="{{ asset('storage/books/' . $book->image) }}" alt="Current" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-slate-750 to-slate-900 flex items-center justify-center p-2 text-center text-slate-500 text-[8px] font-bold">
                                        Gradient Cover
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- New Preview Display -->
                        <div class="md:col-span-1 flex flex-col items-center justify-center gap-1.5">
                            <span class="text-[10px] text-slate-500 uppercase font-semibold">New Preview</span>
                            <div class="h-28 w-20 overflow-hidden rounded-xl border border-slate-800 bg-slate-950 flex items-center justify-center shadow-md">
                                <img id="image-preview" src="#" alt="New Preview" class="hidden h-full w-full object-cover">
                                <div id="preview-placeholder" class="text-center p-2 text-slate-750 flex flex-col items-center gap-1">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span class="text-[8px] font-semibold uppercase tracking-wider">Unchanged</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <span class="text-xs text-rose-455 font-medium mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit actions -->
                <div class="mt-4 border-t border-slate-850 pt-6 flex items-center justify-end gap-3.5">
                    <a href="{{ route('admin.books.index') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-5 py-3 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-indigo-500 to-purple-650 px-6 py-3 text-xs font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-purple-700 transition-all duration-200">
                        Update Book Listing
                    </button>
                </div>
            </form>

        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
                output.classList.remove('hidden');
                document.getElementById('preview-placeholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
