<?php

use Illuminate\Support\Facades\Route;

// Main file manager interface (requires configuration)
Route::get('/', [App\Http\Controllers\FileManagerController::class, 'index'])
    ->name('file-manager.index')
    ->middleware('check.config');

// Path selection interface (for initial setup)
Route::get('/setup', [App\Http\Controllers\FileManagerController::class, 'setup'])->name('file-manager.setup');

// Settings interface (requires configuration)
Route::get('/settings', [App\Http\Controllers\FileManagerController::class, 'settings'])
    ->name('file-manager.settings')
    ->middleware('check.config');

// Setup completion handler
Route::post('/setup/complete', [App\Http\Controllers\FileManagerController::class, 'completeSetup'])->name('file-manager.setup.complete');

// Application status check
Route::get('/status', [App\Http\Controllers\FileManagerController::class, 'status'])->name('file-manager.status');

// API routes for file operations and configuration
Route::prefix('api')->group(function () {
    // Configuration endpoints
    Route::get('/config', [App\Http\Controllers\Api\ConfigurationController::class, 'index'])->name('api.config');
    Route::post('/config', [App\Http\Controllers\Api\ConfigurationController::class, 'update'])->name('api.config.update');
    Route::post('/config/validate-path', [App\Http\Controllers\Api\ConfigurationController::class, 'validatePath'])->name('api.config.validate-path');
    Route::post('/config/test-connection', [App\Http\Controllers\Api\ConfigurationController::class, 'testConnection'])->name('api.config.test-connection');
    Route::get('/config/stats', [App\Http\Controllers\Api\ConfigurationController::class, 'stats'])->name('api.config.stats');
    Route::post('/config/reset', [App\Http\Controllers\Api\ConfigurationController::class, 'reset'])->name('api.config.reset');
    
    // Settings endpoints
    Route::get('/settings', [App\Http\Controllers\Api\SettingsController::class, 'getSettings'])->name('api.settings');
    Route::post('/settings', [App\Http\Controllers\Api\SettingsController::class, 'updateSettings'])->name('api.settings.update');
    Route::post('/validate-path', [App\Http\Controllers\Api\SettingsController::class, 'validatePath'])->name('api.validate-path');
    
    // File system operations
    Route::get('/directory', [App\Http\Controllers\Api\FileSystemController::class, 'listDirectory'])->name('api.directory');
    Route::post('/open-file', [App\Http\Controllers\Api\FileSystemController::class, 'openFile'])->name('api.open-file');
    Route::get('/file-info', [App\Http\Controllers\Api\FileSystemController::class, 'getFileInfo'])->name('api.file-info');
    Route::get('/directory-stats', [App\Http\Controllers\Api\FileSystemController::class, 'getDirectoryStats'])->name('api.directory-stats');
    Route::get('/search', [App\Http\Controllers\Api\FileSystemController::class, 'searchFiles'])->name('api.search');
    Route::post('/search', [App\Http\Controllers\Api\FileSystemController::class, 'searchFiles'])->name('api.search.post');
    
    // File operations
    Route::post('/create-folder', [App\Http\Controllers\Api\FileSystemController::class, 'createFolder'])->name('api.create-folder');
    Route::post('/create-file', [App\Http\Controllers\Api\FileSystemController::class, 'createFile'])->name('api.create-file');
    Route::post('/upload-files', [App\Http\Controllers\Api\FileSystemController::class, 'uploadFiles'])->name('api.upload-files');
    Route::post('/move-files', [App\Http\Controllers\Api\FileSystemController::class, 'moveFiles'])->name('api.move-files');
    Route::post('/delete-files', [App\Http\Controllers\Api\FileSystemController::class, 'deleteFiles'])->name('api.delete-files');
});
