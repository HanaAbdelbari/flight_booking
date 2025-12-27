    </main>
    
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>✈️ Flight Booking System</h3>
                    <p>Book flights easily and securely</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['type'] === 'company'): ?>
                                <li><a href="/flight_booking/company/home.php">Dashboard</a></li>
                                <li><a href="/flight_booking/company/add_flight.php">Add Flight</a></li>
                            <?php else: ?>
                                <li><a href="/flight_booking/passenger/home.php">Dashboard</a></li>
                                <li><a href="/flight_booking/passenger/search.php">Search Flights</a></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li><a href="/flight_booking/auth/login.php">Login</a></li>
                            <li><a href="/flight_booking/auth/register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@flightbooking.com</p>
                    <p>Phone: +1 234 567 8900</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Flight Booking System. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Role-specific JS -->
    <?php if (isset($_SESSION['type'])): ?>
        <?php if ($_SESSION['type'] === 'company'): ?>
            <script src="/flight_booking/assets/js/company.js"></script>
        <?php else: ?>
            <script src="/flight_booking/assets/js/passenger.js"></script>
        <?php endif; ?>
        <script src="/flight_booking/assets/js/flight.js"></script>
    <?php endif; ?>
    
    <!-- Additional JS if needed -->
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
