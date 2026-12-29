<?php
// admin/index.php - Admin Dashboard
$pageTitle = 'Admin Dashboard';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Fetch Dashboard Statistics
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM registrations");
$totalRegs  = $totalQuery->fetch_assoc()['total'] ?? 0;

$approvedQuery = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status='approved'");
$approvedRegs  = $approvedQuery->fetch_assoc()['total'] ?? 0;

$pendingQuery = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status='pending'");
$pendingRegs  = $pendingQuery->fetch_assoc()['total'] ?? 0;

$todayQuery = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE DATE(registration_date) = CURDATE()");
$todayRegs  = $todayQuery->fetch_assoc()['total'] ?? 0;

$totalEvents = 50;

// Handle Quick Actions (Approve / Reject / Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $regId  = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE registrations SET status='approved' WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('success', 'Registration approved successfully.');
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE registrations SET status='rejected' WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('warning', 'Registration rejected.');
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM registrations WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('danger', 'Registration record deleted.');
    }
    header("Location: " . BASE_URL . "admin/index.php");
    exit();
}

// Fetch recent registrations
$recentQuery = $conn->query("
    SELECT r.id as reg_id, r.event_type, r.status, r.registration_date, r.id_proof,
           u.fullname, u.email, u.phone, u.college, u.city
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.id DESC LIMIT 8
");

require_once '../includes/admin_header.php';
?>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand-icon"><i class="fas fa-bolt"></i></div>
            <div>
                <div class="sidebar-brand-name">PRAVAH</div>
                <div class="sidebar-brand-sub">ADMIN PANEL</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-nav-label">Main Menu</div>
            <a href="<?= BASE_URL ?>admin/index.php" class="sidebar-link active">
                <i class="fas fa-chart-pie"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>admin/registrations.php" class="sidebar-link">
                <i class="fas fa-users"></i>Registrations
                <?php if ($pendingRegs > 0): ?>
                <span class="badge bg-warning text-dark"><?= $pendingRegs ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>index.php" target="_blank" class="sidebar-link">
                <i class="fas fa-external-link-alt"></i>View Website
            </a>

            <div class="sidebar-nav-label">Management</div>
            <a href="<?= BASE_URL ?>admin/registrations.php?status=pending" class="sidebar-link">
                <i class="fas fa-clock"></i>Pending Approvals
            </a>
            <a href="<?= BASE_URL ?>admin/export.php" class="sidebar-link">
                <i class="fas fa-file-csv"></i>Export CSV Data
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>admin/logout.php" class="sidebar-link text-danger">
                <i class="fas fa-sign-out-alt"></i>Logout Admin
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <h5 class="topbar-title">Dashboard Overview</h5>
            <div class="topbar-right">
                <a href="<?= BASE_URL ?>admin/export.php" class="btn-admin-primary btn-sm">
                    <i class="fas fa-download me-1"></i>Export Registrations CSV
                </a>
                <div class="topbar-admin">
                    <div class="topbar-admin-avatar"><i class="fas fa-user-shield"></i></div>
                    <span><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="admin-content">
            <!-- 5 Dashboard Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl col-md-4 col-6">
                    <div class="admin-stat-card">
                        <div class="admin-stat-icon icon-coral"><i class="fas fa-users"></i></div>
                        <div>
                            <div class="admin-stat-value"><?= $totalRegs ?></div>
                            <div class="admin-stat-label">Total Regs</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="admin-stat-card">
                        <div class="admin-stat-icon icon-green"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="admin-stat-value"><?= $approvedRegs ?></div>
                            <div class="admin-stat-label">Approved</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-4 col-6">
                    <div class="admin-stat-card">
                        <div class="admin-stat-icon icon-amber"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="admin-stat-value"><?= $pendingRegs ?></div>
                            <div class="admin-stat-label">Pending</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-6 col-6">
                    <div class="admin-stat-card">
                        <div class="admin-stat-icon icon-teal"><i class="fas fa-calendar-day"></i></div>
                        <div>
                            <div class="admin-stat-value"><?= $todayRegs ?></div>
                            <div class="admin-stat-label">Today's Regs</div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-md-6 col-12">
                    <div class="admin-stat-card">
                        <div class="admin-stat-icon icon-red"><i class="fas fa-bolt"></i></div>
                        <div>
                            <div class="admin-stat-value"><?= $totalEvents ?>+</div>
                            <div class="admin-stat-label">Total Events</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Registrations Table -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <div class="admin-card-title">
                        <i class="fas fa-list me-2" style="color:var(--primary)"></i>Recent Event Registrations
                    </div>
                    <a href="<?= BASE_URL ?>admin/registrations.php" class="btn-admin-secondary text-decoration-none" style="font-size:0.8rem">
                        View All →
                    </a>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Reg ID</th>
                                    <th>Participant Name</th>
                                    <th>Email / Phone</th>
                                    <th>College</th>
                                    <th>Event Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recentQuery && $recentQuery->num_rows > 0): ?>
                                    <?php while ($r = $recentQuery->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?= generateRegId($r['reg_id']) ?></strong></td>
                                        <td><?= htmlspecialchars($r['fullname']) ?></td>
                                        <td>
                                            <div><?= htmlspecialchars($r['email']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($r['phone']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($r['college']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($r['event_type']) ?></span></td>
                                        <td>
                                            <?php if ($r['status'] === 'approved'): ?>
                                                <span class="badge-approved">APPROVED</span>
                                            <?php elseif ($r['status'] === 'rejected'): ?>
                                                <span class="badge-rejected">REJECTED</span>
                                            <?php else: ?>
                                                <span class="badge-pending">PENDING</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($r['registration_date'])) ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="<?= BASE_URL ?>admin/index.php?action=approve&id=<?= $r['reg_id'] ?>" class="action-btn btn-approve" title="Approve"><i class="fas fa-check"></i></a>
                                                <a href="<?= BASE_URL ?>admin/index.php?action=reject&id=<?= $r['reg_id'] ?>" class="action-btn btn-reject" title="Reject"><i class="fas fa-times"></i></a>
                                                <a href="<?= BASE_URL ?>admin/edit_participant.php?id=<?= $r['reg_id'] ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                                <a href="<?= BASE_URL ?>admin/index.php?action=delete&id=<?= $r['reg_id'] ?>" class="action-btn btn-delete" onclick="return confirm('Delete this registration?')" title="Delete"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="8" class="text-center text-muted py-4">No registrations found yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
