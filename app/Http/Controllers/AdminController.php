<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with general metrics.
     */
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $inStockBooks = Book::where('stock', '>', 0)->count();
        $outOfStockBooks = Book::where('stock', '=', 0)->count();

        // Get 5 recently added books
        $recentBooks = Book::with('category')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'inStockBooks',
            'outOfStockBooks',
            'recentBooks'
        ));
    }

    /**
     * Show all books in the admin backend listing table.
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Store new book.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Save inside 'public/books' which points to 'storage/app/public/books'
            $imagePath = $request->file('image')->store('books', 'public');
            // Store the relative file path or just the filename in DB. We will store the path.
            $validated['image'] = basename($imagePath);
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book created successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update book details.
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($book->image && Storage::disk('public')->exists('books/' . $book->image)) {
                Storage::disk('public')->delete('books/' . $book->image);
            }

            // Save new image
            $imagePath = $request->file('image')->store('books', 'public');
            $validated['image'] = basename($imagePath);
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book updated successfully!');
    }

    /**
     * Delete a book from database.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Delete associated image file
        if ($book->image && Storage::disk('public')->exists('books/' . $book->image)) {
            Storage::disk('public')->delete('books/' . $book->image);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully!');
    }
}
