<?php
$pageTitle = 'About SKIT Jaipur';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- College Hero -->
<section class="college-hero">
    <div class="container position-relative">
        <div data-aos="fade-up">
            <span class="section-tag" style="background:rgba(255,255,255,0.15);color:#fff;border-color:rgba(255,255,255,0.25)"><i class="fas fa-university me-2"></i>About Our College</span>
            <h1 style="font-family:var(--font-heading);font-size:clamp(2rem,5vw,3.5rem);font-weight:900;color:#fff;margin-bottom:12px">
                Swami Keshvanand Institute of<br>Technology, Management & Gramothan
            </h1>
            <p style="font-size:1.1rem;color:rgba(255,255,255,0.8);margin-bottom:8px">
                <i class="fas fa-map-marker-alt me-2" style="color:var(--accent)"></i>
                Ramnagaria, Jagatpura, Jaipur – 302017, Rajasthan, India
            </p>
            <p style="font-size:0.9rem;color:rgba(255,255,255,0.6)">Affiliated to RTU Kota | Approved by AICTE | NBA Accredited</p>
        </div>

        <div class="row g-3 mt-5">
            <?php
            $cstats = [
                ['30+','Years of Excellence'],
                ['5000+','Students Enrolled'],
                ['400+','Faculty & Staff'],
                ['50+','Programs Offered'],
                ['100+','Industry Partners'],
                ['95%','Placement Rate'],
            ];
            foreach ($cstats as $s): ?>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="college-stat">
                    <span class="college-stat-number"><?= $s[0] ?></span>
                    <span class="college-stat-label"><?= $s[1] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-tag"><i class="fas fa-history me-2"></i>Our Legacy</span>
                <h2 class="section-title">Shaping <span>Future Leaders</span> Since 1997</h2>
                <div class="title-underline" style="margin-left:0"></div>
                <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:18px">
                    Established in <strong style="color:var(--primary)">1997</strong>, Swami Keshvanand Institute of Technology, Management & Gramothan (SKIT) is one of Rajasthan's most prestigious and respected institutions. Located in the scenic Jagatpura area of Jaipur, SKIT has been at the forefront of technical education for over three decades.
                </p>
                <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:18px">
                    Named after the visionary saint-educator <strong>Swami Keshvanand Ji Maharaj</strong>, the institute was founded with the mission of providing world-class education with ethical values. Today, SKIT stands as a symbol of academic excellence and holistic development in Rajasthan.
                </p>
                <p style="color:var(--text-secondary);line-height:1.9;">
                    The institute is affiliated with <strong>Rajasthan Technical University (RTU), Kota</strong>, approved by <strong>AICTE</strong>, and accredited by <strong>NBA</strong>. It consistently ranks among the top engineering colleges in Rajasthan.
                </p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card-glass p-4" style="border-radius:24px">
                    <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:20px;font-size:1.1rem">
                        <i class="fas fa-award me-2" style="color:var(--primary)"></i>Key Achievements
                    </h5>
                    <?php
                    $achievements = [
                        ['🏆','NBA Accredited','Multiple departments accredited by National Board of Accreditation'],
                        ['🎓','NAAC Grade','Recognized by National Assessment and Accreditation Council'],
                        ['💼','95% Placement','Consistent placement record with top MNCs and startups'],
                        ['🔬','Research Excellence','100+ research papers published annually in international journals'],
                        ['🌐','Industry MoUs','Tie-ups with TCS, Infosys, Wipro, ISRO and 100+ companies'],
                        ['🏅','Sports & Culture','State-level recognition in sports, cultural and technical competitions'],
                    ];
                    foreach ($achievements as $a): ?>
                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--border-color)">
                        <span style="font-size:1.3rem;flex-shrink:0"><?= $a[0] ?></span>
                        <div>
                            <strong style="font-size:0.92rem;color:var(--text-primary);font-family:var(--font-heading)"><?= $a[1] ?></strong>
                            <p style="color:var(--text-muted);font-size:0.82rem;margin:0;line-height:1.5"><?= $a[2] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Departments -->
