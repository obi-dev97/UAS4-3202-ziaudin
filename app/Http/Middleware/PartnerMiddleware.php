<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PartnerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('partner')->check()) {
            return $next($request);
        }

        return redirect()->route('partner.login')->with('error', 'Anda harus login sebagai partner untuk mengakses halaman ini.');
    }
}
