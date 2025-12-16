<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем: залогинен ли пользователь и его логин — 'admin'
        if (auth()->check() && auth()->user()->name === 'admin') {
            return $next($request);
        }

        // Если нет — доступ запрещён
        abort(403, 'Доступ только для администратора');
    }
}