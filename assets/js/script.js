// Bus Ticket Booking System - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functions
    initFormValidation();
    initPaymentMethods();
    initDateValidation();
    initMobileValidation();
    initGoogleSignIn();
    initGallery();
    initAdminPanel();
    initSMSNotification();
    initPDFGeneration();
});

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showAlert('Please fill all required fields correctly.', 'danger');
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
        } else {
            field.classList.remove('error');
        }
    });
    
    // Email validation
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailField.value)) {
            emailField.classList.add('error');
            isValid = false;
            showAlert('Please enter a valid email address.', 'danger');
        }
    }
    
    return isValid;
}

// Mobile Number Validation (10 digits only)
function initMobileValidation() {
    const mobileFields = document.querySelectorAll('input[name="mobile"], input[name="passenger_mobile"]');
    
    mobileFields.forEach(field => {
        field.addEventListener('input', function() {
            // Remove non-numeric characters
            this.value = this.value.replace(/\D/g, '');
            
            // Limit to 10 digits
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });
        
        field.addEventListener('blur', function() {
            if (this.value.length !== 10) {
                this.classList.add('error');
                showAlert('Mobile number must be exactly 10 digits.', 'danger');
            } else {
                this.classList.remove('error');
            }
        });
    });
}

// Date Validation (No past dates)
function initDateValidation() {
    const dateFields = document.querySelectorAll('input[type="date"]');
    
    dateFields.forEach(field => {
        const today = new Date().toISOString().split('T')[0];
        field.setAttribute('min', today);
        
        field.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                this.classList.add('error');
                showAlert('Please select a future date.', 'danger');
                this.value = '';
            } else {
                this.classList.remove('error');
            }
        });
    });
}

// Payment Methods
function initPaymentMethods() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentInput = document.querySelector('input[name="payment_method"]');
    
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            // Remove selected class from all methods
            paymentMethods.forEach(m => m.classList.remove('selected'));
            
            // Add selected class to clicked method
            this.classList.add('selected');
            
            // Update hidden input
            if (paymentInput) {
                paymentInput.value = this.dataset.method;
            }
        });
    });
}

// Google Sign-In Integration
function initGoogleSignIn() {
    // Google Sign-In API
    if (typeof google !== 'undefined') {
        google.accounts.id.initialize({
            client_id: 'YOUR_GOOGLE_CLIENT_ID', // Replace with your Google Client ID
            callback: handleGoogleSignIn
        });
        
        google.accounts.id.renderButton(
            document.getElementById('google-signin'),
            { theme: 'outline', size: 'large' }
        );
    }
}

function handleGoogleSignIn(response) {
    // Decode the JWT token
    const responsePayload = decodeJwtResponse(response.credential);
    
    // Send to server for verification
    fetch('auth/google_signin.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            google_id: responsePayload.sub,
            name: responsePayload.name,
            email: responsePayload.email,
            picture: responsePayload.picture
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Successfully signed in with Google!', 'success');
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1500);
        } else {
            showAlert(data.message, 'danger');
        }
    })
    .catch(error => {
        showAlert('Error during Google sign-in.', 'danger');
    });
}

function decodeJwtResponse(token) {
    var base64Url = token.split('.')[1];
    var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    var jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
    }).join(''));
    return JSON.parse(jsonPayload);
}

// Gallery Lightbox
function initGallery() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const imgSrc = this.querySelector('img').src;
            const title = this.querySelector('.gallery-overlay h3')?.textContent || '';
            openLightbox(imgSrc, title);
        });
    });
}

function openLightbox(imgSrc, title) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <span class="lightbox-close">&times;</span>
            <img src="${imgSrc}" alt="${title}">
            <h3>${title}</h3>
        </div>
    `;
    
    document.body.appendChild(lightbox);
    
    // Close lightbox
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox || e.target.classList.contains('lightbox-close')) {
            document.body.removeChild(lightbox);
        }
    });
}

// Admin Panel Functions
function initAdminPanel() {
    const adminForms = document.querySelectorAll('.admin-form');
    
    adminForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitAdminForm(this);
        });
    });
}

function submitAdminForm(form) {
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            if (data.redirect) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            }
        } else {
            showAlert(data.message, 'danger');
        }
    })
    .catch(error => {
        showAlert('Error occurred. Please try again.', 'danger');
    });
}

// SMS Notification
function initSMSNotification() {
    // This would integrate with an SMS service like Twilio
    // For demo purposes, we'll simulate SMS sending
}

function sendSMS(phoneNumber, message) {
    // Simulate SMS sending
    console.log(`SMS to ${phoneNumber}: ${message}`);
    
    // In production, integrate with SMS service
    // fetch('sms/send.php', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify({ phone: phoneNumber, message: message })
    // });
}

// PDF Generation
function initPDFGeneration() {
    const generatePDFButtons = document.querySelectorAll('.generate-pdf');
    
    generatePDFButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.dataset.bookingId;
            generateTicketPDF(bookingId);
        });
    });
}

function generateTicketPDF(bookingId) {
    fetch(`pdf/generate_ticket.php?booking_id=${bookingId}`)
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `ticket_${bookingId}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    })
    .catch(error => {
        showAlert('Error generating PDF. Please try again.', 'danger');
    });
}

