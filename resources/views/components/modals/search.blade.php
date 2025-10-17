<!-- Search Modal -->
<div x-show="showSearch" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="search-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showSearch" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-20"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-20"
            x-transition:leave-end="opacity-0"
            class="absolute opacity-20 inset-0 bg-gray-500 bg-opacity-50 transition-opacity"
            @click="closeSearch()"></div> 

        <div x-show="showSearch" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full relative">

            <!-- Search Header -->
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="search-modal-title">
                        Search Files and Folders
                    </h3>
                    <button @click="closeSearch()"
                        class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Search Input -->
                <div class="mb-4">
                    <label for="searchQuery" class="block text-sm font-medium text-gray-700 mb-2">
                        Search Query
                    </label>
                    <div class="flex space-x-2">
                        <input type="text" id="searchQuery" x-model="searchQuery" @keydown="searchOnEnter($event)"
                            class="flex-1 block border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            placeholder="Enter file or folder name (minimum 2 characters)">
                        <button @click="performSearch()" :disabled="searchLoading || !searchQuery || searchQuery.trim().length < 2"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg x-show="searchLoading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <svg x-show="!searchLoading" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span x-text="searchLoading ? 'Searching...' : 'Search'"></span>
                        </button>
                    </div>
                </div>

                <!-- Search Filters -->
                <div class="mb-4 p-4 bg-gray-50 rounded-md">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-medium text-gray-700">Search Options</h4>
                        <button @click="clearSearchFilters()" class="text-xs text-blue-600 hover:text-blue-800">
                            Clear Filters
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Recursive Search -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" x-model="searchFilters.recursive" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Search in subfolders</span>
                            </label>
                        </div>

                        <!-- Max Results -->
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Max Results</label>
                            <select x-model="searchFilters.maxResults" class="block w-full text-sm border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500">
                                <option value="50">50 results</option>
                                <option value="100">100 results</option>
                                <option value="200">200 results</option>
                                <option value="500">500 results</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Sort By</label>
                            <select x-model="searchFilters.sortBy" @change="applySearchFilters()" class="block w-full text-sm border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500">
                                <option value="name">Name</option>
                                <option value="size">Size</option>
                                <option value="modified">Modified Date</option>
                                <option value="path">Path</option>
                            </select>
                        </div>
                    </div>

                    <!-- File Type Filters -->
                    <div x-show="availableFileTypes.length > 0" class="mt-3">
                        <label class="block text-xs text-gray-600 mb-2">Filter by File Type</label>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="extension in availableFileTypes" :key="extension">
                                <button @click="toggleFileTypeFilter(extension)"
                                    :class="searchFilters.fileTypes.includes(extension) ? 'bg-blue-100 text-blue-800 border-blue-300' : 'bg-white text-gray-700 border-gray-300'"
                                    class="inline-flex items-center px-2 py-1 border text-xs font-medium rounded-md hover:bg-gray-50">
                                    <span x-text="extension.toUpperCase()"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Search Error -->
                <div x-show="searchError" x-cloak class="mb-4">
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        <div class="flex">
                            <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm text-red-800" x-text="searchError"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Results -->
                <div x-show="searchResults.length > 0" x-cloak class="border border-gray-200 rounded-md max-h-96 overflow-y-auto">
                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-200">
                        <p class="text-sm text-gray-700">
                            Found <span class="font-medium" x-text="searchResults.length"></span> result(s)
                        </p>
                    </div>
                    
                    <div class="divide-y divide-gray-200">
                        <template x-for="result in searchResults" :key="result.path">
                            <div class="px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center min-w-0 flex-1">
                                        <div class="flex-shrink-0 w-8 h-8 mr-3">
                                            <div class="w-8 h-8 flex items-center justify-center rounded"
                                                :class="getFileIconClass(result)" x-html="getFileIcon(result)">
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <button @click="navigateToSearchResult(result)" 
                                                class="text-left w-full focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">
                                                <p class="text-sm font-medium text-gray-900 truncate" x-text="result.name"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="result.path"></p>
                                                <div class="flex items-center mt-1 space-x-4 text-xs text-gray-400">
                                                    <span x-text="result.formattedSize"></span>
                                                    <span x-text="result.formattedDate"></span>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                        :class="getFileTypeClass(result)" x-text="getFileTypeLabel(result)"></span>
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 ml-4">
                                        <button @click="navigateToSearchResult(result)" 
                                            class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                                            <span x-text="result.isDirectory ? 'Open' : 'Select'"></span>
                                        </button>
                                        <button @click="openSearchResultLocation(result)" 
                                            class="inline-flex items-center px-2 py-1 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                                            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                            </svg>
                                            Location
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Search Footer -->
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button @click="closeSearch()" type="button"
                    class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>