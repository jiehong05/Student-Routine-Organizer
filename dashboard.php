<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/models/Dashboard.php';

require_authentication();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$pageClass = 'dashboard-page';
$currentUser = current_user();
$todaySummary = (new Dashboard())->todaySummary((int) $currentUser['id']);
$hasTodayRecords = (int) $todaySummary['exercise']['workouts'] > 0
    || (int) $todaySummary['habits']['total'] > 0
    || (int) $todaySummary['money']['records'] > 0
    || $todaySummary['mood'] !== null;

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/dashboard.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
