/* ========================================
   FaceAttend - Main JavaScript
   ======================================== */

// Global Variables
let sidebarCollapsed = false;
let currentView = 'card';
let selectedItems = new Set();

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize Application
function initializeApp() {
    // Set current date on pages that need it
    setCurrentDate();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize sidebar toggle
    initializeSidebar();
    
    // Initialize form validations
    initializeFormValidations();
    
    // Auto-hide notifications
    initializeNotifications();
}

// Sidebar Functions
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    
    sidebarCollapsed = !sidebarCollapsed;
    
    if (sidebarCollapsed) {
        sidebar.classList.add('collapsed');
        mainContent.classList.add('expanded');
        localStorage.setItem('sidebarCollapsed', 'true');
    } else {
        sidebar.classList.remove('collapsed');
        mainContent.classList.remove('expanded');
        localStorage.setItem('sidebarCollapsed', 'false');
    }
}

function initializeSidebar() {
    // Restore sidebar state from localStorage
    const savedState = localStorage.getItem('sidebarCollapsed');
    if (savedState === 'true') {
        toggleSidebar();
    }
    
    // Close sidebar on mobile when clicking outside
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const isClickInsideSidebar = sidebar.contains(e.target);
        const isToggleButton = e.target.closest('.toggle-sidebar');
        
        if (!isClickInsideSidebar && !isToggleButton && window.innerWidth <= 768) {
            sidebar.classList.remove('active');
        }
    });
}

