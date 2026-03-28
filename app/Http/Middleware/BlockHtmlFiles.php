<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockHtmlFiles
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Block direct access to .html files in coreui directory
        if ($request->is('coreui/*.html')) {
            abort(403, 'Direct access to HTML files is not allowed. Please use Blade views.');
        }

        return $next($request);
    }
}
