<?php
error_reporting(E_ERROR | E_PARSE); // suppress notices/warnings in display
$pageTitle = 'User Dashboard';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireUserLogin();

$user = getCurrentUser($conn);

// Guard: if user record not found (stale session), log out and redirect
if (!$user) {
    session_destroy();
    header('Location: ' . BASE_URL . 'login.php?error=session_expired');
    exit();
}

$registration = getUserRegistration($conn, $user['id']);
$regId = $registration ? generateRegId($registration['id']) : 'N/A';

$profileMsg = '';
$pwdMsg     = '';

// Handle Edit Profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullname = sanitize($_POST['fullname'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $college  = sanitize($_POST['college'] ?? '');
    $city     = sanitize($_POST['city'] ?? '');
    $age      = (int)($_POST['age'] ?? 0);

    if ($fullname && $phone && $college && $city && $age) {
        $stmt = $conn->prepare("UPDATE users SET fullname=?, phone=?, college=?, city=?, age=? WHERE id=?");
        $stmt->bind_param("ssssii", $fullname, $phone, $college, $city, $age, $user['id']);
        if ($stmt->execute()) {
            $profileMsg = '<div class="alert alert-success">Profile updated successfully!</div>';
            $user = getCurrentUser($conn);
        } else {
            $profileMsg = '<div class="alert alert-danger">Failed to update profile.</div>';
        }
    } else {
        $profileMsg = '<div class="alert alert-danger">Please fill in all profile fields properly.</div>';
    }
}

// Handle Change Password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $oldPass = $_POST['old_password'] ?? '';
    $newPass = $_POST['new_password'] ?? '';
    $cPass   = $_POST['confirm_password'] ?? '';

    if (password_verify($oldPass, $user['password'])) {
        if (strlen($newPass) >= 8) {
            if ($newPass === $cPass) {
                $hashed = password_hash($newPass, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $stmt->bind_param("si", $hashed, $user['id']);
                if ($stmt->execute()) {
                    $pwdMsg = '<div class="alert alert-success">Password changed successfully!</div>';
                }
            } else {
                $pwdMsg = '<div class="alert alert-danger">New passwords do not match.</div>';
            }
        } else {
            $pwdMsg = '<div class="alert alert-danger">New password must be at least 8 characters.</div>';
        }
    } else {
        $pwdMsg = '<div class="alert alert-danger">Current password is incorrect.</div>';
    }
}

require_once 'includes/header.php';
?>

