<?php

namespace App\Providers;

use App\Models\Channel;
use App\Models\PaymentSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Footer data, available on every public page.
        View::composer('layouts.app', function ($view) {
            $view->with('channels', Channel::where('active', true)->orderBy('sort_order')->get())
                 ->with('payMethods', PaymentSetting::current()->enabledMethods());
        });
    }
}