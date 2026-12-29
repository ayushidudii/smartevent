<?php
$pageTitle = 'Event Schedule';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container position-relative" data-aos="fade-up">
        <span class="section-tag"><i class="fas fa-calendar-alt me-2"></i>Schedule</span>
        <h1 class="page-hero-title">Event Schedule</h1>
        <p class="page-hero-subtitle">September 19–20, 2026 | SKIT Campus, Jagatpura, Jaipur</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="breadcrumb-item active">Schedule</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <!-- Day Tabs -->
        <div class="text-center mb-5" data-aos="fade-up">
            <ul class="nav nav-pills justify-content-center gap-3" id="scheduleTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2" id="day1-tab" data-bs-toggle="pill" data-bs-target="#day1" type="button" style="border-radius:50px;font-weight:600;font-family:var(--font-body);background:var(--gradient-primary);color:#fff;border:none">
                        <i class="fas fa-calendar-day me-2"></i>Day 1 — Sep 19
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2" id="day2-tab" data-bs-toggle="pill" data-bs-target="#day2" type="button" style="border-radius:50px;font-weight:600;font-family:var(--font-body);background:var(--bg-card);color:var(--text-primary);border:1.5px solid var(--border-color)">
                        <i class="fas fa-calendar-day me-2"></i>Day 2 — Sep 20
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="scheduleTabContent">
            <!-- Day 1 -->
            <div class="tab-pane fade show active" id="day1">
                <div class="row g-3">
                    <?php
                    $day1 = [
                        ['09:00 AM','Inaugural Ceremony & Welcome Address','Chief Guest & SKIT Director','Main Auditorium','fas fa-flag','Keynote'],
                        ['10:00 AM','Keynote: AI Revolution in India','Dr. Anjali Sharma, ISRO','Seminar Hall A','fas fa-microphone','Technical'],
                        ['11:30 AM','Hackathon Kickoff (24-hr)','Mr. Rajesh Mehta, TechVenture','Innovation Lab','fas fa-terminal','Technical'],
                        ['12:00 PM','Photography Walk','Prof. Sunita Rao, NIFT','Campus Grounds','fas fa-camera','Cultural'],
                        ['01:00 PM','Lunch Break','—','Food Court','fas fa-utensils','Break'],
                        ['02:00 PM','Technical Quiz – Round 1','Quiz Committee, SKIT','Room 301','fas fa-question-circle','Technical'],
                        ['02:30 PM','Dance Battle – Preliminary Round','Choreographer: Aditi Jain','Open Air Stage','fas fa-music','Cultural'],
                        ['04:00 PM','Startup Pitch Competition','Panel of VCs & Mentors','Conference Room','fas fa-rocket','Technical'],
                        ['05:30 PM','Battle of Bands – Evening','Local & Guest Bands','Main Stage','fas fa-guitar','Cultural'],
                        ['08:00 PM','Cultural Night – Folk Dance Gala','Folk Artists from Rajasthan','Amphitheatre','fas fa-theater-masks','Cultural'],
                    ];
                    foreach ($day1 as $i => $s):
                        $tagColors = ['Technical'=>'#1A6B72','Cultural'=>'#E84855','Break'=>'#F4A261','Keynote'=>'#8B5CF6'];
                        $tag = end($s);
                        $color = $tagColors[$tag] ?? '#8A8AA0';
                    ?>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <div class="schedule-card">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:44px;height:44px;background:rgba(232,72,85,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1rem;flex-shrink:0">
                                    <i class="<?= $s[4] ?>"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="schedule-time"><?= $s[0] ?></span>
                                        <span style="display:inline-block;background:<?= $color ?>18;color:<?= $color ?>;border:1px solid <?= $color ?>30;border-radius:50px;font-size:0.72rem;font-weight:700;padding:2px 10px"><?= $tag ?></span>
                                    </div>
                                    <div class="schedule-topic"><?= $s[1] ?></div>
                                    <div class="schedule-speaker mb-1"><i class="fas fa-user-tie me-1"></i><?= $s[2] ?></div>
                                    <small style="color:var(--text-muted);font-size:0.8rem"><i class="fas fa-map-pin me-1"></i><?= $s[3] ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Day 2 -->
            <div class="tab-pane fade" id="day2">
                <div class="row g-3">
                    <?php
                    $day2 = [
                        ['09:00 AM','Hackathon Judging & Presentations','Panel of Judges','Innovation Lab','fas fa-terminal','Technical'],
                        ['10:00 AM','Keynote: Future of EdTech','Ms. Priya Kapoor, Google India','Main Auditorium','fas fa-microphone','Keynote'],
                        ['11:00 AM','Robotics Competition – Finals','Mr. Vikram Singh, IIT Alumni','Robotics Arena','fas fa-robot','Technical'],
                        ['12:00 PM','Debate Competition – Finals','Dr. R. K. Sharma, SKIT','Seminar Hall B','fas fa-comments','Cultural'],
                        ['01:00 PM','Lunch Break & Networking','—','Food Court','fas fa-utensils','Break'],
                        ['02:00 PM','Technical Quiz – Finals','Quiz Committee, SKIT','Room 301','fas fa-question-circle','Technical'],
                        ['02:30 PM','Dance Battle – Grand Finale','Choreographer: Aditi Jain','Open Air Stage','fas fa-music','Cultural'],
                        ['04:30 PM','Hackathon Prize Distribution','CEO, TechVenture India','Main Stage','fas fa-trophy','Technical'],
                        ['06:00 PM','DJ Night & Cultural Finale','DJ Akash + Performers','Amphitheatre','fas fa-headphones','Cultural'],
                        ['08:30 PM','Closing Ceremony & Awards','SKIT Director & Dignitaries','Main Auditorium','fas fa-award','Keynote'],
                    ];
                    foreach ($day2 as $i => $s):
                        $tag = end($s);
                        $color = $tagColors[$tag] ?? '#8A8AA0';
                    ?>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <div class="schedule-card">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:44px;height:44px;background:rgba(26,107,114,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--secondary);font-size:1rem;flex-shrink:0">
                                    <i class="<?= $s[4] ?>"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="schedule-time"><?= $s[0] ?></span>
                                        <span style="display:inline-block;background:<?= $color ?>18;color:<?= $color ?>;border:1px solid <?= $color ?>30;border-radius:50px;font-size:0.72rem;font-weight:700;padding:2px 10px"><?= $tag ?></span>
                                    </div>
                                    <div class="schedule-topic"><?= $s[1] ?></div>
                                    <div class="schedule-speaker mb-1"><i class="fas fa-user-tie me-1"></i><?= $s[2] ?></div>
                                    <small style="color:var(--text-muted);font-size:0.8rem"><i class="fas fa-map-pin me-1"></i><?= $s[3] ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Seat Availability -->
        <div class="mt-5" data-aos="fade-up">
            <div class="card-glass p-4">
                <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:20px">
                    <i class="fas fa-chair me-2" style="color:var(--primary)"></i>Seat Availability
                </h5>
                <div class="row g-3">
                    <?php
                    $seats = [
                        ['Hackathon (24hr)','fas fa-terminal','200 seats','48 left','limited'],
                        ['Technical Quiz','fas fa-question-circle','150 seats','80 left','available'],
                        ['Dance Battle','fas fa-music','100 teams','10 spots','limited'],
                        ['Photography Walk','fas fa-camera','50 seats','Full','full'],
                        ['Robotics Competition','fas fa-robot','30 teams','15 spots','limited'],
                        ['Startup Pitch','fas fa-rocket','25 teams','8 spots','limited'],
                    ];
                    foreach ($seats as $seat): ?>
                    <div class="col-lg-4 col-md-6">
                        <div style="background:var(--bg-section);border:1px solid var(--border-color);border-radius:12px;padding:16px;display:flex;align-items:center;justify-content:space-between;gap:12px">
                            <div style="display:flex;align-items:center;gap:10px">
                                <i class="<?= $seat[1] ?>" style="color:var(--primary);font-size:1rem;width:20px;text-align:center"></i>
                                <div>
                                    <div style="font-weight:600;font-size:0.88rem;color:var(--text-primary)"><?= $seat[0] ?></div>
                                    <div style="font-size:0.78rem;color:var(--text-muted)"><?= $seat[2] ?></div>
                                </div>
                            </div>
                            <span class="seat-badge <?= $seat[4] ?>"><?= $seat[3] ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= BASE_URL ?>register.php" class="btn-accent-custom">
                <i class="fas fa-bolt me-2"></i>Register Now — Book Your Spot
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
