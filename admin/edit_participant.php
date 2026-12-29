<?php
// admin/edit_participant.php - Edit Participant Details
$pageTitle = 'Edit Participant';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$regId = (int)($_GET['id'] ?? 0);
if (!$regId) {
    header("Location: " . BASE_URL . "admin/registrations.php");
    exit();
}

// Fetch registration + user info
$stmt = $conn->prepare("
    SELECT r.id as reg_id, r.event_type, r.status, r.id_proof,
           u.id as user_id, u.fullname, u.email, u.phone, u.college, u.city, u.gender, u.age
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    WHERE r.id = ?
");
$stmt->bind_param("i", $regId);
$stmt->execute();
$participant = $stmt->get_result()->fetch_assoc();

if (!$participant) {
    header("Location: " . BASE_URL . "admin/registrations.php");
    exit();
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname  = sanitize($_POST['fullname'] ?? '');
    $email     = sanitize($_POST['email'] ?? '');
    $phone     = sanitize($_POST['phone'] ?? '');
    $college   = sanitize($_POST['college'] ?? '');
    $city      = sanitize($_POST['city'] ?? '');
    $gender    = sanitize($_POST['gender'] ?? '');
    $age       = (int)($_POST['age'] ?? 0);
    $eventType = sanitize($_POST['event_type'] ?? '');
    $status    = sanitize($_POST['status'] ?? '');

    if ($fullname && $email && $phone && $college && $city && $eventType && $status) {
        // Update user info
        $uStmt = $conn->prepare("UPDATE users SET fullname=?, email=?, phone=?, college=?, city=?, gender=?, age=? WHERE id=?");
        $uStmt->bind_param("ssssssii", $fullname, $email, $phone, $college, $city, $gender, $age, $participant['user_id']);
        $uStmt->execute();

        // Update registration info
        $rStmt = $conn->prepare("UPDATE registrations SET event_type=?, status=? WHERE id=?");
        $rStmt->bind_param("ssi", $eventType, $status, $regId);
        $rStmt->execute();

        setFlash('success', 'Participant details updated successfully.');
        header("Location: " . BASE_URL . "admin/registrations.php");
        exit();
    } else {
        $msg = '<div class="alert alert-danger">Please fill in all required fields.</div>';
    }
}

require_once '../includes/admin_header.php';
?>

<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand-icon"><i class="fas fa-bolt"></i></div>
            <div>
                <div class="sidebar-brand-name">PRAVAH</div>
                <div class="sidebar-brand-sub">ADMIN PANEL</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>admin/index.php" class="sidebar-link"><i class="fas fa-chart-pie"></i>Dashboard</a>
            <a href="<?= BASE_URL ?>admin/registrations.php" class="sidebar-link active"><i class="fas fa-users"></i>Registrations</a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>admin/logout.php" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt"></i>Logout Admin</a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <h5 class="topbar-title">Edit Participant — <?= generateRegId($participant['reg_id']) ?></h5>
            <div class="topbar-right">
                <a href="<?= BASE_URL ?>admin/registrations.php" class="btn-admin-secondary text-decoration-none">
                    ← Back to Registrations
                </a>
            </div>
        </header>

        <div class="admin-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title">
                                <i class="fas fa-user-edit me-2" style="color:var(--primary)"></i>Modify Participant Record
                            </div>
                        </div>

                        <div class="admin-card-body p-4">
                            <?= $msg ?>

                            <form action="edit_participant.php?id=<?= $regId ?>" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="fullname" class="admin-form-control" value="<?= htmlspecialchars($participant['fullname']) ?>" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="admin-form-control" value="<?= htmlspecialchars($participant['email']) ?>" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="text" name="phone" class="admin-form-control" value="<?= htmlspecialchars($participant['phone']) ?>" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">College / Company</label>
                                        <input type="text" name="college" class="admin-form-control" value="<?= htmlspecialchars($participant['college']) ?>" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Gender</label>
                                        <select name="gender" class="admin-form-control" required>
                                            <option value="Male" <?= $participant['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                            <option value="Female" <?= $participant['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                                            <option value="Other" <?= $participant['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="admin-form-control" value="<?= $participant['age'] ?>" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">City</label>
                                        <input type="text" name="city" class="admin-form-control" value="<?= htmlspecialchars($participant['city']) ?>" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Event Category</label>
                                        <select name="event_type" class="admin-form-control" required>
                                            <?php foreach (getEventTypes() as $et): ?>
                                            <option value="<?= $et ?>" <?= $participant['event_type'] === $et ? 'selected' : '' ?>><?= $et ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Approval Status</label>
                                        <select name="status" class="admin-form-control" required>
                                            <option value="pending" <?= $participant['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="approved" <?= $participant['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                            <option value="rejected" <?= $participant['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mt-4 text-end">
                                        <a href="<?= BASE_URL ?>admin/registrations.php" class="btn-admin-secondary me-2">Cancel</a>
                                        <button type="submit" class="btn-admin-primary">Save Participant Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
