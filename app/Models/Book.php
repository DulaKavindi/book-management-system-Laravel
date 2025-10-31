<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'price', 'stock', 'book_category_id'];

    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    /**
     * Users who have issued/returned this book (pivot: book_user).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'book_user', 'book_id', 'user_id')
                    ->withPivot('status', 'issued_at', 'returned_at')
                    ->withTimestamps();
    }

    /**
     * Transactions for this book (issues/returns)
     */
    public function bookTransactions()
    {
        return $this->hasMany(BookTransaction::class);
    }
}
