<?php
$pageTitle = 'Contact Us';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$msgSent = false;
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if ($name && $email && $message && validateEmail($email)) {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $msgSent = true;
        } else {
            $errorMsg = 'Database error. Please try again.';
        }
    } else {
        $errorMsg = 'Please fill in all required fields with a valid email.';
    }
}

require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container position-relative" data-aos="fade-up">
        <span class="section-tag"><i class="fas fa-envelope me-2"></i>Contact</span>
        <h1 class="page-hero-title">Get in Touch</h1>
        <p class="page-hero-subtitle">Have questions about Pravah 2026? We are here to help!</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info Column -->
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-tag"><i class="fas fa-headset me-2"></i>Reach Out</span>
                <h2 class="section-title">We'd Love to <span>Hear From You</span></h2>
                <div class="title-underline" style="margin-left:0"></div>
                <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:32px">
                    Whether you have queries regarding event rules, registrations, sponsorship, or campus direction, our student volunteer team is ready to assist you.
                </p>

                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info-text">
                        <strong>Venue & Location</strong>
                        <span>SKIT, Ramnagaria, Jagatpura,<br>Jaipur – 302017, Rajasthan</span>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="contact-info-text">
                        <strong>Phone Support</strong>
                        <a href="tel:+911412770011">+91-141-2770011</a> / <a href="tel:+919829000000">+91-98290 00000</a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info-text">
                        <strong>Email Us</strong>
                        <a href="mailto:pravah@skit.ac.in">pravah@skit.ac.in</a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-info-text">
                        <strong>Helpdesk Hours</strong>
                        <span>Mon – Sat: 9:00 AM – 6:00 PM</span>
                    </div>
                </div>

                <!-- Social Media Links -->
                <div class="mt-4">
                    <strong style="font-size:0.85rem;color:var(--text-primary);display:block;margin-bottom:12px;text-transform:uppercase;letter-spacing:1px">Connect With Us</strong>
                    <div class="social-links">
                        <a href="https://www.facebook.com/skitjaipur" target="_blank" class="social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/skitjaipur" target="_blank" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://twitter.com/skitjaipur" target="_blank" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/school/swami-keshvanand-institute-of-technology" target="_blank" class="social-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.youtube.com/@skitjaipur" target="_blank" class="social-btn" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="form-card">
                    <h3 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary);margin-bottom:8px">Send Us a Message</h3>
                    <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:24px">Fill out the form below and we will get back to you within 24 hours.</p>

                    <?php if ($msgSent): ?>
                    <div class="alert alert-success p-4 text-center">
                        <i class="fas fa-paper-plane" style="font-size:2rem;color:#22c55e;margin-bottom:10px;display:block"></i>
                        <h5 style="font-family:var(--font-heading);font-weight:700">Message Sent Successfully!</h5>
                        <p style="margin:0;font-size:0.9rem">Thank you for reaching out. Our team will contact you shortly.</p>
                    </div>
                    <?php else: ?>

                    <?php if ($errorMsg): ?>
                    <div class="alert alert-danger mb-3"><?= htmlspecialchars($errorMsg) ?></div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Rahul Sharma" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Your Email <span style="color:var(--primary)">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="rahul@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Inquiry about Hackathon / Accomodation" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Message <span style="color:var(--primary)">*</span></label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn-accent-custom" style="width:100%">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Embedded Map -->
        <div class="mt-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h4 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary)">Location Map — SKIT Jaipur</h4>
            </div>
            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.7384!2d75.8672!3d26.7952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396dc8bd35f79da1%3A0x8e54fc4e43d5c7c4!2sSKIT%20Jaipur!5e0!3m2!1sen!2sin!4v1690000000000!5m2!1sen!2sin"
                    width="100%" height="450" style="border:0" allowfullscreen loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
