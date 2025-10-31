<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookCategory;

class BookCategorySeeder extends Seeder {
    public function run(): void {
        $categories = ['Fiction', 'Non-fiction', 'Science', 'History', 'Children'];
        foreach ($categories as $category) {
            BookCategory::create(['name' => $category]);
        }
    }
}
