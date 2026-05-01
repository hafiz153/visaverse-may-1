<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\LfmFileObserver;
use App\Services\Mailchimp\ApiService;
use App\Services\Mailchimp\MailchimpServices;
use UniSharp\LaravelFilemanager\Events\ImageIsUploading;
use UniSharp\LaravelFilemanager\Events\ImageWasUploaded;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Listen for Laravel File Manager upload events instead of using observers
        $this->app['events']->listen(ImageWasUploaded::class, [LfmFileObserver::class, 'handleImageUploaded']);
    }
}
