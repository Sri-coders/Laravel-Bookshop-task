<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::create([
            'name' => 'Store Administrator',
            'email' => 'admin@bookstore.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Seed a standard customer user too
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@bookstore.com',
            'password' => Hash::make('customer123'),
            'role' => 'user',
        ]);

        // 2. Seed Categories
        $categories = [
            [
                'category_name' => 'Technology & Programming',
                'description' => 'Books covering software engineering, computer science, programming languages, and web technologies.'
            ],
            [
                'category_name' => 'Science Fiction',
                'description' => 'Imaginative and futuristic concepts including space exploration, time travel, and parallel universes.'
            ],
            [
                'category_name' => 'Fiction & Literature',
                'description' => 'Classic and modern novels, stories, and general literary masterpieces.'
            ],
            [
                'category_name' => 'Business & Self-Help',
                'description' => 'Unlock professional growth, entrepreneurship skills, productivity, and personal development.'
            ],
            [
                'category_name' => 'History & Biography',
                'description' => 'Fascinating true accounts of historical events, ancient empires, and inspiring biographies.'
            ]
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['category_name']] = Category::create($cat);
        }

        // 3. Seed Books
        $books = [
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'description' => 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees. Every year, countless hours and significant resources are lost because of poorly written code. But it doesn\'t have to be that way.',
                'price' => 39.99,
                'stock' => 15,
                'category_name' => 'Technology & Programming',
                'image' => 'clean_code.png'
            ],
            [
                'title' => 'The Pragmatic Programmer: Your Journey to Mastery',
                'author' => 'David Thomas & Andrew Hunt',
                'description' => 'The Pragmatic Programmer is one of those rare tech books you\'ll read, re-read, and read again over the years. Whether you\'re new to the field or an experienced practitioner, you\'ll come away with fresh insights each time.',
                'price' => 44.99,
                'stock' => 10,
                'category_name' => 'Technology & Programming',
                'image' => 'pragmatic_programmer.png'
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'description' => 'Set on the desert planet Arrakis, Dune is the story of the boy Paul Atreides, heir to a noble family tasked with ruling an inhospitable world where the only thing of value is the "spice" melange, a drug capable of extending life and enhancing consciousness.',
                'price' => 14.95,
                'stock' => 25,
                'category_name' => 'Science Fiction',
                'image' => 'dune.png'
            ],
            [
                'title' => 'Neuromancer',
                'author' => 'William Gibson',
                'description' => 'The Matrix is a world within the world, a consensus hallucination, the representation of every byte of data in cyberspace. Case was the best console cowboy who ever pushed in a deck until he made the mistake of stealing from his employers.',
                'price' => 12.99,
                'stock' => 8,
                'category_name' => 'Science Fiction',
                'image' => 'neuromancer.png'
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'The unforgettable novel of a childhood in a sleepy Southern town and the crisis of conscience that rocked it. To Kill a Mockingbird became both an instant bestseller and a critical success when it was first published in 1960.',
                'price' => 15.99,
                'stock' => 30,
                'category_name' => 'Fiction & Literature',
                'image' => 'mockingbird.png'
            ],
            [
                'title' => 'Atomic Habits: An Easy & Proven Way to Build Good Habits & Break Bad Ones',
                'author' => 'James Clear',
                'description' => 'No matter your goals, Atomic Habits offers a proven framework for improving—every day. James Clear, one of the world\'s leading experts on habit formation, reveals practical strategies that will teach you exactly how to form good habits, break bad ones, and master the tiny behaviors that lead to remarkable results.',
                'price' => 18.00,
                'stock' => 50,
                'category_name' => 'Business & Self-Help',
                'image' => 'atomic_habits.png'
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'description' => 'Based on more than forty interviews with Steve Jobs conducted over two years—as well as interviews with more than a hundred family members, friends, adversaries, competitors, and colleagues—Walter Isaacson has written a riveting story of the roller-coaster life and searingly intense personality of a creative entrepreneur.',
                'price' => 21.99,
                'stock' => 0,
                'category_name' => 'History & Biography',
                'image' => 'steve_jobs.png'
            ]
        ];

        foreach ($books as $bookData) {
            $catName = $bookData['category_name'];
            unset($bookData['category_name']);
            $bookData['category_id'] = $categoryModels[$catName]->id;
            Book::create($bookData);
        }
    }
}
