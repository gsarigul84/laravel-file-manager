<?php

namespace App\Services;

use App\Models\FileInfo;
use Exception;
use InvalidArgumentException;

/**
 * File System Service for handling file and directory operations
 * 
 * This service provides functionality for directory listing, file metadata retrieval,
 * and file opening with system default applications.
 */
class FileSystemService
{
    private ConfigurationService $configService;
    
    /**
     * Create a new File System Service instance
     *
     * @param ConfigurationService|null $configService
     */
    public function __construct(?ConfigurationService $configService = null)
    {
        $this->configService = $configService ?? new ConfigurationService();
    }

    /**
     * List directory contents
     *
     * @param string $path Directory path to list
     * @param bool $showHidden Whether to show hidden files
     * @param string $sortBy Sort field ('name', 'size', 'modified', 'type')
     * @param string $sortOrder Sort order ('asc' or 'desc')
     * @return array Array of FileInfo objects
     * @throws InvalidArgumentException If path is invalid
     * @throws Exception If directory cannot be read
     */
    public function listDirectory(
        string $path, 
        ?bool $showHidden = null, 
        ?string $sortBy = null, 
        ?string $sortOrder = null
    ): array {
        // Validate path
        if (!$this->isDirectory($path)) {
            throw new InvalidArgumentException("Path is not a valid directory: {$path}");
        }

        if (!is_readable($path)) {
            throw new Exception("Directory is not readable: {$path}");
        }

        // Get configuration settings if not provided
        $config = $this->configService->getAppSettings();
        $showHidden = $showHidden ?? ($config['showHiddenFiles'] ?? false);
        $sortBy = $sortBy ?? ($config['sortBy'] ?? 'name');
        $sortOrder = $sortOrder ?? ($config['sortOrder'] ?? 'asc');

        try {
            $files = [];
            $handle = opendir($path);
            
            if ($handle === false) {
                throw new Exception("Cannot open directory: {$path}");
            }

            while (($entry = readdir($handle)) !== false) {
                // Skip current and parent directory entries
                if ($entry === '.' || $entry === '..') {
                    continue;
                }

                // Skip hidden files if not requested
                if (!$showHidden && $this->isHidden($entry)) {
                    continue;
                }

                $fullPath = $path . DIRECTORY_SEPARATOR . $entry;
                
                try {
                    $fileInfo = FileInfo::fromPath($fullPath);
                    $files[] = $fileInfo;
                } catch (Exception $e) {
                    // Skip files that cannot be read (permissions, etc.)
                    continue;
                }
            }

            closedir($handle);

            // Sort the results
            $files = $this->sortFiles($files, $sortBy, $sortOrder);

            // Add to recent paths if this is a successful directory listing
            $this->configService->addRecentPath($path);

            return $files;

        } catch (Exception $e) {
            throw new Exception("Error reading directory '{$path}': " . $e->getMessage());
        }
    }

    /**
     * Check if a path is a directory
     *
     * @param string $path
     * @return bool
     */
    public function isDirectory(string $path): bool
    {
        return is_dir($path);
    }

    /**
     * Check if a path is a file
     *
     * @param string $path
     * @return bool
     */
    public function isFile(string $path): bool
    {
        return is_file($path);
    }

    /**
     * Get file information for a specific path
     *
     * @param string $path
     * @return FileInfo
     * @throws InvalidArgumentException If path doesn't exist
     */
    public function getFileInfo(string $path): FileInfo
    {
        return FileInfo::fromPath($path);
    }

    /**
     * Open a file with the system default application
     *
     * @param string $path File path to open
     * @return bool Success status
     * @throws InvalidArgumentException If file doesn't exist
     * @throws Exception If file cannot be opened
     */
    public function openFile(string $path): bool
    {
        if (!file_exists($path)) {
            throw new InvalidArgumentException("File does not exist: {$path}");
        }

        if (!is_file($path)) {
            throw new InvalidArgumentException("Path is not a file: {$path}");
        }

        if (!is_readable($path)) {
            throw new Exception("File is not readable: {$path}");
        }

        try {
            $command = $this->getOpenCommand($path);
            
            if ($command === null) {
                throw new Exception("No suitable application found to open file");
            }

            // Execute the command in the background
            $result = $this->executeCommand($command);
            
            return $result === 0; // Return true if command executed successfully
            
        } catch (Exception $e) {
            throw new Exception("Cannot open file '{$path}': " . $e->getMessage());
        }
    }