<section class="section-padding bg-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-building me-2"></i>Academics</span>
            <h2 class="section-title">Departments & <span>Programs</span></h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-3">
            <?php
            $depts = [
                ['fas fa-laptop-code','Computer Science & Engineering','B.Tech, M.Tech, Ph.D','#E84855'],
                ['fas fa-microchip','Electronics & Communication','B.Tech, M.Tech','#1A6B72'],
                ['fas fa-bolt','Electrical Engineering','B.Tech, M.Tech','#F4A261'],
                ['fas fa-cogs','Mechanical Engineering','B.Tech, M.Tech','#E84855'],
                ['fas fa-flask','Chemical Engineering','B.Tech','#1A6B72'],
                ['fas fa-building','Civil Engineering','B.Tech','#F4A261'],
                ['fas fa-chart-line','MBA / Management','MBA, BBA','#E84855'],
                ['fas fa-calculator','Applied Science & Humanities','B.Sc, M.Sc','#1A6B72'],
            ];
            foreach ($depts as $i => $d): ?>
            <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <div class="card-feature" style="text-align:left;padding:24px 20px">
                    <i class="<?= $d[0] ?>" style="font-size:1.5rem;color:<?= $d[3] ?>;margin-bottom:12px;display:block"></i>
                    <h6 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);font-size:0.9rem;margin-bottom:6px"><?= $d[1] ?></h6>
                    <small style="color:var(--text-muted);font-size:0.78rem"><?= $d[2] ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Campus Facilities -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-city me-2"></i>Campus Life</span>
            <h2 class="section-title">World-Class <span>Facilities</span></h2>
            <div class="title-underline"></div>
            <p class="section-subtitle">SKIT's 25-acre campus in Jagatpura is equipped with state-of-the-art infrastructure.</p>
        </div>
        <div class="row g-4">
            <?php
            $facilities = [
                ['fas fa-wifi','Smart Classrooms','600+ digitized classrooms with projectors, interactive boards and Wi-Fi.'],
                ['fas fa-flask','Research Labs','Advanced research laboratories for AI, Robotics, IoT, and Material Science.'],
                ['fas fa-book','Central Library','1,00,000+ books, 200+ journals, digital library with remote access.'],
                ['fas fa-dumbbell','Sports Complex','Cricket ground, football field, basketball courts, indoor sports hall and swimming pool.'],
                ['fas fa-bed','Hostels','Separate hostels for boys and girls with mess, gym and 24/7 security.'],
                ['fas fa-utensils','Cafeteria','Multi-cuisine food court serving over 3000 students daily.'],
                ['fas fa-hospital','Medical Center','On-campus medical center with a full-time doctor and nursing staff.'],
                ['fas fa-bus','Transport','Fleet of 50+ buses covering all major areas of Jaipur city.'],
            ];
            foreach ($facilities as $i => $f): ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <div class="card-glass p-4 text-center">
                    <i class="<?= $f[0] ?>" style="font-size:2rem;color:var(--primary);margin-bottom:14px;display:block"></i>
                    <h6 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:8px"><?= $f[1] ?></h6>
                    <p style="color:var(--text-secondary);font-size:0.82rem;margin:0;line-height:1.6"><?= $f[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Location -->
<section class="section-padding bg-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-map-marker-alt me-2"></i>Location</span>
            <h2 class="section-title">Find <span>SKIT Jaipur</span></h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="card-glass p-4">
                    <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:20px">
                        <i class="fas fa-map-pin me-2" style="color:var(--primary)"></i>Campus Address
                    </h5>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-info-text">
                            <strong>Full Address</strong>
                            <span>SKIT, Ramnagaria, Jagatpura,<br>Jaipur – 302017, Rajasthan, India</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-info-text">
                            <strong>Phone</strong>
                            <a href="tel:+911412770011">+91-141-2770011</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-info-text">
                            <strong>Email</strong>
                            <a href="mailto:info@skit.ac.in">info@skit.ac.in</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="fas fa-globe"></i></div>
                        <div class="contact-info-text">
                            <strong>Website</strong>
                            <a href="https://www.skit.ac.in" target="_blank">www.skit.ac.in</a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <strong style="font-size:0.85rem;color:var(--text-primary);display:block;margin-bottom:10px">How to Reach:</strong>
                        <ul style="color:var(--text-secondary);font-size:0.85rem;line-height:1.8;padding-left:18px">
                            <li>15 km from Jaipur Railway Station</li>
                            <li>7 km from Sanganer Airport</li>
                            <li>City Bus Route 23, 47 available</li>
                            <li>Easy cab/auto from Jagatpura Crossing</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="map-wrapper">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.7384!2d75.8672!3d26.7952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396dc8bd35f79da1%3A0x8e54fc4e43d5c7c4!2sSKIT%20Jaipur!5e0!3m2!1sen!2sin!4v1690000000000!5m2!1sen!2sin"
                        width="100%" height="400" style="border:0" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Links -->
<section style="background:var(--gradient-primary);padding:60px 0">
    <div class="container text-center" data-aos="zoom-in">
        <h4 style="color:#fff;font-family:var(--font-heading);font-weight:700;margin-bottom:8px">Follow SKIT Jaipur</h4>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:28px">Stay connected for the latest updates about Pravah 2026 and SKIT news.</p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="https://www.facebook.com/skitjaipur" target="_blank" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 22px;border-radius:50px;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.3s" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="https://www.instagram.com/skitjaipur" target="_blank" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 22px;border-radius:50px;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.3s" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="https://twitter.com/skitjaipur" target="_blank" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 22px;border-radius:50px;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.3s" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fab fa-twitter"></i> Twitter
            </a>
            <a href="https://www.linkedin.com/school/swami-keshvanand-institute-of-technology" target="_blank" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 22px;border-radius:50px;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.3s" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fab fa-linkedin-in"></i> LinkedIn
            </a>
            <a href="https://www.youtube.com/@skitjaipur" target="_blank" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 22px;border-radius:50px;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.3s" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fab fa-youtube"></i> YouTube
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
