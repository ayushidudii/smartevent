<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$pageTitle = 'Register';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header("Location: " . BASE_URL . "dashboard.php");
    exit();
}

$error = '';
$success = '';

// Keep raw POST values for re-filling form (don't sanitize for display)
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store raw values for form re-population
    $formData = [
        'fullname'   => $_POST['fullname'] ?? '',
        'email'      => $_POST['email'] ?? '',
        'phone'      => $_POST['phone'] ?? '',
        'college'    => $_POST['college'] ?? '',
        'gender'     => $_POST['gender'] ?? '',
        'age'        => $_POST['age'] ?? '',
        'city'       => $_POST['city'] ?? '',
        'event_type' => $_POST['event_type'] ?? '',
    ];

    $fullname  = trim($_POST['fullname'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $college   = trim($_POST['college'] ?? '');
    $gender    = trim($_POST['gender'] ?? '');
    $age       = (int)($_POST['age'] ?? 0);
    $city      = trim($_POST['city'] ?? '');
    $eventtype = trim($_POST['event_type'] ?? '');
    $password  = $_POST['password'] ?? '';
    $cpassword = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$fullname || !$email || !$phone || !$college || !$gender || !$age || !$city || !$eventtype || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $error = 'Enter a valid 10-digit Indian mobile number.';
    } elseif ($age < 15 || $age > 60) {
        $error = 'Age must be between 15 and 60.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $cpassword) {
        $error = 'Passwords do not match.';
    } else {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $emailExists = ($stmt->num_rows > 0);
        $stmt->close();

        if ($emailExists) {
            $error = 'This email is already registered. Please login.';
        } else {
            // Handle ID proof upload
            $idProofName = '';
            if (!empty($_FILES['id_proof']['name']) && $_FILES['id_proof']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg','jpeg','png','pdf'];
                $ext = strtolower(pathinfo($_FILES['id_proof']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) {
                    $error = 'ID proof must be JPG, PNG or PDF.';
                } elseif ($_FILES['id_proof']['size'] > 2097152) {
                    $error = 'ID proof must be less than 2MB.';
                } else {
                    $idProofName = uniqid('id_') . '.' . $ext;
                    $uploadPath  = __DIR__ . '/uploads/' . $idProofName;
                    if (!move_uploaded_file($_FILES['id_proof']['tmp_name'], $uploadPath)) {
                        $error = 'Failed to upload ID proof. Check uploads/ folder permissions.';
                        $idProofName = '';
                    }
                }
            } elseif (!empty($_FILES['id_proof']['error']) && $_FILES['id_proof']['error'] !== UPLOAD_ERR_NO_FILE) {
                $error = 'File upload error (code ' . $_FILES['id_proof']['error'] . '). Please try again.';
            }

            if (!$error) {
                $hashedPwd = password_hash($password, PASSWORD_BCRYPT);

                // Sanitize for DB insert
                $db_fullname  = htmlspecialchars(strip_tags($fullname));
                $db_email     = $email;
                $db_phone     = htmlspecialchars(strip_tags($phone));
                $db_gender    = htmlspecialchars(strip_tags($gender));
                $db_college   = htmlspecialchars(strip_tags($college));
                $db_city      = htmlspecialchars(strip_tags($city));
                $db_eventtype = htmlspecialchars(strip_tags($eventtype));

                $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, gender, age, college, city, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssisss", $db_fullname, $db_email, $db_phone, $db_gender, $age, $db_college, $db_city, $hashedPwd);

                if ($stmt->execute()) {
                    $userId = $conn->insert_id;
                    $stmt->close();

                    $regStmt = $conn->prepare("INSERT INTO registrations (user_id, event_type, id_proof) VALUES (?, ?, ?)");
                    $regStmt->bind_param("iss", $userId, $db_eventtype, $idProofName);

                    if ($regStmt->execute()) {
                        $regStmt->close();
                        // Auto-login after registration
                        $_SESSION['user_id'] = $userId;
                        header("Location: " . BASE_URL . "success.php");
                        exit();
                    } else {
                        // Rollback user insert if registration insert fails
                        $conn->query("DELETE FROM users WHERE id = $userId");
                        $error = 'Registration failed (event). Please try again. Error: ' . $conn->error;
                    }
                } else {
                    $error = 'Registration failed. Please try again. Error: ' . $conn->error;
                }
            }
        }
    }
}

require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container position-relative" data-aos="fade-up">
        <span class="section-tag"><i class="fas fa-user-plus me-2"></i>Registration</span>
        <h1 class="page-hero-title">Register for Pravah 2026</h1>
        <p class="page-hero-subtitle">Fill in your details and secure your spot at the biggest fest of the year</p>
    </div>
</section>

<section class="section-padding form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <?php if ($error): ?>
                <div class="alert alert-danger" id="formErrors"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                <div class="alert alert-success" id="formSuccess"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <div class="form-card">
                    <div class="text-center mb-4">
                        <div style="width:64px;height:64px;background:var(--gradient-primary);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <i class="fas fa-user-plus" style="color:#fff;font-size:1.4rem"></i>
                        </div>
                        <h3 style="font-family:var(--font-heading);font-weight:800;color:var(--text-primary)">Create Your Account</h3>
                        <p style="color:var(--text-muted);font-size:0.9rem">Already registered? <a href="<?= BASE_URL ?>login.php" style="color:var(--primary);font-weight:600">Login here</a></p>
                    </div>

                    <form action="register.php" method="POST" enctype="multipart/form-data" id="registerForm">
                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Your full name" value="<?= htmlspecialchars($formData['fullname'] ?? '') ?>" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span style="color:var(--primary)">*</span></label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required>
                                <div id="emailFeedback" style="font-size:0.8rem;margin-top:4px;font-weight:500"></div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span style="color:var(--primary)">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-secondary)">🇮🇳 +91</span>
                                    <input type="tel" name="phone" id="phone" class="form-control" placeholder="9876543210" maxlength="10" value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" required>
                                </div>
                            </div>

                            <!-- College -->
                            <div class="col-md-6">
                                <label class="form-label">College / Company <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="college" id="college" class="form-control" placeholder="Name of your institution" value="<?= htmlspecialchars($formData['college'] ?? '') ?>" required>
                            </div>

                            <!-- Gender -->
                            <div class="col-md-4">
                                <label class="form-label">Gender <span style="color:var(--primary)">*</span></label>
                                <select name="gender" id="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= ($formData['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($formData['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= ($formData['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other / Prefer not to say</option>
                                </select>
                            </div>

                            <!-- Age -->
                            <div class="col-md-4">
                                <label class="form-label">Age <span style="color:var(--primary)">*</span></label>
                                <input type="number" name="age" id="age" class="form-control" placeholder="18" min="15" max="60" value="<?= htmlspecialchars($formData['age'] ?? '') ?>" required>
                            </div>

                            <!-- City -->
                            <div class="col-md-4">
                                <label class="form-label">City <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="city" id="city" class="form-control" placeholder="Jaipur" value="<?= htmlspecialchars($formData['city'] ?? '') ?>" required>
                            </div>

                            <!-- Event Type -->
                            <div class="col-12">
                                <label class="form-label">Event Type <span style="color:var(--primary)">*</span></label>
                                <select name="event_type" id="event_type" class="form-select" required>
                                    <option value="">Select Event Type</option>
                                    <?php foreach (getEventTypes() as $et): ?>
                                    <option value="<?= $et ?>" <?= ($formData['event_type'] ?? '') === $et ? 'selected' : '' ?>><?= $et ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- ID Proof -->
                            <div class="col-12">
                                <label class="form-label">Upload ID Proof <span style="color:var(--text-muted);font-size:0.8rem">(College ID / Aadhar / Passport — JPG/PNG/PDF, max 2MB)</span></label>
                                <input type="file" name="id_proof" id="id_proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            </div>

                            <!-- Password -->
                            <div class="col-md-6">
                                <label class="form-label">Password <span style="color:var(--primary)">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Min 8 characters" required>
                                    <button class="input-group-text toggle-password" type="button" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-muted);cursor:pointer">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                                <div class="password-strength-bar"><div class="password-strength-fill" id="strengthFill"></div></div>
                                <div class="strength-text" id="strengthText"></div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password <span style="color:var(--primary)">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Re-enter password" required>
                                    <button class="input-group-text toggle-password" type="button" style="background:var(--bg-section);border-color:var(--border-color);color:var(--text-muted);cursor:pointer">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1">
                                    <label class="form-check-label" for="terms" style="font-size:0.88rem;color:var(--text-secondary)">
                                        I agree to the <a href="#" style="color:var(--primary);font-weight:600">Terms & Conditions</a> and <a href="#" style="color:var(--primary);font-weight:600">Privacy Policy</a> of Pravah – SKIT Jaipur.
                                    </label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 text-center mt-2">
                                <button type="submit" class="btn-accent-custom" style="width:100%;max-width:320px">
                                    <i class="fas fa-bolt me-2"></i>Complete Registration
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
