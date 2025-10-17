<?php

namespace App\Services;

use App\Models\AppConfig;
use Exception;
use InvalidArgumentException;

/**
 * Configuration Service for managing application settings
 * 
 * This service handles persistence and retrieval of application configuration
 * using JSON files stored in the application data directory.
 */
class ConfigurationService
{
    private string $configPath;
    private string $configFile;
    private ?AppConfig $cachedConfig = null;

    /**
     * Create a new Configuration Service instance
     *
     * @param string|null $configPath Custom config directory path (optional)
     */
    public function __construct(?string $configPath = null)
    {
        $this->configPath = $configPath ?? $this->getDefaultConfigPath();
        $this->configFile = $this->configPath . DIRECTORY_SEPARATOR . 'app-config.json';
        
        // Ensure config directory exists
        $this->ensureConfigDirectoryExists();
    }

    /**
     * Get the default configuration directory path
     *
     * @return string
     */
    private function getDefaultConfigPath(): string
    {
        // Try to use Laravel's storage directory structure
        $baseDir = dirname(__DIR__, 2); // Go up from app/Services to project root
        $storagePath = $baseDir . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'config';
        
        // Check if we can use the Laravel storage directory
        if (is_dir(dirname($storagePath)) || mkdir(dirname($storagePath), 0755, true)) {
            return $storagePath;
        }
        
        // Fallback to system temp directory
        return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'synology-file-manager';
    }

    /**
     * Ensure the configuration directory exists
     *
     * @throws Exception If directory cannot be created
     */
    private function ensureConfigDirectoryExists(): void
    {
        if (!is_dir($this->configPath)) {
            if (!mkdir($this->configPath, 0755, true)) {
                throw new Exception("Cannot create configuration directory: {$this->configPath}");
            }
        }

        if (!is_writable($this->configPath)) {
            throw new Exception("Configuration directory is not writable: {$this->configPath}");
        }
    }

    /**
     * Load configuration from file
     *
     * @return AppConfig
     */
    public function load(): AppConfig
    {
        // Return cached config if available
        if ($this->cachedConfig !== null) {
            return $this->cachedConfig;
        }

        // Load from file if it exists
        if (file_exists($this->configFile)) {
            try {
                $jsonData = file_get_contents($this->configFile);
                if ($jsonData === false) {
                    throw new Exception("Cannot read configuration file");
                }

                $data = json_decode($jsonData, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new Exception("Invalid JSON in configuration file: " . json_last_error_msg());
                }

                $this->cachedConfig = AppConfig::fromArray($data);
            } catch (Exception $e) {
                // If config file is corrupted, create backup and use defaults
                $this->backupCorruptedConfig();
                $this->cachedConfig = AppConfig::createDefault();
            }
        } else {
            // Create default configuration
            $this->cachedConfig = AppConfig::createDefault();
        }

        return $this->cachedConfig;
    }

