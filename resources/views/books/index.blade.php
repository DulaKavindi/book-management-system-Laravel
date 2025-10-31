@extends('layouts.app')

@section('content')
<div class=" from-gray-50 to-gray-100 min-h-screen py-10 px-6">
    <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                <span>Book Management</span>
            </h1>
            <a href="{{ route('books.create') }}" 
               class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition duration-200 shadow">
                + Add New Book
            </a>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('books.index') }}" 
              class="flex flex-wrap gap-4 mb-8 items-center bg-gray-50 p-5 rounded-xl shadow-inner border border-gray-200">

            <!-- Search -->
            <div class="flex-1 min-w-[200px]">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by title or author"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition"
                />
            </div>

            <!-- Category Filter -->
            <div>
                <select 
                    name="category"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition"
                >
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Per Page -->
            <div>
                <select 
                    name="per_page"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition"
                >
                    <option value="10" {{ request('per_page')==10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ request('per_page')==25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ request('per_page')==50 ? 'selected' : '' }}>50 per page</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button 
                    type="submit" 
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition">
                    Filter
                </button>
                <a href="{{ route('books.index') }}" 
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition">
                   Reset
                </a>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-12 py-3 text-left text-sm font-semibold text-gray-700">Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Author</th>
                        <th class="px-7 py-3 text-left text-sm font-semibold text-gray-700">Price</th>
                        <th class="px-11 py-3 text-left text-sm font-semibold text-gray-700">Stock</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Category</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($books as $book)
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-4 py-3 text-gray-800 ">{{ $book->title }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $book->author }}</td>
                        <td class="px-4 py-3 text-gray-700">Rs. {{ number_format($book->price, 2) }}</td>
                        <td class="px-4 py-3">
                            @if($book->stock <= 0)
                                <span class="bg-red-400 text-white text-sm px-3 py-1 rounded-full">Out of Stock</span>
                            @elseif($book->stock <= 2)
                                <span class="bg-yellow-400 text-white  text-sm px-6 py-1 rounded-full">Low ({{ $book->stock }})</span>
                            @else
                                <span class="bg-emerald-400 text-white text-sm px-3 py-1 rounded-full">In Stock ({{ $book->stock }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ optional($book->category)->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex flex-wrap gap-2 justify-center">
                                <a href="{{ route('books.show', $book->id) }}" 
                                   class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm rounded-lg font-medium transition">View</a>
                                <a href="{{ route('books.edit', $book->id) }}" 
                                   class="px-3 py-1.5 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 text-sm rounded-lg font-medium transition">Edit</a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-sm rounded-lg font-medium transition">
                                        Delete
                                    </button>
                                </form>
                                <!-- Issue and Return actions removed from index list per request -->
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection
