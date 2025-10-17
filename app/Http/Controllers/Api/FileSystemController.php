<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FileSystemService;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Exception;

/**
 * API Controller for file system operations
 */
class FileSystemController extends Controller
{
    private FileSystemService $fileSystemService;
    private ConfigurationService $configService;

    public function __construct(FileSystemService $fileSystemService, ConfigurationService $configService)
    {
        $this->fileSystemService = $fileSystemService;
        $this->configService = $configService;
    }

    /**
     * List directory contents
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function listDirectory(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'sometimes|string|max:500',
                'showHidden' => 'sometimes|boolean',
                'sortBy' => 'sometimes|string|in:name,size,modified,type',
                'sortOrder' => 'sometimes|string|in:asc,desc'
            ]);

            // Use provided path or default path from configuration
            $path = $validated['path'] ?? $this->configService->getDefaultPath();
            
            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'No path specified and no default path configured'
                ], 400);
            }

            // Get configuration settings
            $config = $this->configService->getAppSettings();
            $showHidden = $validated['showHidden'] ?? ($config['showHiddenFiles'] ?? false);
            $sortBy = $validated['sortBy'] ?? ($config['sortBy'] ?? 'name');
            $sortOrder = $validated['sortOrder'] ?? ($config['sortOrder'] ?? 'asc');

            // List directory contents
            $files = $this->fileSystemService->listDirectory($path, $showHidden, $sortBy, $sortOrder);

            // Convert FileInfo objects to arrays for JSON response
            $filesArray = array_map(function ($file) {
                return $file->toArray();
            }, $files);

            // Get breadcrumbs
            $breadcrumbs = $this->fileSystemService->getBreadcrumbs($path, $this->configService->getDefaultPath());

            return response()->json([
                'success' => true,
                'data' => [
                    'files' => $filesArray,
                    'path' => $path,
                    'breadcrumbs' => $breadcrumbs,
                    'totalItems' => count($filesArray),
                    'settings' => [
                        'showHidden' => $showHidden,
                        'sortBy' => $sortBy,
                        'sortOrder' => $sortOrder,
                        'viewMode' => $config['viewMode'] ?? 'list'
                    ]
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to list directory contents',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Open a file with system default application
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function openFile(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500'
            ]);

            $path = $validated['path'];

            // Attempt to open the file
            $success = $this->fileSystemService->openFile($path);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'File opened successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to open file'
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to open file',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get file or directory information
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getFileInfo(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500'
            ]);

            $path = $validated['path'];
            $fileInfo = $this->fileSystemService->getFileInfo($path);

            return response()->json([
                'success' => true,
                'data' => $fileInfo->toArray()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get file information',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Get directory statistics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getDirectoryStats(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'sometimes|string|max:500'
            ]);

            $path = $validated['path'] ?? $this->configService->getDefaultPath();
            
            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'No path specified and no default path configured'
                ], 400);
            }

            $stats = $this->fileSystemService->getPathStats($path);
            $itemCount = $this->fileSystemService->countDirectoryItems($path);

            return response()->json([
                'success' => true,
                'data' => [
                    'path' => $path,
                    'stats' => $stats,
                    'itemCount' => $itemCount
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get directory statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search for files in directory
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchFiles(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'sometimes|string|max:500',
                'query' => 'required|string|min:1|max:100',
                'recursive' => 'sometimes|boolean',
                'maxResults' => 'sometimes|integer|min:1|max:1000'
            ]);

            $path = $validated['path'] ?? $this->configService->getDefaultPath();
            $query = $validated['query'];
            $recursive = $validated['recursive'] ?? false;
            $maxResults = $validated['maxResults'] ?? 100;

            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'No path specified and no default path configured'
                ], 400);
            }

            $results = $this->fileSystemService->searchFiles($path, $query, $recursive, $maxResults);

            // Convert FileInfo objects to arrays
            $resultsArray = array_map(function ($file) {
                return $file->toArray();
            }, $results);

            return response()->json([
                'success' => true,
                'data' => [
                    'results' => $resultsArray,
                    'query' => $query,
                    'path' => $path,
                    'totalResults' => count($resultsArray),
                    'recursive' => $recursive
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Search failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new folder
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createFolder(Request $request): JsonResponse
    { 
        
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500',
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:#^[^/\\\\:*?\\"<>|]+$#',
                ],
            ]);
            
            $parentPath = $validated['path'];
            $folderName = $validated['name'];

            $success = $this->fileSystemService->createFolder($parentPath, $folderName);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Folder created successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create folder'
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create folder',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new file
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createFile(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500',
                'name' =>[
        'required',
        'string',
        'max:255',
        'regex:#^[^/\\\\:*?\\"<>|]+$#',
    ],
                'type' => 'sometimes|string|in:txt,docx,xlsx,pptx,pdf,md,json,xml,csv'
            ]);

            $parentPath = $validated['path'];
            $fileName = $validated['name'];
            $fileType = $validated['type'] ?? 'txt';

            $success = $this->fileSystemService->createFile($parentPath, $fileName, $fileType);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'File created successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create file'
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create file',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload files
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadFiles(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'path' => 'required|string|max:500',
                'files' => 'required|array|min:1',
                'files.*' => 'required|file|max:102400' // 100MB max per file
            ]);

            $targetPath = $validated['path'];
            $files = $validated['files'];

            $results = $this->fileSystemService->uploadFiles($targetPath, $files);

            $successCount = count(array_filter($results, fn($result) => $result['success']));
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => $successCount === $totalCount 
                    ? 'All files uploaded successfully' 
                    : "Uploaded {$successCount} of {$totalCount} files",
                'data' => [
                    'results' => $results,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload files',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Move files or folders
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function moveFiles(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'files' => 'required|array|min:1',
                'files.*' => 'required|string|max:500',
                'targetPath' => 'required|string|max:500'
            ]);

            $filePaths = $validated['files'];
            $targetPath = $validated['targetPath'];

            $results = $this->fileSystemService->moveFiles($filePaths, $targetPath);

            $successCount = count(array_filter($results, fn($result) => $result['success']));
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => $successCount === $totalCount 
                    ? 'All items moved successfully' 
                    : "Moved {$successCount} of {$totalCount} items",
                'data' => [
                    'results' => $results,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to move files',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete files or folders
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteFiles(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'files' => 'required|array|min:1',
                'files.*' => 'required|string|max:500'
            ]);

            $filePaths = $validated['files'];

            $results = $this->fileSystemService->deleteFiles($filePaths);

            $successCount = count(array_filter($results, fn($result) => $result['success']));
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => $successCount === $totalCount 
                    ? 'All items deleted successfully' 
                    : "Deleted {$successCount} of {$totalCount} items",
                'data' => [
                    'results' => $results,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete files',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}