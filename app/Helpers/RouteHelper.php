<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class RouteHelper
{
    public static function getRouteUrl($routeName, $parameters = [], $fallbackRoute = 'fallback'){
        if (Route::has($routeName)) {
            return route($routeName, $parameters);
        }
        return route($fallbackRoute);
    }
}