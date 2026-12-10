<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = strtolower(trim((string) Auth::user()->role));

            return $role === 'operator'
                ? redirect()->route('operator.dashboard')
                : redirect()->route('user.dashboard');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    public function editProfile(\Illuminate\Http\Request $request)
{
    $user = $request->user();
    return view('user.profil', compact('user'));
}

public function updateProfile(\Illuminate\Http\Request $request)
{
    $user = $request->user();

    $validated = $request->validate([
        'name'          => ['required', 'string', 'max:255'],
        'email'         => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'profile_photo' => ['nullable', 'image', 'max:2048'],
    ]);

    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        $validated['profile_photo'] = $path;
    }

    $user->update($validated);

    return redirect()
        ->route('user.profil.edit')
        ->with('success', 'Data profil berhasil diperbarui.');
    }
}