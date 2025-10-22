<?php

namespace App\Models;

use DateTime;
use JsonSerializable;

/**
 * FileInfo data model representing file and directory information
 * 
 * This class encapsulates all metadata about files and directories
 * including name, path, type, size, modification date, extension, and icon type.
 */
class FileInfo implements JsonSerializable
{
    public string $name;
    public string $path;
    public string $type; // 'file' or 'directory'
    public int $size;
    public DateTime $modified;
    public string $extension;
    public string $iconType;
    public bool $selected = false;

    /**
     * Create a new FileInfo instance
     *
     * @param string $name The file or directory name
     * @param string $path The full path to the file or directory
     * @param string $type The type ('file' or 'directory')
     * @param int $size The size in bytes (0 for directories)
     * @param DateTime $modified The last modification date
     * @param string $extension The file extension (empty for directories)
     * @param string $iconType The icon type identifier
     */
    public function __construct(
        string $name,
        string $path,
        string $type,
        int $size,
        DateTime $modified,
        string $extension = '',
        string $iconType = 'file'
    ) {
        $this->name = $name;
        $this->path = $path;
        $this->type = $type;
        $this->size = $size;
        $this->modified = $modified;
        $this->extension = $extension;
        $this->iconType = $iconType;
    }

    /**
     * Create FileInfo from file system path
     *
     * @param string $filePath The file system path
     * @return self
     * @throws \InvalidArgumentException If path doesn't exist
     */
    public static function fromPath(string $filePath): self
    {
        if (!file_exists($filePath)) {
            throw new \InvalidArgumentException("Path does not exist: {$filePath}");
        }

        $name = basename($filePath);
        $isDirectory = is_dir($filePath);
        $type = $isDirectory ? 'directory' : 'file';
        $size = $isDirectory ? 0 : filesize($filePath);
        $modified = new DateTime('@' . filemtime($filePath));
        
        // Extract extension for files
        $extension = '';
        $iconType = 'folder';
        
        if (!$isDirectory) {
            $pathInfo = pathinfo($filePath);
            $extension = strtolower($pathInfo['extension'] ?? '');
            
            // Use IconService for consistent icon type determination
            $iconService = new \App\Services\IconService();
            $iconType = $iconService->getFileTypeFromExtension($extension);
        }

        return new self($name, $filePath, $type, $size, $modified, $extension, $iconType);
    }

    /**
     * Determine icon type based on file extension
     *
     * @param string $extension The file extension
     * @return string The icon type
     */
    private static function determineIconType(string $extension): string
    {
        $iconMap = [
            // Documents
            'pdf' => 'pdf',
            'doc' => 'word',
            'docx' => 'word',
            'txt' => 'text',
            'rtf' => 'text',
            
            // Spreadsheets
            'xls' => 'excel',
            'xlsx' => 'excel',
            'csv' => 'excel',
            
            // Presentations
            'ppt' => 'powerpoint',
            'pptx' => 'powerpoint',
            
            // Images
            'jpg' => 'image',
            'jpeg' => 'image',
            'png' => 'image',
            'gif' => 'image',
            'bmp' => 'image',
            'svg' => 'image',
            'webp' => 'image',
            
            // Archives
            'zip' => 'archive',
            'rar' => 'archive',
            '7z' => 'archive',
            'tar' => 'archive',
            'gz' => 'archive',
            
            // Videos
            'mp4' => 'video',
            'avi' => 'video',
            'mkv' => 'video',
            'mov' => 'video',
            'wmv' => 'video',
            'flv' => 'video',
            
            // Audio
            'mp3' => 'audio',
            'wav' => 'audio',
            'flac' => 'audio',
            'aac' => 'audio',
            'ogg' => 'audio',
        ];

        return $iconMap[$extension] ?? 'file';
    }

    /**
     * Check if this is a directory
     *
     * @return bool
     */
    public function isDirectory(): bool
    {
        return $this->type === 'directory';
    }

    /**
     * Check if this is a file
     *
     * @return bool
     */
    public function isFile(): bool
    {
        return $this->type === 'file';
    }

    /**
     * Get formatted file size
     *
     * @return string Human-readable file size
     */
    public function getFormattedSize(): string
    {
        if ($this->isDirectory()) {
            return '-';
        }

        $bytes = $this->size;
        if ($bytes === 0) {
            return '0 Bytes';
        }

        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes) / log($k));

        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    /**
     * Get formatted modification date
     *
     * @return string Formatted date string
     */
    public function getFormattedDate(): string
    {
        return $this->modified->format('Y-m-d H:i:s');
    }

    /**
     * Get the parent directory path
     *
     * @return string
     */
    public function getParentPath(): string
    {
        return dirname($this->path);
    }

    /**
     * Check if file has a specific extension
     *
     * @param string $extension
     * @return bool
     */
    public function hasExtension(string $extension): bool
    {
        return strtolower($this->extension) === strtolower($extension);
    }

    /**
     * Convert to array for JSON serialization
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'path' => $this->path,
            'type' => $this->type,
            'size' => $this->size,
            'modified' => $this->modified->format('c'), // ISO 8601 format
            'extension' => $this->extension,
            'iconType' => $this->iconType,
            'formattedSize' => $this->getFormattedSize(),
            'formattedDate' => $this->getFormattedDate(),
            'isDirectory' => $this->isDirectory(),
            'isFile' => $this->isFile(),
            'selected' => false,
        ];
    }

    /**
     * JSON serialization
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * Create from array data
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['path'],
            $data['type'],
            $data['size'],
            new DateTime($data['modified']),
            $data['extension'] ?? '',
            $data['iconType'] ?? 'file'
        );
    }

    /**
     * String representation
     *
     * @return string
     */
    public function __toString(): string
    {
        return sprintf(
            '%s (%s) - %s - %s',
            $this->name,
            $this->type,
            $this->getFormattedSize(),
            $this->getFormattedDate()
        );
    }
}