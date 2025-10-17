<?php

namespace App\Http\Controllers;

use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Main File Manager Controller
 * 
 * Handles the main file manager interface and application startup logic
 */
class FileManagerController extends Controller
{
    private ConfigurationService $configService;

    public function __construct(ConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Display the main file manager interface
     * 
     * Configuration is guaranteed to be valid due to middleware
     *
     * @return View
     */
    public function index(): View
    {
        // Configuration is guaranteed to be valid due to middleware
        $config = $this->configService->getAppSettings();
        $defaultPath = $this->configService->getDefaultPath();
        
        return view('file-manager.index', [
            'config' => $config,
            'currentPath' => $defaultPath,
            'isConfigured' => true
        ]);
    }

    /**
     * Display the setup page
     *
     * @param Request $request
     * @return View
     */
    public function setup(Request $request): View
    {
        $config = null;
        $previousPath = null;
        
        try {
            // Try to load existing configuration
            $config = $this->configService->getAppSettings();
            $previousPath = $request->session()->get('previousPath');
        } catch (\Exception $e) {
            // No existing configuration or error loading it
        }

        return view('file-manager.setup', [
            'config' => $config,
            'previousPath' => $previousPath,
            'isFirstRun' => !$this->configService->configExists()
        ]);
    }

    /**
     * Display the settings page
     * 
     * Configuration is guaranteed to be valid due to middleware
     *
     * @return View
     */
    public function settings(): View
    {
        // Configuration is guaranteed to be valid due to middleware
        $config = $this->configService->getAppSettings();
        $stats = $this->configService->getStats();

        return view('file-manager.settings', [
            'config' => $config,
            'stats' => $stats
        ]);
    }

    /**
     * Handle configuration completion and redirect to file manager
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function completeSetup(Request $request): RedirectResponse
    {
        // Verify that configuration is now complete
        if ($this->configService->hasDefaultPath()) {
            return redirect()->route('file-manager.index')
                ->with('success', 'Configuration completed successfully! Welcome to File Manager.');
        }

        // Configuration is still incomplete
        return redirect()->route('file-manager.setup')
            ->with('error', 'Configuration is incomplete. Please select a valid directory path.');
    }

    /**
     * Check application status (for API calls)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function status(): \Illuminate\Http\JsonResponse
    {
        try {
            $isConfigured = $this->configService->hasDefaultPath();
            $defaultPath = $isConfigured ? $this->configService->getDefaultPath() : null;
            $isPathValid = $defaultPath ? $this->configService->validatePath($defaultPath) : false;

            return response()->json([
                'success' => true,
                'configured' => $isConfigured,
                'pathValid' => $isPathValid,
                'defaultPath' => $defaultPath,
                'needsSetup' => !$isConfigured || !$isPathValid
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'needsSetup' => true
            ], 500);
        }
    }
}