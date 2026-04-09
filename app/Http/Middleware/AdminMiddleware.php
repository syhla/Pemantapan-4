<?php

namespace App\Http\Middleware;

use App\Http\Controllers\AdminDashboardController;
use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        return $next($request);
    }
}