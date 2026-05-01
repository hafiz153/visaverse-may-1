<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;
use Closure;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        $response->headers->set('Content-Security-Policy', "default-src 'self'; style-src 'self' https://fonts.googleapis.com https://cdn.datatables.net https://cdn.jsdelivr.net/npm/bootstrap@4.1.0/dist/css/bootstrap.min.css https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.5.0/css/all.min.css https://cdn.jsdelivr.net/npm/jquery-ui-dist@1.12.1/jquery-ui.min.css 'unsafe-inline'; font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.5.0/webfonts/ data:; script-src 'self' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://unpkg.com https://cdn.datatables.net https://www.youtube.com http://www.youtube.com https://www.google.com https://www.gstatic.com 'unsafe-inline' 'unsafe-eval'; img-src 'self' data: https://cdn.datatables.net https://img.youtube.com; frame-src 'self' https://www.youtube.com https://www.google.com;");



        return $response;
    }
}

