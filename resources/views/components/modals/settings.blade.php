<!-- Settings Modal -->
<div x-show="showSettings" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div x-show="showSettings" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-20"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-20"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-gray-500 bg-opacity-50 transition-opacity opacity-20"
            @click="closeSettings()"></div>

        <!-- Modal panel -->
        <div x-show="showSettings" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full relative">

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

                    <!-- New Path Input with File Picker -->
                    <div class="mb-6">
                        <label for="newPath" class="block text-sm font-medium text-gray-700 mb-2">
                            Change Directory Path
                        </label>
                        <div class="flex space-x-2">
                            <input type="text" id="newPath" x-model="settings.newPath"
                                :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-500': settings.pathError }"
                                class="flex-1 block border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                placeholder="Enter new directory path (e.g., /volume1/homes/user)"
                                :disabled="settings.saving">
                            <button type="button" @click="openPathPicker()" :disabled="settings.saving"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                </svg>
                                Browse
                            </button>
                        </div>

                        <!-- Path Validation Error -->
                        <div x-show="settings.pathError" x-cloak class="mt-2">
                            <p class="text-sm text-red-600" x-text="settings.pathError"></p>
                        </div>

                        <!-- Path Validation Success -->
                        <div x-show="settings.pathValid && !settings.pathError" x-cloak class="mt-2">
                            <p class="text-sm text-green-600">✓ Path is valid and accessible</p>
                        </div>

                        <p class="mt-1 text-xs text-gray-500">
                            Enter the full path to your directory or use the Browse button to select a folder.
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
                            <input type="checkbox" id="showHiddenFiles" x-model="settings.showHiddenFiles"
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
                    :disabled="settings.saving || (settings.newPath && settings.newPath.trim() && !settings.pathValid)"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="settings.saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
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