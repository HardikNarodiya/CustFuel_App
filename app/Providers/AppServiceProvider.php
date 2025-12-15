<?php

namespace App\Providers;

use App\Channel\FirebaseChannel;
// use App\ORM_Model\Fld_Product\ProductInterface;
// use App\ORM_Model\Fld_Product\ProductRepository;
// use App\ORM_Model\SiteList\Methods\SiteListInterface;
// use App\ORM_Model\SiteList\Methods\SiteListRepo;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // $this->app->bind(
        //     ProductInterface::class,
        //     ProductRepository::class
        // );
        // $this->app->bind(
        //     SiteListInterface::class,
        //     SiteListRepo::class
        // );
        
        Notification::extend('firebase', function () {
            return new FirebaseChannel();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
           }
}
