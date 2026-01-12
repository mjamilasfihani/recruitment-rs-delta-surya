<?php

namespace App\ThirdParties\RsDeltaSurya\Middleware;

use App\ThirdParties\RsDeltaSurya\AccessToken;
use App\ThirdParties\RsDeltaSurya\ApiConnector;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenRegistry
{
    /**
     * Create a middleware instance.
     *
     * @return void
     */
    public function __construct(
        protected ApiConnector $services,
    ) {
        // nothing todo...
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        AccessToken::expire()->delete(); // --> flush inactive tokens

        $this->services->authenticate();

        return $next($request);
    }
}
