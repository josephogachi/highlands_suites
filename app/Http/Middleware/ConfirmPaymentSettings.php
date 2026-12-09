<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Asks for the admin's password again before the payment settings open. Valid for 15 minutes.
class ConfirmPaymentSettings
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin/payment-settings*')) {
            $confirmedAt = (int) $request->session()->get('auth.password_confirmed_at', 0);

            if (time() - $confirmedAt > 900) {
                return redirect()->guest(route('password.confirm'));
            }
        }

        return $next($request);
    }
}