<section class="section-padding" style="padding-top:120px">
    <div class="container">
        <!-- Welcome Header -->
        <div class="row align-items-center mb-4" data-aos="fade-down">
            <div class="col-md-8">
                <h2 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary)">
                    Welcome, <?= htmlspecialchars($user['fullname'] ?? 'User') ?>! 👋
                </h2>
                <p style="color:var(--text-muted);margin:0">Manage your Pravah 2026 registration, profile, and event details.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>success.php" class="btn-accent-custom btn btn-sm">
                    <i class="fas fa-ticket-alt me-1"></i>View Event Pass
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3" data-aos="fade-right">
                <div class="dashboard-sidebar">
                    <div class="sidebar-avatar">
                        <?= strtoupper(substr($user['fullname'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="text-center mb-4 px-3">
                        <h6 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin:0"><?= htmlspecialchars($user['fullname'] ?? '') ?></h6>
                        <small style="color:var(--text-muted)"><?= htmlspecialchars($user['email'] ?? '') ?></small>
                        <div class="mt-2"><?= statusBadge($registration['status'] ?? 'not registered') ?></div>
                    </div>

                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                        <button class="sidebar-nav-link active text-start" id="tab-overview-btn" data-bs-toggle="pill" data-bs-target="#tab-overview" type="button">
                            <i class="fas fa-home"></i>Overview
                        </button>
                        <button class="sidebar-nav-link text-start" id="tab-receipt-btn" data-bs-toggle="pill" data-bs-target="#tab-receipt" type="button">
                            <i class="fas fa-receipt"></i>Receipt & Pass
                        </button>
                        <button class="sidebar-nav-link text-start" id="tab-profile-btn" data-bs-toggle="pill" data-bs-target="#tab-profile" type="button">
                            <i class="fas fa-user-edit"></i>Edit Profile
                        </button>
                        <button class="sidebar-nav-link text-start" id="tab-security-btn" data-bs-toggle="pill" data-bs-target="#tab-security" type="button">
                            <i class="fas fa-key"></i>Change Password
                        </button>
                        <a href="<?= BASE_URL ?>logout.php" class="sidebar-nav-link text-start text-danger">
                            <i class="fas fa-sign-out-alt"></i>Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9" data-aos="fade-left">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="tab-overview">
                        <!-- Stat Cards -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-card-icon coral"><i class="fas fa-id-badge"></i></div>
                                    <div style="min-width:0">
                                        <div class="stat-card-value" style="font-size:1.15rem;word-break:break-all"><?= $regId ?></div>
                                        <div class="stat-card-label">Registration ID</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-card-icon teal"><i class="fas fa-bolt"></i></div>
                                    <div style="min-width:0">
                                        <div class="stat-card-value" style="font-size:1rem;line-height:1.3;word-break:break-word"><?= htmlspecialchars($registration['event_type'] ?? 'N/A') ?></div>
                                        <div class="stat-card-label">Event Category</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-card-icon amber"><i class="fas fa-university"></i></div>
                                    <div style="min-width:0">
                                        <div class="stat-card-value" style="font-size:1rem;line-height:1.3;word-break:break-word"><?= htmlspecialchars($user['city'] ?? 'N/A') ?></div>
                                        <div class="stat-card-label">City</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Registration Details Card -->
                        <div class="dashboard-card mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin:0">
                                    <i class="fas fa-file-alt me-2" style="color:var(--primary)"></i>Registration Summary
                                </h5>
                                <?= statusBadge($registration['status'] ?? 'pending') ?>
                            </div>
                            <hr style="border-color:var(--border-color)">
                            <div class="row g-3">
                                <div class="col-md-6">
                                 <p style="margin:0;font-size:0.88rem"><strong>Full Name:</strong> <?= htmlspecialchars($user['fullname'] ?? '') ?></p>
                                 </div>
                                <div class="col-md-6">
                                    <p style="margin:0;font-size:0.88rem"><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? '') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p style="margin:0;font-size:0.88rem"><strong>Mobile:</strong> +91 <?= htmlspecialchars($user['phone'] ?? '') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p style="margin:0;font-size:0.88rem"><strong>Gender / Age:</strong> <?= htmlspecialchars($user['gender'] ?? '') ?>, <?= $user['age'] ?? '' ?> yrs</p>
                                </div>
                                <div class="col-md-6">
                                    <p style="margin:0;font-size:0.88rem"><strong>College:</strong> <?= htmlspecialchars($user['college'] ?? '') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p style="margin:0;font-size:0.88rem"><strong>Registration Date:</strong> <?= formatDate($registration['registration_date'] ?? ($user['created_at'] ?? '')) ?></p>
                                </div>
                                <?php if (!empty($registration['id_proof'])): ?>
                                <div class="col-12 mt-2">
                                    <p style="margin:0;font-size:0.88rem"><strong>Uploaded ID Proof:</strong> 
                                        <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($registration['id_proof']) ?>" target="_blank" style="color:var(--primary);font-weight:600">
                                            <i class="fas fa-paperclip me-1"></i>View Uploaded Document
                                        </a>
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Venue Notice -->
                        <div class="card-glass p-4">
                            <div class="d-flex align-items-start gap-3">
                                <i class="fas fa-map-marked-alt" style="font-size:2rem;color:var(--primary);flex-shrink:0"></i>
                                <div>
                                    <h6 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:4px">Venue Information</h6>
                                    <p style="color:var(--text-secondary);font-size:0.88rem;margin-bottom:6px">SKIT Campus, Ramnagaria, Jagatpura, Jaipur – 302017</p>
                                    <small style="color:var(--text-muted)">Please carry your Registration Pass (printout or digital) along with your college ID on event days (Sep 19–20, 2026).</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Receipt Tab -->
                    <div class="tab-pane fade" id="tab-receipt">
                        <div class="dashboard-card text-center py-4">
                            <i class="fas fa-file-invoice" style="font-size:3rem;color:var(--primary);margin-bottom:16px"></i>
                            <h4 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary)">Registration Pass & Receipt</h4>
                            <p style="color:var(--text-muted);max-width:500px;margin:0 auto 24px">Download or print your official Pravah 2026 event pass with QR verification code.</p>
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="<?= BASE_URL ?>success.php" class="btn-accent-custom btn">
                                    <i class="fas fa-eye me-2"></i>View Printable Pass
                                </a>
                                <a href="javascript:void(0)" onclick="window.print()" class="btn-secondary-custom btn">
                                    <i class="fas fa-print me-2"></i>Print Receipt
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Edit Tab -->
                    <div class="tab-pane fade" id="tab-profile">
                        <div class="dashboard-card">
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:20px">
                                <i class="fas fa-user-edit me-2" style="color:var(--primary)"></i>Edit Profile Details
                            </h5>
                            <?= $profileMsg ?>
                            <form action="dashboard.php" method="POST">
                                <input type="hidden" name="update_profile" value="1">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">College / Institution</label>
                                        <input type="text" name="college" class="form-control" value="<?= htmlspecialchars($user['college'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">City</label>
                                        <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="form-control" value="<?= $user['age'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <button type="submit" class="btn-primary-custom btn">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password Tab -->
                    <div class="tab-pane fade" id="tab-security">
                        <div class="dashboard-card">
                            <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--text-primary);margin-bottom:20px">
                                <i class="fas fa-lock me-2" style="color:var(--primary)"></i>Change Password
                            </h5>
                            <?= $pwdMsg ?>
                            <form action="dashboard.php" method="POST">
                                <input type="hidden" name="change_password" value="1">
                                <div class="row g-3" style="max-width:500px">
                                    <div class="col-12">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" name="old_password" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">New Password (min 8 chars)</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <button type="submit" class="btn-primary-custom btn">Update Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
