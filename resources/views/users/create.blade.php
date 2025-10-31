@extends('layouts.app')

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-lg max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Add New User</h1>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300 shadow-sm">
            <ul class="list-disc pl-6 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-gray-700 font-medium mb-1">Full Name</label>
            <input 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required
                placeholder="Enter full name"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
            />
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-gray-700 font-medium mb-1">Email Address</label>
            <input 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required
                placeholder="example@email.com"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
            />
        </div>

        {{-- Phone --}}
        <div>
            <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
            <input 
                type="text" 
                name="phone" 
                value="{{ old('phone') }}" 
                required
                placeholder="e.g., 0771234567"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
            />
        </div>

        {{-- Membership --}}
        <div>
            <label class="block text-gray-700 font-medium mb-1">Membership Number</label>
            <input 
                type="text" 
                name="membership" 
                value="{{ old('membership') }}" 
                required
                placeholder="Enter membership ID"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
            />
        </div>

        {{-- Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary"> 
                    Save
                </button>
        </div>
    </form>
</div>
@endsection
