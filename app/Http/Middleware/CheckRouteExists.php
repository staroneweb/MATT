<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class CheckRouteExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next){
        $routeName = $request->route()->getName();        
        //\Log::info('Route Name: ' . $routeName); 

        if ($routeName && !Route::has($routeName)) {
            //\Log::info('Route not found: ' . $routeName); // Debug statement
            return redirect()->route('under-construction'); // or return abort(404);
        }
        return $next($request);
    }
}
