<?php

namespace App\Http\Middleware;

use App\Tools\OtherTrait;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtAPIAuthCheck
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
        try {
            // dd($request);
            $token = JWTAuth::parseToken();
            // Check if the token is valid
            if (!$token->check()) {
                return response()->json($this->GenerateResponse(401, [], '   Invalid token '), 401);
                // return response()->json(['error' => ' Invalid token'], );
            }
            // Check if the token is expired
            $payload = $token->getPayload();
            $exp = $payload->get('exp');
            if (time() >= $exp) {
                return response()->json(['error' => 'Token has expired'], 403);
            }
            // if ($token->isExpired()) {
            //     return response()->json($this->GenerateResponse(401, [], '   Token has expired '), 401);
            // }
            // Continue with the request
            return $next($request);
        } catch (Exception $e) {
            // temp test
            Log::info($e);
            // redirect()->route('login')->with('error', 'Login Again.');
            return response()->json($this->GenerateResponse(403, [], '  Invalid token & Login Again ' . $e), 403);
        }
        return $next($request);
    }
}
