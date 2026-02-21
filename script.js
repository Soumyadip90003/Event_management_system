// Client-side form validation functions

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

    inputs.forEach(input => {
        const errorMsg = input.nextElementSibling;
        if (errorMsg && errorMsg.classList.contains('error')) {
            errorMsg.remove();
        }

        if (!input.value.trim()) {
            showError(input, 'This field is required');
            isValid = false;
        } else {
            // Email validation
            if (input.type === 'email' && !validateEmail(input.value)) {
                showError(input, 'Please enter a valid email address');
                isValid = false;
            }
            // Password length
            if (input.type === 'password' && input.value.length < 6) {
                showError(input, 'Password must be at least 6 characters');
                isValid = false;
            }
            // Numeric check for price
            if (input.name === 'price' && isNaN(input.value)) {
                showError(input, 'Please enter a numeric value for price');
                isValid = false;
            }
        }
    });

    return isValid;
}

function showError(input, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error';
    errorDiv.innerText = message;
    input.parentNode.insertBefore(errorDiv, input.nextSibling);
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
}

// Confirmation for delete
function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}

document.addEventListener('DOMContentLoaded', () => {
    // Auto-setup for forms if they have an ID and a specific class
    const forms = document.querySelectorAll('.validated-form');
    forms.forEach(form => {
        form.onsubmit = (e) => {
            if (!validateForm(form.id)) {
                e.preventDefault();
            }
        };
    });
});
