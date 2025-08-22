<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use TCG\Voyager\Facades\Voyager;
use App\FormFields\ProductTagRollFormField;

class VoyagerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Voyager::addFormField(ProductTagRollFormField::class);
    }

    public function register()
    {
        //
    }
}
