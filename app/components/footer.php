<?php

/**
 * Footer Component
 * Renders the page footer with links and contact info
 * 
 * Usage: <?php include 'footer.php'; ?>
 */
?>

<footer>
    <div class="footer-wrapper">
        <div class="footer-grid">
            <!-- Company Info -->
            <div class="footer-section">
                <h3>Everest Events</h3>
                <p>Your premier event management partner for weddings, debuts, and special celebrations. We turn dreams into unforgettable memories.</p>
                <div class="social-icons">
                    <button class="social-icon" aria-label="Facebook" type="button">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5c-.563-.074-1.877-.236-3.922-.236-3.922 0-6.231 2.244-6.231 6.39V8z" />
                        </svg>
                    </button>
                    <button class="social-icon" aria-label="Twitter" type="button">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7s1.1 5-7 9" />
                        </svg>
                    </button>
                    <button class="social-icon" aria-label="Instagram" type="button">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                            <path fill="white" d="M16.5 7.5a2 2 0 11-4 0 2 2 0 014 0z" />
                            <circle cx="12" cy="12" r="4" fill="white" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="/User_Homepage">Home</a></li>
                    <li><a href="/directory">Directory</a></li>
                    <li><a href="/Packages">Packages</a></li>
                    <li><a href="/Catering_Services">Catering</a></li>
                    <li><a href="/Gallery">Gallery</a></li>
                    <li><a href="/Contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="footer-section">
                <h3>Support</h3>
                <ul class="footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Booking Guide</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-item">
                    <svg class="contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <div class="contact-info">
                        <strong>Address</strong><br>
                        Metro Manila, Philippines
                    </div>
                </div>
                <div class="contact-item">
                    <svg class="contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <div class="contact-info">
                        <strong>Email</strong><br>
                        <a href="mailto:contact@everest.com">contact@everest.com</a>
                    </div>
                </div>
                <div class="contact-item">
                    <svg class="contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <div class="contact-info">
                        <strong>Phone</strong><br>
                        <a href="tel:+1234567890">+1 (234) 567-890</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="footer-copyright">© <?php echo date('Y'); ?> Everest Events. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Settings</a>
            </div>
        </div>
    </div>
</footer>

</body>

</html>