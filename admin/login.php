<?php
// admin/login.php
$pageTitle = 'Admin Login';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (isAdminLoggedIn()) {
    header("Location: " . BASE_URL . "admin/index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $admin = $res->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                header("Location: " . BASE_URL . "admin/index.php");
                exit();
            } else {
                $error = 'Invalid password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Pravah SKIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/admin.css">
</head>
<body>
<div class="admin-login-wrapper">
    <div class="admin-login-card">
        <div class="text-center mb-4">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,#E84855,#F4A261);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;color:#fff;font-size:1.5rem">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3 style="font-family:'Poppins',sans-serif;font-weight:800;color:#1A1A2E">Pravah Admin</h3>
            <p style="color:#7A8090;font-size:0.88rem">Authorized Personnel Only</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger mb-3" style="font-size:0.88rem"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-size:0.85rem;font-weight:600">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#F0F4F8;border-color:#E0E8F0;color:#8A8AA0"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" style="font-size:0.85rem;font-weight:600">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#F0F4F8;border-color:#E0E8F0;color:#8A8AA0"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-admin-primary w-100" style="padding:12px;font-size:0.95rem">
                <i class="fas fa-sign-in-alt me-2"></i>Login to Panel
            </button>
        </form>

        <div class="text-center mt-4">
            <small style="color:#8A8AA0">Default Credentials: <code>admin</code> / <code>Admin@123</code></small>
            <br>
            <a href="<?= BASE_URL ?>index.php" style="color:#1A6B72;font-size:0.85rem;text-decoration:none;display:inline-block;margin-top:8px">← Back to Main Site</a>
        </div>
    </div>
</div>
</body>
</html>
