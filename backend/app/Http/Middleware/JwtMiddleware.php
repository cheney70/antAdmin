<?php

namespace Admin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Admin\Traits\ApiResponseTrait;

class JwtMiddleware
{
    use ApiResponseTrait;

    public function handle(Request $request, Closure $next)
    {
        try {
            $user = auth('api')->user();
            
            if (!$user) {
                return $this->unauthorized();
            }
            
            if ($user->status != 1) {
                return $this->forbidden('账号已被禁用');
            }
            
            return $next($request);
        } catch (\Exception $e) {
            return $this->unauthorized('Token无效或已过期');
        }
    }
}