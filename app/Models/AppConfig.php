<?php

namespace App\Models;

use JsonSerializable;

/**
 * AppConfig data model representing application configuration settings
 * 
 * This class manages all application settings including default path,
 * view preferences, recent paths, and display options.
 */
class AppConfig implements JsonSerializable
{
    public string $defaultPath;
    public string $viewMode; // 'list' or 'grid'
    public array $recentPaths;
    public bool $showHiddenFiles;

    // Additional configuration properties
    public int $maxRecentPaths;
    public bool $autoRefresh;
    public int $refreshInterval; // in seconds
    public string $sortBy; // 'name', 'size', 'modified', 'type'
    public string $sortOrder; // 'asc' or 'desc'

    /**
     * Create a new AppConfig instance
     *
     * @param string $defaultPath The default NAS path
     * @param string $viewMode The view mode ('list' or 'grid')
     * @param array $recentPaths Array of recently accessed paths
     * @param bool $showHiddenFiles Whether to show hidden files
     * @param int $maxRecentPaths Maximum number of recent paths to keep
     * @param bool $autoRefresh Whether to auto-refresh directory contents
     * @param int $refreshInterval Auto-refresh interval in seconds
     * @param string $sortBy Default sort field
     * @param string $sortOrder Default sort order
     */
    public function __construct(
        string $defaultPath = '',
        string $viewMode = 'list',
        array $recentPaths = [],
        bool $showHiddenFiles = false,
        int $maxRecentPaths = 10,
        bool $autoRefresh = false,
        int $refreshInterval = 30,
        string $sortBy = 'name',
        string $sortOrder = 'asc'
    ) {
        $this->defaultPath = $defaultPath;
        $this->viewMode = $this->validateViewMode($viewMode);
        $this->recentPaths = $recentPaths;
        $this->showHiddenFiles = $showHiddenFiles;
        $this->maxRecentPaths = max(1, $maxRecentPaths);
        $this->autoRefresh = $autoRefresh;
        $this->refreshInterval = max(5, $refreshInterval);
        $this->sortBy = $this->validateSortBy($sortBy);
        $this->sortOrder = $this->validateSortOrder($sortOrder);
    }

    /**
     * Create default configuration
     *
     * @return self
     */
    public static function createDefault(): self
    {
        return new self();
    }

    /**
     * Create configuration from array data
     *
     * @param array $data Configuration data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['defaultPath'] ?? '',
            $data['viewMode'] ?? 'list',
            $data['recentPaths'] ?? [],
            $data['showHiddenFiles'] ?? false,
            $data['maxRecentPaths'] ?? 10,
            $data['autoRefresh'] ?? false,
            $data['refreshInterval'] ?? 30,
            $data['sortBy'] ?? 'name',
            $data['sortOrder'] ?? 'asc'
        );
    }

    /**
     * Validate view mode
     *
     * @param string $viewMode
     * @return string
     */
    private function validateViewMode(string $viewMode): string
    {
        $validModes = ['list', 'grid'];
        return in_array($viewMode, $validModes) ? $viewMode : 'list';
    }

    /**
     * Validate sort field
     *
     * @param string $sortBy
     * @return string
     */
    private function validateSortBy(string $sortBy): string
    {
        $validFields = ['name', 'size', 'modified', 'type'];
        return in_array($sortBy, $validFields) ? $sortBy : 'name';
    }

    /**
     * Validate sort order
     *
     * @param string $sortOrder
     * @return string
     */
    private function validateSortOrder(string $sortOrder): string
    {
        $validOrders = ['asc', 'desc'];
        return in_array($sortOrder, $validOrders) ? $sortOrder : 'asc';
    }

    /**
     * Set the default path
     *
     * @param string $path
     * @return self
     */
    public function setDefaultPath(string $path): self
    {
        $this->defaultPath = $path;
        return $this;
    }

    /**
     * Get the default path
     *
     * @return string
     */
    public function getDefaultPath(): string
    {
        return $this->defaultPath;
    }

    /**
     * Check if default path is configured
     *
     * @return bool
     */
    public function hasDefaultPath(): bool
    {
        return !empty($this->defaultPath);
    }

    /**
     * Set view mode
     *
     * @param string $mode 'list' or 'grid'
     * @return self
     */
    public function setViewMode(string $mode): self
    {
        $this->viewMode = $this->validateViewMode($mode);
        return $this;
    }

    /**
     * Get view mode
     *
     * @return string
     */
    public function getViewMode(): string
    {
        return $this->viewMode;
    }

    /**
     * Check if view mode is list
     *
     * @return bool
     */
    public function isListView(): bool
    {
        return $this->viewMode === 'list';
    }

    /**
     * Check if view mode is grid
     *
     * @return bool
     */
    public function isGridView(): bool
    {
        return $this->viewMode === 'grid';
    }

    /**
     * Add a path to recent paths
     *
     * @param string $path
     * @return self
     */
    public function addRecentPath(string $path): self
    {
        // Remove path if it already exists
        $this->recentPaths = array_filter($this->recentPaths, fn($p) => $p !== $path);
        
        // Add to beginning of array
        array_unshift($this->recentPaths, $path);
        
        // Limit to max recent paths
        $this->recentPaths = array_slice($this->recentPaths, 0, $this->maxRecentPaths);
        
        return $this;
    }

