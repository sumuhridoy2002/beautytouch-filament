<?php

namespace App\Http\Middleware;

use App\Enums\CustomerStatus;
use App\Http\Responses\ApiResponse;
use App\Models\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof Customer) {
            return ApiResponse::error('Unauthenticated.', 401);
        }

        if ($user->status !== CustomerStatus::Active) {
            return ApiResponse::error('Your account is not active.', 403);
        }

        return $next($request);
    }
}
