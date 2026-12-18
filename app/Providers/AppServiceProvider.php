<?php

namespace App\Providers;

use App\Models\Amenity;
use App\Models\AmenityPackage;
use App\Models\Booking;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Channel;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\FacilityRequest;
use App\Models\GalleryImage;
use App\Models\PaymentSetting;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\Room;
use App\Policies\BookingsPolicy;
use App\Policies\EnquiriesPolicy;
use App\Policies\MarketingPolicy;
use App\Policies\RequestsPolicy;
use App\Policies\ReviewsPolicy;
use App\Policies\RoomsPolicy;
use App\Policies\WebsitePolicy;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Gate;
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

        // Which part of the dashboard each kind of record belongs to. Staff only see the parts they were given.
        foreach ([
            Booking::class => BookingsPolicy::class,
            FacilityRequest::class => RequestsPolicy::class,
            Enquiry::class => EnquiriesPolicy::class,
            Review::class => ReviewsPolicy::class,
            Room::class => RoomsPolicy::class,
            Promotion::class => WebsitePolicy::class, GalleryImage::class => WebsitePolicy::class,
            Destination::class => WebsitePolicy::class, Client::class => WebsitePolicy::class,
            Channel::class => WebsitePolicy::class, Amenity::class => WebsitePolicy::class,
            AmenityPackage::class => WebsitePolicy::class,
            Contact::class => MarketingPolicy::class, Campaign::class => MarketingPolicy::class,
            CampaignRecipient::class => MarketingPolicy::class,
        ] as $model => $policy) {
            Gate::policy($model, $policy);
        }

        // Footer data, available on every public page.
        View::composer('layouts.app', function ($view) {
            $view->with('channels', Channel::where('active', true)->orderBy('sort_order')->get())
                 ->with('payMethods', PaymentSetting::current()->enabledMethods());
        });
    }
}