    /**
     * Get the appropriate command to open a file based on the operating system
     *
     * @param string $path
     * @return string|null
     */
    private function getOpenCommand(string $path): ?string
    {
        $escapedPath = escapeshellarg($path);
        
        // Detect operating system and return appropriate command
        $os = strtolower(PHP_OS);
        
        if (str_starts_with($os, 'win')) {
            // Windows
            return "start \"\" {$escapedPath}";
        } elseif (str_starts_with($os, 'darwin')) {
            // macOS
            return "open {$escapedPath}";
        } else {
            // Linux/Unix - try xdg-open first, then fallback options
            if ($this->commandExists('xdg-open')) {
                return "xdg-open {$escapedPath}";
            } elseif ($this->commandExists('gnome-open')) {
                return "gnome-open {$escapedPath}";
            } elseif ($this->commandExists('kde-open')) {
                return "kde-open {$escapedPath}";
            }
        }
        
        return null;
    }

    /**
     * Check if a command exists on the system
     *
     * @param string $command
     * @return bool
     */
    private function commandExists(string $command): bool
    {
        $result = shell_exec("which {$command} 2>/dev/null");
        return !empty($result);
    }

    /**
     * Execute a system command
     *
     * @param string $command
     * @return int Exit code
     */
    private function executeCommand(string $command): int
    {
        $output = [];
        $returnCode = 0;
        
        // Execute command and capture return code
        exec($command . ' 2>&1', $output, $returnCode);
        
        return $returnCode;
    }

    /**
     * Check if a file/directory name is hidden
     *
     * @param string $name
     * @return bool
     */
    private function isHidden(string $name): bool
    {
        // Files starting with dot are hidden on Unix-like systems
        return str_starts_with($name, '.');
    }

    /**
     * Sort an array of FileInfo objects
     *
     * @param array $files Array of FileInfo objects
     * @param string $sortBy Sort field
     * @param string $sortOrder Sort order
     * @return array Sorted array
     */
    private function sortFiles(array $files, string $sortBy, string $sortOrder): array
    {
        usort($files, function (FileInfo $a, FileInfo $b) use ($sortBy, $sortOrder) {
            // Always put directories first
            if ($a->isDirectory() && !$b->isDirectory()) {
                return -1;
            }
            if (!$a->isDirectory() && $b->isDirectory()) {
                return 1;
            }

            // Then sort by the specified field
            $result = match ($sortBy) {
                'name' => strcasecmp($a->name, $b->name),
                'size' => $a->size <=> $b->size,
                'modified' => $a->modified <=> $b->modified,
                'type' => strcasecmp($a->extension, $b->extension),
                default => strcasecmp($a->name, $b->name)
            };

            // Apply sort order
            return $sortOrder === 'desc' ? -$result : $result;
        });

        return $files;
    }

    /**
     * Get directory size (recursive)
     *
     * @param string $path Directory path
     * @return int Size in bytes
     */
    public function getDirectorySize(string $path): int
    {
        if (!$this->isDirectory($path)) {
            return 0;
        }

        $size = 0;
        $files = $this->listDirectory($path, true, 'name', 'asc');

        foreach ($files as $file) {
            if ($file->isDirectory()) {
                $size += $this->getDirectorySize($file->path);
            } else {
                $size += $file->size;
            }
        }

        return $size;
    }

    /**
     * Count items in directory
     *
     * @param string $path Directory path
     * @param bool $recursive Whether to count recursively
     * @return array Array with 'files' and 'directories' counts
     */
    public function countDirectoryItems(string $path, bool $recursive = false): array
    {
        if (!$this->isDirectory($path)) {
            return ['files' => 0, 'directories' => 0];
        }

        $counts = ['files' => 0, 'directories' => 0];
        
        try {
            $files = $this->listDirectory($path, true, 'name', 'asc');

            foreach ($files as $file) {
                if ($file->isDirectory()) {
                    $counts['directories']++;
                    if ($recursive) {
                        $subCounts = $this->countDirectoryItems($file->path, true);
                        $counts['files'] += $subCounts['files'];
                        $counts['directories'] += $subCounts['directories'];
                    }
                } else {
                    $counts['files']++;
                }
            }
        } catch (Exception $e) {
            // Return zero counts if directory cannot be read
        }

        return $counts;
    }

