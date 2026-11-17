<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Models\User;
use App\Models\Merchant;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController
{
    public function index(): View
    {
        $users = User::latest()->paginate(10);
        
        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('auth.entry', ['mode' => 'register']);
    }

    public function login(): View
    {
        return view('auth.entry', ['mode' => 'login']);
    }

    public function authenticate(LoginUserRequest $request): RedirectResponse
    {
        $credentials = $request->only('username', 'email', 'password');
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Surel tidak terdaftar'])->withInput();
        }
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['userpass' => 'Nama pengguna atau password salah'])->withInput();
        }
        
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended('/dashboard')->with('success', 'Logged in successfully');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended('/entry/login')->with('success', 'Logged out successfully');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
                'role' => 'merchant'
            ]);

            Merchant::create([
                'user_id' => $user->id
            ]);
        });

        return redirect()->route('login')->with('success', 'User created successfully');
    }

    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = [
            'username' => $request->username,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        // if ($request->['profile_picture']) {
        //     ???
        // }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user): View
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}