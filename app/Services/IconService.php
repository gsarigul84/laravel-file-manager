<?php

namespace App\Services;

/**
 * Icon Service for file type to icon mapping
 * 
 * This service provides functionality for determining appropriate icons
 * for files and folders based on file extensions and types.
 */
class IconService
{
    /**
     * Icon mappings for different file types
     */
    private const ICON_MAPPINGS = [
        // Document files
        'pdf' => 'pdf',
        'doc' => 'word',
        'docx' => 'word',
        'txt' => 'text',
        'rtf' => 'text',
        'odt' => 'text',
        'pages' => 'text',
        
        // Spreadsheet files
        'xls' => 'excel',
        'xlsx' => 'excel',
        'csv' => 'excel',
        'ods' => 'excel',
        'numbers' => 'excel',
        
        // Presentation files
        'ppt' => 'powerpoint',
        'pptx' => 'powerpoint',
        'odp' => 'powerpoint',
        'key' => 'powerpoint',
        
        // Image files
        'jpg' => 'image',
        'jpeg' => 'image',
        'png' => 'image',
        'gif' => 'image',
        'bmp' => 'image',
        'svg' => 'image',
        'webp' => 'image',
        'tiff' => 'image',
        'tif' => 'image',
        'ico' => 'image',
        'raw' => 'image',
        'cr2' => 'image',
        'nef' => 'image',
        'arw' => 'image',
        
        // Archive files
        'zip' => 'archive',
        'rar' => 'archive',
        '7z' => 'archive',
        'tar' => 'archive',
        'gz' => 'archive',
        'bz2' => 'archive',
        'xz' => 'archive',
        'dmg' => 'archive',
        'iso' => 'archive',
        
        // Video files
        'mp4' => 'video',
        'avi' => 'video',
        'mkv' => 'video',
        'mov' => 'video',
        'wmv' => 'video',
        'flv' => 'video',
        'webm' => 'video',
        'm4v' => 'video',
        'mpg' => 'video',
        'mpeg' => 'video',
        '3gp' => 'video',
        
        // Audio files
        'mp3' => 'audio',
        'wav' => 'audio',
        'flac' => 'audio',
        'aac' => 'audio',
        'ogg' => 'audio',
        'm4a' => 'audio',
        'wma' => 'audio',
        'opus' => 'audio',
        
        // Code files
        'php' => 'code',
        'js' => 'code',
        'html' => 'code',
        'css' => 'code',
        'py' => 'code',
        'java' => 'code',
        'cpp' => 'code',
        'c' => 'code',
        'h' => 'code',
        'json' => 'code',
        'xml' => 'code',
        'yaml' => 'code',
        'yml' => 'code',
        'sql' => 'code',
        'sh' => 'code',
        'bat' => 'code',
        'ps1' => 'code',
        
        // Font files
        'ttf' => 'font',
        'otf' => 'font',
        'woff' => 'font',
        'woff2' => 'font',
        'eot' => 'font',
        
        // Database files
        'db' => 'database',
        'sqlite' => 'database',
        'mdb' => 'database',
        'accdb' => 'database',
        
        // Configuration files
        'ini' => 'config',
        'conf' => 'config',
        'cfg' => 'config',
        'properties' => 'config',
        'env' => 'config',
        
        // Executable files
        'exe' => 'executable',
        'msi' => 'executable',
        'deb' => 'executable',
        'rpm' => 'executable',
        'dmg' => 'executable',
        'app' => 'executable',
        'appimage' => 'executable',
    ];

    /**
     * File type categories for grouping
     */
    private const FILE_CATEGORIES = [
        'document' => ['pdf', 'word', 'text'],
        'spreadsheet' => ['excel'],
        'presentation' => ['powerpoint'],
        'image' => ['image'],
        'archive' => ['archive'],
        'video' => ['video'],
        'audio' => ['audio'],
        'code' => ['code'],
        'font' => ['font'],
        'database' => ['database'],
        'config' => ['config'],
        'executable' => ['executable'],
    ];