    /**
     * Check if path exists
     *
     * @param string $path
     * @return bool
     */
    public function exists(string $path): bool
    {
        return file_exists($path);
    }

    /**
     * Check if path is readable
     *
     * @param string $path
     * @return bool
     */
    public function isReadable(string $path): bool
    {
        return is_readable($path);
    }

    /**
     * Check if path is writable
     *
     * @param string $path
     * @return bool
     */
    public function isWritable(string $path): bool
    {
        return is_writable($path);
    }

    /**
     * Get parent directory path
     *
     * @param string $path
     * @return string
     */
    public function getParentDirectory(string $path): string
    {
        return dirname($path);
    }

    /**
     * Get directory breadcrumbs
     *
     * @param string $path Current directory path
     * @param string|null $rootPath Root path to stop at
     * @return array Array of breadcrumb items with 'name' and 'path'
     */
    public function getBreadcrumbs(string $path, ?string $rootPath = null): array
    {
        $breadcrumbs = [];
        $currentPath = rtrim($path, DIRECTORY_SEPARATOR);
        $rootPath = $rootPath ? rtrim($rootPath, DIRECTORY_SEPARATOR) : null;

        while ($currentPath && $currentPath !== $rootPath) {
            $name = basename($currentPath);
            if (empty($name)) {
                $name = $currentPath; // For root paths like '/' or 'C:\'
            }

            array_unshift($breadcrumbs, [
                'name' => $name,
                'path' => $currentPath
            ]);

            $parentPath = dirname($currentPath);
            
            // Prevent infinite loop
            if ($parentPath === $currentPath) {
                break;
            }
            
            $currentPath = $parentPath;
        }

        // Add root path if specified and different from current path
        if ($rootPath && $rootPath !== $path) {
            array_unshift($breadcrumbs, [
                'name' => basename($rootPath) ?: $rootPath,
                'path' => $rootPath
            ]);
        }

        return $breadcrumbs;
    }

    /**
     * Search for files in directory
     *
     * @param string $path Directory to search in
     * @param string $query Search query
     * @param bool $recursive Whether to search recursively
     * @param int $maxResults Maximum number of results
     * @return array Array of FileInfo objects matching the query
     */
    public function searchFiles(string $path, string $query, bool $recursive = false, int $maxResults = 100): array
    {
        if (!$this->isDirectory($path) || empty(trim($query))) {
            return [];
        }

        $results = [];
        $query = strtolower(trim($query));

        try {
            $files = $this->listDirectory($path, true, 'name', 'asc');

            foreach ($files as $file) {
                if (count($results) >= $maxResults) {
                    break;
                }

                // Check if filename matches query
                if (str_contains(strtolower($file->name), $query)) {
                    $results[] = $file;
                }

                // Search recursively in subdirectories
                if ($recursive && $file->isDirectory()) {
                    $subResults = $this->searchFiles($file->path, $query, true, $maxResults - count($results));
                    $results = array_merge($results, $subResults);
                }
            }
        } catch (Exception $e) {
            // Return partial results if error occurs
        }

        return $results;
    }

    /**
     * Get file system statistics for a path
     *
     * @param string $path
     * @return array Statistics array
     */
    public function getPathStats(string $path): array
    {
        $stats = [
            'exists' => $this->exists($path),
            'isDirectory' => $this->isDirectory($path),
            'isFile' => $this->isFile($path),
            'isReadable' => $this->isReadable($path),
            'isWritable' => $this->isWritable($path),
            'size' => 0,
            'itemCount' => ['files' => 0, 'directories' => 0]
        ];

        if (!$stats['exists']) {
            return $stats;
        }

        try {
            if ($stats['isFile']) {
                $fileInfo = $this->getFileInfo($path);
                $stats['size'] = $fileInfo->size;
            } elseif ($stats['isDirectory']) {
                $stats['itemCount'] = $this->countDirectoryItems($path, false);
            }
        } catch (Exception $e) {
            // Stats remain at default values if error occurs
        }

        return $stats;
    }

