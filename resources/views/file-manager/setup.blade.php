@extends('layouts.app')

@section('title', 'Setup - File Manager')
@section('header-title', 'Initial Setup')

@section('content')
    <div class="flex items-center justify-center flex-1 p-6">
        <div x-data="pathSelection()" class="bg-white rounded-lg shadow-lg max-w-2xl w-full">
            <div class="p-8">
                <!-- Session Messages -->
                @if(session('message'))
                    <x-status-message type="info" class="mb-6">
                        {{ session('message') }}
                    </x-status-message>
                @endif

                @if(session('error'))
                    <x-status-message type="error" class="mb-6">
                        {{ session('error') }}
                        @if(session('previousPath'))
                            <div class="mt-2 text-sm">
                                Previous path: <span class="font-mono">{{ session('previousPath') }}</span>
                            </div>
                        @endif
                    </x-status-message>
                @endif

                <div class="text-center mb-8">
                    <svg class="mx-auto h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z" />
                    </svg>
                    <h2 class="mt-4 text-2xl font-bold text-gray-900">
                        @if($isFirstRun ?? true)
                            Welcome to File Manager
                        @else
                            Update Configuration
                        @endif
                    </h2>
                    <p class="mt-2 text-gray-600">
                        @if($isFirstRun ?? true)
                            Let's set up your default directory path to get started.
                        @else
                            Update your directory path configuration.
                        @endif
                    </p>
                </div>

                <!-- Path Selection Form -->
                <form @submit.prevent="submitPath" class="space-y-6">
                    <!-- Path Input Section -->
                    <div>
                        <label for="path-input" class="block text-sm font-medium text-gray-700 mb-2">
                            Directory Path
                        </label>
                        <div class="relative">
                            <input type="text" id="path-input" x-model="selectedPath" @input="clearErrors(); validatePath()"
                                @blur="validatePath" placeholder="C:\Users\Documents or \\server\share"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-500': errors.path }">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <!-- Loading spinner -->
                                <svg x-show="isValidating" class="animate-spin h-4 w-4 text-gray-400"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <!-- Success icon -->
                                <svg x-show="isValid && !isValidating" class="h-4 w-4 text-green-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <!-- Error icon -->
                                <svg x-show="errors.path && !isValidating" class="h-4 w-4 text-red-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Error message -->
                        <div x-show="errors.path" x-transition class="mt-2 text-sm text-red-600">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span x-text="errors.path"></span>
                            </div>
                        </div>

                        <!-- Help text -->
                        <p class="mt-2 text-sm text-gray-500">
                            Enter the full path to your directory or use the Browse button to select a folder
                        </p>
                    </div>

                    <!-- File Picker Section -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-medium text-gray-700">Browse for Directory</h3>
                            <button 
                                type="button"
                                @click="openFilePicker"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                </svg>
                                Browse...
                            </button>
                        </div>
                        
                        <!-- Selected Path Display -->
                        <div x-show="selectedPath" class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900">Selected Directory:</div>
                                    <div class="text-sm text-gray-600 font-mono" x-text="selectedPath"></div>
                                </div>
                                <button 
                                    type="button"
                                    @click="clearSelection"
                                    class="ml-2 text-gray-400 hover:text-gray-600 focus:outline-none"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Paths (if any) -->
                    <div x-show="recentPaths.length > 0" class="space-y-3">
                        <h3 class="text-sm font-medium text-gray-700">Recent Paths</h3>
                        <div class="space-y-2">
                            <template x-for="recentPath in recentPaths" :key="recentPath">
                                <button type="button" @click="selectSuggestion(recentPath)"
                                    class="flex items-center w-full p-2 text-left text-sm border border-gray-200 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span x-text="recentPath" class="text-gray-700"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Advanced Options Toggle -->
                    <div class="border-t border-gray-200 pt-4">
                        <button type="button" @click="showAdvanced = !showAdvanced"
                            class="flex items-center text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                            <svg class="w-4 h-4 mr-1 transform transition-transform" :class="{ 'rotate-90': showAdvanced }"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                            Advanced Options
                        </button>

                        <div x-show="showAdvanced" x-transition class="mt-4 space-y-4">
                            <!-- Test Connection -->
                            <div>
                                <button type="button" @click="testConnection" :disabled="!selectedPath || isValidating"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Test Connection
                                </button>
                            </div>

                            <!-- Connection Status -->
                            <div x-show="connectionStatus" class="p-3 rounded-md"
                                :class="connectionStatus.success ? 'bg-green-50 border border-green-200' :
                                    'bg-red-50 border border-red-200'">
                                <div class="flex items-center">
                                    <svg x-show="connectionStatus.success" class="w-4 h-4 text-green-500 mr-2"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <svg x-show="!connectionStatus.success" class="w-4 h-4 text-red-500 mr-2"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span class="text-sm font-medium"
                                        :class="connectionStatus.success ? 'text-green-800' : 'text-red-800'"
                                        x-text="connectionStatus.message"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between pt-4">
                        <a href="{{ route('file-manager.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to File Manager
                        </a>

                        <button type="submit" :disabled="!selectedPath || !isValid || isValidating || isSubmitting"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span x-text="isSubmitting ? 'Setting up...' : 'Continue'"></span>
                            <svg x-show="!isSubmitting" class="w-4 h-4 ml-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function pathSelection() {
                return {
                    // Form state
                    selectedPath: '',
                    isValidating: false,
                    isValid: false,
                    isSubmitting: false,
                    errors: {},

                    // UI state
                    showAdvanced: false,
                    connectionStatus: null,

                    // Data
                    recentPaths: [],
                    previousPath: '{{ session("previousPath") ?? "" }}',
                    isFirstRun: {{ ($isFirstRun ?? true) ? 'true' : 'false' }},

                    init() {
                        console.log('Path selection component initialized');
                        console.log('Is first run:', this.isFirstRun);
                        console.log('Previous path:', this.previousPath);
                        
                        // Pre-fill with previous path if available
                        if (this.previousPath) {
                            this.selectedPath = this.previousPath;
                            this.validatePath();
                        }
                        
                        this.loadRecentPaths();
                    },

                    async loadRecentPaths() {
                        try {
                            const response = await window.utils.apiCall('/api/config');
                            if (response.success && response.data.recentPaths) {
                                this.recentPaths = response.data.recentPaths.slice(0, 3);
                            }
                        } catch (error) {
                            console.log('No recent paths available:', error.message);
                        }
                    },

                    async openFilePicker() {
                        try {
                            // Use NativePHP's file picker functionality
                            const result = await window.Native.dialog.showOpenDialog({
                                properties: ['openDirectory'],
                                title: 'Select Directory'
                            });
                            
                            if (result && !result.canceled && result.filePaths.length > 0) {
                                this.selectedPath = result.filePaths[0];
                                this.clearErrors();
                                this.validatePath();
                            }
                        } catch (error) {
                            console.error('File picker error:', error);
                            // Fallback for development or if Native API is not available
                            window.utils.notify('File picker not available. Please enter path manually.', 'warning');
                        }
                    },

                    clearSelection() {
                        this.selectedPath = '';
                        this.clearErrors();
                        this.isValid = false;
                    },

                    clearErrors() {
                        this.errors = {};
                        this.connectionStatus = null;
                    },

                    async validatePath() {
                        if (!this.selectedPath.trim()) {
                            this.isValid = false;
                            return;
                        }

                        this.isValidating = true;
                        this.clearErrors();

                        try {
                            const path = this.selectedPath.trim();

                            // Basic client-side validation
                            const windowsPathPattern = /^[A-Za-z]:\\/;
                            const uncPathPattern = /^\\\\[^\\]+\\[^\\]+/;
                            const unixPathPattern = /^\/[^\/]/;

                            if (!windowsPathPattern.test(path) && !uncPathPattern.test(path) && !unixPathPattern.test(path)) {
                                throw new Error('Please enter a valid directory path (e.g., C:\\Documents or \\\\server\\share)');
                            }

                            if (path.includes('..')) {
                                throw new Error('Path cannot contain relative references (..)');
                            }

                            // Server-side validation
                            const response = await window.utils.apiCall('/api/config/validate-path', {
                                method: 'POST',
                                body: JSON.stringify({ path: path })
                            });

                            if (response.success && response.valid) {
                                this.isValid = true;
                            } else {
                                throw new Error(response.message || 'Path validation failed');
                            }

                        } catch (error) {
                            this.errors.path = error.message;
                            this.isValid = false;
                        } finally {
                            this.isValidating = false;
                        }
                    },

                    async testConnection() {
                        if (!this.selectedPath) return;

                        this.isValidating = true;
                        this.connectionStatus = null;

                        try {
                            const response = await window.utils.apiCall('/api/config/test-connection', {
                                method: 'POST',
                                body: JSON.stringify({ path: this.selectedPath.trim() })
                            });

                            this.connectionStatus = {
                                success: response.success,
                                message: response.message,
                                details: response.details || null
                            };

                        } catch (error) {
                            this.connectionStatus = {
                                success: false,
                                message: 'Connection test failed: ' + error.message
                            };
                        } finally {
                            this.isValidating = false;
                        }
                    },

                    async submitPath() {
                        if (!this.selectedPath || !this.isValid) return;

                        this.isSubmitting = true;
                        this.clearErrors();

                        try {
                            // Final validation before submission
                            const validationResponse = await window.utils.apiCall('/api/config/validate-path', {
                                method: 'POST',
                                body: JSON.stringify({ path: this.selectedPath.trim() })
                            });

                            if (!validationResponse.success || !validationResponse.valid) {
                                throw new Error(validationResponse.message || 'Path validation failed');
                            }

                            // Submit configuration
                            const response = await window.utils.apiCall('/api/config', {
                                method: 'POST',
                                body: JSON.stringify({ 
                                    defaultPath: this.selectedPath.trim() 
                                })
                            });

                            if (response.success) {
                                window.utils.notify('Path configured successfully!', 'success');
                                
                                // Redirect to file manager after a short delay
                                setTimeout(() => {
                                    window.location.href = '{{ route('file-manager.index') }}';
                                }, 1000);
                            } else {
                                throw new Error(response.message || 'Configuration update failed');
                            }

                        } catch (error) {
                            this.errors.path = error.message;
                            window.utils.notify('Failed to configure path: ' + error.message, 'error');
                        } finally {
                            this.isSubmitting = false;
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