    /**
     * CSS classes for different icon types (for web display)
     */
    private const ICON_CSS_CLASSES = [
        'folder' => 'fas fa-folder text-blue-500',
        'pdf' => 'fas fa-file-pdf text-red-500',
        'word' => 'fas fa-file-word text-blue-600',
        'excel' => 'fas fa-file-excel text-green-600',
        'powerpoint' => 'fas fa-file-powerpoint text-orange-500',
        'text' => 'fas fa-file-alt text-gray-600',
        'image' => 'fas fa-file-image text-purple-500',
        'archive' => 'fas fa-file-archive text-yellow-600',
        'video' => 'fas fa-file-video text-red-600',
        'audio' => 'fas fa-file-audio text-green-500',
        'code' => 'fas fa-file-code text-blue-500',
        'font' => 'fas fa-font text-gray-700',
        'database' => 'fas fa-database text-blue-700',
        'config' => 'fas fa-cog text-gray-500',
        'executable' => 'fas fa-cogs text-red-700',
        'file' => 'fas fa-file text-gray-400',
    ];

    /**
     * Unicode symbols for different file types (for terminal/text display)
     */
    private const ICON_UNICODE_SYMBOLS = [
        'folder' => '📁',
        'pdf' => '📄',
        'word' => '📝',
        'excel' => '📊',
        'powerpoint' => '📽️',
        'text' => '📄',
        'image' => '🖼️',
        'archive' => '🗜️',
        'video' => '🎬',
        'audio' => '🎵',
        'code' => '💻',
        'font' => '🔤',
        'database' => '🗄️',
        'config' => '⚙️',
        'executable' => '⚡',
        'file' => '📄',
    ];

    /**
     * Get icon type for a file based on its filename
     *
     * @param string $filename The filename to analyze
     * @return string The icon type
     */
    public function getIconForFile(string $filename): string
    {
        $extension = $this->getFileExtension($filename);
        return $this->getIconTypeFromExtension($extension);
    }

    /**
     * Get icon type for a folder
     *
     * @return string The folder icon type
     */
    public function getIconForFolder(): string
    {
        return 'folder';
    }

    /**
     * Get file type from extension
     *
     * @param string $extension The file extension
     * @return string The icon type
     */
    public function getFileTypeFromExtension(string $extension): string
    {
        return $this->getIconTypeFromExtension($extension);
    }

    /**
     * Get icon type from file extension
     *
     * @param string $extension The file extension (without dot)
     * @return string The icon type
     */
    private function getIconTypeFromExtension(string $extension): string
    {
        $extension = strtolower(trim($extension));
        
        if (empty($extension)) {
            return 'file';
        }

        return self::ICON_MAPPINGS[$extension] ?? 'file';
    }

    /**
     * Extract file extension from filename
     *
     * @param string $filename The filename
     * @return string The file extension (without dot)
     */
    private function getFileExtension(string $filename): string
    {
        $pathInfo = pathinfo($filename);
        return strtolower($pathInfo['extension'] ?? '');
    }

    /**
     * Get CSS class for an icon type
     *
     * @param string $iconType The icon type
     * @return string The CSS class
     */
    public function getIconCssClass(string $iconType): string
    {
        return self::ICON_CSS_CLASSES[$iconType] ?? self::ICON_CSS_CLASSES['file'];
    }

    /**
     * Get Unicode symbol for an icon type
     *
     * @param string $iconType The icon type
     * @return string The Unicode symbol
     */
    public function getIconUnicodeSymbol(string $iconType): string
    {
        return self::ICON_UNICODE_SYMBOLS[$iconType] ?? self::ICON_UNICODE_SYMBOLS['file'];
    }

    /**
     * Get file category from icon type
     *
     * @param string $iconType The icon type
     * @return string The file category
     */
    public function getFileCategory(string $iconType): string
    {
        foreach (self::FILE_CATEGORIES as $category => $types) {
            if (in_array($iconType, $types)) {
                return $category;
            }
        }
        return 'other';
    }

    /**
     * Check if a file type is an image
     *
     * @param string $filename The filename
     * @return bool True if the file is an image
     */
    public function isImage(string $filename): bool
    {
        return $this->getIconForFile($filename) === 'image';
    }

    /**
     * Check if a file type is a document
     *
     * @param string $filename The filename
     * @return bool True if the file is a document
     */
    public function isDocument(string $filename): bool
    {
        $iconType = $this->getIconForFile($filename);
        return in_array($iconType, ['pdf', 'word', 'text', 'excel', 'powerpoint']);
    }