    /**
     * Create a new folder
     *
     * @param string $parentPath Parent directory path
     * @param string $folderName Name of the folder to create
     * @return bool Success status
     * @throws InvalidArgumentException If parent path is invalid
     * @throws Exception If folder cannot be created
     */
    public function createFolder(string $parentPath, string $folderName): bool
    {
        if (!$this->isDirectory($parentPath)) {
            throw new InvalidArgumentException("Parent path is not a valid directory: {$parentPath}");
        }

        if (!$this->isWritable($parentPath)) {
            throw new Exception("Parent directory is not writable: {$parentPath}");
        }

        // Sanitize folder name
        $folderName = $this->sanitizeFileName($folderName);
        if (empty($folderName)) {
            throw new InvalidArgumentException("Invalid folder name");
        }

        $fullPath = $parentPath . DIRECTORY_SEPARATOR . $folderName;

        if ($this->exists($fullPath)) {
            throw new Exception("Folder already exists: {$folderName}");
        }

        try {
            $result = mkdir($fullPath, 0755, false);
            if (!$result) {
                throw new Exception("Failed to create folder");
            }
            return true;
        } catch (Exception $e) {
            throw new Exception("Cannot create folder '{$folderName}': " . $e->getMessage());
        }
    }

    /**
     * Create a new file
     *
     * @param string $parentPath Parent directory path
     * @param string $fileName Name of the file to create
     * @param string $fileType File type/extension
     * @return bool Success status
     * @throws InvalidArgumentException If parent path is invalid
     * @throws Exception If file cannot be created
     */
    public function createFile(string $parentPath, string $fileName, string $fileType = 'txt'): bool
    {
        if (!$this->isDirectory($parentPath)) {
            throw new InvalidArgumentException("Parent path is not a valid directory: {$parentPath}");
        }

        if (!$this->isWritable($parentPath)) {
            throw new Exception("Parent directory is not writable: {$parentPath}");
        }

        // Sanitize file name and add extension if needed
        $fileName = $this->sanitizeFileName($fileName);
        if (empty($fileName)) {
            throw new InvalidArgumentException("Invalid file name");
        }

        // Add extension if not present
        if (!str_contains($fileName, '.')) {
            $fileName .= '.' . $fileType;
        }

        $fullPath = $parentPath . DIRECTORY_SEPARATOR . $fileName;

        if ($this->exists($fullPath)) {
            throw new Exception("File already exists: {$fileName}");
        }

        try {
            $content = $this->getFileTemplate($fileType);
            $result = file_put_contents($fullPath, $content);
            if ($result === false) {
                throw new Exception("Failed to create file");
            }
            return true;
        } catch (Exception $e) {
            throw new Exception("Cannot create file '{$fileName}': " . $e->getMessage());
        }
    }

    /**
     * Upload multiple files to a directory
     *
     * @param string $targetPath Target directory path
     * @param array $files Array of uploaded files
     * @return array Array of results for each file
     */
    public function uploadFiles(string $targetPath, array $files): array
    {
        if (!$this->isDirectory($targetPath)) {
            throw new InvalidArgumentException("Target path is not a valid directory: {$targetPath}");
        }

        if (!$this->isWritable($targetPath)) {
            throw new Exception("Target directory is not writable: {$targetPath}");
        }

        $results = [];

        foreach ($files as $file) {
            $result = [
                'name' => $file->getClientOriginalName(),
                'success' => false,
                'message' => '',
                'path' => null
            ];

            try {
                $fileName = $this->sanitizeFileName($file->getClientOriginalName());
                if (empty($fileName)) {
                    throw new Exception("Invalid file name");
                }

                $targetFilePath = $targetPath . DIRECTORY_SEPARATOR . $fileName;

                // Check if file already exists
                if ($this->exists($targetFilePath)) {
                    // Generate unique name
                    $fileName = $this->generateUniqueFileName($targetPath, $fileName);
                    $targetFilePath = $targetPath . DIRECTORY_SEPARATOR . $fileName;
                }

                // Move uploaded file
                $file->move($targetPath, $fileName);

                $result['success'] = true;
                $result['message'] = 'File uploaded successfully';
                $result['path'] = $targetFilePath;

            } catch (Exception $e) {
                $result['message'] = $e->getMessage();
            }

            $results[] = $result;
        }

        return $results;
    }