// Utility Functions
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Add new alert
    document.body.insertBefore(alertDiv, document.body.firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 5000);
}

// Bus Search and Filter
function searchBuses() {
    const fromLocation = document.getElementById('from_location').value;
    const toLocation = document.getElementById('to_location').value;
    const date = document.getElementById('travel_date').value;
    
    if (!fromLocation || !toLocation || !date) {
        showAlert('Please fill all search fields.', 'warning');
        return;
    }
    
    // Show loading
    const resultsContainer = document.getElementById('search-results');
    resultsContainer.innerHTML = '<div class="loading">Searching buses...</div>';
    
    // Simulate API call
    setTimeout(() => {
        fetchBuses(fromLocation, toLocation, date);
    }, 1000);
}

function fetchBuses(from, to, date) {
    fetch(`api/search_buses.php?from=${from}&to=${to}&date=${date}`)
    .then(response => response.json())
    .then(data => {
        displayBusResults(data);
    })
    .catch(error => {
        showAlert('Error searching buses. Please try again.', 'danger');
    });
}

function displayBusResults(buses) {
    const resultsContainer = document.getElementById('search-results');
    
    if (buses.length === 0) {
        resultsContainer.innerHTML = '<div class="alert alert-warning">No buses found for the selected criteria.</div>';
        return;
    }
    
    let html = '<div class="grid grid-2">';
    buses.forEach(bus => {
        html += `
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">${bus.bus_name}</h3>
                    <p><strong>From:</strong> ${bus.from_location}</p>
                    <p><strong>To:</strong> ${bus.to_location}</p>
                    <p><strong>Departure:</strong> ${bus.departure_time}</p>
                    <p><strong>Arrival:</strong> ${bus.arrival_time}</p>
                    <p><strong>Available Seats:</strong> ${bus.available_seats}</p>
                    <p class="card-price">₹${bus.fare}</p>
                    <button class="btn btn-primary" onclick="bookBus(${bus.id})">Book Now</button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    
    resultsContainer.innerHTML = html;
}

function bookBus(busId) {
    // Redirect to booking form
    window.location.href = `booking.php?bus_id=${busId}`;
}

// Tour Details Modal
function showTourDetails(tourId) {
    fetch(`api/tour_details.php?id=${tourId}`)
    .then(response => response.json())
    .then(tour => {
        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.innerHTML = `
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>${tour.name}</h2>
                <img src="assets/images/tours/${tour.image}" alt="${tour.name}">
                <p><strong>Duration:</strong> ${tour.duration}</p>
                <p><strong>Price:</strong> ₹${tour.price}</p>
                <p><strong>Stops:</strong> ${tour.stops}</p>
                <p><strong>Night Rest:</strong> ${tour.night_rest}</p>
                <p><strong>Lunch Details:</strong> ${tour.lunch_details}</p>
                <p>${tour.description}</p>
                <button class="btn btn-primary" onclick="bookTour(${tour.id})">Book Tour</button>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Close modal
        const closeBtn = modal.querySelector('.close');
        closeBtn.onclick = () => document.body.removeChild(modal);
        
        modal.onclick = (e) => {
            if (e.target === modal) {
                document.body.removeChild(modal);
            }
        };
    });
}

function bookTour(tourId) {
    window.location.href = `tour_booking.php?tour_id=${tourId}`;
}

// Responsive Navigation
function toggleMobileMenu() {
    const navLinks = document.querySelector('.nav-links');
    navLinks.classList.toggle('active');
}

// Add mobile menu button if needed
const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
}

// Smooth Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Auto-hide alerts after 5 seconds
setInterval(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
        }
    });
}, 5000); 