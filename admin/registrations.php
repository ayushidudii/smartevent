<?php
// admin/registrations.php - Manage Registrations
$pageTitle = 'Manage Registrations';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Handle Actions (Approve / Reject / Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $regId  = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE registrations SET status='approved' WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('success', 'Registration approved.');
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE registrations SET status='rejected' WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('warning', 'Registration rejected.');
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM registrations WHERE id=?");
        $stmt->bind_param("i", $regId);
        $stmt->execute();
        setFlash('danger', 'Registration deleted.');
    }
    header("Location: " . BASE_URL . "admin/registrations.php");
    exit();
}

// Search and Filter Params
$search     = sanitize($_GET['search'] ?? '');
$filterType = sanitize($_GET['event_type'] ?? '');
$filterStat = sanitize($_GET['status'] ?? '');

// Build Query
$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = "(u.fullname LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR u.college LIKE ? OR u.city LIKE ?)";
    $searchTerm = "%{$search}%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    $types .= 'sssss';
}

if ($filterType !== '') {
    $where[] = "r.event_type = ?";
    $params[] = $filterType;
    $types .= 's';
}

if ($filterStat !== '') {
    $where[] = "r.status = ?";
    $params[] = $filterStat;
    $types .= 's';
}

$sql = "SELECT r.id as reg_id, r.event_type, r.status, r.registration_date, r.id_proof,
               u.id as user_id, u.fullname, u.email, u.phone, u.college, u.city, u.gender, u.age
        FROM registrations r
        JOIN users u ON r.user_id = u.id";

if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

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
            <a href="<?= BASE_URL ?>admin/index.php" class="sidebar-link">
                <i class="fas fa-chart-pie"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>admin/registrations.php" class="sidebar-link active">
                <i class="fas fa-users"></i>Registrations
            </a>
            <a href="<?= BASE_URL ?>index.php" target="_blank" class="sidebar-link">
                <i class="fas fa-external-link-alt"></i>View Website
            </a>

            <div class="sidebar-nav-label">Filters</div>
            <a href="<?= BASE_URL ?>admin/registrations.php?status=pending" class="sidebar-link">
                <i class="fas fa-clock"></i>Pending Approvals
            </a>
            <a href="<?= BASE_URL ?>admin/registrations.php?status=approved" class="sidebar-link">
                <i class="fas fa-check-circle"></i>Approved List
            </a>
            <a href="<?= BASE_URL ?>admin/export.php" class="sidebar-link">
                <i class="fas fa-file-csv"></i>Export CSV
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>admin/logout.php" class="sidebar-link text-danger">
                <i class="fas fa-sign-out-alt"></i>Logout Admin
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <h5 class="topbar-title">Manage Event Registrations</h5>
            <div class="topbar-right">
                <a href="<?= BASE_URL ?>admin/export.php" class="btn-admin-primary btn-sm">
                    <i class="fas fa-download me-1"></i>Export CSV
                </a>
            </div>
        </header>

        <div class="admin-content">
            <!-- Search & Filter Controls -->
            <div class="admin-card mb-4 p-3">
                <form action="registrations.php" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Search name, email, phone, college..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="event_type" class="form-select">
                            <option value="">All Event Types</option>
                            <?php foreach (getEventTypes() as $et): ?>
                            <option value="<?= $et ?>" <?= $filterType === $et ? 'selected' : '' ?>><?= $et ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" <?= $filterStat === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $filterStat === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $filterStat === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn-admin-primary w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                        <a href="registrations.php" class="btn-admin-secondary" title="Reset"><i class="fas fa-redo"></i></a>
                    </div>
                </form>
            </div>

            <!-- Registrations Table -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="admin-card-title">
                        <i class="fas fa-users me-2" style="color:var(--primary)"></i>Participants List (<?= $result->num_rows ?> Records Found)
                    </div>
                </div>

                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Reg ID</th>
                                    <th>Full Name</th>
                                    <th>Contact Info</th>
                                    <th>College & City</th>
                                    <th>Event Category</th>
                                    <th>ID Proof</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && $result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?= generateRegId($row['reg_id']) ?></strong></td>
                                        <td>
                                            <strong style="color:var(--text-primary)"><?= htmlspecialchars($row['fullname']) ?></strong>
                                            <small class="d-block text-muted"><?= htmlspecialchars($row['gender']) ?>, <?= $row['age'] ?> yrs</small>
                                        </td>
                                        <td>
                                            <div><i class="fas fa-envelope me-1 text-muted"></i><?= htmlspecialchars($row['email']) ?></div>
                                            <small><i class="fas fa-phone me-1 text-muted"></i><?= htmlspecialchars($row['phone']) ?></small>
                                        </td>
                                        <td>
                                            <div><?= htmlspecialchars($row['college']) ?></div>
                                            <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($row['city']) ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['event_type']) ?></span></td>
                                        <td>
                                            <?php if (!empty($row['id_proof'])): ?>
                                                <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($row['id_proof']) ?>" target="_blank" class="btn btn-sm btn-outline-info" style="font-size:0.75rem;padding:2px 8px">
                                                    <i class="fas fa-eye me-1"></i>View File
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size:0.8rem">None</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] === 'approved'): ?>
                                                <span class="badge-approved">APPROVED</span>
                                            <?php elseif ($row['status'] === 'rejected'): ?>
                                                <span class="badge-rejected">REJECTED</span>
                                            <?php else: ?>
                                                <span class="badge-pending">PENDING</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($row['registration_date'])) ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="registrations.php?action=approve&id=<?= $row['reg_id'] ?>" class="action-btn btn-approve" title="Approve"><i class="fas fa-check"></i></a>
                                                <a href="registrations.php?action=reject&id=<?= $row['reg_id'] ?>" class="action-btn btn-reject" title="Reject"><i class="fas fa-times"></i></a>
                                                <a href="edit_participant.php?id=<?= $row['reg_id'] ?>" class="action-btn btn-edit" title="Edit Participant"><i class="fas fa-edit"></i></a>
                                                <a href="registrations.php?action=delete&id=<?= $row['reg_id'] ?>" class="action-btn btn-delete" onclick="return confirm('Permanently delete registration?')" title="Delete"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="9" class="text-center text-muted py-5">No participants match your filter criteria.</td></tr>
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
