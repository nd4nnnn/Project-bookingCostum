<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\PrintType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // 1. HALAMAN LOGIN TUNGGAL (Customer, Owner, Super Admin)
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'owner') {
                // Cek apakah toko sudah di-ACC Super Admin
                if ($request->user()->shop?->status !== 'approved') {
                    return redirect()->route('owner.pending');
                }
                return redirect()->route('owner.verifikasi');
            }

            return redirect()->intended(route('landing'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // 2. HALAMAN DAFTAR PELANGGAN (Role: customer)
    public function showRegisterCustomer()
    {
        return view('auth.register');
    }

    public function registerCustomer(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('landing')->with('success', 'Akun pelanggan berhasil dibuat!');
    }

    // 3. HALAMAN DAFTAR MITRA STUDIO (Role: owner + Buat Toko)
    public function showRegisterMitra()
    {
        return view('auth.register-mitra');
    }

    public function registerMitra(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'shop_name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['whatsapp'],
                'role' => 'owner',
                'password' => Hash::make($validated['password']),
            ]);

            $baseSlug = Str::slug($validated['shop_name']);
            $slug = Shop::where('slug', $baseSlug)->exists()
                ? $baseSlug . '-' . rand(100, 999)
                : $baseSlug;

            $shop = Shop::create([
                'user_id' => $user->id,
                'name' => $validated['shop_name'],
                'slug' => $slug,
                'city' => $validated['city'],
                'whatsapp' => $validated['whatsapp'],
                'description' => $validated['description'] ?? 'Layanan sablon & konveksi custom berkualitas.',
                'status' => 'pending',
                'default_daily_quota' => 50,
            ]);

            // Isi harga bahan & sablon awal agar kalkulator toko langsung siap pakai
            Material::insert([
                ['shop_id' => $shop->id, 'name' => 'Cotton Combed 30s', 'price' => 38000, 'created_at' => now(), 'updated_at' => now()],
                ['shop_id' => $shop->id, 'name' => 'Cotton Combed 24s', 'price' => 43000, 'created_at' => now(), 'updated_at' => now()],
            ]);

            PrintType::insert([
                ['shop_id' => $shop->id, 'name' => 'Plastisol Ink', 'price' => 18000, 'created_at' => now(), 'updated_at' => now()],
                ['shop_id' => $shop->id, 'name' => 'DTF (Direct to Film)', 'price' => 15000, 'created_at' => now(), 'updated_at' => now()],
            ]);

            return $user;
        });

        Auth::login($user);

        // Langsung arahkan ke ruang tunggu konfirmasi Super Admin
        return redirect()->route('owner.pending')
            ->with('success', 'Pendaftaran Mitra berhasil! Silakan tunggu verifikasi dari Super Admin.');
    }

    // 4. LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}