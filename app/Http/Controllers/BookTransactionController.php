<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\BookTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookTransactionController extends Controller
{
    // Issue a book
    public function issue(Request $request, Book $book)
    {
        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Book is out of stock!');
        }

        // Example: assign to first user for simplicity
        $user = User::first(); // you can replace with actual logged-in user

        // Create transaction
        BookTransaction::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'type' => 'issue'
        ]);

        // Reduce stock
        $book->decrement('stock');

        return redirect()->back()->with('success', 'Book issued successfully!');
    }

    // Return a book
    public function return(Request $request, Book $book)
    {
        // Example: assign to first user for simplicity
        $user = User::first(); // replace with actual user

        // Create transaction
        BookTransaction::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'type' => 'return'
        ]);

        // Increase stock
        $book->increment('stock');

        return redirect()->back()->with('success', 'Book returned successfully!');
    }

    /**
     * Show borrow/return form with dropdowns
     */
    public function form()
    {
        $users = User::orderBy('name')->get();
        $books = Book::orderBy('title')->get();

        // Active borrowings (not yet returned)
        $active = DB::table('book_user')
            ->whereNull('returned_at')
            ->join('books', 'book_user.book_id', '=', 'books.id')
            ->join('users', 'book_user.user_id', '=', 'users.id')
            ->select('book_user.id as borrow_id', 'books.title', 'users.name', 'book_user.issued_at')
            ->orderBy('book_user.issued_at', 'desc')
            ->get();

        return view('borrow.index', compact('users', 'books', 'active'));
    }

    /**
     * Issue from form: accepts user_id and book_id
     */
    public function issueFromForm(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Selected book is out of stock');
        }

        try {
            DB::transaction(function () use ($data, $book) {
                // create pivot entry
                DB::table('book_user')->insert([
                    'book_id' => $data['book_id'],
                    'user_id' => $data['user_id'],
                    'status' => 'issued',
                    'issued_at' => Carbon::now(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // create transaction log
                BookTransaction::create([
                    'user_id' => $data['user_id'],
                    'book_id' => $data['book_id'],
                    'type' => 'issue',
                ]);

                // decrement stock
                $book->decrement('stock');
            });

            return redirect()->route('borrow.form')->with('success', 'Book issued successfully');
        } catch (\Throwable $e) {
            // Log the exception and show a friendly error
            logger()->error('Error issuing book from form: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'An error occurred while issuing the book. Please try again.');
        }
    }

    /**
     * Return form: accepts borrow_id (book_user.id)
     */
    public function returnFromForm(Request $request)
    {
        $data = $request->validate([
            'borrow_id' => 'required|integer|exists:book_user,id',
        ]);

        $borrow = DB::table('book_user')->where('id', $data['borrow_id'])->first();
        if (!$borrow) {
            return redirect()->back()->with('error', 'Borrow record not found');
        }

        if ($borrow->returned_at) {
            return redirect()->back()->with('error', 'This borrowing has already been returned');
        }

        try {
            DB::transaction(function () use ($borrow) {
                // update pivot returned_at and status
                DB::table('book_user')->where('id', $borrow->id)->update([
                    'returned_at' => Carbon::now(),
                    'status' => 'returned',
                    'updated_at' => Carbon::now(),
                ]);

                // increment book stock
                DB::table('books')->where('id', $borrow->book_id)->increment('stock');

                // create transaction log
                BookTransaction::create([
                    'user_id' => $borrow->user_id,
                    'book_id' => $borrow->book_id,
                    'type' => 'return',
                ]);
            });

            return redirect()->route('borrow.form')->with('success', 'Book returned successfully');
        } catch (\Throwable $e) {
            logger()->error('Error returning book from form: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'An error occurred while returning the book. Please try again.');
        }
    }
}
