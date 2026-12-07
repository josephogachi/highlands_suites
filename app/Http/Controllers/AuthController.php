<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registerForm() { return view('auth.register', ['hotel' => config('hotel')]); }
    public function loginForm()    { return view('auth.login', ['hotel' => config('hotel')]); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|max:160|unique:users,email',
            'phone'    => 'required|string|max:40',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->forceFill(['phone' => $data['phone']])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('account'));
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those details do not match our records.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('account'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function account()
    {
        return view('auth.account', [
            'hotel'    => config('hotel'),
            'bookings' => Booking::with('room')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}