// Date Functions
function setCurrentDate() {
    const dateElements = document.querySelectorAll('[data-current-date]');
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateString = now.toLocaleDateString('id-ID', options);
    
    dateElements.forEach(element => {
        element.textContent = dateString;
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

function formatTime(timeString) {
    return timeString.substring(0, 5);
}

// Notification System
function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow-lg`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas ${getNotificationIcon(type)} me-2"></i>
            <span>${message}</span>
            <button type="button" class="btn-close ms-3" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after duration
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, duration);
    
    // Add fade-in animation
    setTimeout(() => {
        notification.classList.add('fade-in');
    }, 10);
}

function getNotificationIcon(type) {
    const icons = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    return icons[type] || icons.info;
}

function initializeNotifications() {
    // Auto-hide existing alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    });
}

// Confirmation Dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        if (typeof callback === 'function') {
            callback();
        }
        return true;
    }
    return false;
}

// Loading States
function setLoading(element, loading = true) {
    if (loading) {
        element.disabled = true;
        element.setAttribute('data-original-text', element.innerHTML);
        element.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
    } else {
        element.disabled = false;
        const originalText = element.getAttribute('data-original-text');
        if (originalText) {
            element.innerHTML = originalText;
        }
    }
}

// Form Validation
function initializeFormValidations() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// View Toggle (Card/Table)
function toggleView(view) {
    currentView = view;
    const cardView = document.getElementById('cardView');
    const tableView = document.getElementById('tableView');
    
    if (cardView && tableView) {
        if (view === 'card') {
            cardView.style.display = 'block';
            tableView.style.display = 'none';
        } else {
            cardView.style.display = 'none';
            tableView.style.display = 'block';
        }
    }
    
    // Update button states
    const cardBtn = document.querySelector('[onclick="toggleView(\'card\')"]');
    const tableBtn = document.querySelector('[onclick="toggleView(\'table\')"]');
    
    if (cardBtn && tableBtn) {
        if (view === 'card') {
            cardBtn.classList.add('active');
            tableBtn.classList.remove('active');
        } else {
            tableBtn.classList.add('active');
            cardBtn.classList.remove('active');
        }
    }
}

// Selection Management
function toggleSelection(id) {
    if (selectedItems.has(id)) {
        selectedItems.delete(id);
    } else {
        selectedItems.add(id);
    }
    updateSelectAllCheckbox();
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox:not(:disabled)');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
        const id = parseInt(checkbox.value);
        if (selectAll.checked) {
            selectedItems.add(id);
        } else {
            selectedItems.delete(id);
        }
    });
}

function updateSelectAllCheckbox() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox:not(:disabled)');
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked:not(:disabled)');
    
    if (selectAll) {
        selectAll.checked = checkboxes.length > 0 && checkboxes.length === checkedBoxes.length;
        selectAll.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < checkboxes.length;
    }
}

function getSelectedItems() {
    return Array.from(selectedItems);
}

function clearSelection() {
    selectedItems.clear();
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    updateSelectAllCheckbox();
}

// Filter Functions
function applyFilters() {
    const filters = {
        date: document.getElementById('filterDate')?.value,
        startDate: document.getElementById('startDate')?.value,
        endDate: document.getElementById('endDate')?.value,
        department: document.getElementById('deptFilter')?.value,
        status: document.getElementById('statusFilter')?.value
    };
    
    // Trigger filter event
    const event = new CustomEvent('filtersApplied', { detail: filters });
    document.dispatchEvent(event);
    
    showNotification('Filter diterapkan', 'success');
}

function resetFilters() {
    const filterElements = document.querySelectorAll('input[type="date"], select');
    filterElements.forEach(element => {
        element.value = '';
    });
    
    applyFilters();
}

// Export Functions
function exportToExcel() {
    showNotification('Mengexport ke Excel...', 'info');
    setTimeout(() => {
        showNotification('Laporan berhasil diexport ke Excel!', 'success');
    }, 1500);
}

function exportToPDF() {
    showNotification('Mengexport ke PDF...', 'info');
    setTimeout(() => {
        showNotification('Laporan berhasil diexport ke PDF!', 'success');
    }, 1500);
}

function exportToCSV() {
    showNotification('Mengexport ke CSV...', 'info');
    setTimeout(() => {
        showNotification('Laporan berhasil diexport ke CSV!', 'success');
    }, 1500);
}

// Print Function
function printReport() {
    window.print();
}

// Modal Functions
function showModal(modalId) {
    const modal = new bootstrap.Modal(document.getElementById(modalId));
    modal.show();
}

function hideModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

function showPhoto(photoSrc) {
    const modalPhoto = document.getElementById('modalPhoto');
    if (modalPhoto) {
        modalPhoto.src = photoSrc;
        showModal('photoModal');
    }
}

// Tooltip Initialization
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// API Helper
async function apiCall(url, options = {}) {
    try {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                ...options.headers
            },
            ...options
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'danger');
        throw error;
    }
}

// Local Storage Helpers
function saveToLocalStorage(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
}

function getFromLocalStorage(key) {
    const data = localStorage.getItem(key);
    return data ? JSON.parse(data) : null;
}

function removeFromLocalStorage(key) {
    localStorage.removeItem(key);
}

// Number Formatting
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}

// Debounce Function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Throttle Function
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Mobile Menu Toggle
function toggleMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}

// Keyboard Shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('input[type="search"], input[placeholder*="Cari"]');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Escape to close modals
    if (e.key === 'Escape') {
        const openModal = document.querySelector('.modal.show');
        if (openModal) {
            const modal = bootstrap.Modal.getInstance(openModal);
            if (modal) {
                modal.hide();
            }
        }
    }
});

// Page Visibility Change
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        // Page is hidden
        console.log('Page hidden');
    } else {
        // Page is visible
        console.log('Page visible');
        // Refresh data if needed
    }
});

// Before Unload
window.addEventListener('beforeunload', function(e) {
    // Stop camera if it's running
    if (window.stream) {
        window.stream.getTracks().forEach(track => track.stop());
    }
});

// Error Handling
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
    showNotification('Terjadi kesalahan yang tidak terduga', 'error');
});

// Export to global scope
window.FaceAttend = {
    toggleSidebar,
    showNotification,
    confirmAction,
    setLoading,
    toggleView,
    toggleSelection,
    applyFilters,
    resetFilters,
    exportToExcel,
    exportToPDF,
    exportToCSV,
    printReport,
    showModal,
    hideModal,
    showPhoto,
    apiCall,
    formatDate,
    formatTime,
    formatNumber,
    formatCurrency,
    saveToLocalStorage,
    getFromLocalStorage,
    removeFromLocalStorage,
    debounce,
    throttle
};