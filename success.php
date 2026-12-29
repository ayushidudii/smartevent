<?php
$pageTitle = 'Registration Successful';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireUserLogin();

$user = getCurrentUser($conn);
$registration = getUserRegistration($conn, $user['id']);

if (!$registration) {
    header("Location: " . BASE_URL . "register.php");
    exit();
}

$regId = generateRegId($registration['id']);
$qrData = urlencode("Pravah 2026 | Reg ID: {$regId} | Name: {$user['fullname']} | College: {$user['college']} | Venue: SKIT Jaipur");
$qrUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={$qrData}";

require_once 'includes/header.php';
?>

<section class="section-padding" style="min-height:90vh;display:flex;align-items:center;background:var(--bg-section)">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Header -->
                <div class="text-center mb-4" data-aos="fade-down">
                    <div style="width:80px;height:80px;background:rgba(34,197,94,0.12);border:3px solid #22c55e;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
                        <i class="fas fa-check" style="font-size:2.2rem;color:#22c55e"></i>
                    </div>
                    <h2 style="font-family:var(--font-heading);font-weight:900;color:var(--text-primary);margin-bottom:8px">Registration Confirmed!</h2>
                    <p style="color:var(--text-secondary);font-size:1.05rem">Welcome to Pravah 2026 at SKIT Jaipur. Here is your official pass.</p>
                </div>

                <!-- Registration Pass Ticket -->
                <div class="card-glass p-4 p-md-5" style="border-radius:24px;border:2px dashed var(--primary);position:relative;overflow:hidden" data-aos="fade-up">
                    <div style="position:absolute;top:0;right:0;background:var(--gradient-primary);color:#fff;padding:6px 20px;border-bottom-left-radius:16px;font-size:0.78rem;font-weight:700;letter-spacing:1px;text-transform:uppercase">
                        OFFICIAL PASS
                    </div>

                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="brand-logo" style="width:36px;height:36px">
                                    <span class="brand-icon" style="font-size:0.9rem"><i class="fas fa-bolt"></i></span>
                                </div>
                                <div>
                                    <strong style="font-family:var(--font-heading);font-weight:800;color:var(--primary);letter-spacing:1px">PRAVAH 2026</strong>
                                    <small class="d-block text-muted" style="font-size:0.75rem">SKIT JAIPUR, JAGATPURA</small>
                                </div>
                            </div>

                            <h4 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary);margin-bottom:14px"><?= htmlspecialchars($user['fullname']) ?></h4>

                            <div class="row g-2 mb-3" style="font-size:0.88rem">
                                <div class="col-6">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">Registration ID</span>
                                    <strong style="color:var(--primary);font-family:var(--font-heading);font-size:1rem"><?= $regId ?></strong>
                                </div>
                                <div class="col-6">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">Status</span>
                                    <?= statusBadge($registration['status']) ?>
                                </div>
                                <div class="col-6 mt-2">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">Event Category</span>
                                    <span style="color:var(--text-primary);font-weight:600"><?= htmlspecialchars($registration['event_type']) ?></span>
                                </div>
                                <div class="col-6 mt-2">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">College / Company</span>
                                    <span style="color:var(--text-primary);font-weight:600"><?= htmlspecialchars($user['college']) ?></span>
                                </div>
                                <div class="col-6 mt-2">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">City</span>
                                    <span style="color:var(--text-primary);font-weight:600"><?= htmlspecialchars($user['city']) ?></span>
                                </div>
                                <div class="col-6 mt-2">
                                    <span style="color:var(--text-muted);display:block;font-size:0.78rem">Date & Venue</span>
                                    <span style="color:var(--text-primary);font-weight:600">Sep 19–20, SKIT Campus</span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Code Column -->
                        <div class="col-md-4 text-center">
                            <div style="background:#fff;padding:14px;border-radius:16px;box-shadow:var(--shadow-sm);display:inline-block">
                                <img src="<?= $qrUrl ?>" alt="QR Code Pass" style="width:140px;height:140px;display:block;margin:0 auto">
                            </div>
                            <small class="d-block text-muted mt-2" style="font-size:0.75rem">Scan at Entry Gate</small>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap no-print" data-aos="fade-up">
                    <button class="btn-accent-custom btn" id="printReceipt">
                        <i class="fas fa-print me-2"></i>Print Pass / Receipt
                    </button>
                    <a href="<?= BASE_URL ?>dashboard.php" class="btn-secondary-custom btn">
                        <i class="fas fa-user-circle me-2"></i>Go to Dashboard
                    </a>
                    <a href="javascript:void(0)" onclick="alert('Download feature ready! You can also use Print -> Save as PDF.')" class="btn btn-outline-custom" style="color:var(--text-primary);border-color:var(--border-color)">
                        <i class="fas fa-file-pdf me-2" style="color:#ef4444"></i>Download Pass (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
