// Common JavaScript utilities for Hospital Management System

// API Helper Functions
const API = {
    baseUrl: '/Hospital/api',
    
    async request(endpoint, options = {}) {
        try {
            const response = await fetch(`${this.baseUrl}${endpoint}`, {
                ...options,
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('API request failed:', error);
            return { success: false, message: 'Network error. Please try again.' };
        }
    },
    
    async get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    },
    
    async post(endpoint, body) {
        // Special-case: send form-encoded for auth login to maximize compatibility
        // Some environments may not populate php://input as expected for JSON; the
        // server accepts form-encoded POSTs reliably. For other endpoints, send JSON.
        if (endpoint.includes('/auth.php') && endpoint.includes('action=login')) {
            const formBody = Object.keys(body).map(k => encodeURIComponent(k) + '=' + encodeURIComponent(body[k])).join('&');
            return this.request(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formBody
            });
        }

        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(body)
        });
    },
    
    async put(endpoint, body) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body)
        });
    },
    
    async delete(endpoint, body) {
        return this.request(endpoint, {
            method: 'DELETE',
            body: JSON.stringify(body)
        });
    },
    
    async uploadFile(endpoint, formData) {
        try {
            const response = await fetch(`${this.baseUrl}${endpoint}`, {
                method: 'POST',
                body: formData
            });
            return await response.json();
        } catch (error) {
            console.error('File upload failed:', error);
            return { success: false, message: 'Upload failed. Please try again.' };
        }
    }
};

// Alert Functions
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

function showSuccess(message) {
    showAlert(message, 'success');
}

function showError(message) {
    showAlert(message, 'error');
}

function showWarning(message) {
    showAlert(message, 'warning');
}

function showInfo(message) {
    showAlert(message, 'info');
}

// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Close modal when clicking outside
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
    }
});

// Format date and time
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}

function formatDateTime(dateTimeString) {
    const date = new Date(dateTimeString);
    return date.toLocaleString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Format currency
function formatCurrency(amount) {
    return '₹' + parseFloat(amount).toFixed(2);
}

// Status badge helper
function getStatusBadge(status) {
    const statusClass = `status-${status.toLowerCase().replace(' ', '-')}`;
    return `<span class="status-badge ${statusClass}">${status}</span>`;
}

// Loading indicator
function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '<div class="loading"></div> Loading...';
    }
}

function hideLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '';
    }
}

// Form validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    // Allow international formats: 10-15 digits with optional + and spaces/dashes
    const re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
    return re.test(phone.replace(/[\s\-\(\)]/g, ''));
}

// Check session
async function checkSession() {
    const result = await API.get('/auth.php?action=check_session');
    return result.success;
}

// Logout
async function logout() {
    const result = await API.post('/auth.php?action=logout');
    if (result.success) {
        window.location.href = '/Hospital/index.php';
    }
}

// Notification polling
let notificationInterval;

async function loadNotifications() {
    const result = await API.get('/notifications.php?unread_only=true');
    if (result.success) {
        updateNotificationBadge(result.data.unread_count);
    }
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notification-badge .badge');
    if (badge) {
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
}

function startNotificationPolling() {
    loadNotifications(); // Load immediately
    notificationInterval = setInterval(loadNotifications, 30000); // Every 30 seconds
}

function stopNotificationPolling() {
    if (notificationInterval) {
        clearInterval(notificationInterval);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Start notification polling if user is logged in
    if (document.querySelector('.user-info')) {
        startNotificationPolling();
    }
});

// Debounce function for search inputs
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

// Sanitize HTML to prevent XSS
function sanitizeHTML(str) {
    const temp = document.createElement('div');
    temp.textContent = str;
    return temp.innerHTML;
}
