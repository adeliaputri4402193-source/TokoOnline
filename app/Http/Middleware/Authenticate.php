<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        if ($request->is('backend/*')) {
            return route('backend.login');
        }

        if ($request->is('frontend/*') && Route::has('frontend.login')) {
            return route('frontend.login');
        }

        return route('backend.login');
    }
}
