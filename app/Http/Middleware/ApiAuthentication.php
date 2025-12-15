<?php

namespace App\Http\Middleware;

use App\Tools\OtherTrait;
use Closure;
use Illuminate\Support\Facades\Hash;

class ApiAuthentication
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
        // Authorization hash key for KSRTC HOS - $2y$10$ulDBXdd7rElGjlEhW0/kV.U42gSVRSTFVeZX1y.kk.e5F.eXZ3JqC
        if (Hash::check(config('app.relcon_key'), $token)) {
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
