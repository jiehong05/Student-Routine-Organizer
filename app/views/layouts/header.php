<?php

require_once __DIR__ . '/../../helpers/auth.php';

start_session();
$authenticated = is_authenticated();
$user = current_user();
$pageTitle = $pageTitle ?? 'Exercise Tracker';
$pageClass = $pageClass ?? '';
$brandUrl = $authenticated ? 'dashboard.php' : 'index.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FitTrack helps you build a consistent exercise routine.">
    <title>FitTrack | <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <script>
        (() => {
            try {
                const savedTheme = localStorage.getItem('fittrack-theme');

                if (savedTheme === 'light' || savedTheme === 'dark') {
                    document.documentElement.dataset.theme = savedTheme;
                }
            } catch (error) {
                // Fall back to the default light theme when storage is unavailable.
            }
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="public/css/style.css?v=10-final" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($pageClass, ENT_QUOTES, 'UTF-8') ?>" data-open-modal="<?= htmlspecialchars($openModal ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <header class="site-header" id="home">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $brandUrl ?>">
                    <span class="brand-mark"><i class="bi bi-activity" aria-hidden="true"></i></span>
                    <span>FitTrack</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <?php if ($authenticated): ?>
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="index.php" data-dashboard-link>Home</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?> href="dashboard.php" data-dashboard-link>Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="dashboard.php#exercise" data-dashboard-link>Exercise</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'profile' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'profile' ? 'aria-current="page"' : '' ?> href="profile.php" data-dashboard-link>Profile</a></li>
                            <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'share' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'share' ? 'aria-current="page"' : '' ?> href="share" data-dashboard-link>Share</a></li>
                            <?php if (($user['role'] ?? '') === 'admin'): ?>
                                <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'admin' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'admin' ? 'aria-current="page"' : '' ?> href="admin" data-dashboard-link>Admin</a></li>
                            <?php endif; ?>
                        </ul>
                        <div class="d-flex flex-column flex-lg-row gap-2 align-items-lg-center">
                            <div class="theme-toggle-control" aria-label="Theme selection">
                                <i class="bi bi-sun-fill theme-toggle-symbol" aria-hidden="true"></i>
                                <button class="theme-toggle" type="button" role="switch" aria-checked="false" aria-label="Switch to dark theme" data-theme-toggle>
                                    <span class="theme-toggle-track"><span class="theme-toggle-thumb"></span></span>
                                </button>
                                <i class="bi bi-moon-fill theme-toggle-symbol" aria-hidden="true"></i>
                            </div>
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
                            <div class="theme-toggle-control" aria-label="Theme selection">
                                <i class="bi bi-sun-fill theme-toggle-symbol" aria-hidden="true"></i>
                                <button class="theme-toggle" type="button" role="switch" aria-checked="false" aria-label="Switch to dark theme" data-theme-toggle>
                                    <span class="theme-toggle-track"><span class="theme-toggle-thumb"></span></span>
                                </button>
                                <i class="bi bi-moon-fill theme-toggle-symbol" aria-hidden="true"></i>
                            </div>
                            <button class="btn btn-link nav-action" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                            <button class="btn btn-primary px-4" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