    /**
     * Save configuration to file
     *
     * @param AppConfig $config
     * @return bool
     * @throws Exception If save fails
     */
    public function save(AppConfig $config): bool
    {
        // Validate configuration before saving
        $errors = $config->validate();
        if (!empty($errors)) {
            throw new InvalidArgumentException("Configuration validation failed: " . implode(', ', $errors));
        }

        try {
            // Create backup of existing config
            $this->createBackup();

            // Convert config to JSON
            $jsonData = json_encode($config->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            if ($jsonData === false) {
                throw new Exception("Cannot encode configuration to JSON");
            }

            // Write to temporary file first
            $tempFile = $this->configFile . '.tmp';
            if (file_put_contents($tempFile, $jsonData, LOCK_EX) === false) {
                throw new Exception("Cannot write to temporary configuration file");
            }

            // Atomic move to final location
            if (!rename($tempFile, $this->configFile)) {
                unlink($tempFile);
                throw new Exception("Cannot move temporary configuration file to final location");
            }

            // Update cached config
            $this->cachedConfig = $config;

            return true;
        } catch (Exception $e) {
            // Clean up temporary file if it exists
            if (isset($tempFile) && file_exists($tempFile)) {
                unlink($tempFile);
            }
            throw $e;
        }
    }

    /**
     * Get the current default path
     *
     * @return string|null
     */
    public function getDefaultPath(): ?string
    {
        $config = $this->load();
        return $config->hasDefaultPath() ? $config->getDefaultPath() : null;
    }

    /**
     * Set the default path
     *
     * @param string $path
     * @return bool
     * @throws InvalidArgumentException If path is invalid
     */
    public function setDefaultPath(string $path): bool
    {
        // Validate path
        if (!$this->validatePath($path)) {
            throw new InvalidArgumentException("Invalid or inaccessible path: {$path}");
        }

        $config = $this->load();
        $config->setDefaultPath($path);
        
        // Add to recent paths
        $config->addRecentPath($path);

        return $this->save($config);
    }

    /**
     * Validate if a path is accessible
     *
     * @param string $path
     * @return bool
     */
    public function validatePath(string $path): bool
    {
        // Check if path is empty
        if (empty(trim($path))) {
            return false;
        }

        // Check if path exists and is a directory
        if (!is_dir($path)) {
            return false;
        }

        // Check if path is readable
        if (!is_readable($path)) {
            return false;
        }

        // Additional validation for network paths (basic check)
        // This is a simple check - in production you might want more sophisticated validation
        if ($this->isNetworkPath($path)) {
            return $this->validateNetworkPath($path);
        }

        return true;
    }

    /**
     * Check if path appears to be a network path
     *
     * @param string $path
     * @return bool
     */
    private function isNetworkPath(string $path): bool
    {
        // Check for UNC paths (Windows) or network mount points
        return str_starts_with($path, '//') || 
               str_starts_with($path, '\\\\') ||
               str_contains($path, '/mnt/') ||
               str_contains($path, '/media/');
    }

    /**
     * Validate network path accessibility
     *
     * @param string $path
     * @return bool
     */
    private function validateNetworkPath(string $path): bool
    {
        // Try to list directory contents to verify accessibility
        try {
            $handle = opendir($path);
            if ($handle === false) {
                return false;
            }
            closedir($handle);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get application settings
     *
     * @return array
     */
    public function getAppSettings(): array
    {
        $config = $this->load();
        return $config->toArray();
    }

    /**
     * Update application settings
     *
     * @param AppConfig $config
     * @return bool
     */
    public function updateAppSettings(AppConfig $config): bool
    {
        return $this->save($config);
    }

    /**
     * Save application settings from array
     *
     * @param array $settings
     * @return bool
     */
    public function saveAppSettings(array $settings): bool
    {
        $config = $this->load();
        
        // Update the config object with new settings
        if (isset($settings['defaultPath'])) {
            $config->setDefaultPath($settings['defaultPath']);
        }
        
        if (isset($settings['viewMode'])) {
            $config->setViewMode($settings['viewMode']);
        }
        
        if (isset($settings['showHiddenFiles'])) {
            $config->setShowHiddenFiles($settings['showHiddenFiles']);
        }
        
        if (isset($settings['recentPaths']) && is_array($settings['recentPaths'])) {
            // Clear existing recent paths and add new ones
            $config->clearRecentPaths();
            foreach ($settings['recentPaths'] as $path) {
                $config->addRecentPath($path);
            }
        }
        
        return $this->save($config);
    }

    /**
     * Add a path to recent paths
     *
     * @param string $path
     * @return bool
     */
    public function addRecentPath(string $path): bool
    {
        if (!$this->validatePath($path)) {
            return false;
        }

        $config = $this->load();
        $config->addRecentPath($path);
        return $this->save($config);
    }

    /**
     * Get recent paths
     *
     * @return array
     */
    public function getRecentPaths(): array
    {
        $config = $this->load();
        return $config->getRecentPaths();
    }

    /**
     * Clear recent paths
     *
     * @return bool
     */
    public function clearRecentPaths(): bool
    {
        $config = $this->load();
        $config->clearRecentPaths();
        return $this->save($config);
    }

    /**
     * Check if configuration exists
     *
     * @return bool
     */
    public function configExists(): bool
    {
        return file_exists($this->configFile);
    }

    /**
     * Check if default path is configured
     *
     * @return bool
     */
    public function hasDefaultPath(): bool
    {
        $config = $this->load();
        return $config->hasDefaultPath();
    }

    /**
     * Reset configuration to defaults
     *
     * @return bool
     */
    public function reset(): bool
    {
        $defaultConfig = AppConfig::createDefault();
        return $this->save($defaultConfig);
    }

    /**
     * Create a backup of the current configuration
     *
     * @return bool
     */
    public function createBackup(): bool
    {
        if (!file_exists($this->configFile)) {
            return true; // No file to backup
        }

        $backupFile = $this->configFile . '.backup.' . date('Y-m-d-H-i-s');
        return copy($this->configFile, $backupFile);
    }

    /**
     * Backup corrupted configuration file
     */
    private function backupCorruptedConfig(): void
    {
        if (file_exists($this->configFile)) {
            $corruptedFile = $this->configFile . '.corrupted.' . date('Y-m-d-H-i-s');
            rename($this->configFile, $corruptedFile);
        }
    }

    /**
     * Get configuration file path
     *
     * @return string
     */
    public function getConfigFilePath(): string
    {
        return $this->configFile;
    }

    /**
     * Get configuration directory path
     *
     * @return string
     */
    public function getConfigDirectoryPath(): string
    {
        return $this->configPath;
    }

    /**
     * Import configuration from array
     *
     * @param array $data
     * @return bool
     */
    public function importConfig(array $data): bool
    {
        try {
            $config = AppConfig::fromArray($data);
            return $this->save($config);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Cannot import configuration: " . $e->getMessage());
        }
    }

    /**
     * Export configuration as array
     *
     * @return array
     */
    public function exportConfig(): array
    {
        $config = $this->load();
        return $config->toArray();
    }

    /**
     * Get configuration file size
     *
     * @return int|false
     */
    public function getConfigFileSize(): int|false
    {
        if (!file_exists($this->configFile)) {
            return false;
        }
        return filesize($this->configFile);
    }

    /**
     * Get configuration file modification time
     *
     * @return int|false
     */
    public function getConfigFileModified(): int|false
    {
        if (!file_exists($this->configFile)) {
            return false;
        }
        return filemtime($this->configFile);
    }

    /**
     * Clear cached configuration (force reload from file)
     */
    public function clearCache(): void
    {
        $this->cachedConfig = null;
    }

    /**
     * Get configuration statistics
     *
     * @return array
     */
    public function getStats(): array
    {
        $config = $this->load();
        
        return [
            'configExists' => $this->configExists(),
            'hasDefaultPath' => $config->hasDefaultPath(),
            'defaultPath' => $config->getDefaultPath(),
            'recentPathsCount' => count($config->getRecentPaths()),
            'viewMode' => $config->getViewMode(),
            'showHiddenFiles' => $config->shouldShowHiddenFiles(),
            'configFileSize' => $this->getConfigFileSize(),
            'configFileModified' => $this->getConfigFileModified(),
            'configFilePath' => $this->configFile,
        ];
    }
}