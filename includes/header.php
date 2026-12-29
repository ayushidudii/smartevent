<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pravah – Annual Cultural & Technical Fest of SKIT Jaipur. Register, Explore & Stay Updated for Every Event.">
    <meta name="keywords" content="Pravah, SKIT Jaipur, College Fest, Technical Event, Cultural Event, Jagatpura">
    <meta name="author" content="SKIT Jaipur">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | Pravah – SKIT Jaipur' : 'Pravah – SKIT Jaipur | Annual College Fest'; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Custom CSS -->
    <?php if ($isAdmin): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/admin.css">
    <?php else: ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <?php endif; ?>

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>images/logo.png">
</head>
<body>
<!-- Loading Spinner -->
<div id="loader" class="loader-wrapper">
    <div class="loader-inner">
        <div class="loader-ring"></div>
        <div class="loader-text">PRAVAH</div>
    </div>
</div>

<?php
// Flash messages
if (isset($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
?>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div class="toast show align-items-center text-white bg-<?php echo $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'danger' : 'warning'); ?>" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!$isAdmin): ?>
<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="<?= BASE_URL ?>index.php">
            <img src="<?= BASE_URL ?>images/logo.png" alt="Pravah SKIT Logo" class="brand-logo-img">
            <div>
                <span class="brand-name">PRAVAH</span>
                <small class="brand-college d-block">SKIT Jaipur</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='index.php'?'active':''; ?>" href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='about.php'?'active':''; ?>" href="<?= BASE_URL ?>about.php">About Event</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='about_college.php'?'active':''; ?>" href="<?= BASE_URL ?>about_college.php">About SKIT</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='schedule.php'?'active':''; ?>" href="<?= BASE_URL ?>schedule.php">Schedule</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='speakers.php'?'active':''; ?>" href="<?= BASE_URL ?>speakers.php">Speakers</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='gallery.php'?'active':''; ?>" href="<?= BASE_URL ?>gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link <?php echo $currentPage==='contact.php'?'active':''; ?>" href="<?= BASE_URL ?>contact.php">Contact</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage==='dashboard.php'?'active':''; ?>" href="<?= BASE_URL ?>dashboard.php"><i class="fas fa-user-circle me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="btn btn-outline-danger btn-sm px-3" href="<?= BASE_URL ?>logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage==='login.php'?'active':''; ?>" href="<?= BASE_URL ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary-custom btn-sm px-4" href="<?= BASE_URL ?>register.php">Register</a></li>
                <?php endif; ?>

                <!-- Dark Mode Toggle -->
                <li class="nav-item">
                    <button class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>
