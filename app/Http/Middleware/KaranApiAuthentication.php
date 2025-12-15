<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Hash;
use App\Tools\OtherTrait;


class KaranApiAuthentication
{
    use OtherTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $token = $request->header('Authorization');

        // Authorization hash key for Karan  - $2y$10$nHWPYQdDZ22MVVkMGKtZme78Sd0KeeapZom3JW2WlFVxVNHK5dm3e
        if (Hash::check(config('app.karan_key'), $token)) {
            return $next($request);
        } else {
            // $response = [
            //     'error_code' => 401,
            //     'message' => 'Unauthorized Request'
            // ];
            // return response($response, 401);
            return response($this->GenerateResponse(401, [], 'Unauthorized Request'), 401);
        }
        return $next($request);
    }
}