    /**
     * Check if a file type is media (audio or video)
     *
     * @param string $filename The filename
     * @return bool True if the file is media
     */
    public function isMedia(string $filename): bool
    {
        $iconType = $this->getIconForFile($filename);
        return in_array($iconType, ['audio', 'video']);
    }

    /**
     * Check if a file type is an archive
     *
     * @param string $filename The filename
     * @return bool True if the file is an archive
     */
    public function isArchive(string $filename): bool
    {
        return $this->getIconForFile($filename) === 'archive';
    }

    /**
     * Check if a file type is executable
     *
     * @param string $filename The filename
     * @return bool True if the file is executable
     */
    public function isExecutable(string $filename): bool
    {
        return $this->getIconForFile($filename) === 'executable';
    }

    /**
     * Get all supported file extensions
     *
     * @return array Array of supported extensions
     */
    public function getSupportedExtensions(): array
    {
        return array_keys(self::ICON_MAPPINGS);
    }

    /**
     * Get all available icon types
     *
     * @return array Array of icon types
     */
    public function getAvailableIconTypes(): array
    {
        return array_unique(array_values(self::ICON_MAPPINGS));
    }

    /**
     * Get extensions for a specific icon type
     *
     * @param string $iconType The icon type
     * @return array Array of extensions for this icon type
     */
    public function getExtensionsForIconType(string $iconType): array
    {
        return array_keys(self::ICON_MAPPINGS, $iconType);
    }

    /**
     * Get file type statistics for an array of filenames
     *
     * @param array $filenames Array of filenames
     * @return array Statistics array with counts per file type
     */
    public function getFileTypeStatistics(array $filenames): array
    {
        $stats = [];
        
        foreach ($filenames as $filename) {
            $iconType = $this->getIconForFile($filename);
            $stats[$iconType] = ($stats[$iconType] ?? 0) + 1;
        }
        
        // Sort by count descending
        arsort($stats);
        
        return $stats;
    }

    /**
     * Get icon information for a file
     *
     * @param string $filename The filename
     * @param bool $isDirectory Whether this is a directory
     * @return array Complete icon information
     */
    public function getIconInfo(string $filename, bool $isDirectory = false): array
    {
        if ($isDirectory) {
            $iconType = 'folder';
        } else {
            $iconType = $this->getIconForFile($filename);
        }

        return [
            'type' => $iconType,
            'category' => $this->getFileCategory($iconType),
            'cssClass' => $this->getIconCssClass($iconType),
            'unicodeSymbol' => $this->getIconUnicodeSymbol($iconType),
            'extension' => $isDirectory ? '' : $this->getFileExtension($filename),
            'isImage' => !$isDirectory && $this->isImage($filename),
            'isDocument' => !$isDirectory && $this->isDocument($filename),
            'isMedia' => !$isDirectory && $this->isMedia($filename),
            'isArchive' => !$isDirectory && $this->isArchive($filename),
            'isExecutable' => !$isDirectory && $this->isExecutable($filename),
        ];
    }

    /**
     * Filter files by type
     *
     * @param array $filenames Array of filenames
     * @param string $filterType The type to filter by ('image', 'document', 'media', etc.)
     * @return array Filtered array of filenames
     */
    public function filterFilesByType(array $filenames, string $filterType): array
    {
        return array_filter($filenames, function ($filename) use ($filterType) {
            return match ($filterType) {
                'image' => $this->isImage($filename),
                'document' => $this->isDocument($filename),
                'media' => $this->isMedia($filename),
                'archive' => $this->isArchive($filename),
                'executable' => $this->isExecutable($filename),
                default => true
            };
        });
    }

    /**
     * Get MIME type suggestion based on file extension
     *
     * @param string $filename The filename
     * @return string|null Suggested MIME type
     */
    public function getSuggestedMimeType(string $filename): ?string
    {
        $extension = $this->getFileExtension($filename);
        
        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            
            // Documents
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'txt' => 'text/plain',
            
            // Archives
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            '7z' => 'application/x-7z-compressed',
            'tar' => 'application/x-tar',
            'gz' => 'application/gzip',
            
            // Audio
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'flac' => 'audio/flac',
            
            // Video
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'mkv' => 'video/x-matroska',
            'webm' => 'video/webm',
            
            // Code
            'html' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'xml' => 'application/xml',
        ];

        return $mimeTypes[$extension] ?? null;
    }
}