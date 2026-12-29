<?php
$pageTitle = 'Login';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header("Location: " . BASE_URL . "dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (!$email || !$password) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['fullname'];

                // Remember me
                if ($remember) {
                    setcookie('remember_user', $user['id'], time() + (86400 * 30), '/');
                }

                // Redirect
                $redirect = $_GET['redirect'] ?? BASE_URL . 'dashboard.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with this email. <a href="' . BASE_URL . 'register.php" style="color:var(--primary);font-weight:600">Register here</a>.';
        }
    }
}

require_once 'includes/header.php';
?>

<div style="min-height:100vh;background:var(--bg-section);display:flex;align-items:center;justify-content:center;padding:100px 16px 60px">
    <div style="width:100%;max-width:460px">
        <!-- Brand -->
        <div class="text-center mb-4" data-aos="fade-down">
            <a href="<?= BASE_URL ?>index.php" style="display:inline-flex;align-items:center;gap:12px;text-decoration:none">
                <div class="brand-logo">
                    <span class="brand-icon"><i class="fas fa-bolt"></i></span>
                </div>
                <div class="text-start">
                    <span class="brand-name d-block" style="font-size:1.5rem">PRAVAH</span>
                    <small class="brand-college">SKIT Jaipur</small>
                </div>
            </a>
        </div>

        <div class="form-card" data-aos="fade-up">
            <div class="text-center mb-4">
                <h2 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary);font-size:1.6rem">Welcome Back!</h2>
                <p style="color:var(--text-muted);font-size:0.9rem">Login to access your Pravah dashboard</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger mb-3" id="loginError"><?= $error ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-muted)">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="loginEmail" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-flex justify-content-between">
                        Password
                        <a href="#" style="font-size:0.82rem;color:var(--primary);font-weight:500">Forgot password?</a>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-muted)">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="loginPass" class="form-control" placeholder="Your password" required>
                        <button class="input-group-text toggle-password" type="button" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-muted);cursor:pointer">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember" style="font-size:0.88rem;color:var(--text-secondary)">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="btn-accent-custom w-100 text-center" style="display:block">
                    <i class="fas fa-sign-in-alt me-2"></i>Login to Pravah
                </button>
            </form>

            <div class="text-center mt-4">
                <p style="color:var(--text-muted);font-size:0.9rem">
                    Don't have an account? <a href="<?= BASE_URL ?>register.php" style="color:var(--primary);font-weight:700">Register for Free</a>
                </p>
                <hr style="border-color:var(--border-color);margin:16px 0">
                <p style="color:var(--text-muted);font-size:0.82rem">
                    <i class="fas fa-shield-alt me-1" style="color:var(--secondary)"></i>
                    Admin? <a href="<?= BASE_URL ?>admin/login.php" style="color:var(--secondary);font-weight:600">Admin Login →</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
