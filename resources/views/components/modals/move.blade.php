<!-- Move Modal -->
<div x-show="showMoveModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="move-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showMoveModal" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-20"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-20"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-gray-500 opacity-20  transition-opacity" @click="closeMoveModal()">
        </div>

        <div x-show="showMoveModal" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full relative ">

            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="move-modal-title">
                        Move <span x-text="selectedCount"></span> Item(s)
                    </h3>
                    <button @click="closeMoveModal()"
                        class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Selected Destination
                    </label>
                    <div class="bg-gray-50 border border-gray-200 rounded-md px-3 py-2">
                        <p class="text-sm text-gray-900 font-mono" x-text="moveModal.targetPath"></p>
                    </div>
                </div>

                <div x-show="moveModal.error" x-cloak class="mb-4">
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        <p class="text-sm text-red-600" x-text="moveModal.error"></p>
                    </div>
                </div>

                <!-- Move Path Picker (always visible) -->
                <div class="mb-4 border border-gray-200 rounded-md">
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-medium text-gray-700">Select Destination Folder</h4>
                            <div class="flex items-center space-x-2">
                                <button @click="navigateMovePickerUp()"
                                    :disabled="moveModal.pathPicker?.currentPath === (window.fileManagerConfig?.currentPath || '/')"
                                    class="inline-flex items-center px-2 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Up
                                </button>
                                <button @click="navigateMovePickerHome()"
                                    class="inline-flex items-center px-2 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                    </svg>
                                    Home
                                </button>
                            </div>
                        </div>

                        <!-- Breadcrumb Navigation -->
                        <div class="mb-3">
                            <nav class="flex items-center space-x-1 text-xs" aria-label="Move Breadcrumb">
                                <button @click="navigateMovePickerHome()"
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                    </svg>
                                    Home
                                </button>

                                <template x-for="(segment, index) in moveModal.pathPicker?.pathSegments || []" :key="index">
                                    <div class="flex items-center">
                                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <button @click="navigateMovePickerToSegment(segment.path)"
                                            class="text-blue-600 hover:text-blue-800 font-medium"
                                            x-text="segment.name"></button>
                                    </div>
                                </template>
                            </nav>
                        </div>

                        <div class="border border-gray-100 rounded min-h-[200px] max-h-60 overflow-y-auto">
                            <!-- Loading State -->
                            <div x-show="moveModal.pathPicker?.loading" x-cloak class="p-4 text-center">
                                <svg class="animate-spin h-5 w-5 text-blue-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-sm text-gray-600 mt-2 block">Loading folders...</span>
                            </div>

                            <!-- Error State -->
                            <div x-show="moveModal.pathPicker?.error && !moveModal.pathPicker?.loading" x-cloak class="p-4 text-center">
                                <svg class="mx-auto h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="mt-2 text-sm text-red-600" x-text="moveModal.pathPicker?.error"></p>
                            </div>

                            <!-- Directory List -->
                            <div x-show="!moveModal.pathPicker?.loading && !moveModal.pathPicker?.error" x-cloak>
                                <template x-for="directory in moveModal.pathPicker?.files || []" :key="directory.path">
                                    <div @click="navigateMovePickerTo(directory.path)"
                                        class="px-3 py-2 hover:bg-blue-50 cursor-pointer flex items-center border-b border-gray-100 last:border-b-0 transition-colors">
                                        <svg class="w-4 h-4 text-blue-600 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-900 truncate" x-text="directory.name"></span>
                                    </div>
                                </template>

                                <!-- Empty State -->
                                <div x-show="(!moveModal.pathPicker?.files || moveModal.pathPicker?.files.length === 0) && !moveModal.pathPicker?.loading && !moveModal.pathPicker?.error" 
                                    x-cloak class="p-8 text-center">
                                    <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500">No subfolders found</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 p-3 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                            <div class="text-xs text-gray-600">
                                <span>Current: </span>
                                <span class="font-mono" x-text="moveModal.pathPicker?.currentPath"></span>
                            </div>
                            <button @click="selectMoveTarget()"
                                class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Select This Folder
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button @click="moveFiles()" :disabled="moveModal.moving || !moveModal.targetPath"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="moveModal.moving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="moveModal.moving ? 'Moving...' : 'Move'"></span>
                </button>
                <button @click="closeMoveModal()" type="button" :disabled="moveModal.moving"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>