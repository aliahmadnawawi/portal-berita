<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedAuthor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('writer.dashboard')
                ->with('error', 'Silakan login dulu untuk menulis artikel.');
        }

        if (!$user->canWritePosts()) {
            return redirect()->route('writer.dashboard')
                ->with('error', 'Role akun Anda belum punya akses menulis.');
        }

        if (!$user->isAdminOrEditor() && !$user->isApprovedAuthor()) {
            return redirect()->route('writer.dashboard')
                ->with('error', 'Akun penulis Anda belum disetujui admin.');
        }

        return $next($request);
    }
}