    /**
     * Move files or folders to a new location
     *
     * @param array $filePaths Array of file/folder paths to move
     * @param string $targetPath Target directory path
     * @return array Array of results for each item
     */
    public function moveFiles(array $filePaths, string $targetPath): array
    {
        if (!$this->isDirectory($targetPath)) {
            throw new InvalidArgumentException("Target path is not a valid directory: {$targetPath}");
        }

        if (!$this->isWritable($targetPath)) {
            throw new Exception("Target directory is not writable: {$targetPath}");
        }

        $results = [];

        foreach ($filePaths as $filePath) {
            $result = [
                'path' => $filePath,
                'name' => basename($filePath),
                'success' => false,
                'message' => ''
            ];

            try {
                if (!$this->exists($filePath)) {
                    throw new Exception("Source path does not exist");
                }

                $fileName = basename($filePath);
                $targetFilePath = $targetPath . DIRECTORY_SEPARATOR . $fileName;

                // Check if target already exists
                if ($this->exists($targetFilePath)) {
                    throw new Exception("Target already exists: {$fileName}");
                }

                // Move the file/folder
                $moveResult = rename($filePath, $targetFilePath);
                if (!$moveResult) {
                    throw new Exception("Failed to move item");
                }

                $result['success'] = true;
                $result['message'] = 'Item moved successfully';

            } catch (Exception $e) {
                $result['message'] = $e->getMessage();
            }

            $results[] = $result;
        }

        return $results;
    }

    /**
     * Delete files or folders
     *
     * @param array $filePaths Array of file/folder paths to delete
     * @return array Array of results for each item
     */
    public function deleteFiles(array $filePaths): array
    {
        $results = [];

        foreach ($filePaths as $filePath) {
            $result = [
                'path' => $filePath,
                'name' => basename($filePath),
                'success' => false,
                'message' => ''
            ];

            try {
                if (!$this->exists($filePath)) {
                    throw new Exception("Path does not exist");
                }

                if ($this->isDirectory($filePath)) {
                    $deleteResult = $this->deleteDirectory($filePath);
                } else {
                    $deleteResult = unlink($filePath);
                }

                if (!$deleteResult) {
                    throw new Exception("Failed to delete item");
                }

                $result['success'] = true;
                $result['message'] = 'Item deleted successfully';

            } catch (Exception $e) {
                $result['message'] = $e->getMessage();
            }

            $results[] = $result;
        }

        return $results;
    }

    /**
     * Recursively delete a directory and its contents
     *
     * @param string $dirPath Directory path to delete
     * @return bool Success status
     */
    private function deleteDirectory(string $dirPath): bool
    {
        if (!$this->isDirectory($dirPath)) {
            return false;
        }

        try {
            $files = $this->listDirectory($dirPath, true, 'name', 'asc');

            foreach ($files as $file) {
                if ($file->isDirectory()) {
                    $this->deleteDirectory($file->path);
                } else {
                    unlink($file->path);
                }
            }

            return rmdir($dirPath);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Sanitize a file or folder name
     *
     * @param string $name
     * @return string
     */
    private function sanitizeFileName(string $name): string
    {
        // Remove or replace invalid characters
        $name = preg_replace('/[\/\\\\:*?"<>|]/', '', $name);
        $name = trim($name);
        
        // Remove leading dots (hidden files)
        $name = ltrim($name, '.');
        
        return $name;
    }

    /**
     * Generate a unique file name if the original already exists
     *
     * @param string $directory
     * @param string $fileName
     * @return string
     */
    private function generateUniqueFileName(string $directory, string $fileName): string
    {
        $pathInfo = pathinfo($fileName);
        $baseName = $pathInfo['filename'];
        $extension = isset($pathInfo['extension']) ? '.' . $pathInfo['extension'] : '';
        
        $counter = 1;
        $newFileName = $fileName;
        
        while ($this->exists($directory . DIRECTORY_SEPARATOR . $newFileName)) {
            $newFileName = $baseName . '_' . $counter . $extension;
            $counter++;
        }
        
        return $newFileName;
    }

    /**
     * Get file template content based on file type
     *
     * @param string $fileType
     * @return string
     */
    private function getFileTemplate(string $fileType): string
    {
        return match ($fileType) {
            'txt' => '',
            'md' => "# New Document\n\nContent goes here...\n",
            'json' => "{\n    \n}\n",
            'xml' => "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<root>\n    \n</root>\n",
            'csv' => "Column1,Column2,Column3\n",
            default => ''
        };
    }
}