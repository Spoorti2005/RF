// jQuery Document Ready
$(document).ready(function() {
    // Password strength indicator
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = checkPasswordStrength(password);
        updatePasswordStrength(strength);
    });

    // Confirm password validation
    $('#confirm_password').on('input', function() {
        const password = $('#password').val();
        const confirmPassword = $(this).val();
        validatePasswordMatch(password, confirmPassword);
    });

    // Confirm email validation
    $('#confirm_email').on('input', function() {
        const email = $('#email').val();
        const confirmEmail = $(this).val();
        validateEmailMatch(email, confirmEmail);
    });

    // Real-time input validation
    $('input, select, textarea').on('blur', function() {
        validateField($(this));
    });

    // Range slider display
    $('#skill_level').on('input', function() {
        $('#skill_level_value').text($(this).val());
    });

    // File upload preview for profile picture
    $('#profile_picture').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (!file.type.startsWith('image/')) {
                showError('profile_picture', 'Please select an image file');
                $(this).val('');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                showError('profile_picture', 'Image size should be less than 5MB');
                $(this).val('');
                return;
            }
            previewImage(file, '#profile_preview');
            hideError('profile_picture');
        }
    });

    // Form submission validation
    $('#registration_form').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }
    });

    // Delete confirmation
    $('.btn-delete').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
            e.preventDefault();
            return false;
        }
    });

    // Search filter functionality
    $('#search_input').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        filterTable(searchTerm);
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
});

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    return strength;
}

// Update password strength indicator
function updatePasswordStrength(strength) {
    const strengthText = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const strengthColors = ['#e74c3c', '#e67e22', '#f39c12', '#3498db', '#2ecc71'];
    
    $('#password_strength').text('Strength: ' + strengthText[strength - 1] || 'Very Weak');
    $('#password_strength').css('color', strengthColors[strength - 1] || '#e74c3c');
}

// Validate password match
function validatePasswordMatch(password, confirmPassword) {
    if (confirmPassword && password !== confirmPassword) {
        showError('confirm_password', 'Passwords do not match');
        return false;
    } else {
        hideError('confirm_password');
        return true;
    }
}

// Validate email match
function validateEmailMatch(email, confirmEmail) {
    if (confirmEmail && email !== confirmEmail) {
        showError('confirm_email', 'Emails do not match');
        return false;
    } else {
        hideError('confirm_email');
        return true;
    }
}

// Validate individual field
function validateField(field) {
    const fieldName = field.attr('name');
    const value = field.val();
    let isValid = true;
    let errorMessage = '';

    // Required fields validation
    if (field.attr('required') && !value.trim()) {
        isValid = false;
        errorMessage = 'This field is required';
    }

    // Email validation
    if (fieldName === 'email' || fieldName === 'confirm_email') {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (value && !emailPattern.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }

    // Phone validation
    if (fieldName === 'phone' || fieldName === 'alt_phone') {
        const phonePattern = /^[\d\s\-\+\(\)]+$/;
        if (value && !phonePattern.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }
    }

    // URL validation
    if (fieldName === 'website') {
        const urlPattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
        if (value && !urlPattern.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid URL';
        }
    }

    // Username validation
    if (fieldName === 'username') {
        const usernamePattern = /^[a-zA-Z0-9_]{3,20}$/;
        if (value && !usernamePattern.test(value)) {
            isValid = false;
            errorMessage = 'Username must be 3-20 characters (letters, numbers, underscore only)';
        }
    }

    if (isValid) {
        hideError(fieldName);
        field.css('border-color', '#2ecc71');
    } else {
        showError(fieldName, errorMessage);
        field.css('border-color', '#e74c3c');
    }

    return isValid;
}

// Show error message
function showError(fieldName, message) {
    const errorElement = $(`#${fieldName}_error`);
    if (errorElement.length) {
        errorElement.text(message).show();
    } else {
        const field = $(`[name="${fieldName}"]`);
        if (field.length) {
            field.after(`<div class="error-message" id="${fieldName}_error">${message}</div>`);
            $(`#${fieldName}_error`).show();
        }
    }
}

// Hide error message
function hideError(fieldName) {
    $(`#${fieldName}_error`).hide();
    $(`[name="${fieldName}"]`).css('border-color', '#ddd');
}

// Preview image
function previewImage(file, previewSelector) {
    const reader = new FileReader();
    reader.onload = function(e) {
        let preview = $(previewSelector);
        if (preview.length === 0) {
            $('#profile_picture').after('<img id="profile_preview" src="" style="max-width: 200px; max-height: 200px; margin-top: 10px; border-radius: 10px;">');
            preview = $('#profile_preview');
        }
        preview.attr('src', e.target.result).show();
    };
    reader.readAsDataURL(file);
}

// Validate entire form
function validateForm() {
    let isValid = true;
    
    // Validate all required fields
    $('#registration_form [required]').each(function() {
        if (!validateField($(this))) {
            isValid = false;
        }
    });

    // Validate password match
    const password = $('#password').val();
    const confirmPassword = $('#confirm_password').val();
    if (!validatePasswordMatch(password, confirmPassword)) {
        isValid = false;
    }

    // Validate email match
    const email = $('#email').val();
    const confirmEmail = $('#confirm_email').val();
    if (!validateEmailMatch(email, confirmEmail)) {
        isValid = false;
    }

    // Validate terms acceptance
    if (!$('#accept_terms').is(':checked')) {
        showError('accept_terms', 'You must accept the terms and conditions');
        isValid = false;
    } else {
        hideError('accept_terms');
    }

    if (!isValid) {
        $('html, body').animate({
            scrollTop: $('.error-message:visible').first().offset().top - 100
        }, 500);
    }

    return isValid;
}

// Filter table
function filterTable(searchTerm) {
    $('table tbody tr').each(function() {
        const text = $(this).text().toLowerCase();
        if (text.includes(searchTerm)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

// Edit record (modal functionality)
function openEditModal(id) {
    // This will be handled by PHP/backend
    window.location.href = 'view.php?edit=' + id;
}

// Success message animation
function showSuccessMessage(message) {
    const successDiv = $('<div class="success-message">' + message + '</div>');
    $('.form-container').prepend(successDiv);
    successDiv.slideDown();
    
    setTimeout(function() {
        successDiv.slideUp(function() {
            $(this).remove();
        });
    }, 5000);
}

// Fade in animation on page load
$(window).on('load', function() {
    $('.form-container, .hero, .table-container').addClass('fade-in');
});

