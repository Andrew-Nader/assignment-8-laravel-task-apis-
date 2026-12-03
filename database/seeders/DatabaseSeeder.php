<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name' => 'Library Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $programming = Category::create([
            'name' => 'Programming',
            'description' => 'Books about software development, coding, and computer science.',
        ]);

        $science = Category::create([
            'name' => 'Science',
            'description' => 'Books covering physics, chemistry, biology, and natural sciences.',
        ]);

        $history = Category::create([
            'name' => 'History',
            'description' => 'Historical books, biographies, and world civilizations.',
        ]);

        Book::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'price' => 45.00,
            'category_id' => $programming->id,
        ]);

        Book::create([
            'title' => 'Laravel Up & Running',
            'author' => 'Matt Stauffer',
            'price' => 50.00,
            'category_id' => $programming->id,
        ]);

        Book::create([
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'price' => 25.50,
            'category_id' => $science->id,
        ]);

        Book::create([
            'title' => 'Sapiens: A Brief History of Humankind',
            'author' => 'Yuval Noah Harari',
            'price' => 30.00,
            'category_id' => $history->id,
        ]);
    }
}
