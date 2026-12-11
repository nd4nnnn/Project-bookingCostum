<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class MitraRegistrasiController extends Controller
{
    public function create()
    {
        return view('auth.register-mitra');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'studio_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
            ],
        ]);

        $user = User::create([
            'name' => $validated['owner_name'],
            'whatsapp' => $validated['whatsapp'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'owner',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
