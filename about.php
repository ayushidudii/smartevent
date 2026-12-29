<?php
$pageTitle = 'About Pravah';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container position-relative">
        <div data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-info-circle me-2"></i>About Pravah</span>
            <h1 class="page-hero-title">About the Event</h1>
            <p class="page-hero-subtitle">Discover the story, vision and mission behind Pravah 2026</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                    <li class="breadcrumb-item active">About Event</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- About Description -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-tag"><i class="fas fa-bolt me-2"></i>Our Story</span>
                <h2 class="section-title">What is <span>Pravah?</span></h2>
                <div class="title-underline" style="margin-left:0"></div>
                <p style="color:var(--text-secondary);line-height:1.9;font-size:0.97rem;margin-bottom:20px">
                    <strong style="color:var(--primary)">Pravah</strong> (प्रवाह) means "flow" — the flow of ideas, creativity, culture, and technology. It is the annual flagship fest of <strong>Swami Keshvanand Institute of Technology, Management & Gramothan (SKIT), Jaipur</strong>, held at our sprawling campus in Jagatpura.
                </p>
                <p style="color:var(--text-secondary);line-height:1.9;font-size:0.97rem;margin-bottom:20px">
                    Since its inception, Pravah has grown into one of Rajasthan's most celebrated college fests, attracting participants from over 50 colleges across the state and beyond. Every year, Pravah brings together technical brilliance and cultural vibrancy under one roof.
                </p>
                <p style="color:var(--text-secondary);line-height:1.9;font-size:0.97rem;">
                    The 2026 edition — our biggest yet — features 50+ events across technical, cultural, sports, and social categories, with a prize pool exceeding ₹5 Lakhs and keynote sessions from industry-leading speakers.
                </p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card-feature text-center">
                            <div class="card-icon"><i class="fas fa-calendar-check"></i></div>
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--primary);font-size:1.8rem">2026</h5>
                            <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Year of Pravah</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-feature text-center">
                            <div class="card-icon"><i class="fas fa-users"></i></div>
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--primary);font-size:1.8rem">2000+</h5>
                            <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Expected Participants</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-feature text-center">
                            <div class="card-icon"><i class="fas fa-trophy"></i></div>
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--primary);font-size:1.8rem">₹5L+</h5>
                            <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Prize Pool</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-feature text-center">
                            <div class="card-icon"><i class="fas fa-bolt"></i></div>
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--primary);font-size:1.8rem">50+</h5>
                            <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Events</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Objectives -->
<section class="section-padding bg-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-bullseye me-2"></i>Objectives</span>
            <h2 class="section-title">What Pravah <span>Aims For</span></h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            <?php
            $objectives = [
                ['fas fa-lightbulb','Foster Innovation','Create a platform where students can showcase their technical skills, innovative ideas and entrepreneurial spirit to the world.'],
                ['fas fa-paint-brush','Celebrate Culture','Honor the rich cultural heritage of India by providing a stage for performing arts, literature and traditional expressions.'],
                ['fas fa-handshake','Build Connections','Bridge the gap between students, industries and academia by facilitating networking and mentorship opportunities.'],
                ['fas fa-graduation-cap','Enhance Learning','Organize workshops, seminars and masterclasses that provide practical, industry-relevant knowledge beyond the classroom.'],
                ['fas fa-globe','Promote Diversity','Bring together students from diverse backgrounds to promote inclusivity, collaboration and mutual respect.'],
                ['fas fa-rocket','Launch Careers','Provide a platform where outstanding talent gets recognized and connects with potential employers and venture capitalists.'],
            ];
            foreach ($objectives as $i => $o): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="card-feature">
                    <div class="card-icon"><i class="<?= $o[0] ?>"></i></div>
                    <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:10px"><?= $o[1] ?></h5>
                    <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;margin:0"><?= $o[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Attend -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-tag"><i class="fas fa-star me-2"></i>Why Attend</span>
                <h2 class="section-title">5 Reasons to <span>Join Pravah</span></h2>
                <div class="title-underline" style="margin-left:0"></div>
                <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:28px">From career-boosting workshops to electrifying cultural nights, Pravah is the experience every student deserves before they graduate.</p>
                <a href="<?= BASE_URL ?>register.php" class="btn-accent-custom">
                    <i class="fas fa-bolt me-2"></i>Register for Free
                </a>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <?php
                $reasons = [
                    ['50+ Events','From hackathons to dance battles, there is something for every interest.','85'],
                    ['₹5 Lakh Prize Pool','Compete and win cash prizes across multiple categories.','90'],
                    ['Expert Mentorship','1-on-1 mentorship sessions with industry professionals.','75'],
                    ['Certificates & Recognition','All participants receive participation certificates recognized by SKIT.','95'],
                    ['Fun & Networking','Make lifelong friends and build your professional network.','80'],
                ];
                foreach ($reasons as $i => $r): ?>
                <div class="mb-4" data-aos="fade-left" data-aos-delay="<?= $i * 80 ?>">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-weight:600;font-size:0.92rem;color:var(--text-primary)"><?= $r[0] ?></span>
                        <span style="font-size:0.82rem;color:var(--text-muted)"><?= $r[2] ?>%</span>
                    </div>
                    <p style="color:var(--text-secondary);font-size:0.82rem;margin-bottom:6px"><?= $r[1] ?></p>
                    <div class="event-progress-bar">
                        <div class="event-progress-fill" data-width="<?= $r[2] ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="section-padding" style="background:var(--gradient-secondary)">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag" style="background:rgba(255,255,255,0.15);color:#fff;border-color:rgba(255,255,255,0.25)"><i class="fas fa-gift me-2"></i>Benefits</span>
            <h2 class="section-title" style="color:#fff">What You Take Home</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $benefits = [
                ['fas fa-certificate','E-Certificate','Digital participation certificate from SKIT Jaipur'],
                ['fas fa-medal','Winner Trophy','Physical trophy + cash prize for category winners'],
                ['fas fa-id-card','Event Pass','All-access pass to all open sessions and exhibitions'],
                ['fas fa-camera','Memories','Professional photo coverage and event memories'],
                ['fas fa-utensils','Refreshments','Complimentary lunch and snacks for all registrants'],
                ['fas fa-gift','Goody Bag','Event merchandise and sponsor goodies'],
            ];
            foreach ($benefits as $i => $b): ?>
            <div class="col-lg-2 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                <div class="text-center" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:16px;padding:24px 16px;backdrop-filter:blur(10px)">
                    <i class="<?= $b[0] ?>" style="font-size:1.8rem;color:var(--accent);margin-bottom:12px;display:block"></i>
                    <h6 style="color:#fff;font-family:var(--font-heading);font-weight:700;margin-bottom:6px;font-size:0.88rem"><?= $b[1] ?></h6>
                    <p style="color:rgba(255,255,255,0.65);font-size:0.78rem;margin:0;line-height:1.5"><?= $b[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
