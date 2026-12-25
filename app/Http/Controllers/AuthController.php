<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister() { return view('auth.register'); }

    // Pendaftaran mandiri: hanya untuk pelanggan
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $phone = Customer::normalizePhone($data['phone']);
        $customer = Customer::where('phone', $phone)->first();

        if ($customer && $customer->user_id) {
            return back()->withErrors(['phone' => 'Nomor HP ini sudah dipakai akun lain.'])->withInput();
        }

        DB::transaction(function () use ($data, $phone, $customer) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $phone,
                'password' => $data['password'],
                'role' => 'pelanggan',
            ]);

            // Jika pelanggan sudah pernah laundry (data dibuat kasir), hubungkan ke akun baru
            if ($customer) {
                $customer->update(['user_id' => $user->id]);
            } else {
                Customer::create(['user_id' => $user->id, 'name' => $data['name'], 'phone' => $phone]);
            }

            Auth::login($user);
        });

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}