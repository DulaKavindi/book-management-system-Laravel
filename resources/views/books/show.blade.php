@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('books.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Books
        </a>

        <!-- Main Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-blue-600 p-8 text-white">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold mb-2">{{ $book->title }}</h1>
                        <p class="text-blue-100">by {{ $book->author }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg px-6 py-4 text-center ml-4">
                        <div class="text-2xl font-bold">Rs.{{ number_format($book->price, 2) }}</div>
                        <div class="text-sm text-blue-100 mt-1">Price</div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-8">
                <!-- Book Details Section -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Book Information</h2>
                        
                        <div class="space-y-4">
                            <!-- Category -->
                            <div class="flex items-center p-4 bg-white rounded-lg border border-gray-200">
                                <div class="bg-blue-50 rounded-lg p-3 mr-4">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Category</div>
                                    <div class="text-base font-semibold text-gray-800">
                                        @if($book->category)
                                            {{ $book->category->name }}
                                        @else
                                            Uncategorized
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Stock -->
                            <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                                <div class="flex items-center">
                                    <div class="bg-blue-50 rounded-lg p-3 mr-4">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Stock Available</div>
                                        <div class="text-base font-semibold text-gray-800">{{ $book->stock }} units</div>
                                    </div>
                                </div>
                                @if($book->stock > 10)
                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">In Stock</span>
                                @elseif($book->stock > 0)
                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-700">Low Stock</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">Out of Stock</span>
                                @endif
                            </div>

                            <!-- Dates -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 bg-white rounded-lg border border-gray-200">
                                    <div class="text-xs text-gray-500 mb-1">Created</div>
                                    <div class="text-sm font-semibold text-gray-700">{{ $book->created_at->format('M d, Y') }}</div>
                                </div>
                                <div class="p-4 bg-white rounded-lg border border-gray-200">
                                    <div class="text-xs text-gray-500 mb-1">Last Updated</div>
                                    <div class="text-sm font-semibold text-gray-700">{{ $book->updated_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <a href="{{ route('books.edit', $book->id) }}" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Book
                        </a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this book?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors shadow-sm flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete Book
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Recent Transactions Section -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-lg p-6 sticky top-8">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Recent Activity
                        </h2>
                        
                        @if($transactions->isEmpty())
                            <div class="text-center py-12">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-gray-500 text-sm">No transactions yet</p>
                            </div>
                        @else
                            <div class="space-y-3 max-h-96 overflow-y-auto">
                                @foreach($transactions as $t)
                                    <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-blue-300 transition-colors">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center">
                                                <div class="bg-blue-50 rounded-full p-2 mr-3">
                                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-gray-800 text-sm">{{ $t->type }}</div>
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        @if($t->user)
                                                            {{ $t->user->name }}
                                                        @else
                                                            System
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-400">{{ $t->created_at->diffForHumans() }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection