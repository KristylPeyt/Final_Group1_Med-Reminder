<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:user,admin',
        ]);

        try {
            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => $request->role,
                'is_active' => true,
            ]);

            return redirect()->route('admin.users.index')
                             ->with('success', 'User created successfully.');

        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Failed to create user. Please try again.');
        }
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:user,admin',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = $request->role;
            $user->is_active = $request->has('is_active') ? 1 : 0;


            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route('admin.users.index')
                             ->with('success', 'User updated successfully.');

        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Failed: ' . $e->getMessage());

        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();

            return redirect()->route('admin.users.index')
                             ->with('success', 'User deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Failed to delete user. Please try again.');
        }
    }
}
