<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check auth
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
    redirect("../auth/login.php");
}

$pageTitle = "Add New Flight";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Add New Flight</h1>
        <p class="page-subtitle">Create a new flight with itinerary and pricing</p>
    </div>

    <div id="message-container"></div>

    <div class="card">
        <form id="add-flight-form" method="POST" action="../api/flight_api.php">
            <input type="hidden" name="action" value="add_flight">
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="name">Flight Name *</label>
                    <input type="text" id="name" name="name" class="form-input" 
                           placeholder="e.g., Express Flight 101" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="flight_id">Flight ID *</label>
                    <input type="text" id="flight_id" name="flight_id" class="form-input" 
                           placeholder="e.g., FL-101" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="itinerary">Itinerary (Route) *</label>
                <input type="text" id="itinerary" name="itinerary" class="form-input" 
                       placeholder="e.g., Cairo → Dubai → London" required>
                <small class="form-hint">Use → or - to separate cities</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="fees">Fees ($) *</label>
                    <input type="number" id="fees" name="fees" class="form-input" 
                           step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="max_passengers">Max Passengers *</label>
                    <input type="number" id="max_passengers" name="max_passengers" class="form-input" 
                           min="1" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="start_time">Departure Date & Time *</label>
                    <input type="datetime-local" id="start_time" name="start_time" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="end_time">Arrival Date & Time *</label>
                    <input type="datetime-local" id="end_time" name="end_time" class="form-input" required>
                </div>
            </div>

            <div class="form-group" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Add Flight</button>
                <a href="home.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('add-flight-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('../api/flight_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageContainer = document.getElementById('message-container');
        if (data.success) {
            messageContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                window.location.href = 'home.php';
            }, 1500);
        } else {
            messageContainer.innerHTML = '<div class="alert alert-error">' + data.error + '</div>';
        }
    })
    .catch(error => {
        document.getElementById('message-container').innerHTML = '<div class="alert alert-error">Error: ' + error + '</div>';
    });
});
</script>

<?php require '../includes/footer.php'; ?>

