@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Add New Book</h1>

    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 block w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block font-medium">Author</label>
            <input type="text" name="author" value="{{ old('author') }}" required class="mt-1 block w-full border rounded px-3 py-2" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">Price</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required class="mt-1 block w-full border rounded px-3 py-2" />
            </div>
            <div>
                <label class="block font-medium">Stock</label>
                <input type="number" name="stock" value="{{ old('stock') }}" required class="mt-1 block w-full border rounded px-3 py-2" />
            </div>
        </div>

        <div>
            <label class="block font-medium">Category</label>
            <select name="book_category_id" required class="mt-1 block w-full border rounded px-3 py-2">
                @forelse($categories ?? [] as $category)
                    <option value="{{ $category->id }}" {{ old('book_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @empty
                    <option value="">No categories available</option>
                @endforelse
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('books.index') }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
@endsection
