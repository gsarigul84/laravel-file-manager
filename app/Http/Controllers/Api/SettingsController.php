<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    protected ConfigurationService $configService;

    public function __construct(ConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Get current application settings
     */
    public function getSettings(): JsonResponse
    {
        try {
            $config = $this->configService->getAppSettings();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'defaultPath' => $config['defaultPath'] ?? null,
                    'viewMode' => $config['viewMode'] ?? 'list',
                    'showHiddenFiles' => $config['showHiddenFiles'] ?? false,
                    'recentPaths' => $config['recentPaths'] ?? []
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update application settings
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'defaultPath' => 'sometimes|string|min:1',
            'viewMode' => 'sometimes|string|in:list,grid',
            'showHiddenFiles' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid settings data',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $settings = $validator->validated();
            
            // If a new default path is provided, validate it first
            if (isset($settings['defaultPath'])) {
                if (!$this->configService->validatePath($settings['defaultPath'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The specified path is not accessible or does not exist'
                    ], 422);
                }
                
                // Update the default path
                $this->configService->setDefaultPath($settings['defaultPath']);
            }
            
            // Update other settings
            $currentConfig = $this->configService->getAppSettings();
            
            if (isset($settings['viewMode'])) {
                $currentConfig['viewMode'] = $settings['viewMode'];
            }
            
            if (isset($settings['showHiddenFiles'])) {
                $currentConfig['showHiddenFiles'] = $settings['showHiddenFiles'];
            }
            
            // Save updated configuration
            $this->configService->saveAppSettings($currentConfig);
            
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully',
                'data' => [
                    'defaultPath' => $currentConfig['defaultPath'] ?? null,
                    'viewMode' => $currentConfig['viewMode'] ?? 'list',
                    'showHiddenFiles' => $currentConfig['showHiddenFiles'] ?? false
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate a directory path
     */
    public function validatePath(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'path' => 'required|string|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Path is required'
            ], 422);
        }

        try {
            $path = $request->input('path');
            $isValid = $this->configService->validatePath($path);
            
            if ($isValid) {
                return response()->json([
                    'success' => true,
                    'message' => 'Path is valid and accessible'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Path is not accessible or does not exist'
                ], 422);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to validate path: ' . $e->getMessage()
            ], 500);
        }
    }
}