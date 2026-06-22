<?php

namespace App\Http\Middleware;

use App\Services\Installer\InstalledState;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRetailEaseInstalled
{
    public function __construct(protected InstalledState $installedState)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (
            !$this->installedState->isInstalled() &&
            !$request->is('install') &&
            !$request->is('install/*')
        ) {
            return redirect()->route('install.welcome');
        }

        return $next($request);
    }
}
