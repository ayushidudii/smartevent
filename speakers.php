<?php
$pageTitle = 'Speakers';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container position-relative" data-aos="fade-up">
        <span class="section-tag"><i class="fas fa-microphone me-2"></i>Speakers</span>
        <h1 class="page-hero-title">Meet Our Speakers</h1>
        <p class="page-hero-subtitle">Learn from the best minds shaping India's technology and culture landscape</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="breadcrumb-item active">Speakers</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-star me-2"></i>Keynote Speakers</span>
            <h2 class="section-title">Industry <span>Pioneers</span></h2>
            <div class="title-underline"></div>
            <p class="section-subtitle">Distinguished speakers from India's leading organizations, startups and research institutes.</p>
        </div>

        <?php
        $speakers = [
            [
                'name'      => 'Dr. Anjali Sharma',
                'desg'      => 'AI Research Lead',
                'company'   => 'Indian Space Research Organisation (ISRO)',
                'topic'     => 'AI Revolution in India',
                'day'       => 'Day 1, 10:00 AM',
                'bio'       => 'Dr. Anjali Sharma is a renowned AI researcher at ISRO with over 15 years of experience in machine learning and satellite data analysis. She has published 80+ research papers and is the recipient of the National Science Academy Award.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => 'https://twitter.com/',
                'color'     => '#E84855',
                'image'     => 'photos/anjali.jfif',
            ],
            [
                'name'      => 'Mr. Rajesh Mehta',
                'desg'      => 'Founder & CEO',
                'company'   => 'TechVenture India',
                'topic'     => 'Building Scalable Startups',
                'day'       => 'Day 1, 11:30 AM',
                'bio'       => 'Serial entrepreneur and startup mentor who has founded 3 successful tech companies. Rajesh has raised ₹200 crore in funding and mentored 500+ startups across India through the Startup India initiative.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => 'https://twitter.com/',
                'color'     => '#1A6B72',
                'image'     => 'photos/rajesh.jfif',
            ],
            [
                'name'      => 'Ms. Priya Kapoor',
                'desg'      => 'Senior Software Engineer',
                'company'   => 'Google India',
                'topic'     => 'Future of EdTech',
                'day'       => 'Day 2, 10:00 AM',
                'bio'       => 'Priya leads the Google for Education initiative in India. An IIT Delhi alumna, she has developed learning platforms used by 10 million students across rural India and is a TEDx speaker on inclusive technology.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => 'https://twitter.com/',
                'color'     => '#F4A261',
                'image'     => 'photos/priya.jfif',
            ],
            [
                'name'      => 'Mr. Vikram Singh',
                'desg'      => 'Chief Technology Officer',
                'company'   => 'Startup India Hub, Govt. of India',
                'topic'     => 'Deep Tech & National Innovation',
                'day'       => 'Day 2, 11:00 AM',
                'bio'       => 'IIT Bombay graduate with expertise in robotics and embedded systems. Vikram has filed 30+ patents and leads India\'s national robotics program. He is an advisor to the Ministry of Electronics & IT.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => 'https://twitter.com/',
                'color'     => '#8B5CF6',
                'image'     => 'photos/vikram.jfif',
            ],
            [
                'name'      => 'Dr. Sunita Rao',
                'desg'      => 'Professor & Artist',
                'company'   => 'National Institute of Fashion Technology',
                'topic'     => 'Art, Culture & Identity',
                'day'       => 'Day 1, 12:00 PM',
                'bio'       => 'Award-winning photographer and professor at NIFT Delhi. Dr. Sunita\'s work on Indian cultural identity has been exhibited across 20 countries. She brings a unique blend of art and technology to her talks.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => '#',
                'color'     => '#E84855',
                'image'     => 'photos/sunita.jfif',
            ],
            [
                'name'      => 'Mr. Aditya Bansal',
                'desg'      => 'Product Director',
                'company'   => 'Flipkart (Walmart)',
                'topic'     => 'Product Thinking at Scale',
                'day'       => 'Day 1, 04:00 PM',
                'bio'       => 'Aditya leads product for Flipkart\'s Marketplace serving 500M+ customers. An NIT Jaipur alumnus, he is passionate about building products for Bharat and mentors young product managers across India.',
                'linkedin'  => 'https://www.linkedin.com/',
                'twitter'   => 'https://twitter.com/',
                'color'     => '#1A6B72',
                'image'     => 'photos/aditya.jfif',
            ],
        ];
        ?>

        <div class="row g-4">
            <?php foreach ($speakers as $i => $sp): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="speaker-card h-100">
                    <div class="speaker-img-wrap">
                        <?php if (!empty($sp['image']) && file_exists(__DIR__ . '/' . $sp['image'])): ?>
                            <img src="<?= $sp['image'] ?>" alt="<?= htmlspecialchars($sp['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,<?= $sp['color'] ?>22 0%,<?= $sp['color'] ?>44 100%);display:flex;align-items:center;justify-content:center;position:relative">
                                <div style="width:110px;height:110px;border-radius:50%;background:<?= $sp['color'] ?>33;border:4px solid <?= $sp['color'] ?>;display:flex;align-items:center;justify-content:center">
                                    <span style="font-family:var(--font-heading);font-size:2.8rem;font-weight:900;color:<?= $sp['color'] ?>">
                                        <?= strtoupper(substr($sp['name'],0,1)) . strtoupper(substr(explode(' ',$sp['name'])[1],0,1)) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <!-- Session badge -->
                        <div style="position:absolute;top:16px;right:16px;background:rgba(0,0,0,0.6);backdrop-filter:blur(10px);color:#fff;padding:5px 12px;border-radius:50px;font-size:0.72rem;font-weight:600;z-index:2">
                            <?= $sp['day'] ?>
                        </div>
                        <div class="speaker-overlay">
                            <div class="speaker-social">
                                <a href="<?= $sp['linkedin'] ?>" target="_blank" aria-label="LinkedIn on <?= $sp['name'] ?>">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <?php if ($sp['twitter'] !== '#'): ?>
                                <a href="<?= $sp['twitter'] ?>" target="_blank" aria-label="Twitter of <?= $sp['name'] ?>">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="speaker-info">
                        <div class="speaker-name"><?= $sp['name'] ?></div>
                        <div class="speaker-designation"><?= $sp['desg'] ?></div>
                        <div class="speaker-company mb-3"><?= $sp['company'] ?></div>

                        <div style="background:var(--bg-section);border-radius:10px;padding:12px;margin-bottom:12px">
                            <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Session Topic</div>
                            <div style="font-size:0.88rem;font-weight:600;color:var(--text-primary)"><?= $sp['topic'] ?></div>
                        </div>

                        <p style="color:var(--text-secondary);font-size:0.82rem;line-height:1.7;margin:0"><?= $sp['bio'] ?></p>

                        <div class="mt-3 d-flex gap-2">
                            <a href="<?= $sp['linkedin'] ?>" target="_blank" class="btn btn-sm" style="background:rgba(10,102,194,0.12);color:#0a66c2;border-radius:8px;font-size:0.8rem;padding:6px 14px;font-weight:600;display:flex;align-items:center;gap:6px">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                            <?php if ($sp['twitter'] !== '#'): ?>
                            <a href="<?= $sp['twitter'] ?>" target="_blank" class="btn btn-sm" style="background:rgba(29,161,242,0.12);color:#1da1f2;border-radius:8px;font-size:0.8rem;padding:6px 14px;font-weight:600;display:flex;align-items:center;gap:6px">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div class="text-center mt-5" data-aos="fade-up">
            <div class="card-glass p-5" style="max-width:600px;margin:0 auto">
                <h4 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary);margin-bottom:12px">Want to Speak at Pravah?</h4>
                <p style="color:var(--text-secondary);font-size:0.92rem;margin-bottom:24px">If you're an industry professional, researcher or innovator who'd like to speak at Pravah 2026, we'd love to hear from you!</p>
                <a href="<?= BASE_URL ?>contact.php" class="btn-primary-custom btn">
                    <i class="fas fa-paper-plane me-2"></i>Apply as Speaker
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
