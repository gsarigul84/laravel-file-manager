<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * API Controller for configuration management
 */
class ConfigurationController extends Controller
{
    private ConfigurationService $configService;

    public function __construct(ConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Get current configuration
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $config = $this->configService->getAppSettings();
            
            return response()->json([
                'success' => true,
                'data' => $config->toArray()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load configuration',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update configuration
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'defaultPath' => 'required|string|max:500',
                'viewMode' => 'sometimes|string|in:list,grid',
                'showHiddenFiles' => 'sometimes|boolean',
                'sortBy' => 'sometimes|string|in:name,size,modified,type',
                'sortOrder' => 'sometimes|string|in:asc,desc',
            ]);

            // Validate the path first
            if (!$this->configService->validatePath($validated['defaultPath'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or inaccessible path',
                    'errors' => ['defaultPath' => 'The specified path is not accessible']
                ], 422);
            }

            // Get current config and update with new values
            $config = $this->configService->getAppSettings();
            
            if (isset($validated['defaultPath'])) {
                $config->setDefaultPath($validated['defaultPath']);
            }
            
            if (isset($validated['viewMode'])) {
                $config->setViewMode($validated['viewMode']);
            }
            
            if (isset($validated['showHiddenFiles'])) {
                $config->setShowHiddenFiles($validated['showHiddenFiles']);
            }
            
            if (isset($validated['sortBy']) || isset($validated['sortOrder'])) {
                $config->setSorting(
                    $validated['sortBy'] ?? $config->getSortBy(),
                    $validated['sortOrder'] ?? $config->getSortOrder()
                );
            }

            // Save the updated configuration
            $this->configService->save($config);

            return response()->json([
                'success' => true,
                'message' => 'Configuration updated successfully',
                'data' => $config->toArray()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update configuration',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate a path
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function validatePath(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500'
            ]);

            $path = $validated['path'];
            $isValid = $this->configService->validatePath($path);

            if ($isValid) {
                return response()->json([
                    'success' => true,
                    'valid' => true,
                    'message' => 'Path is valid and accessible'
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'valid' => false,
                    'message' => 'Path is not accessible or does not exist'
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'Path validation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test connection to a path
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function testConnection(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500'
            ]);

            $path = $validated['path'];
            
            // Validate path accessibility
            $isValid = $this->configService->validatePath($path);
            
            if (!$isValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot connect to path: Directory not found or not accessible'
                ]);
            }

            // Additional connection tests
            $canRead = is_readable($path);
            $canWrite = is_writable($path);
            
            $details = [
                'readable' => $canRead,
                'writable' => $canWrite,
                'exists' => file_exists($path),
                'isDirectory' => is_dir($path)
            ];

            if ($canRead) {
                return response()->json([
                    'success' => true,
                    'message' => 'Connection successful! Directory is accessible.',
                    'details' => $details
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Connection failed: Directory exists but is not readable',
                    'details' => $details
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get configuration statistics
     *
     * @return JsonResponse
     */
    public function stats(): JsonResponse
    {
        try {
            $stats = $this->configService->getStats();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get configuration statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset configuration to defaults
     *
     * @return JsonResponse
     */
    public function reset(): JsonResponse
    {
        try {
            $this->configService->reset();
            
            return response()->json([
                'success' => true,
                'message' => 'Configuration reset to defaults successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset configuration',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}