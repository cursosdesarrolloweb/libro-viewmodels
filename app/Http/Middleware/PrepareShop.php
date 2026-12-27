<?php

namespace App\Http\Middleware;

use App\Support\QueryCounter;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Inicia sesión con el usuario de SHOP_USER y cuenta las consultas de cada página. */
class PrepareShop
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::onceUsingId(config('shop.user'));
        QueryCounter::start();

        return $next($request);
    }
}
