<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\BookCategory;

class BookController extends Controller
{
    // Display all books with search, filter and pagination
    public function index(Request $request)
    {
        $query = Book::with('category'); // eager load category

        // Filter by category
        if ($request->filled('category')) {
            $query->where('book_category_id', $request->category);
        }

        // Search by title or author
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('author', 'like', "%{$s}%");
            });
        }

        $perPage = intval($request->get('per_page', 10)) ?: 10;
        $books = $query->orderBy('title')->paginate($perPage)->withQueryString();

        $categories = BookCategory::all();

        return view('books.index', compact('books', 'categories'));
    }

    // Show form to create a book
    public function create()
    {
        $categories = BookCategory::all();
        return view('books.create', compact('categories'));
    }

    // Store new book
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'book_category_id' => 'required|exists:book_categories,id',
        ]);

        try {
            // Check for an existing book with same title+author (case-insensitive).
            $title = trim($request->input('title'));
            $author = trim($request->input('author'));

            $existing = Book::whereRaw('LOWER(title) = ?', [strtolower($title)])
                            ->whereRaw('LOWER(author) = ?', [strtolower($author)])
                            ->first();

            if ($existing) {
                // If the book exists, increment its stock and optionally update price/category
                $addStock = (int) $request->input('stock', 0);
                if ($addStock > 0) {
                    $existing->increment('stock', $addStock);
                }

                // Update price and category to the latest provided values
                $existing->update([
                    'price' => $request->input('price'),
                    'book_category_id' => $request->input('book_category_id'),
                ]);

                return redirect()->route('books.index')->with('success', 'Existing book updated — stock increased.');
            }

            Book::create($request->all());

            return redirect()->route('books.index')->with('success', 'Book added successfully!');
    } catch (\Throwable $e) {
            logger()->error('Error storing book: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->withInput()->with('error', 'An unexpected error occurred while saving the book.');
        }
    }

    // Show form to edit book
    public function edit(Book $book)
    {
        $categories = BookCategory::all();
        return view('books.edit', compact('book', 'categories'));
    }

    // Update book
    public function update(Request $request, Book $book)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'book_category_id' => 'required|exists:book_categories,id',
        ]);
        try {
            $book->update($request->all());
            return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    } catch (\Throwable $e) {
            logger()->error('Error updating book: ' . $e->getMessage(), ['exception' => $e, 'book_id' => $book->id]);
            return redirect()->back()->withInput()->with('error', 'An unexpected error occurred while updating the book.');
        }
    }

    // Delete book
    public function destroy(Book $book)
    {
        try {
            $book->delete();
            return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    } catch (\Throwable $e) {
            logger()->error('Error deleting book: ' . $e->getMessage(), ['exception' => $e, 'book_id' => $book->id]);
            return redirect()->back()->with('error', 'Unable to delete the book at this time.');
        }
    }

    // Show book details and recent transactions
    public function show(Book $book)
    {
        $transactions = $book->bookTransactions()->with('user')->latest()->limit(10)->get();
        return view('books.show', compact('book', 'transactions'));
    }
}
