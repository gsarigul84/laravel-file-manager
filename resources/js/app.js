import './bootstrap';
// import Alpine from 'alpinejs';

// // Make Alpine available globally for debugging
// window.Alpine = Alpine;

// // Global utility functions
// window.utils = {
//     // Format file size
//     formatFileSize(bytes) {
//         if (bytes === 0) return '0 Bytes';
//         const k = 1024;
//         const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
//         const i = Math.floor(Math.log(bytes) / Math.log(k));
//         return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
//     },
    
//     // Format date
//     formatDate(dateString) {
//         const date = new Date(dateString);
//         return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
//     },
    
//     // Get file extension
//     getFileExtension(filename) {
//         return filename.slice((filename.lastIndexOf(".") - 1 >>> 0) + 2);
//     },
    
//     // Determine file type from extension
//     getFileType(filename) {
//         const ext = this.getFileExtension(filename).toLowerCase();
        
//         // Image files
//         if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'].includes(ext)) {
//             return 'image';
//         }
        
//         // Document files
//         if (['pdf', 'doc', 'docx', 'txt', 'rtf'].includes(ext)) {
//             return 'document';
//         }
        
//         // Spreadsheet files
//         if (['xls', 'xlsx', 'csv'].includes(ext)) {
//             return 'spreadsheet';
//         }
        
//         // Presentation files
//         if (['ppt', 'pptx'].includes(ext)) {
//             return 'presentation';
//         }
        
//         // Archive files
//         if (['zip', 'rar', '7z', 'tar', 'gz'].includes(ext)) {
//             return 'archive';
//         }
        
//         // Video files
//         if (['mp4', 'avi', 'mkv', 'mov', 'wmv', 'flv'].includes(ext)) {
//             return 'video';
//         }
        
//         // Audio files
//         if (['mp3', 'wav', 'flac', 'aac', 'ogg'].includes(ext)) {
//             return 'audio';
//         }
        
//         return 'file';
//     },
    
//     // Show notification
//     notify(message, type = 'info') {
//         window.dispatchEvent(new CustomEvent('notify', {
//             detail: { message, type }
//         }));
//     },
    
//     // API helper
//     async apiCall(url, options = {}) {
//         const defaultOptions = {
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
//             }
//         };
        
//         const mergedOptions = {
//             ...defaultOptions,
//             ...options,
//             headers: {
//                 ...defaultOptions.headers,
//                 ...options.headers
//             }
//         };
        
//         try {
//             const response = await fetch(url, mergedOptions);
            
//             if (!response.ok) {
//                 throw new Error(`HTTP error! status: ${response.status}`);
//             }
            
//             return await response.json();
//         } catch (error) {
//             console.error('API call failed:', error);
//             this.notify('An error occurred while communicating with the server', 'error');
//             throw error;
//         }
//     }
// };

// // Global Alpine.js data and methods
// Alpine.data('app', () => ({
//     // Global app state
//     loading: false,
    
//     // Set loading state
//     setLoading(state) {
//         this.loading = state;
//     },
    
//     // Handle global errors
//     handleError(error) {
//         console.error('Application error:', error);
//         window.utils.notify(error.message || 'An unexpected error occurred', 'error');
//     }
// }));

// // Start Alpine
// Alpine.start();
