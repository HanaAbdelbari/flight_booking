// Authentication-specific JavaScript

// Handle type button selection on register page
document.addEventListener('DOMContentLoaded', function() {
    const typeButtons = document.querySelectorAll('.type-btn');
    
    if (typeButtons.length > 0) {
        typeButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active state from all buttons
                typeButtons.forEach(b => {
                    b.style.backgroundColor = '#f9fafb';
                    b.style.borderColor = '#e5e7eb';
                    b.style.color = '#111827';
                });
                
                // Add active state to clicked button
                this.style.backgroundColor = '#ecfdf3';
                this.style.borderColor = '#16a34a';
                this.style.color = '#14532d';
                
                // Check the radio input
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
    }
    
    // Password strength indicator (optional enhancement)
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            // You can add visual feedback here
        });
    }
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if (password.match(/\d/)) strength++;
    if (password.match(/[^a-zA-Z\d]/)) strength++;
    return strength;
}

// Form validation helper
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone);
}

