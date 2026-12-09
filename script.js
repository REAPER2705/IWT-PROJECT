/**
 * Student Registration System - JavaScript
 * Client-side validation and interactivity
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Toggle Password Visibility
    const togglePasswordBtn = document.getElementById('togglePassword');
    const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function(e) {
            e.preventDefault();
            togglePasswordVisibility(passwordInput, togglePasswordBtn);
        });
    }

    if (toggleConfirmPasswordBtn) {
        toggleConfirmPasswordBtn.addEventListener('click', function(e) {
            e.preventDefault();
            togglePasswordVisibility(confirmPasswordInput, toggleConfirmPasswordBtn);
        });
    }

    // Form submission validation
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
            }
        });

        // Real-time input validation
        const inputs = registrationForm.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    }
});

/**
 * Toggle password visibility
 */
function togglePasswordVisibility(inputElement, buttonElement) {
    if (inputElement.type === 'password') {
        inputElement.type = 'text';
        buttonElement.textContent = '🙈';
    } else {
        inputElement.type = 'password';
        buttonElement.textContent = '👁';
    }
}

/**
 * Validate entire form
 */
function validateForm() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const mobile = document.getElementById('mobile').value.trim();
    const gender = document.getElementById('gender').value;
    const course = document.getElementById('course').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    let isValid = true;

    // Validate name
    if (!name) {
        showError('name', 'Name is required');
        isValid = false;
    } else if (name.length < 3) {
        showError('name', 'Name must be at least 3 characters');
        isValid = false;
    } else if (!/^[a-zA-Z\s]+$/.test(name)) {
        showError('name', 'Name can only contain letters and spaces');
        isValid = false;
    } else {
        clearError('name');
    }

    // Validate email
    if (!email) {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email)) {
        showError('email', 'Invalid email format');
        isValid = false;
    } else {
        clearError('email');
    }

    // Validate mobile
    if (!mobile) {
        showError('mobile', 'Mobile number is required');
        isValid = false;
    } else if (!/^[0-9]{10}$/.test(mobile)) {
        showError('mobile', 'Mobile must be exactly 10 digits');
        isValid = false;
    } else {
        clearError('mobile');
    }

    // Validate gender
    if (!gender) {
        showError('gender', 'Please select a gender');
        isValid = false;
    } else {
        clearError('gender');
    }

    // Validate course
    if (!course) {
        showError('course', 'Please select a course');
        isValid = false;
    } else {
        clearError('course');
    }

    // Validate password
    if (!password) {
        showError('password', 'Password is required');
        isValid = false;
    } else if (password.length < 6) {
        showError('password', 'Password must be at least 6 characters');
        isValid = false;
    } else {
        clearError('password');
    }

    // Validate confirm password
    if (!confirmPassword) {
        showError('confirm_password', 'Please confirm your password');
        isValid = false;
    } else if (password !== confirmPassword) {
        showError('confirm_password', 'Passwords do not match');
        isValid = false;
    } else {
        clearError('confirm_password');
    }

    return isValid;
}

/**
 * Validate individual field
 */
function validateField(field) {
    const fieldName = field.id;

    switch (fieldName) {
        case 'name':
            const name = field.value.trim();
            if (!name || name.length < 3 || !/^[a-zA-Z\s]+$/.test(name)) {
                showError(fieldName, 'Invalid name');
            } else {
                clearError(fieldName);
            }
            break;

        case 'email':
            const email = field.value.trim();
            if (!email || !isValidEmail(email)) {
                showError(fieldName, 'Invalid email');
            } else {
                clearError(fieldName);
            }
            break;

        case 'mobile':
            const mobile = field.value.trim();
            if (!mobile || !/^[0-9]{10}$/.test(mobile)) {
                showError(fieldName, 'Must be 10 digits');
            } else {
                clearError(fieldName);
            }
            break;

        case 'password':
            const password = field.value;
            if (!password || password.length < 6) {
                showError(fieldName, 'Min 6 characters');
            } else {
                clearError(fieldName);
            }
            break;

        case 'confirm_password':
            const confirmPassword = field.value;
            const passwordField = document.getElementById('password');
            if (!confirmPassword || confirmPassword !== passwordField.value) {
                showError(fieldName, 'Passwords do not match');
            } else {
                clearError(fieldName);
            }
            break;
    }
}

/**
 * Validate email format
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Show error message below field
 */
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;

    // Remove existing error if present
    const existingError = field.parentElement.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }

    // Add error styling
    field.classList.add('error-field');

    // Create and append error message
    const errorMessage = document.createElement('small');
    errorMessage.className = 'error-message';
    errorMessage.style.color = '#e74c3c';
    errorMessage.style.marginTop = '5px';
    errorMessage.style.display = 'block';
    errorMessage.textContent = '⚠ ' + message;
    field.parentElement.appendChild(errorMessage);
}

/**
 * Clear error message
 */
function clearError(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;

    // Remove error styling
    field.classList.remove('error-field');

    // Remove error message
    const errorMessage = field.parentElement.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

/**
 * Add CSS for error field styling
 */
const style = document.createElement('style');
style.textContent = `
    .error-field {
        border-color: #e74c3c !important;
        background-color: #fff5f5 !important;
    }
`;
document.head.appendChild(style);
