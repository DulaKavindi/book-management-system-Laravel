@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Users</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add User</a>
    </div>

    <!-- Table-->
    <table class="w-full table-auto">
        <thead>
            <tr>
                <th class="text-left">Name</th>
                <th class="text-left">Email</th>
                <th class="text-left">Phone</th>
                <th class="text-left">Membership</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? '-' }}</td>
                <td>{{ $user->membership ?? '-' }}</td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('users.edit', $user->id) }}" class="px-3 py-1.5 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 text-sm rounded-lg font-medium">Edit</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-sm rounded-lg font-medium">Remove</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
