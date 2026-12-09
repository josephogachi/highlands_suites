<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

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

    public function forgotForm() { return view('auth.forgot', ['hotel' => config('hotel')]); }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));

        // The same answer whether or not the email has an account, so nobody can probe for accounts.
        return back()->with('status', 'If that email has an account, we have sent a link to reset the password.');
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.reset', ['hotel' => config('hotel'), 'token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|string|min:8|confirmed']);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === 'passwords.reset'
            ? redirect()->route('login')->with('status', 'Your password has been changed. You can sign in now.')
            : back()->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
    }

    public function confirmForm() { return view('auth.confirm', ['hotel' => config('hotel')]); }

    public function confirm(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        if (! Hash::check($request->password, $request->user()->password)) {
            return back()->withErrors(['password' => 'That password is not correct.']);
        }
        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended('/admin');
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