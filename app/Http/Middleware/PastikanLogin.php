<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->get('authenticated_user')) {
            return redirect()->route('login')
                ->withErrors(['username' => 'Silakan login terlebih dahulu untuk mengakses aplikasi.']);
        }

        return $next($request);
    }
}