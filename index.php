<?php
$pageTitle = 'Home';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section" id="home">
    <canvas class="hero-canvas" id="heroCanvas"></canvas>
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <div class="row align-items-center hero-row">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Annual College Fest 2026
                </div>

                <h1 class="hero-title">
                    <span class="highlight">PRAVAH</span><br>
                    <span style="font-size:0.55em; letter-spacing:2px;">प्रवाह</span>
                </h1>
                <p class="hero-subtitle-college">SKIT Jaipur — Jagatpura, Rajasthan</p>
                <p class="hero-description">
                    Experience the flow of creativity, technology, and culture at SKIT's grandest annual fest. Join thousands of students from across Rajasthan for two days of unforgettable events.
                </p>

                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>September 19–20, 2026</span>
                    </div>
                    <div class="hero-meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>SKIT Campus, Jagatpura, Jaipur</span>
                    </div>
                    <div class="hero-meta-item">
                        <i class="fas fa-users"></i>
                        <span>2000+ Participants</span>
                    </div>
                </div>

                <div class="hero-buttons">
                    <a href="<?= BASE_URL ?>register.php" class="btn-accent-custom">
                        <i class="fas fa-bolt me-2"></i>Register Now — Free
                    </a>
                    <a href="<?= BASE_URL ?>about.php" class="btn-outline-custom">
                        <i class="fas fa-play me-2"></i>Explore Events
                    </a>
                </div>

                <!-- Countdown -->
                <div class="countdown-wrapper">
                    <div class="countdown-card">
                        <span class="countdown-number" id="cd-days">00</span>
                        <span class="countdown-label">Days</span>
                    </div>
                    <div class="countdown-divider">:</div>
                    <div class="countdown-card">
                        <span class="countdown-number" id="cd-hours">00</span>
                        <span class="countdown-label">Hours</span>
                    </div>
                    <div class="countdown-divider">:</div>
                    <div class="countdown-card">
                        <span class="countdown-number" id="cd-mins">00</span>
                        <span class="countdown-label">Mins</span>
                    </div>
                    <div class="countdown-divider">:</div>
                    <div class="countdown-card">
                        <span class="countdown-number" id="cd-secs">00</span>
                        <span class="countdown-label">Secs</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center d-none d-lg-block" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-logo-card">
                    <div class="hero-logo-glow"></div>
                    <img src="<?= BASE_URL ?>images/logo.png" alt="Pravah SKIT Logo" class="hero-logo-img">
                    <div class="hero-logo-caption">
                        <h3>PRAVAH 2026</h3>
                        <p>Annual Techno-Cultural & Sports Fest</p>
                        <span class="hero-logo-tag"><i class="fas fa-university me-1"></i> SKIT Jaipur</span>
                    </div>
                </div>

                <div class="hero-stats mt-3">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">50+</span>
                        <span class="hero-stat-label">Events</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">2K+</span>
                        <span class="hero-stat-label">Participants</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">20+</span>
                        <span class="hero-stat-label">Speakers</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">₹5L+</span>
                        <span class="hero-stat-label">Prize Pool</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <span>Scroll</span>
        <span class="scroll-arrow"><i class="fas fa-chevron-down"></i></span>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3" data-aos="zoom-in">
                <div class="stat-item">
                    <span class="stat-number" data-counter="50" data-suffix="+">0</span>
                    <span class="stat-label">Events</span>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-item">
                    <span class="stat-number" data-counter="2000" data-suffix="+">0</span>
                    <span class="stat-label">Participants</span>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-item">
                    <span class="stat-number" data-counter="20" data-suffix="+">0</span>
                    <span class="stat-label">Speakers</span>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-item">
                    <span class="stat-number" data-counter="5" data-suffix="L+">0</span>
                    <span class="stat-label">Prize Pool (₹)</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding" id="features">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-star me-2"></i>Why Attend Pravah?</span>
            <h2 class="section-title">Experience Something <span>Extraordinary</span></h2>
            <div class="title-underline"></div>
            <p class="section-subtitle">Pravah brings together the best minds, performers, and innovators from across Rajasthan for two days of pure energy.</p>
        </div>

        <div class="row g-4">
            <?php
            $features = [
                ['icon'=>'fas fa-laptop-code','title'=>'Technical Events','desc'=>'Hackathons, coding contests, robotics competitions and tech showcases that push the boundaries of innovation.'],
                ['icon'=>'fas fa-music','title'=>'Cultural Performances','desc'=>'Dance, music, drama and art competitions celebrating the rich cultural diversity of India.'],
                ['icon'=>'fas fa-microphone-alt','title'=>'Expert Speakers','desc'=>'Industry leaders, entrepreneurs and innovators sharing insights that will inspire your future.'],
                ['icon'=>'fas fa-trophy','title'=>'₹5L+ Prizes','desc'=>'Compete and win exciting cash prizes, trophies, certificates and opportunities in 50+ events.'],
                ['icon'=>'fas fa-handshake','title'=>'Networking','desc'=>'Connect with 2000+ students from 50+ colleges across Rajasthan and build lasting relationships.'],
                ['icon'=>'fas fa-certificate','title'=>'Certificates','desc'=>'Every participant receives a participation certificate. Winners get special merit certificates.'],
            ];
            foreach ($features as $i => $f): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="card-feature">
                    <div class="card-icon">
                        <i class="<?= $f['icon'] ?>"></i>
                    </div>
                    <h5 style="font-family:var(--font-heading);font-weight:700;margin-bottom:12px;color:var(--text-primary)"><?= $f['title'] ?></h5>
                    <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;margin:0"><?= $f['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Event Types Preview -->
