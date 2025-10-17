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

                                <!-- Search Button -->
                                <button @click="openSearch()"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Search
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

                    <!-- File Operations Toolbar -->
                    <div class="px-6 py-3 bg-white border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <!-- Left side - Create operations -->
                            <div class="flex items-center space-x-2">
                                <button @click="openCreateModal('folder')"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    New Folder
                                </button>

                                <button @click="openCreateModal('file')"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    New File
                                </button>

                                <button @click="openUploadModal()"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                        </path>
                                    </svg>
                                    Upload
                                </button>
                            </div>

                            <!-- Right side - Selection operations -->
                            <div class="flex items-center space-x-2">
                                <div x-show="selectedCount > 0" x-cloak class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600">
                                        <span x-text="selectedCount"></span> selected
                                    </span>

                                    <button @click="openMoveModal()"
                                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                        Move
                                    </button>

                                    <button @click="deleteSelected()"
                                        class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1H8a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                        Delete
                                    </button>

                                    <button @click="deselectAll()"
                                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Clear
                                    </button>
                                </div>

                                <button @click="selectAll()"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Select All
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
                    <div class="relative file-list-area"
                        :class="{ 'bg-blue-50 border-2 border-blue-300 border-dashed': uploadModal.dragOver }"
                        @dragenter.prevent="uploadModal.dragOver = true"
                        @dragover.prevent="uploadModal.dragOver = true"
                        @dragleave.prevent="uploadModal.dragOver = false"
                        @drop.prevent="uploadModal.dragOver = false; handleFileDrop($event.dataTransfer.files)">
                        
                        <!-- Drag & Drop Overlay -->
                        <div x-show="uploadModal.dragOver" x-cloak
                            class="absolute inset-0 bg-blue-50 bg-opacity-90 flex items-center justify-center z-20 border-2 border-blue-300 border-dashed">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="mt-2 text-lg font-medium text-blue-600">Drop files here to upload</p>
                                <p class="text-sm text-blue-500">Release to start uploading</p>
                            </div>
                        </div>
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
                <x-modals.settings />
                <!-- Path Picker Modal -->
                <x-modals.path-picker />
                 
                <!-- Create Modal -->
                <x-modals.create />
                 

                <!-- Upload Modal -->
                <x-modals.upload />
                

                <!-- Move Modal -->
                <x-modals.move />
                
                <!-- Search Modal -->
                <x-modals.search />
                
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

    @push('scripts')
        <script>
            // Set up global configuration for the file manager
            window.fileManagerConfig = {
                currentPath: '{{ $currentPath ?? '/' }}',
                viewMode: '{{ $config->viewMode ?? 'list' }}',
                showHiddenFiles: {{ $config->showHiddenFiles ?? false ? 'true' : 'false' }},
                setupRoute: '{{ route('file-manager.setup') }}'
            };

            // Simple API utility function
            window.utils = {
                async apiCall(url, options = {}) {
                    const defaultOptions = {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                                'content') || ''
                        }
                    };

                    const config = {
                        ...defaultOptions,
                        ...options
                    };

                    try {
                        const response = await fetch(url, config);
                        const data = await response.json();
                        return data;
                    } catch (error) {
                        console.error('API call failed:', error);
                        throw error;
                    }
                },

                notify(message, type = 'info') {
                    // Simple notification - you can replace this with a proper notification system
                    console.log(`[${type.toUpperCase()}] ${message}`);

                    // Create a simple toast notification
                    const toast = document.createElement('div');
                    toast.className = `fixed top-4 right-4 px-4 py-2 rounded-md text-white z-50 ${
                type === 'success' ? 'bg-green-500' :
                type === 'error' ? 'bg-red-500' :
                type === 'warning' ? 'bg-yellow-500' :
                'bg-blue-500'
            }`;
                    toast.textContent = message;
                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.remove();
                    }, 3000);
                }
            };
        </script>
        <script src="{{ asset('js/file-manager.js') }}"></script>
    @endpush
@endsection
