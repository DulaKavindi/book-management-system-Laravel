<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:50',
            // membership must be unique
            'membership' => 'required|string|max:100|unique:users,membership',
        ]);

        // As password is not collected from the form, set a default secure password
        $defaultPassword = bcrypt('password');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'membership' => $request->membership,
            'password' => $defaultPassword,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    // Show edit form for a user
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Update existing user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:50',
            // membership unique except for current user
            'membership' => 'required|string|max:100|unique:users,membership,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'membership' => $request->membership,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    // Remove a user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User removed');
    }
}