<section class="section-padding bg-alt" id="events">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-bolt me-2"></i>Event Categories</span>
            <h2 class="section-title">Something for <span>Everyone</span></h2>
            <div class="title-underline"></div>
        </div>

        <div class="row g-3">
            <?php
            $cats = [
                ['Technical Workshop','fas fa-code','#E84855','Coding, Robotics, AI/ML'],
                ['Cultural Performance','fas fa-theater-masks','#1A6B72','Dance, Music, Drama'],
                ['Sports Events','fas fa-running','#F4A261','Indoor & Outdoor Sports'],
                ['Seminar / Talk','fas fa-microphone','#E84855','Expert Talks, Debates'],
                ['Hackathon','fas fa-terminal','#1A6B72','24hr Coding Challenge'],
                ['Quiz Competition','fas fa-question-circle','#F4A261','Tech & General Quiz'],
                ['Art & Photography','fas fa-camera','#E84855','Photo Walk, Rangoli'],
                ['Dance & Music','fas fa-music','#1A6B72','Battle of Bands, Duet'],
            ];
            foreach ($cats as $i => $c): ?>
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="<?= $i * 60 ?>">
                <div class="card-glass p-3 text-center h-100" style="border-radius:16px">
                    <div style="width:52px;height:52px;background:rgba(<?= $c[2]==='#E84855'?'232,72,85':($c[2]==='#1A6B72'?'26,107,114':'244,162,97') ?>,0.12);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:<?= $c[2] ?>;font-size:1.3rem">
                        <i class="<?= $c[1] ?>"></i>
                    </div>
                    <h6 style="font-family:var(--font-heading);font-weight:700;font-size:0.9rem;color:var(--text-primary);margin-bottom:6px"><?= $c[0] ?></h6>
                    <small style="color:var(--text-muted);font-size:0.78rem"><?= $c[3] ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= BASE_URL ?>schedule.php" class="btn-primary-custom btn">
                <i class="fas fa-calendar-alt me-2"></i>View Full Schedule
            </a>
        </div>
    </div>
</section>

