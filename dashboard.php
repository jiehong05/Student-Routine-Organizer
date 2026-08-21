<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';

require_authentication();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$pageClass = 'dashboard-page';
$currentUser = current_user();

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/dashboard.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
