<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use App\Tools\OtherTrait;
use Closure;
use Illuminate\Support\Facades\Auth;

class IfNotAdmin
{
    use OtherTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = 'admin')
    {
        if (!auth()->guard($guard)->check()) {
            // return route('login');
            // return redirect()->route('login');
            return response()->json($this->GenerateResponse(401, [], 'Unauthorized Request'), 401);
            // return redirect()->route('login')->with('error', 'You are not authorised to view this page.');
        }
        return $next($request);
    }
}
