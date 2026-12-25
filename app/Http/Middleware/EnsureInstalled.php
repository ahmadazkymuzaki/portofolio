<?php

namespace App\Http\Middleware;

use App\Support\InstallState;
use Closure;
use Illuminate\Http\Request;

class EnsureInstalled
{
    public function handle(Request $request, Closure $next)
    {
        $isInstallRoute = $request->is('install') || $request->is('install/*');
        $installed = InstallState::isInstalled();

        // If NOT installed yet, redirect all web traffic to the one-time /install wizard
        if (! $installed && ! $isInstallRoute) {
            return redirect()->route('install.index');
        }

        // Once installed, permanently lock /install routes with 404 Not Found
        if ($installed && $isInstallRoute) {
            abort(404);
        }

        return $next($request);
    }
}
