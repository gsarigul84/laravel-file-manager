@extends('layouts.app')

@section('title', 'File Manager')

@section('content')
    <div class="flex-1 p-6">
        @if (session('success'))
            <x-status-message type="success" class="mb-6" dismissible>
                {{ session('success') }}
            </x-status-message>
        @endif

        @if (session('error'))
            <x-status-message type="error" class="mb-6" dismissible>
                {{ session('error') }}
            </x-status-message>
        @endif

        <!-- File manager interface -->
        <div x-data="fileManager()" class="h-full">
            @if ($isConfigured ?? false)
                <!-- File Browser Interface -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <!-- File Browser Header -->
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">File Browser</h3>
                                <div class="flex items-center space-x-2 text-sm text-gray-500">
                                    <span x-text="files.length"></span>
                                    <span x-text="files.length === 1 ? 'item' : 'items'"></span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4">
                                <!-- View Mode Toggle -->
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-500">View:</span>
                                    <div class="flex rounded-md shadow-sm">
                                        <button @click="setViewMode('list')"
                                            :class="viewMode === 'list' ? 'bg-blue-600 text-white' :
                                                'bg-white text-gray-700 hover:bg-gray-50'"
                                            class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-300 text-sm font-medium focus:z-10 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                            </svg>
                                        </button>
                                        <button @click="setViewMode('grid')"
                                            :class="viewMode === 'grid' ? 'bg-blue-600 text-white' :
                                                'bg-white text-gray-700 hover:bg-gray-50'"
                                            class="relative inline-flex items-center px-3 py-2 rounded-r-md border border-l-0 border-gray-300 text-sm font-medium focus:z-10 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Refresh Button -->
                                <button @click="refreshDirectory" :disabled="loading"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                                    <svg class="w-4 h-4 mr-2" :class="{ 'animate-spin': loading }" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Refresh
                                </button>

                                <!-- Settings Button -->
                                <button @click="openSettings()"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Settings
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Breadcrumb Navigation -->
                    <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
                        <nav class="flex items-center space-x-2" aria-label="Breadcrumb">
                            <button @click="navigateToHome"
                                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                </svg>
                                Home
                            </button>

                            <template x-for="(segment, index) in pathSegments" :key="index">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <button @click="navigateToSegment(index)"
                                        class="text-sm font-medium text-gray-500 hover:text-blue-600"
                                        x-text="segment.name"></button>
                                </div>
                            </template>

                            <!-- Back Button -->
                            <div class="ml-auto">
                                <button @click="navigateBack" :disabled="!canGoBack"
                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Back
                                </button>
                            </div>
                        </nav>
                    </div>

                    <!-- File List Area -->
                    <div class="relative">
                        <!-- Loading Overlay -->
                        <div x-show="loading" x-cloak
                            class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10">
                            <div class="flex items-center space-x-3">
                                <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span class="text-gray-700">Loading directory...</span>
                            </div>
                        </div>

                        <!-- Error State -->
                        <div x-show="error && !loading" x-cloak class="p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">Error Loading Directory</h3>
                            <p class="mt-2 text-gray-500" x-text="error"></p>
                            <div class="mt-4">
                                <button @click="refreshDirectory"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Try Again
                                </button>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div x-show="!loading && !error && files.length === 0" x-cloak class="p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900">Directory is Empty</h3>
                            <p class="mt-2 text-gray-500">This directory doesn't contain any files or folders.</p>
                        </div>

                        <!-- File List - List View -->
                        <div x-show="!loading && !error && files.length > 0 && viewMode === 'list'" x-cloak
                            class="divide-y divide-gray-200">
                            <!-- List Header -->
                            <div
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <div class="grid grid-cols-12 gap-4">
                                    <div class="col-span-6">Name</div>
                                    <div class="col-span-2">Size</div>
                                    <div class="col-span-2">Type</div>
                                    <div class="col-span-2">Modified</div>
                                </div>
                            </div>

                            <!-- File Items -->
                            <template x-for="file in files" :key="file.path">
                                <div @click="handleFileClick(file)" @dblclick="handleFileDoubleClick(file)"
                                    :class="{ 'bg-blue-50 border-blue-200': selectedFiles.includes(file.path) }"
                                    class="px-6 py-4 hover:bg-gray-50 cursor-pointer border-l-4 border-transparent hover:border-gray-200 transition-colors">
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <!-- File Name with Icon -->
                                        <div class="col-span-6 flex items-center">
                                            <div class="flex-shrink-0 w-8 h-8 mr-3">
                                                <div class="w-8 h-8 flex items-center justify-center rounded"
                                                    :class="getFileIconClass(file)" x-html="getFileIcon(file)">
                                                </div>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-900 truncate" x-text="file.name">
                                                </p>
                                            </div>
                                        </div>

                                        <!-- File Size -->
                                        <div class="col-span-2">
                                            <p class="text-sm text-gray-500" x-text="file.formattedSize"></p>
                                        </div>

                                        <!-- File Type -->
                                        <div class="col-span-2">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                :class="getFileTypeClass(file)" x-text="getFileTypeLabel(file)"></span>
                                        </div>

                                        <!-- Modified Date -->
                                        <div class="col-span-2">
                                            <p class="text-sm text-gray-500" x-text="file.formattedDate"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- File List - Grid View -->
                        <div x-show="!loading && !error && files.length > 0 && viewMode === 'grid'" x-cloak
                            class="p-6">
                            <div
                                class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">
                                <template x-for="file in files" :key="file.path">
                                    <div @click="handleFileClick(file)" @dblclick="handleFileDoubleClick(file)"
                                        :class="{ 'ring-2 ring-blue-500 bg-blue-50': selectedFiles.includes(file.path) }"
                                        class="relative group bg-white p-3 rounded-lg border border-gray-200 hover:border-gray-300 hover:shadow-sm cursor-pointer transition-all">
                                        <!-- File Icon -->
                                        <div class="flex justify-center mb-2">
                                            <div class="w-12 h-12 flex items-center justify-center rounded-lg"
                                                :class="getFileIconClass(file)" x-html="getFileIcon(file)">
                                            </div>
                                        </div>

                                        <!-- File Name -->
                                        <div class="text-center">
                                            <p class="text-xs font-medium text-gray-900 truncate" x-text="file.name"
                                                :title="file.name"></p>
                                            <p class="text-xs text-gray-500 mt-1" x-text="file.formattedSize"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Modal -->
                <div x-show="showSettings" x-cloak class="fixed inset-0 z-[60] overflow-y-auto"
                    aria-labelledby="modal-title" role="dialog" aria-modal="true" style="z-index: 9999;">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <!-- Background overlay -->
                        <div x-show="showSettings" x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" style="z-index: -1;"
                            @click="closeSettings()"></div>

                        <!-- Modal panel -->
                        <div x-show="showSettings" x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
                            style="z-index: 10000;">

                            <!-- Modal Header -->
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Application Settings
                                    </h3>
                                    <button @click="closeSettings()"
                                        class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <span class="sr-only">Close</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Settings Form -->
                                <form @submit.prevent="saveSettings()">
                                    <!-- Current Path Display -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Current Directory Path
                                        </label>
                                        <div class="bg-gray-50 border border-gray-200 rounded-md px-3 py-2">
                                            <p class="text-sm text-gray-900 font-mono" x-text="settings.currentPath"></p>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">
                                            This is the root directory that the file manager will browse.
                                        </p>
                                    </div>

                                    <!-- New Path Input -->
                                    <div class="mb-6">
                                        <label for="newPath" class="block text-sm font-medium text-gray-700 mb-2">
                                            Change Directory Path
                                        </label>
                                        <input type="text" id="newPath" x-model="settings.newPath"
                                            :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-500': settings
                                                    .pathError }"
                                            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                            placeholder="Enter new directory path (e.g., /volume1/homes/user)"
                                            :disabled="settings.saving">

                                        <!-- Path Validation Error -->
                                        <div x-show="settings.pathError" x-cloak class="mt-2">
                                            <p class="text-sm text-red-600" x-text="settings.pathError"></p>
                                        </div>

                                        <!-- Path Validation Success -->
                                        <div x-show="settings.pathValid && !settings.pathError" x-cloak class="mt-2">
                                            <p class="text-sm text-green-600">✓ Path is valid and accessible</p>
                                        </div>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Enter the full path to your Synology NAS directory. The path will be validated
                                            before saving.
                                        </p>
                                    </div>

                                    <!-- View Mode Setting -->
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Default View Mode
                                        </label>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" x-model="settings.viewMode" value="list"
                                                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                                <span class="ml-2 text-sm text-gray-700">List View</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" x-model="settings.viewMode" value="grid"
                                                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                                <span class="ml-2 text-sm text-gray-700">Grid View</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Show Hidden Files Setting -->
                                    <div class="mb-6">
                                        <div class="flex items-center">
                                            <input type="checkbox" id="showHiddenFiles"
                                                x-model="settings.showHiddenFiles"
                                                class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                            <label for="showHiddenFiles" class="ml-2 text-sm text-gray-700">
                                                Show hidden files and folders
                                            </label>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500 ml-6">
                                            Display files and folders that start with a dot (.)
                                        </p>
                                    </div>
                                </form>
                            </div>

                            <!-- Modal Footer -->
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button @click="saveSettings()"
                                    :disabled="settings.saving || (settings.newPath && !settings.pathValid)"
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg x-show="settings.saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span x-text="settings.saving ? 'Saving...' : 'Save Changes'"></span>
                                </button>
                                <button @click="closeSettings()" type="button" :disabled="settings.saving"
                                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Not configured - should not reach here due to controller redirect -->
                <div class="text-center text-gray-500 py-12">
                    <div class="max-w-md mx-auto">
                        <svg class="mx-auto h-12 w-12 text-yellow-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Setup Required</h3>
                        <p class="mt-2">Please configure your default directory path to get started.</p>
                        <div class="mt-4">
                            <a href="{{ route('file-manager.setup') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Configure Now
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