    /**
     * Remove a path from recent paths
     *
     * @param string $path
     * @return self
     */
    public function removeRecentPath(string $path): self
    {
        $this->recentPaths = array_filter($this->recentPaths, fn($p) => $p !== $path);
        $this->recentPaths = array_values($this->recentPaths); // Re-index array
        return $this;
    }

    /**
     * Clear all recent paths
     *
     * @return self
     */
    public function clearRecentPaths(): self
    {
        $this->recentPaths = [];
        return $this;
    }

    /**
     * Get recent paths
     *
     * @return array
     */
    public function getRecentPaths(): array
    {
        return $this->recentPaths;
    }

    /**
     * Check if there are recent paths
     *
     * @return bool
     */
    public function hasRecentPaths(): bool
    {
        return !empty($this->recentPaths);
    }

    /**
     * Set whether to show hidden files
     *
     * @param bool $show
     * @return self
     */
    public function setShowHiddenFiles(bool $show): self
    {
        $this->showHiddenFiles = $show;
        return $this;
    }

    /**
     * Check if hidden files should be shown
     *
     * @return bool
     */
    public function shouldShowHiddenFiles(): bool
    {
        return $this->showHiddenFiles;
    }

    /**
     * Set sorting preferences
     *
     * @param string $sortBy
     * @param string $sortOrder
     * @return self
     */
    public function setSorting(string $sortBy, string $sortOrder = 'asc'): self
    {
        $this->sortBy = $this->validateSortBy($sortBy);
        $this->sortOrder = $this->validateSortOrder($sortOrder);
        return $this;
    }

    /**
     * Get sorting field
     *
     * @return string
     */
    public function getSortBy(): string
    {
        return $this->sortBy;
    }

    /**
     * Get sorting order
     *
     * @return string
     */
    public function getSortOrder(): string
    {
        return $this->sortOrder;
    }

    /**
     * Check if sorting is ascending
     *
     * @return bool
     */
    public function isSortAscending(): bool
    {
        return $this->sortOrder === 'asc';
    }

    /**
     * Set auto-refresh settings
     *
     * @param bool $enabled
     * @param int $interval
     * @return self
     */
    public function setAutoRefresh(bool $enabled, int $interval = 30): self
    {
        $this->autoRefresh = $enabled;
        $this->refreshInterval = max(5, $interval);
        return $this;
    }

    /**
     * Check if auto-refresh is enabled
     *
     * @return bool
     */
    public function isAutoRefreshEnabled(): bool
    {
        return $this->autoRefresh;
    }

    /**
     * Get refresh interval
     *
     * @return int
     */
    public function getRefreshInterval(): int
    {
        return $this->refreshInterval;
    }

    /**
     * Convert to array for JSON serialization
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'defaultPath' => $this->defaultPath,
            'viewMode' => $this->viewMode,
            'recentPaths' => $this->recentPaths,
            'showHiddenFiles' => $this->showHiddenFiles,
            'maxRecentPaths' => $this->maxRecentPaths,
            'autoRefresh' => $this->autoRefresh,
            'refreshInterval' => $this->refreshInterval,
            'sortBy' => $this->sortBy,
            'sortOrder' => $this->sortOrder,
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
     * Merge with another configuration
     *
     * @param AppConfig $other
     * @return self
     */
    public function merge(AppConfig $other): self
    {
        return new self(
            $other->defaultPath ?: $this->defaultPath,
            $other->viewMode ?: $this->viewMode,
            array_merge($this->recentPaths, $other->recentPaths),
            $other->showHiddenFiles ?? $this->showHiddenFiles,
            $other->maxRecentPaths ?: $this->maxRecentPaths,
            $other->autoRefresh ?? $this->autoRefresh,
            $other->refreshInterval ?: $this->refreshInterval,
            $other->sortBy ?: $this->sortBy,
            $other->sortOrder ?: $this->sortOrder
        );
    }

    /**
     * Reset to default values
     *
     * @return self
     */
    public function reset(): self
    {
        return self::createDefault();
    }

    /**
     * Validate the configuration
     *
     * @return array Array of validation errors (empty if valid)
     */
    public function validate(): array
    {
        $errors = [];

        if (!empty($this->defaultPath) && !is_dir($this->defaultPath)) {
            $errors[] = 'Default path does not exist or is not accessible';
        }

        if ($this->maxRecentPaths < 1) {
            $errors[] = 'Maximum recent paths must be at least 1';
        }

        if ($this->refreshInterval < 5) {
            $errors[] = 'Refresh interval must be at least 5 seconds';
        }

        return $errors;
    }

    /**
     * Check if configuration is valid
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return empty($this->validate());
    }

    /**
     * String representation
     *
     * @return string
     */
    public function __toString(): string
    {
        return sprintf(
            'AppConfig(path: %s, view: %s, recent: %d, hidden: %s)',
            $this->defaultPath ?: 'not set',
            $this->viewMode,
            count($this->recentPaths),
            $this->showHiddenFiles ? 'yes' : 'no'
        );
    }
}