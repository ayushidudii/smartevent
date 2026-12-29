<?php // includes/footer.php ?>
<!-- Footer -->
<footer class="site-footer" id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <!-- Brand -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="brand-logo">
                                <span class="brand-icon"><i class="fas fa-bolt"></i></span>
                            </div>
                            <div>
                                <span class="brand-name text-white">PRAVAH</span>
                                <small class="d-block text-muted">SKIT Jaipur</small>
                            </div>
                        </div>
                        <p class="footer-desc">Register, Explore & Stay Updated for Every Event. Pravah – The Annual Cultural & Technical Fest of SKIT Jaipur.</p>
                        <div class="social-links mt-3">
                            <a href="https://www.facebook.com/skitjaipur" target="_blank" class="social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/skitjaipur" target="_blank" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://twitter.com/skitjaipur" target="_blank" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/school/swami-keshvanand-institute-of-technology" target="_blank" class="social-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://www.youtube.com/@skitjaipur" target="_blank" class="social-btn" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>index.php"><i class="fas fa-chevron-right me-1"></i>Home</a></li>
                        <li><a href="<?= BASE_URL ?>about.php"><i class="fas fa-chevron-right me-1"></i>About Event</a></li>
                        <li><a href="<?= BASE_URL ?>about_college.php"><i class="fas fa-chevron-right me-1"></i>About SKIT</a></li>
                        <li><a href="<?= BASE_URL ?>schedule.php"><i class="fas fa-chevron-right me-1"></i>Schedule</a></li>
                        <li><a href="<?= BASE_URL ?>speakers.php"><i class="fas fa-chevron-right me-1"></i>Speakers</a></li>
                        <li><a href="<?= BASE_URL ?>gallery.php"><i class="fas fa-chevron-right me-1"></i>Gallery</a></li>
                    </ul>
                </div>

                <!-- Event Links -->
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <h6 class="footer-heading">Events</h6>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>register.php"><i class="fas fa-chevron-right me-1"></i>Register Now</a></li>
                        <li><a href="<?= BASE_URL ?>login.php"><i class="fas fa-chevron-right me-1"></i>Login</a></li>
                        <li><a href="<?= BASE_URL ?>dashboard.php"><i class="fas fa-chevron-right me-1"></i>Dashboard</a></li>
                        <li><a href="<?= BASE_URL ?>contact.php"><i class="fas fa-chevron-right me-1"></i>Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Contact Us</h6>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>SKIT, Ramnagaria, Jagatpura,<br>Jaipur – 302017, Rajasthan</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+911412770011">+91-141-2770011</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:pravah@skit.ac.in">pravah@skit.ac.in</a>
                        </li>
                        <li>
                            <i class="fas fa-globe"></i>
                            <a href="https://www.skit.ac.in" target="_blank">www.skit.ac.in</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p>&copy; <?php echo date('Y'); ?> <strong>Pravah – SKIT Jaipur</strong>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p>Designed with <i class="fas fa-heart text-danger"></i> by SKIT Students</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back To Top -->
<button class="back-to-top" id="backToTop" title="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- Main JS -->
<script src="<?= BASE_URL ?>js/main.js"></script>
