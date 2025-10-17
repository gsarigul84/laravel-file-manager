/**
 * File Manager Alpine.js Component
 * Handles all file manager functionality including navigation, file operations, and UI interactions
 */
window.fileManager = function() {
    return {
        // File manager state
        currentPath: window.fileManagerConfig?.currentPath || '/',
        viewMode: window.fileManagerConfig?.viewMode || 'list',
        files: [],
        loading: false,
        error: null,
        pathSegments: [],
        selectedFiles: [],
        searchQuery: '',
        isSearching: false,

        // Search state
        showSearch: false,
        searchResults: [],
        searchLoading: false,
        searchError: null,
        searchFilters: {
            recursive: true,
            fileTypes: [],
            maxResults: 100,
            sortBy: 'name'
        },

        // Settings state
        showSettings: false,
        settings: {
            currentPath: window.fileManagerConfig?.currentPath || '/',
            newPath: '',
            viewMode: window.fileManagerConfig?.viewMode || 'list',
            showHiddenFiles: window.fileManagerConfig?.showHiddenFiles || false,
            saving: false,
            pathError: null,
            pathValid: false,
            validationTimeout: null
        },

        // Path picker state
        showPathPicker: false,
        pathPicker: null,

        // File operations state
        showCreateModal: false,
        showUploadModal: false,
        showMoveModal: false,
        createModal: {
            type: 'folder', // 'folder', 'file'
            name: '',
            fileType: 'txt',
            creating: false,
            error: null
        },
        uploadModal: {
            files: [],
            uploading: false,
            progress: 0,
            error: null,
            dragOver: false
        },
        moveModal: {
            targetPath: '',
            moving: false,
            error: null,
            pathPicker: null
        },

        // File type templates
        fileTypes: {
            'txt': { name: 'Text File', extension: 'txt', icon: 'text' },
            'docx': { name: 'Word Document', extension: 'docx', icon: 'word' },
            'xlsx': { name: 'Excel Spreadsheet', extension: 'xlsx', icon: 'excel' },
            'pptx': { name: 'PowerPoint Presentation', extension: 'pptx', icon: 'powerpoint' },
            'pdf': { name: 'PDF Document', extension: 'pdf', icon: 'pdf' },
            'md': { name: 'Markdown File', extension: 'md', icon: 'text' },
            'json': { name: 'JSON File', extension: 'json', icon: 'code' },
            'xml': { name: 'XML File', extension: 'xml', icon: 'code' },
            'csv': { name: 'CSV File', extension: 'csv', icon: 'excel' }
        },

        init() {
            console.log('File manager component initialized');
            console.log('Current path:', this.currentPath);
            console.log('View mode:', this.viewMode);

            // Parse current path into segments for breadcrumb
            this.updatePathSegments();

            // Load initial directory
            this.loadDirectory();

            // Check application status periodically
            this.checkStatus();
            setInterval(() => this.checkStatus(), 30000); // Check every 30 seconds

            // Watch for path changes in settings
            this.$watch('settings.newPath', (newValue) => {
                this.validatePath(newValue);
            });

            // Setup keyboard shortcuts
            this.setupKeyboardShortcuts();

            // Setup drag and drop for file uploads
            this.setupDragAndDrop();

            // Add global search shortcut
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.key === 'f') {
                    e.preventDefault();
                    this.openSearch();
                }
            });
        },        
        setupKeyboardShortcuts() {
            document.addEventListener('keydown', (e) => {
                // Only handle shortcuts when not in input fields
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                    return;
                }

                switch (e.key) {
                    case 'F5':
                        e.preventDefault();
                        this.refreshDirectory();
                        break;
                    case 'F7':
                        e.preventDefault();
                        this.openCreateModal('folder');
                        break;
                    case 'F8':
                        e.preventDefault();
                        if (this.selectedFiles.length > 0) {
                            this.deleteSelected();
                        }
                        break;
                    case 'F6':
                        e.preventDefault();
                        if (this.selectedFiles.length > 0) {
                            this.openMoveModal();
                        }
                        break;
                    case 'Escape':
                        this.closeAllModals();
                        break;
                }

                // Ctrl+A - Select all
                if (e.ctrlKey && e.key === 'a') {
                    e.preventDefault();
                    this.selectAll();
                }

                // Ctrl+D - Deselect all
                if (e.ctrlKey && e.key === 'd') {
                    e.preventDefault();
                    this.deselectAll();
                }
            });
        },

        setupDragAndDrop() {
            // Drag and drop is now handled by Alpine.js directives in the templates
        },



        updatePathSegments() {
            const basePath = window.fileManagerConfig?.currentPath || '/';

            if (!this.currentPath || this.currentPath === basePath) {
                this.pathSegments = [];
                return;
            }

            // Get the relative path from base path
            let relativePath = this.currentPath;
            if (this.currentPath.startsWith(basePath)) {
                relativePath = this.currentPath.substring(basePath.length);
                if (relativePath.startsWith('/') || relativePath.startsWith('\\')) {
                    relativePath = relativePath.substring(1);
                }
            }

            if (!relativePath) {
                this.pathSegments = [];
                return;
            }

            // Use path separator appropriate for the system
            const separator = this.currentPath.includes('\\') ? '\\' : '/';
            const parts = relativePath.split(separator).filter(part => part.length > 0);

            this.pathSegments = parts.map((part, index) => {
                const fullPath = basePath + separator + parts.slice(0, index + 1).join(separator);
                return {
                    name: part,
                    path: fullPath
                };
            });
        },      
  async loadDirectory(path = null) {
            const targetPath = path || this.currentPath;
            this.loading = true;
            this.error = null;
            this.selectedFiles = []; // Clear selection when navigating

            try {
                // Call the real API endpoint
                const params = new URLSearchParams();
                if (targetPath) {
                    params.append('path', targetPath);
                }

                const response = await window.utils.apiCall(`/api/directory?${params.toString()}`);

                if (response.success) {
                    this.files = response.data.files;
                    this.currentPath = response.data.path;
                    this.updatePathSegments();

                    // Update view mode from server settings
                    if (response.data.settings && response.data.settings.viewMode) {
                        this.viewMode = response.data.settings.viewMode;
                    }
                } else {
                    throw new Error(response.message || 'Failed to load directory');
                }

            } catch (error) {
                this.error = error.message || 'Failed to load directory';
                console.error('Directory loading failed:', error);
                window.utils.notify('Failed to load directory: ' + this.error, 'error');
            } finally {
                this.loading = false;
            }
        },

        async checkStatus() {
            try {
                const response = await window.utils.apiCall('/status');
                if (response.success && response.needsSetup) {
                    // Configuration is no longer valid, redirect to setup
                    window.location.href = window.fileManagerConfig?.setupRoute || '/setup';
                }
            } catch (error) {
                console.log('Status check failed:', error.message);
            }
        },

        async setViewMode(mode) {
            this.viewMode = mode;

            try {
                // Save preference to backend
                await window.utils.apiCall('/api/config', {
                    method: 'POST',
                    body: JSON.stringify({
                        viewMode: mode
                    })
                });
            } catch (error) {
                console.log('Failed to save view mode preference:', error.message);
            }
        },

        refreshDirectory() {
            this.loadDirectory();
        },

        async setViewMode(mode) {
            this.viewMode = mode;

            try {
                // Save preference to backend
                await window.utils.apiCall('/api/config', {
                    method: 'POST',
                    body: JSON.stringify({
                        viewMode: mode
                    })
                });
            } catch (error) {
                console.log('Failed to save view mode preference:', error.message);
            }
        },

        navigateToHome() {
            this.loadDirectory(window.fileManagerConfig?.currentPath || '/');
        },

        navigateToPath(path) {
            console.log('Navigate to path:', path);
            this.loadDirectory(path);
        },

        navigateToSegment(index) {
            const targetPath = this.pathSegments.slice(0, index + 1).map(s => s.path)[index];
            this.navigateToPath(targetPath);
        },

        navigateBack() {
            if (this.canGoBack) {
                const parentPath = this.pathSegments.length > 1 ?
                    this.pathSegments[this.pathSegments.length - 2].path :
                    window.fileManagerConfig?.currentPath || '/';
                this.navigateToPath(parentPath);
            }
        },

        get canGoBack() {
            return this.pathSegments.length > 0;
        },    
    // File selection methods
        handleFileClick(file) {
            // Single click for selection
            const index = this.selectedFiles.indexOf(file.path);
            if (index > -1) {
                this.selectedFiles.splice(index, 1);
            } else {
                this.selectedFiles.push(file.path);
            }
        },

        async handleFileDoubleClick(file) {
            // Double click for opening/navigating
            if (file.isDirectory) {
                // Navigate into directory
                this.navigateToPath(file.path);
            } else {
                // Open file with system default application
                try {
                    window.utils.notify(`Opening ${file.name}...`, 'info');

                    const response = await window.utils.apiCall('/api/open-file', {
                        method: 'POST',
                        body: JSON.stringify({
                            path: file.path
                        })
                    });

                    if (response.success) {
                        window.utils.notify(`${file.name} opened successfully`, 'success');
                    } else {
                        throw new Error(response.message || 'Failed to open file');
                    }
                } catch (error) {
                    console.error('File opening failed:', error);
                    window.utils.notify(`Failed to open ${file.name}: ${error.message}`, 'error');
                }
            }
        },

        selectAll() {
            this.selectedFiles = this.files.map(file => file.path);
        },

        deselectAll() {
            this.selectedFiles = [];
        },

        toggleSelection(file) {
            this.handleFileClick(file);
        },

        isSelected(file) {
            return this.selectedFiles.includes(file.path);
        },

        get selectedCount() {
            return this.selectedFiles.length;
        },

        get selectedFilesData() {
            return this.files.filter(file => this.selectedFiles.includes(file.path));
        },  
      // File operations methods
        openCreateModal(type = 'folder') {
            this.createModal = {
                type: type,
                name: '',
                fileType: 'txt',
                creating: false,
                error: null
            };
            this.showCreateModal = true;
        },

        closeCreateModal() {
            this.showCreateModal = false;
            this.createModal = {
                type: 'folder',
                name: '',
                fileType: 'txt',
                creating: false,
                error: null
            };
        },

        async createItem() {
            if (!this.createModal.name.trim()) {
                this.createModal.error = 'Name is required';
                return;
            }

            this.createModal.creating = true;
            this.createModal.error = null;

            try {
                const endpoint = this.createModal.type === 'folder' ? '/api/create-folder' : '/api/create-file';
                const payload = {
                    path: this.currentPath,
                    name: this.createModal.name.trim()
                };

                if (this.createModal.type === 'file') {
                    payload.type = this.createModal.fileType;
                }

                const response = await window.utils.apiCall(endpoint, {
                    method: 'POST',
                    body: JSON.stringify(payload)
                });

                if (response.success) {
                    window.utils.notify(`${this.createModal.type === 'folder' ? 'Folder' : 'File'} created successfully`, 'success');
                    this.closeCreateModal();
                    this.refreshDirectory();
                } else {
                    throw new Error(response.message || `Failed to create ${this.createModal.type}`);
                }
            } catch (error) {
                this.createModal.error = error.message;
                console.error('Create operation failed:', error);
            } finally {
                this.createModal.creating = false;
            }
        },

        openUploadModal() {
            this.uploadModal = {
                files: [],
                uploading: false,
                progress: 0,
                error: null,
                dragOver: false
            };
            this.showUploadModal = true;
        },

        closeUploadModal() {
            this.showUploadModal = false;
            this.uploadModal = {
                files: [],
                uploading: false,
                progress: 0,
                error: null,
                dragOver: false
            };
        },

        handleFileSelect(event) {
            const files = Array.from(event.target.files);
            this.uploadModal.files = files;
        },

        handleFileDrop(files) {
            this.uploadModal.files = Array.from(files);
            if (!this.showUploadModal) {
                this.openUploadModal();
            }
        },

        handleUploadFileDrop(files) {
            // Handle files dropped directly on the upload modal
            const fileArray = Array.from(files);
            this.uploadModal.files = [...this.uploadModal.files, ...fileArray];
            this.uploadModal.error = null; // Clear any previous errors
        },

        removeUploadFile(index) {
            this.uploadModal.files.splice(index, 1);
        },    
    async uploadFiles() {
            if (this.uploadModal.files.length === 0) {
                this.uploadModal.error = 'No files selected';
                return;
            }

            this.uploadModal.uploading = true;
            this.uploadModal.error = null;
            this.uploadModal.progress = 0;

            try {
                const formData = new FormData();
                formData.append('path', this.currentPath);
                
                this.uploadModal.files.forEach((file, index) => {
                    formData.append(`files[${index}]`, file);
                });

                const response = await fetch('/api/upload-files', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });

                const result = await response.json();

                if (result.success) {
                    window.utils.notify(`${this.uploadModal.files.length} file(s) uploaded successfully`, 'success');
                    this.closeUploadModal();
                    this.refreshDirectory();
                } else {
                    throw new Error(result.message || 'Upload failed');
                }
            } catch (error) {
                this.uploadModal.error = error.message;
                console.error('Upload failed:', error);
            } finally {
                this.uploadModal.uploading = false;
            }
        },

        openMoveModal() {
            if (this.selectedFiles.length === 0) {
                window.utils.notify('Please select files or folders to move', 'warning');
                return;
            }

            this.moveModal = {
                targetPath: this.currentPath,
                moving: false,
                error: null,
                pathPicker: {
                    currentPath: this.currentPath,
                    files: [],
                    loading: false,
                    error: null,
                    pathSegments: []
                }
            };
            this.showMoveModal = true;
            // Auto-load the path picker
            this.loadMovePathPicker(this.currentPath);
        },

        closeMoveModal() {
            this.showMoveModal = false;
            this.moveModal = {
                targetPath: '',
                moving: false,
                error: null,
                pathPicker: null
            };
        },

        // File upload and selection methods



        async loadMovePathPicker(path) {
            this.moveModal.pathPicker.loading = true;
            this.moveModal.pathPicker.error = null;

            try {
                const response = await window.utils.apiCall(`/api/directory?path=${encodeURIComponent(path)}`);

                if (response.success) {
                    this.moveModal.pathPicker.currentPath = path;
                    this.moveModal.pathPicker.files = response.data.files.filter(f => f.isDirectory);
                    this.updateMovePickerPathSegments();
                } else {
                    throw new Error(response.message || 'Failed to load directory');
                }
            } catch (error) {
                this.moveModal.pathPicker.error = error.message;
                console.error('Failed to load move path picker:', error);
            } finally {
                this.moveModal.pathPicker.loading = false;
            }
        },

        navigateMovePickerTo(path) {
            this.loadMovePathPicker(path);
        },

        navigateMovePickerHome() {
            const homePath = window.fileManagerConfig?.currentPath || '/';
            this.loadMovePathPicker(homePath);
        },

        navigateMovePickerUp() {
            const currentPath = this.moveModal.pathPicker.currentPath;
            const homePath = window.fileManagerConfig?.currentPath || '/';
            
            // Don't go above home path
            if (currentPath === homePath) {
                return;
            }
            
            const parentPath = this.getParentPath(currentPath);
            if (parentPath && parentPath !== currentPath) {
                this.loadMovePathPicker(parentPath);
            }
        },

        navigateMovePickerToSegment(segmentPath) {
            this.loadMovePathPicker(segmentPath);
        },

        updateMovePickerPathSegments() {
            const basePath = window.fileManagerConfig?.currentPath || '/';
            
            if (!this.moveModal.pathPicker.currentPath || this.moveModal.pathPicker.currentPath === basePath) {
                this.moveModal.pathPicker.pathSegments = [];
                return;
            }
            
            let relativePath = this.moveModal.pathPicker.currentPath;
            if (this.moveModal.pathPicker.currentPath.startsWith(basePath)) {
                relativePath = this.moveModal.pathPicker.currentPath.substring(basePath.length);
                if (relativePath.startsWith('/') || relativePath.startsWith('\\')) {
                    relativePath = relativePath.substring(1);
                }
            }
            
            if (!relativePath) {
                this.moveModal.pathPicker.pathSegments = [];
                return;
            }
            
            const separator = this.moveModal.pathPicker.currentPath.includes('\\') ? '\\' : '/';
            const parts = relativePath.split(separator).filter(part => part.length > 0);
            
            this.moveModal.pathPicker.pathSegments = parts.map((part, index) => {
                const fullPath = basePath + separator + parts.slice(0, index + 1).join(separator);
                return {
                    name: part,
                    path: fullPath
                };
            });
        },

        getParentPath(path) {
            const separator = path.includes('\\') ? '\\' : '/';
            const parts = path.split(separator);
            parts.pop(); // Remove last part
            const parentPath = parts.join(separator);
            return parentPath || separator; // Return root if empty
        },

        // Search methods
        openSearch() {
            this.showSearch = true;
            this.searchQuery = '';
            this.searchResults = [];
            this.searchError = null;
            this.searchFilters = {
                recursive: true,
                fileTypes: [],
                maxResults: 100,
                sortBy: 'name'
            };
            // Focus search input after modal opens
            this.$nextTick(() => {
                const searchInput = document.querySelector('#searchQuery');
                if (searchInput) {
                    searchInput.focus();
                }
            });
        },

        closeSearch() {
            this.showSearch = false;
            this.searchQuery = '';
            this.searchResults = [];
            this.searchError = null;
            this.searchLoading = false;
        },

        async performSearch() {
            if (!this.searchQuery || this.searchQuery.trim().length < 2) {
                this.searchError = 'Please enter at least 2 characters to search';
                return;
            }

            this.searchLoading = true;
            this.searchError = null;
            this.searchResults = [];

            try {
                const searchParams = {
                    path: window.fileManagerConfig?.currentPath || '/',
                    query: this.searchQuery.trim(),
                    recursive: this.searchFilters.recursive,
                    maxResults: this.searchFilters.maxResults
                };

                const response = await window.utils.apiCall('/api/search', {
                    method: 'POST',
                    body: JSON.stringify(searchParams)
                });

                if (response.success) {
                    this.searchResults = response.data.results || [];
                    
                    // Apply client-side filters
                    this.applySearchFilters();
                    
                    if (this.searchResults.length === 0) {
                        this.searchError = 'No files found matching your search criteria';
                    }
                } else {
                    throw new Error(response.message || 'Search failed');
                }
            } catch (error) {
                this.searchError = error.message;
                console.error('Search failed:', error);
            } finally {
                this.searchLoading = false;
            }
        },

        applySearchFilters() {
            let results = [...this.searchResults];

            // Filter by file types if specified
            if (this.searchFilters.fileTypes.length > 0) {
                results = results.filter(file => {
                    if (file.isDirectory) return true; // Always include directories
                    return this.searchFilters.fileTypes.includes(file.extension?.toLowerCase());
                });
            }

            // Sort results
            results.sort((a, b) => {
                // Directories first
                if (a.isDirectory && !b.isDirectory) return -1;
                if (!a.isDirectory && b.isDirectory) return 1;

                // Then by selected sort field
                switch (this.searchFilters.sortBy) {
                    case 'name':
                        return a.name.localeCompare(b.name);
                    case 'size':
                        return (b.size || 0) - (a.size || 0);
                    case 'modified':
                        return new Date(b.modified || 0) - new Date(a.modified || 0);
                    case 'path':
                        return a.path.localeCompare(b.path);
                    default:
                        return a.name.localeCompare(b.name);
                }
            });

            this.searchResults = results;
        },

        async searchOnEnter(event) {
            if (event.key === 'Enter') {
                await this.performSearch();
            }
        },

        navigateToSearchResult(file) {
            // Close search modal
            this.closeSearch();
            
            if (file.isDirectory) {
                // Navigate to the directory
                this.navigateToPath(file.path);
            } else {
                // Navigate to the parent directory and select the file
                const parentPath = this.getParentPath(file.path);
                this.navigateToPath(parentPath);
                
                // Select the file after navigation
                this.$nextTick(() => {
                    this.selectedFiles = [file.path];
                });
            }
        },

        openSearchResultLocation(file) {
            const parentPath = file.isDirectory ? file.path : this.getParentPath(file.path);
            this.closeSearch();
            this.navigateToPath(parentPath);
        },

        toggleFileTypeFilter(extension) {
            const index = this.searchFilters.fileTypes.indexOf(extension);
            if (index > -1) {
                this.searchFilters.fileTypes.splice(index, 1);
            } else {
                this.searchFilters.fileTypes.push(extension);
            }
            
            // Re-apply filters if we have results
            if (this.searchResults.length > 0) {
                this.applySearchFilters();
            }
        },

        clearSearchFilters() {
            this.searchFilters.fileTypes = [];
            this.searchFilters.recursive = true;
            this.searchFilters.maxResults = 100;
            this.searchFilters.sortBy = 'name';
            
            // Re-apply filters if we have results
            if (this.searchResults.length > 0) {
                this.applySearchFilters();
            }
        },

        get availableFileTypes() {
            // Get unique file extensions from search results
            const extensions = new Set();
            this.searchResults.forEach(file => {
                if (!file.isDirectory && file.extension) {
                    extensions.add(file.extension.toLowerCase());
                }
            });
            return Array.from(extensions).sort();
        },

        selectMoveTarget() {
            this.moveModal.targetPath = this.moveModal.pathPicker.currentPath;
            // Don't close the path picker, just update the target path
            // this.moveModal.pathPicker = null;
        },

        closeMovePathPicker() {
            this.moveModal.pathPicker = null;
        },

        async moveFiles() {
            if (this.selectedFiles.length === 0) {
                this.moveModal.error = 'No files selected';
                return;
            }

            if (!this.moveModal.targetPath) {
                this.moveModal.error = 'Please select a destination';
                return;
            }

            if (this.moveModal.targetPath === this.currentPath) {
                this.moveModal.error = 'Source and destination are the same';
                return;
            }

            this.moveModal.moving = true;
            this.moveModal.error = null;

            try {
                const response = await window.utils.apiCall('/api/move-files', {
                    method: 'POST',
                    body: JSON.stringify({
                        files: this.selectedFiles,
                        targetPath: this.moveModal.targetPath
                    })
                });

                if (response.success) {
                    window.utils.notify(`${this.selectedFiles.length} item(s) moved successfully`, 'success');
                    this.closeMoveModal();
                    this.deselectAll();
                    this.refreshDirectory();
                } else {
                    throw new Error(response.message || 'Move operation failed');
                }
            } catch (error) {
                this.moveModal.error = error.message;
                console.error('Move operation failed:', error);
            } finally {
                this.moveModal.moving = false;
            }
        },

        async deleteSelected() {
            if (this.selectedFiles.length === 0) {
                window.utils.notify('Please select files or folders to delete', 'warning');
                return;
            }

            const confirmed = confirm(`Are you sure you want to delete ${this.selectedFiles.length} item(s)? This action cannot be undone.`);
            if (!confirmed) {
                return;
            }

            try {
                const response = await window.utils.apiCall('/api/delete-files', {
                    method: 'POST',
                    body: JSON.stringify({
                        files: this.selectedFiles
                    })
                });

                if (response.success) {
                    window.utils.notify(`${this.selectedFiles.length} item(s) deleted successfully`, 'success');
                    this.deselectAll();
                    this.refreshDirectory();
                } else {
                    throw new Error(response.message || 'Delete operation failed');
                }
            } catch (error) {
                console.error('Delete operation failed:', error);
                window.utils.notify('Delete operation failed: ' + error.message, 'error');
            }
        },

        closeAllModals() {
            this.closeCreateModal();
            this.closeUploadModal();
            this.closeMoveModal();
            this.closeSettings();
            this.closePathPicker();
            this.closeSearch();
        },    
    // File icon and type methods (keeping existing functionality)
        getFileIcon(file) {
            const icons = {
                'folder': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path></svg>`,
                'pdf': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>`,
                'word': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>`,
                'excel': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm8 6a1 1 0 01-1 1H9a1 1 0 110-2h2a1 1 0 011 1zm-1 4a1 1 0 100-2H9a1 1 0 100 2h2z" clip-rule="evenodd"></path></svg>`,
                'powerpoint': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>`,
                'image': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg>`,
                'video': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>`,
                'audio': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.707.707L4.586 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.586l3.707-3.707a1 1 0 011.09-.217zM15.657 6.343a1 1 0 011.414 0A9.972 9.972 0 0119 12a9.972 9.972 0 01-1.929 5.657 1 1 0 11-1.414-1.414A7.971 7.971 0 0017 12c0-2.21-.895-4.21-2.343-5.657a1 1 0 010-1.414zm-2.829 2.828a1 1 0 011.415 0A5.983 5.983 0 0115 12a5.984 5.984 0 01-.757 2.829 1 1 0 11-1.415-1.658A3.989 3.989 0 0013 12a3.989 3.989 0 00-.172-1.171 1 1 0 010-1.658z" clip-rule="evenodd"></path></svg>`,
                'archive': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path></svg>`,
                'code': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>`,
                'text': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>`,
                'config': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path></svg>`,
                'file': `<svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>`
            };

            return icons[file.iconType] || icons['file'];
        },

        getFileIconClass(file) {
            const classes = {
                'folder': 'bg-blue-100 text-blue-600',
                'pdf': 'bg-red-100 text-red-600',
                'word': 'bg-blue-100 text-blue-600',
                'excel': 'bg-green-100 text-green-600',
                'powerpoint': 'bg-orange-100 text-orange-600',
                'image': 'bg-purple-100 text-purple-600',
                'video': 'bg-red-100 text-red-600',
                'audio': 'bg-green-100 text-green-600',
                'archive': 'bg-yellow-100 text-yellow-600',
                'code': 'bg-blue-100 text-blue-600',
                'text': 'bg-gray-100 text-gray-600',
                'file': 'bg-gray-100 text-gray-600'
            };

            return classes[file.iconType] || classes['file'];
        },

        getFileTypeLabel(file) {
            if (file.isDirectory) return 'Folder';

            const labels = {
                'pdf': 'PDF',
                'word': 'Document',
                'excel': 'Spreadsheet',
                'powerpoint': 'Presentation',
                'image': 'Image',
                'video': 'Video',
                'audio': 'Audio',
                'archive': 'Archive',
                'code': 'Code',
                'text': 'Text'
            };

            return labels[file.iconType] || (file.extension ? file.extension.toUpperCase() : 'File');
        },

        getFileTypeClass(file) {
            if (file.isDirectory) {
                return 'bg-blue-100 text-blue-800';
            }

            const classes = {
                'pdf': 'bg-red-100 text-red-800',
                'word': 'bg-blue-100 text-blue-800',
                'excel': 'bg-green-100 text-green-800',
                'powerpoint': 'bg-orange-100 text-orange-800',
                'image': 'bg-purple-100 text-purple-800',
                'video': 'bg-red-100 text-red-800',
                'audio': 'bg-green-100 text-green-800',
                'archive': 'bg-yellow-100 text-yellow-800',
                'code': 'bg-blue-100 text-blue-800',
                'text': 'bg-gray-100 text-gray-800'
            };

            return classes[file.iconType] || 'bg-gray-100 text-gray-800';
        },    
    // Settings methods (keeping existing functionality)
        openSettings() {
            this.settings.currentPath = this.currentPath;
            this.settings.newPath = '';
            this.settings.viewMode = this.viewMode;
            this.settings.pathError = null;
            this.settings.pathValid = false;
            this.settings.saving = false;
            this.showSettings = true;
        },

        closeSettings() {
            if (this.settings.validationTimeout) {
                clearTimeout(this.settings.validationTimeout);
                this.settings.validationTimeout = null;
            }

            this.showSettings = false;
            this.settings.newPath = '';
            this.settings.pathError = null;
            this.settings.pathValid = false;
        },

        async validatePath(path) {
            if (!path || path.trim().length === 0) {
                this.settings.pathError = null;
                this.settings.pathValid = false;
                return;
            }

            if (this.settings.validationTimeout) {
                clearTimeout(this.settings.validationTimeout);
            }

            this.settings.validationTimeout = setTimeout(async () => {
                try {
                    const response = await window.utils.apiCall('/api/validate-path', {
                        method: 'POST',
                        body: JSON.stringify({
                            path: path.trim()
                        })
                    });

                    if (response.success) {
                        this.settings.pathError = null;
                        this.settings.pathValid = true;
                    } else {
                        this.settings.pathError = response.message || 'Invalid path';
                        this.settings.pathValid = false;
                    }
                } catch (error) {
                    this.settings.pathError = 'Failed to validate path: ' + error.message;
                    this.settings.pathValid = false;
                }
            }, 500);
        },

        async saveSettings() {
            this.settings.saving = true;
            this.settings.pathError = null;

            try {
                const settingsData = {
                    viewMode: this.settings.viewMode,
                    showHiddenFiles: this.settings.showHiddenFiles
                };

                if (this.settings.newPath && this.settings.newPath.trim().length > 0) {
                    settingsData.defaultPath = this.settings.newPath.trim();
                }

                const response = await window.utils.apiCall('/api/settings', {
                    method: 'POST',
                    body: JSON.stringify(settingsData)
                });

                if (response.success) {
                    this.viewMode = this.settings.viewMode;

                    if (settingsData.defaultPath) {
                        window.utils.notify('Settings saved successfully. Reloading...', 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        window.utils.notify('Settings saved successfully', 'success');
                        this.closeSettings();
                    }
                } else {
                    throw new Error(response.message || 'Failed to save settings');
                }

            } catch (error) {
                this.settings.pathError = error.message || 'Failed to save settings';
                console.error('Settings save failed:', error);
                window.utils.notify('Failed to save settings: ' + error.message, 'error');
            } finally {
                this.settings.saving = false;
            }
        },

        // Path picker methods (keeping existing functionality)
        async openPathPicker() {
            try {
                const startPath = this.settings.newPath || this.settings.currentPath || window.fileManagerConfig?.currentPath || '/';
                const response = await window.utils.apiCall(`/api/directory?path=${encodeURIComponent(startPath)}`);

                if (response.success) {
                    this.showPathPicker = true;
                    this.pathPicker = {
                        currentPath: startPath,
                        files: response.data.files.filter(f => f.isDirectory),
                        loading: false,
                        error: null,
                        pathSegments: []
                    };
                    this.updatePickerPathSegments();
                }
            } catch (error) {
                window.utils.notify('Failed to open path picker: ' + error.message, 'error');
            }
        },

        async navigatePickerTo(path) {
            this.pathPicker.loading = true;
            this.pathPicker.error = null;

            try {
                const response = await window.utils.apiCall(`/api/directory?path=${encodeURIComponent(path)}`);

                if (response.success) {
                    this.pathPicker.currentPath = path;
                    this.pathPicker.files = response.data.files.filter(f => f.isDirectory);
                    this.updatePickerPathSegments();
                } else {
                    throw new Error(response.message || 'Failed to load directory');
                }
            } catch (error) {
                this.pathPicker.error = error.message;
            } finally {
                this.pathPicker.loading = false;
            }
        },

        updatePickerPathSegments() {
            const basePath = window.fileManagerConfig?.currentPath || '/';

            if (!this.pathPicker.currentPath || this.pathPicker.currentPath === basePath) {
                this.pathPicker.pathSegments = [];
                return;
            }

            let relativePath = this.pathPicker.currentPath;
            if (this.pathPicker.currentPath.startsWith(basePath)) {
                relativePath = this.pathPicker.currentPath.substring(basePath.length);
                if (relativePath.startsWith('/') || relativePath.startsWith('\\')) {
                    relativePath = relativePath.substring(1);
                }
            }

            if (!relativePath) {
                this.pathPicker.pathSegments = [];
                return;
            }

            const separator = this.pathPicker.currentPath.includes('\\') ? '\\' : '/';
            const parts = relativePath.split(separator).filter(part => part.length > 0);

            this.pathPicker.pathSegments = parts.map((part, index) => {
                const fullPath = basePath + separator + parts.slice(0, index + 1).join(separator);
                return {
                    name: part,
                    path: fullPath
                };
            });
        },

        selectPickerPath() {
            this.settings.newPath = this.pathPicker.currentPath;
            this.validatePath(this.pathPicker.currentPath);
            this.closePathPicker();
        },

        closePathPicker() {
            this.showPathPicker = false;
            this.pathPicker = null;
        }
    }
}