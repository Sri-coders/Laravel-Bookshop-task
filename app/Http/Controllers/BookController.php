<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the books with search, filter, and sort capabilities.
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search by Title or Author
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Filter by Stock Status
        if ($request->filled('stock')) {
            $stockFilter = $request->input('stock');
            if ($stockFilter === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($stockFilter === 'out_of_stock') {
                $query->where('stock', '=', 0);
            }
        }

        // Filter by Price Range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', floatval($request->input('price_min')));
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', floatval($request->input('price_max')));
        }

        // Sorting
        $sortBy = $request->input('sort', 'newest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'title_az':
                $query->orderBy('title', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Paginate results (8 per page) and keep query string filters active
        $books = $query->paginate(8)->withQueryString();

        // Get all categories for filter sidebar
        $categories = Category::withCount('books')->get();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Display the details of a single book.
     */
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        
        // Fetch 4 related books in the same category, excluding current book
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }
}
