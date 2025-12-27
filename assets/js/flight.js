// Flight-specific JavaScript

// Format datetime for display
function formatDateTime(datetime) {
    const date = new Date(datetime);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Calculate flight duration
function calculateDuration(startTime, endTime) {
    const start = new Date(startTime);
    const end = new Date(endTime);
    const diffMs = end - start;
    const diffHrs = Math.floor(diffMs / 3600000);
    const diffMins = Math.floor((diffMs % 3600000) / 60000);
    return `${diffHrs}h ${diffMins}m`;
}

// Show/hide itinerary details
function toggleItinerary() {
    const itinerary = document.getElementById('itinerary-details');
    if (itinerary) {
        itinerary.classList.toggle('expanded');
    }
}

// Filter flights by status
function filterFlights(status) {
    const flights = document.querySelectorAll('.flight-card');
    flights.forEach(flight => {
        if (status === 'all' || flight.dataset.status === status) {
            flight.style.display = 'block';
        } else {
            flight.style.display = 'none';
        }
    });
}

// Initialize flight page features
document.addEventListener('DOMContentLoaded', function() {
    // Format all datetime displays
    const datetimeElements = document.querySelectorAll('[data-datetime]');
    datetimeElements.forEach(el => {
        const datetime = el.dataset.datetime;
        el.textContent = formatDateTime(datetime);
    });
    
    // Calculate and display durations
    const durationElements = document.querySelectorAll('[data-duration]');
    durationElements.forEach(el => {
        const start = el.dataset.start;
        const end = el.dataset.end;
        el.textContent = calculateDuration(start, end);
    });
});

