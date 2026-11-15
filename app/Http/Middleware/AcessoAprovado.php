<?php

namespace App\Http\Middleware;

use App\Enums\StatusUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AcessoAprovado
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()->status != StatusUser::Ativo){
            return response()->view('auth.acesso-status');
        }

        return $next($request);
    }
}
