<?php
$pageTitle = 'Gallery';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container position-relative" data-aos="fade-up">
        <span class="section-tag"><i class="fas fa-images me-2"></i>Gallery</span>
        <h1 class="page-hero-title">Photo Gallery</h1>
        <p class="page-hero-subtitle">Relive the magic of Pravah through our collection of moments</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="breadcrumb-item active">Gallery</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightbox">
    <span class="lightbox-close" id="lightboxClose">&times;</span>
    <img src="" alt="Gallery Image" class="lightbox-img" id="lightboxImg">
</div>

<section class="section-padding">
    <div class="container">

        <?php
        // Gallery items using real event photos from gallery folder with styled fallback
        $gallery = [
            ['technical','Hackathon 2025','Participants coding through the night at the 24-hr hackathon','gallery/hackathon.jfif','#E84855','#c73441','fas fa-terminal'],
            ['cultural','Dance Battle Finals','The grand finale of dance battle with 500+ audience','gallery/dance.jfif','#1A6B72','#124e54','fas fa-music'],
            ['technical','Robotics Arena','Students showcasing their autonomous robots','gallery/robotics.jfif','#F4A261','#e08040','fas fa-robot'],
            ['cultural','Cultural Night','Folk dance performance from Rajasthan on the main stage','gallery/cultural.jfif','#8B5CF6','#7c3aed','fas fa-theater-masks'],
            ['sports','Cricket Tournament','Inter-college cricket match under the floodlights','gallery/cricket.jfif','#E84855','#c73441','fas fa-cricket-bat-ball'],
            ['campus','SKIT Campus','Aerial view of the SKIT campus, Jagatpura, Jaipur','gallery/campus.jfif','#1A6B72','#124e54','fas fa-university'],
            ['technical','AI/ML Workshop','Students in AI workshop with live demos','gallery/aimlworkshop.jfif','#F4A261','#e08040','fas fa-brain'],
            ['cultural','Battle of Bands','Rock band performance electrifying the crowd','gallery/battleofbands.jfif','#E84855','#c73441','fas fa-guitar'],
            ['sports','Basketball Final','Heart-pounding moment from the basketball championship','gallery/basketball.jfif','#1A6B72','#124e54','fas fa-basketball-ball'],
            ['campus','Library Interior','SKIT\'s state-of-the-art central library with 1L+ books','gallery/library.jfif','#8B5CF6','#7c3aed','fas fa-book'],
            ['technical','Startup Pitches','Young entrepreneurs pitching to VCs at Pravah 2025','gallery/startup.jfif','#F4A261','#e08040','fas fa-rocket'],
            ['cultural','Photography Exhibition','Student photography exhibition: Faces of Rajasthan','gallery/photography.jfif','#E84855','#c73441','fas fa-camera'],
        ];
        ?>

        <div class="row g-3" id="galleryGrid" data-aos="fade-up">
            <?php foreach ($gallery as $i => $g): ?>
            <div class="col-lg-3 col-md-4 col-6 gallery-item-wrap" data-category="<?= $g[0] ?>">
                <div class="gallery-item" data-src="<?= $g[3] ?>" data-category="<?= $g[0] ?>">
                    <?php if (!empty($g[3]) && file_exists(__DIR__ . '/' . $g[3])): ?>
                        <img src="<?= $g[3] ?>" alt="<?= htmlspecialchars($g[1]) ?>">
                    <?php else: ?>
                        <!-- Styled placeholder representing event photo -->
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,<?= $g[4] ?>44 0%,<?= $g[5] ?>88 100%);position:relative;overflow:hidden">
                            <!-- Pattern overlay -->
                            <div style="position:absolute;inset:0;background:repeating-linear-gradient(45deg,transparent,transparent 10px,rgba(255,255,255,0.02) 10px,rgba(255,255,255,0.02) 20px)"></div>
                            <!-- Icon center -->
                            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px">
                                <i class="<?= $g[6] ?>" style="font-size:2.5rem;color:rgba(255,255,255,0.35)"></i>
                                <span style="font-size:0.78rem;color:rgba(255,255,255,0.4);font-family:var(--font-heading);font-weight:600;text-transform:uppercase;letter-spacing:2px"><?= $g[0] ?></span>
                            </div>
                            <!-- Corner accent -->
                            <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(255,255,255,0.08);border-radius:50%"></div>
                            <div style="position:absolute;bottom:-30px;left:-20px;width:100px;height:100px;background:rgba(255,255,255,0.05);border-radius:50%"></div>
                        </div>
                    <?php endif; ?>
                    <div class="gallery-overlay">
                        <div class="gallery-caption"><?= $g[1] ?><br><small style="opacity:0.8;font-size:0.75rem"><?= $g[2] ?></small></div>
                    </div>
                    <div class="gallery-icon">
                        <i class="fas fa-search-plus"></i>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Stats row -->
        <div class="mt-5" data-aos="fade-up">
            <div class="row g-3 justify-content-center">
                <?php
                $gStats = [
                    ['500+','Photos from Pravah 2025','fas fa-images','#E84855'],
                    ['50+','Events Covered','fas fa-calendar-check','#1A6B72'],
                    ['2000+','Happy Participants','fas fa-users','#F4A261'],
                    ['10','Professional Photographers','fas fa-camera','#8B5CF6'],
                ];
                foreach ($gStats as $gs): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card-feature text-center" style="padding:24px 20px">
                        <i class="<?= $gs[3] ?>" style="font-size:1.6rem;color:<?= $gs[2] ?>;margin-bottom:10px;display:block"></i>
                        <h4 style="font-family:var(--font-heading);font-weight:800;color:<?= $gs[2] ?>;font-size:1.8rem;margin-bottom:4px"><?= $gs[0] ?></h4>
                        <p style="color:var(--text-muted);font-size:0.82rem;margin:0"><?= $gs[1] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Upload CTA -->
<section style="background:var(--gradient-secondary);padding:60px 0">
    <div class="container text-center" data-aos="zoom-in">
        <h4 style="color:#fff;font-family:var(--font-heading);font-weight:700;margin-bottom:8px">
            <i class="fas fa-camera me-2" style="color:var(--accent)"></i>Share Your Pravah Moments!
        </h4>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:24px">
            Attended Pravah? Tag us on social media with <strong style="color:var(--accent)">#PravahSKIT</strong> and we'll feature your photos!
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="https://www.instagram.com/skitjaipur" target="_blank" class="btn" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:50px;padding:10px 24px;font-weight:600">
                <i class="fab fa-instagram me-2"></i>Instagram
            </a>
            <a href="https://twitter.com/skitjaipur" target="_blank" class="btn" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:50px;padding:10px 24px;font-weight:600">
                <i class="fab fa-twitter me-2"></i>Twitter / X
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
