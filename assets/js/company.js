// Company-specific JavaScript

// Add itinerary item dynamically
function addItineraryItem() {
    const container = document.getElementById('itinerary-container');
    const newItem = document.createElement('div');
    newItem.className = 'itinerary-item';
    newItem.innerHTML = `
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">City</label>
                <input type="text" name="cities[]" class="form-input" placeholder="e.g., Dubai" required>
            </div>
            <div class="form-group">
                <label class="form-label">Start Date & Time</label>
                <input type="datetime-local" name="start_times[]" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">End Date & Time</label>
                <input type="datetime-local" name="end_times[]" class="form-input" required>
            </div>
            <div class="form-group">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItineraryItem(this)">Remove</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
}

// Remove itinerary item
function removeItineraryItem(button) {
    button.closest('.itinerary-item').remove();
}

// Confirm flight cancellation
function confirmCancelFlight() {
    return confirm('Are you sure you want to cancel this flight? All registered passengers will be refunded.');
}

// Navigate to flight details
function viewFlightDetails(flightId) {
    window.location.href = 'flight_details.php?id=' + flightId;
}

// Initialize company page features
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth animations to flight cards
    const flightCards = document.querySelectorAll('.flight-card');
    flightCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });
});

