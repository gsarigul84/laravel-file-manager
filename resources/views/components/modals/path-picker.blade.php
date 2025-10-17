<!-- Path Picker Modal -->
<dialog x-ref="pathPickerDialog" 
    x-show="showPathPicker" 
    x-cloak 
    class="backdrop:bg-gray-500 backdrop:bg-opacity-50 rounded-lg shadow-xl max-w-4xl w-full p-0 border-0"
    @click.outside="closePathPicker()">
    
    <div class="bg-white rounded-lg overflow-hidden">

            <!-- Path Picker Header -->
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="path-picker-title">
                        Select Directory
                    </h3>
                    <button @click="closePathPicker()"
                        class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Current Path Display -->
                <div class="mb-4">
                    <div class="bg-gray-50 border border-gray-200 rounded-md px-3 py-2">
                        <p class="text-sm text-gray-900 font-mono" x-text="pathPicker?.currentPath || ''"></p>
                    </div>
                </div>

                <!-- Path Picker Breadcrumb -->
                <div class="mb-4">
                    <nav class="flex items-center space-x-2" aria-label="Path Breadcrumb">
                        <button @click="navigatePickerTo('{{ $currentPath ?? '/' }}')"
                            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                            </svg>
                            Root
                        </button>

                        <template x-for="(segment, index) in pathPicker?.pathSegments || []" :key="index">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <button @click="navigatePickerTo(segment.path)"
                                    class="text-sm font-medium text-gray-500 hover:text-blue-600"
                                    x-text="segment.name"></button>
                            </div>
                        </template>
                    </nav>
                </div>

                <!-- Directory List -->
                <div class="border border-gray-200 rounded-md max-h-96 overflow-y-auto">
                    <!-- Loading State -->
                    <div x-show="pathPicker?.loading" x-cloak class="p-8 text-center">
                        <svg class="animate-spin h-6 w-6 text-blue-600 mx-auto" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span class="text-gray-700 mt-2 block">Loading directories...</span>
                    </div>

                    <!-- Error State -->
                    <div x-show="pathPicker?.error && !pathPicker?.loading" x-cloak class="p-8 text-center">
                        <svg class="mx-auto h-8 w-8 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-red-600" x-text="pathPicker?.error"></p>
                    </div>

                    <!-- Directory Items -->
                    <div x-show="!pathPicker?.loading && !pathPicker?.error" x-cloak class="divide-y divide-gray-200">
                        <template x-for="directory in pathPicker?.files || []" :key="directory.path">
                            <div @dblclick="navigatePickerTo(directory.path)"
                                class="px-4 py-3 hover:bg-gray-50 cursor-pointer flex items-center">
                                <div class="flex-shrink-0 w-6 h-6 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate" x-text="directory.name"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div x-show="(!pathPicker?.files || pathPicker?.files.length === 0) && !pathPicker?.loading && !pathPicker?.error"
                            x-cloak class="p-8 text-center">
                            <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No subdirectories found</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Path Picker Footer -->
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button @click="selectPickerPath()"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Select This Directory
                </button>
                <button @click="closePathPicker()" type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cancel
                </button>
            </div>
    </div>
</dialog>