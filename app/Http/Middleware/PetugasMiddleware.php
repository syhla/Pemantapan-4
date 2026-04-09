<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\PetugasDashboardController;


class PetugasMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user()->role != 'petugas') {
            abort(403);
        }

        return $next($request);
    }
}