<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureShopApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $shop = $request->user()?->shop;

        if (! $shop || $shop->status !== 'approved') {
            return redirect()->route('owner.pending');
        }

        return $next($request);
    }
}
