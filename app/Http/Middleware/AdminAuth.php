<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('app.admin_token', 'admin123');

        $token = $request->query('token', $request->cookie('admin_token'));

        if ($token === $secret) {
            $response = $next($request);
            if (!$request->cookie('admin_token')) {
                $response->withCookie(cookie('admin_token', $secret, 1440));
            }
            return $response;
        }

        if ($request->isMethod('post') && $request->input('token') === $secret) {
            return $next($request)->withCookie(cookie('admin_token', $secret, 1440));
        }

        if ($request->cookie('admin_token') === $secret) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return redirect()->route('admin.login');
    }
}
