<?php

require_once __DIR__ . '/../../helpers/auth.php';

start_session();
$authenticated = is_authenticated();
$user = current_user();
$pageTitle = $pageTitle ?? 'Student Routine Organizer';
$pageClass = $pageClass ?? '';
$brandUrl = $authenticated ? 'dashboard.php' : 'index.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Routine Organizer brings exercise, diary, money and habit tracking together in one place.">
    <title>Student Routine Organizer | <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="public/css/style.css?v=dashboard-overview-2" rel="stylesheet">
    <?php foreach (($additionalStyles ?? []) as $stylesheet): ?>
        <link href="<?= htmlspecialchars($stylesheet, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
<body class="<?= htmlspecialchars($pageClass, ENT_QUOTES, 'UTF-8') ?>" data-open-modal="<?= htmlspecialchars($openModal ?? '', ENT_QUOTES, 'UTF-8') ?>" data-cookie-consent="<?= htmlspecialchars($_COOKIE['cookie_consent'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <header class="site-header" id="home">
        <nav class="navbar navbar-expand-xl navbar-light bg-white py-3 sticky-top" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $brandUrl ?>">
                    <span class="brand-mark"><i class="bi bi-activity" aria-hidden="true"></i></span>
                    <span class="brand-label">Student Routine Organizer</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <?php if ($authenticated): ?>
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="index.php" data-dashboard-link>Home</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?> href="dashboard.php" data-dashboard-link>Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'exercise' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'exercise' ? 'aria-current="page"' : '' ?> href="exercise.php" data-dashboard-link>Exercise</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'diary' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'diary' ? 'aria-current="page"' : '' ?> href="diary.php" data-dashboard-link>Diary</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'money_tracker' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'money_tracker' ? 'aria-current="page"' : '' ?> href="Money_Tracker.php" data-dashboard-link>Money Manager</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'habit' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'habit' ? 'aria-current="page"' : '' ?> href="habit.php" data-dashboard-link>Habit</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'profile' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'profile' ? 'aria-current="page"' : '' ?> href="profile.php" data-dashboard-link>Profile</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'share' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'share' ? 'aria-current="page"' : '' ?> href="share" data-dashboard-link>Share</a></li>
                            <?php if (($user['role'] ?? '') === 'admin'): ?>
                                <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'admin' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'admin' ? 'aria-current="page"' : '' ?> href="admin" data-dashboard-link>Admin</a></li>
                            <?php endif; ?>
                        </ul>
                        <div class="d-flex flex-column flex-lg-row gap-2 align-items-lg-center">
                            <span class="small text-secondary">Hi, <?= htmlspecialchars($user['full_name'] ?? 'Member', ENT_QUOTES, 'UTF-8') ?></span>
                            <a class="btn btn-link nav-action" href="logout.php">Logout</a>
                        </div>
                    <?php else: ?>
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0" data-nav-links>
                            <li class="nav-item"><a class="nav-link active" aria-current="page" href="#home" data-section="home">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#about" data-section="about">About</a></li>
                            <li class="nav-item"><a class="nav-link" href="#features" data-section="features">Features</a></li>
                        </ul>

                        <div class="d-flex flex-column flex-lg-row gap-2 align-items-lg-center">
                            <button class="btn btn-link nav-action" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                            <button class="btn btn-primary px-4" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
