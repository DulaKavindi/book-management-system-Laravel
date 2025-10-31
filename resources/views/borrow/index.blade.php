@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-lg max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Borrow & Return</h1>

    {{-- Success & Error Messages --}}
    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Issue Book Section --}}
    <div class="mb-10 p-6 border border-gray-200 rounded-xl bg-gray-50 hover:shadow-md transition-shadow duration-200">
        <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <span class="text-blue-600"></span> Issue Book
        </h2>

        <form action="{{ route('borrow.issue') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 mb-1">Select Book</label>
                <select name="book_id" required 
                        class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none">
                    <option value="">Choose a book...</option>
                    @foreach($books as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->title }} 
                            @if($b->stock<=0) (Out) @else (Stock: {{ $b->stock }}) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-gray-700 mb-1">Select User</label>
                <select name="user_id" required 
                        class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none">
                    <option value="">Choose a user...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button class="btn btn-primary">Issue Book</button>
            </div>
        </form>
    </div>

    {{-- Return Book Section --}}
    <div class="mb-10 p-6 border border-gray-200 rounded-xl bg-gray-50 hover:shadow-md transition-shadow duration-200">
        <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <span class="text-green-600"></span> Return Book
        </h2>

        <form action="{{ route('borrow.return') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 mb-1">Select Borrowing Record</label>
                <select name="borrow_id" required 
                        class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-2 focus:ring-green-400 focus:border-green-400 outline-none">
                    <option value="">Choose a record...</option>
                    @foreach($active as $a)
                        <option value="{{ $a->borrow_id }}">
                            {{ $a->title }} — Borrowed by {{ $a->name }} on {{ $a->issued_at }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button class="btn btn-success">Return Book</button>
            </div>
        </form>
    </div>

    {{-- Active Borrowings --}}
    <div class="p-6 border border-gray-200 rounded-xl bg-gray-50 hover:shadow-md transition-shadow duration-200">
        <h3 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <span class="text-purple-600"></span> Active Borrowings
        </h3>

        @if($active->isEmpty())
            <p class="text-gray-500 italic">No active borrowings at the moment.</p>
        @else
            <ul class="space-y-3">
                @foreach($active as $a)
                    <li class="p-4 border border-gray-200 rounded-lg bg-white shadow-sm hover:shadow transition">
                        <div class="font-semibold text-gray-800">{{ $a->title }}</div>
                        <div class="text-sm text-gray-600">Borrowed by <span class="font-medium">{{ $a->name }}</span> on {{ $a->issued_at }}</div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
