@extends('layouts.app')

@section('title', 'Settings - Synology File Manager')
@section('header-title', 'Settings')

@section('header-actions')
<a href="{{ route('file-manager.index') }}" 
   class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>
    Back to File Manager
</a>
@endsection

@section('content')
<div class="flex-1 p-6">
    <div x-data="settingsManager()" class="max-w-4xl mx-auto">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Application Settings</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Manage your file manager preferences and configuration.
                </p>
            </div>
            
            <div class="px-6 py-6">
                <!-- Settings sections placeholder -->
                <div class="space-y-8">
                    <!-- Path Configuration Section -->
                    <div>
                        <h4 class="text-base font-medium text-gray-900 mb-4">Default Path</h4>
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <p class="text-sm text-gray-500">Path configuration interface will be implemented in upcoming tasks.</p>
                        </div>
                    </div>
                    
                    <!-- View Preferences Section -->
                    <div>
                        <h4 class="text-base font-medium text-gray-900 mb-4">View Preferences</h4>
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <p class="text-sm text-gray-500">View preferences will be implemented in upcoming tasks.</p>
                        </div>
                    </div>
                    
                    <!-- Recent Paths Section -->
                    <div>
                        <h4 class="text-base font-medium text-gray-900 mb-4">Recent Paths</h4>
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <p class="text-sm text-gray-500">Recent paths management will be implemented in upcoming tasks.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Action buttons -->
                <div class="mt-8 flex justify-end space-x-3">
                    <button type="button" 
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @click="resetSettings()"
                            disabled>
                        Reset to Defaults
                    </button>
                    <button type="button" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            @click="saveSettings()"
                            disabled>
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function settingsManager() {
    return {
        settings: {
            defaultPath: '',
            viewMode: 'list',
            showHiddenFiles: false,
            recentPaths: []
        },
        originalSettings: {},
        hasChanges: false,
        
        init() {
            // Settings management logic will be implemented in later tasks
            console.log('Settings manager component initialized');
            this.originalSettings = { ...this.settings };
        },
        
        saveSettings() {
            // Save logic will be implemented in later tasks
            console.log('Saving settings...');
        },
        
        resetSettings() {
            // Reset logic will be implemented in later tasks
            console.log('Resetting settings...');
            this.settings = { ...this.originalSettings };
        }
    }
}
</script>
@endpush
@endsection