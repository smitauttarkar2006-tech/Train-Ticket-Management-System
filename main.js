// Train Ticket Management System - Main JavaScript

// Utility function to show alerts
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

// Utility function to validate email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Utility function to format date
function formatDate(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('en-US', options);
}

// Utility function to confirm action
function confirmAction(message) {
    return confirm(message);
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (input.value.trim() === '') {
            input.style.borderColor = '#f39c12';
            isValid = false;
        } else {
            input.style.borderColor = '';
        }
    });
    
    return isValid;
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Search functionality
function searchTrains() {
    const fromCity = document.getElementById('from_city').value;
    const toCity = document.getElementById('to_city').value;
    const travelDate = document.getElementById('travel_date').value;
    
    if (!fromCity || !toCity || !travelDate) {
        showAlert('Please fill all search fields', 'warning');
        return;
    }
    
    // Redirect to search results page
    window.location.href = `train_list.php?from=${fromCity}&to=${toCity}&date=${travelDate}`;
}

// Logout confirmation
function confirmLogout() {
    if (confirmAction('Are you sure you want to logout?')) {
        window.location.href = '../auth/logout.php';
    }
}

// Calculate fare
function calculateFare(basePrice, distance) {
    const pricePerKm = 5; // $5 per km
    return basePrice + (distance * pricePerKm);
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Add tooltips to elements with title attribute
    const elementsWithTitle = document.querySelectorAll('[title]');
    elementsWithTitle.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.textContent = this.getAttribute('title');
            tooltip.style.position = 'absolute';
            tooltip.style.backgroundColor = '#333';
            tooltip.style.color = '#fff';
            tooltip.style.padding = '5px 10px';
            tooltip.style.borderRadius = '4px';
            tooltip.style.zIndex = '1000';
            document.body.appendChild(tooltip);
        });
    });
});

// Export functions for global use
window.showAlert = showAlert;
window.validateEmail = validateEmail;
window.formatDate = formatDate;
window.confirmAction = confirmAction;
window.validateForm = validateForm;
window.formatCurrency = formatCurrency;
window.searchTrains = searchTrains;
window.confirmLogout = confirmLogout;
window.calculateFare = calculateFare;
