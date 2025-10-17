<?php

namespace App\Http\Middleware;

use App\Services\ConfigurationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to check if the application is properly configured
 */
class CheckConfiguration
{
    private ConfigurationService $configService;

    public function __construct(ConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip check for setup, API, and status routes
        $excludedRoutes = [
            'file-manager.setup',
            'file-manager.setup.complete',
            'file-manager.status'
        ];

        $currentRoute = $request->route()?->getName();
        
        if (in_array($currentRoute, $excludedRoutes) || str_starts_with($currentRoute ?? '', 'api.')) {
            return $next($request);
        }

        // Check if configuration exists and is valid
        if (!$this->configService->hasDefaultPath()) {
            return redirect()->route('file-manager.setup')
                ->with('message', 'Welcome! Please configure your default directory path to get started.');
        }

        // Check if the configured path is still accessible
        $defaultPath = $this->configService->getDefaultPath();
        if (!$this->configService->validatePath($defaultPath)) {
            return redirect()->route('file-manager.setup')
                ->with('error', 'The configured directory path is no longer accessible. Please select a new path.')
                ->with('previousPath', $defaultPath);
        }

        return $next($request);
    }
}