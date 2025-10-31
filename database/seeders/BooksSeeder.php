<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BooksSeeder extends Seeder
{
    public function run(): void
    {
        // Create a small set of sample books across categories 1..5
        $samples = [
            ['title' => 'The First Book', 'author' => 'Author A', 'price' => 9.99, 'stock' => 3, 'book_category_id' => 1],
            ['title' => 'Another Book', 'author' => 'Author B', 'price' => 14.50, 'stock' => 2, 'book_category_id' => 2],
            ['title' => 'Science Basics', 'author' => 'Dr. C', 'price' => 19.00, 'stock' => 5, 'book_category_id' => 3],
            ['title' => 'A History of Time', 'author' => 'Historian D', 'price' => 12.75, 'stock' => 0, 'book_category_id' => 4],
            ['title' => 'Kids Tales', 'author' => 'E. Story', 'price' => 6.99, 'stock' => 8, 'book_category_id' => 5],
        ];

        foreach ($samples as $s) {
            Book::updateOrCreate([
                'title' => $s['title'],
                'author' => $s['author'],
            ], $s);
        }
    }
}
