<?php

namespace App\Http\Middleware;

use App\Models\RedirectRule;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyRedirectRules
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin/*')) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');
        $rules = RedirectRule::activeMap();

        if (isset($rules[$path])) {
            $target = $rules[$path]['target'] ?? null;
            $code = (int) ($rules[$path]['code'] ?? 301);
            if ($target && $target !== $request->fullUrl() && $target !== $request->url()) {
                return redirect()->to($target, in_array($code, [301, 302, 307, 308], true) ? $code : 301);
            }
        }

        return $next($request);
    }
}