<!-- Speakers Teaser -->
<section class="section-padding" id="speakers-home">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-users me-2"></i>Speakers</span>
            <h2 class="section-title">Learn from the <span>Best</span></h2>
            <div class="title-underline"></div>
            <p class="section-subtitle">Industry pioneers who are shaping the future of technology and culture in India.</p>
        </div>

        <div class="row g-4">
            <?php
            $speakers = [
                ['Dr. Anjali Sharma','AI Research Lead, ISRO','photos/anjali.jfif','https://www.linkedin.com/','https://twitter.com/'],
                ['Mr. Rajesh Mehta','Founder & CEO, TechVenture India','photos/rajesh.jfif','https://www.linkedin.com/','#'],
                ['Ms. Priya Kapoor','Software Engineer, Google India','photos/priya.jfif','https://www.linkedin.com/','https://twitter.com/'],
                ['Mr. Vikram Singh','CTO, Startup India Hub','photos/vikram.jfif','https://www.linkedin.com/','#'],
            ];
            $colors = ['#E84855','#1A6B72','#F4A261','#E84855'];
            foreach ($speakers as $i => $s): ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="speaker-card h-100">
                    <div class="speaker-img-wrap">
                        <?php if (!empty($s[2]) && file_exists(__DIR__ . '/' . $s[2])): ?>
                            <img src="<?= $s[2] ?>" alt="<?= htmlspecialchars($s[0]) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,<?= $colors[$i] ?>22,<?= $colors[$i] ?>44);display:flex;align-items:center;justify-content:center">
                                <div style="width:100px;height:100px;border-radius:50%;background:<?= $colors[$i] ?>33;border:3px solid <?= $colors[$i] ?>;display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:<?= $colors[$i] ?>">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="speaker-overlay">
                            <div class="speaker-social">
                                <a href="<?= $s[3] ?>" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                <a href="<?= $s[4] ?>" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="speaker-info">
                        <div class="speaker-name"><?= $s[0] ?></div>
                        <div class="speaker-designation"><?= explode(',',$s[1])[0] ?></div>
                        <div class="speaker-company"><?= explode(',',$s[1])[1] ?? '' ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= BASE_URL ?>speakers.php" class="btn-secondary-custom btn">
                <i class="fas fa-arrow-right me-2"></i>View All Speakers
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding bg-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-quote-left me-2"></i>Testimonials</span>
            <h2 class="section-title">What Participants <span>Say</span></h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php
            $testimonials = [
                ['Ankit Verma','B.Tech CSE, SKIT','Pravah 2025 was life-changing! I won the hackathon and got my first internship offer. The energy of the fest is unmatched.','5'],
                ['Sneha Gupta','MBA Student, Jaipur','The cultural events at Pravah are absolutely world-class. I performed in the dance competition and it was the best experience of my college life.','5'],
                ['Rahul Joshi','Engineering Student, Kota','The technical workshops were incredibly insightful. I learned more in 2 days than in a whole semester. Pravah is a must-attend!','5'],
            ];
            foreach ($testimonials as $i => $t): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="testimonial-card">
                    <div class="testimonial-stars mb-3">
                        <?php for ($s=0;$s<5;$s++) echo '<i class="fas fa-star"></i> '; ?>
                    </div>
                    <div class="testimonial-quote">"</div>
                    <p style="color:var(--text-secondary);font-size:0.92rem;line-height:1.8;margin-bottom:24px"><?= $t[2] ?></p>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;background:var(--gradient-primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-family:var(--font-heading)">
                            <?= $t[0][0] ?>
                        </div>
                        <div>
                            <strong style="color:var(--text-primary);font-size:0.92rem;font-family:var(--font-heading)"><?= $t[0] ?></strong>
                            <small style="color:var(--text-muted);display:block;font-size:0.8rem"><?= $t[1] ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-question-circle me-2"></i>FAQ</span>
            <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
            <div class="title-underline"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion" id="faqAccordion">
                    <?php
                    $faqs = [
                        ['Who can participate in Pravah?','Any college student or school student (Class 9-12) from India can participate in Pravah. Some events may have specific eligibility criteria. Check individual event pages for details.'],
                        ['Is there a registration fee?','Registration for Pravah is completely FREE! However, some premium workshops may have a nominal fee mentioned on the event page.'],
                        ['Can I register for multiple events?','Yes, you can register for multiple events. After creating your profile, you can select multiple event types during registration.'],
                        ['How will I receive my participation certificate?','Certificates will be sent digitally to your registered email within 7 working days after the event. Winners receive physical certificates at the venue.'],
                        ['Is accommodation available for outstation participants?','Yes, limited accommodation is available on-campus on a first-come, first-served basis. Contact pravah@skit.ac.in to book.'],
                        ['What should I bring on event day?','Bring your Registration ID (digital or printed), a valid photo ID, and your college/school ID card. All electronics must be declared at entry.'],
                    ];
                    foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= $faq[0] ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body"><?= $faq[1] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section style="background:var(--gradient-primary);padding:80px 0">
    <div class="container text-center" data-aos="zoom-in">
        <h2 style="font-family:var(--font-heading);font-size:2.5rem;font-weight:800;color:#fff;margin-bottom:16px">
            Ready to be Part of Pravah?
        </h2>
        <p style="color:rgba(255,255,255,0.85);font-size:1.1rem;margin-bottom:36px;max-width:500px;margin-left:auto;margin-right:auto">
            Registration is open now. Secure your spot before seats fill up!
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= BASE_URL ?>register.php" class="btn btn-light fw-bold px-5 py-3" style="border-radius:50px;font-family:var(--font-heading);font-size:1rem;color:var(--primary)">
                <i class="fas fa-bolt me-2"></i>Register Now
            </a>
            <a href="<?= BASE_URL ?>contact.php" class="btn-outline-custom btn py-3">
                <i class="fas fa-envelope me-2"></i>Contact Us
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
