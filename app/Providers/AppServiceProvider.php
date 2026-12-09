<?php

namespace App\Providers;

use App\Models\Channel;
use App\Models\PaymentSetting;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Every image upload in the admin is shrunk in the browser to fit within 1920 pixels.
        // The limit applies to the original file, so large 4K photos are allowed in.
        FileUpload::configureUsing(fn (FileUpload $upload) => $upload
            ->imageResizeMode('contain')
            ->imageResizeTargetWidth('1920')
            ->imageResizeTargetHeight('1920')
            ->imageResizeUpscale(false)
            ->maxSize(25600));

        // Footer data, available on every public page.
        View::composer('layouts.app', function ($view) {
            $view->with('channels', Channel::where('active', true)->orderBy('sort_order')->get())
                 ->with('payMethods', PaymentSetting::current()->enabledMethods());
        });
    }
}