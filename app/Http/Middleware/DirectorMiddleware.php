<?php

namespace App\Http\Middleware;

use Closure;
use Dompdf\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DirectorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (Auth::user()->role == 'A' || Auth::user()->role == 'DI'){
                return $next($request);
            }else{
                return to_route('home');
            }
        }catch (Exception $e){
            return to_route('home');
        }

    }
}
