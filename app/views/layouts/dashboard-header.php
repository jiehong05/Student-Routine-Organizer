<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Routine Organizer dashboard overview.">
    <title>Student Routine Organizer | <?= htmlspecialchars($pageTitle ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($pageClass ?? 'dashboard-page', ENT_QUOTES, 'UTF-8') ?>">
    <header class="site-header" id="dashboard">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top" aria-label="Dashboard navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                    <span class="brand-mark"><i class="bi bi-activity" aria-hidden="true"></i></span>
                    <span class="brand-label">Student Routine Organizer</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle dashboard navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link <?= ($activePage ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>" <?= ($activePage ?? 'dashboard') === 'dashboard' ? 'aria-current="page"' : '' ?> href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="#exercise" data-dashboard-link>Exercise</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '') === 'diary' ? 'active' : '' ?>" <?= ($activePage ?? '') === 'diary' ? 'aria-current="page"' : '' ?> href="diary.php" data-dashboard-link>Diary</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($activePage ?? 'dashboard') === 'profile' ? 'active' : '' ?>" <?= ($activePage ?? 'dashboard') === 'profile' ? 'aria-current="page"' : '' ?> href="profile.php" data-dashboard-link>Profile</a></li>
                        <li class="nav-item"><a class="nav-link" href="#share" data-dashboard-link>Share</a></li>
                    </ul>

                    <button class="btn btn-link nav-action" type="button">Logout</button>
                </div>
            </div>
        </nav>
    </header>
