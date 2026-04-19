<?php

// App\Http\Middleware\AdminMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role->role == 'Administrateur') {
            return $next($request);
        }

        return redirect('/')->withErrors('Vous n\'avez pas accès à cette section.');
    }
}

