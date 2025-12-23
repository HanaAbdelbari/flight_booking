// Passenger-specific JavaScript

// Handle payment method selection
function selectPaymentMethod(method) {
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    
    const selectedOption = document.querySelector(`input[value="${method}"]`).closest('.payment-option');
    selectedOption.classList.add('selected');
}

// Navigate to flight info
function viewFlightInfo(flightId) {
    window.location.href = 'flight_info.php?id=' + flightId;
}

// Confirm booking
function confirmBooking() {
    const paymentMethod = document.querySelector('input[name="payment_type"]:checked');
    if (!paymentMethod) {
        alert('Please select a payment method!');
        return false;
    }
    
    const method = paymentMethod.value;
    if (method === 'account') {
        return confirm('Confirm booking and pay from your account balance?');
    } else {
        return confirm('Confirm booking? You will need to pay cash to the company.');
    }
}

// Search flights validation
function validateSearch() {
    const from = document.getElementById('from').value;
    const to = document.getElementById('to').value;
    
    if (!from && !to) {
        alert('Please enter at least one search criteria (From or To)');
        return false;
    }
    
    return true;
}

// Initialize passenger page features
document.addEventListener('DOMContentLoaded', function() {
    // Add payment method click handlers
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            selectPaymentMethod(radio.value);
        });
    });
    
    // Smooth scroll for flight cards
    const flightCards = document.querySelectorAll('.flight-card');
    flightCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });
});

