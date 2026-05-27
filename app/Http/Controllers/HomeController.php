<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Show the homepage with local featured books and external recommendations.
     */
    public function index()
    {
        // 1. Get 4 featured books from local DB (limit to 4, in-stock first, then newest)
        $featuredBooks = Book::with('category')
            ->orderBy('stock', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // 2. Fetch external book recommendations from Google Books API
        // We will cache results for 1 hour to optimize performance and prevent API rate-limiting
        $externalBooks = Cache::remember('google_books_recommendations', 3600, function () {
            try {
                $response = Http::timeout(5)->get('https://www.googleapis.com/books/v1/volumes', [
                    'q' => 'subject:computers',
                    'maxResults' => 4,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $books = [];

                    if (isset($data['items'])) {
                        foreach ($data['items'] as $item) {
                            $volumeInfo = $item['volumeInfo'] ?? [];
                            $books[] = [
                                'title' => $volumeInfo['title'] ?? 'Unknown Title',
                                'authors' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Unknown Author',
                                'description' => $volumeInfo['description'] ?? 'No description available.',
                                'image' => $volumeInfo['imageLinks']['thumbnail'] ?? null,
                                'infoLink' => $volumeInfo['infoLink'] ?? '#',
                                'publishedDate' => $volumeInfo['publishedDate'] ?? 'N/A',
                            ];
                        }
                    }
                    return $books;
                }
            } catch (\Exception $e) {
                Log::error('Google Books API Error: ' . $e->getMessage());
            }

            return []; // Return empty array on failure/exception
        });

        return view('home', compact('featuredBooks', 'externalBooks'));
    }
}
