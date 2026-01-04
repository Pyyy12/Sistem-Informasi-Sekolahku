<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Tambahkan NIS ke dalam Validasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis'  => ['required', 'string', 'max:20', 'unique:'.User::class], // Validasi NIS harus unik
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Simpan NIS ke Database
        $user = User::create([
            'name' => $request->name,
            'nis' => $request->nis, // Masukkan NIS dari request
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', // Default role untuk pendaftar baru
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}