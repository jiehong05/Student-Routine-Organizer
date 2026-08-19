<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/ExerciseController.php';
require_once __DIR__ . '/app/models/User.php';

require_authentication();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$pageClass = 'dashboard-page';
$currentUser = current_user();
$exerciseController = new ExerciseController();
$exerciseErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_exercise') {
    $exerciseErrors = $exerciseController->create($_POST, (int) $currentUser['id']);

    if ($exerciseErrors !== []) {
        set_old_input($_POST);
        set_validation_errors($exerciseErrors);
        set_flash('danger', 'Please correct the highlighted exercise fields.');
        set_open_modal('addExerciseModal');
    } else {
        set_flash('success', 'Exercise added successfully.');
    }

    redirect('dashboard.php#exercise');
}

$flash = pull_flash();
$openModal = pull_open_modal();
$oldInput = pull_old_input();
$exerciseErrors = pull_validation_errors();
$exerciseRecords = $exerciseController->recordsForUser((int) $currentUser['id']);
$exerciseTypes = $exerciseController->exerciseTypes();
$today = new DateTimeImmutable('today');
$weekStart = $today->modify('monday this week');
$weekEnd = $weekStart->modify('+6 days');
$dashboardSummary = $exerciseController->dashboardSummary(
    (int) $currentUser['id'],
    $today->format('Y-m-d')
);
$weeklyRecords = $exerciseController->weeklyDistance(
    (int) $currentUser['id'],
    $weekStart->format('Y-m-d'),
    $weekEnd->format('Y-m-d')
);
$recentActivities = $exerciseController->recentActivities((int) $currentUser['id']);
$profileUser = (new User())->findProfileById((int) $currentUser['id']);
$profileHeight = $profileUser['height'] ?? null;
$profileWeight = $profileUser['weight'] ?? null;
$currentBmi = null;

if (is_numeric($profileHeight) && is_numeric($profileWeight)
    && (float) $profileHeight > 0 && (float) $profileWeight > 0
) {
    $heightInMetres = (float) $profileHeight / 100;
    $currentBmi = (float) $profileWeight / ($heightInMetres ** 2);
}

$weeklyLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
$weeklyDistances = array_fill(0, 7, 0.0);
$weeklyHasRecords = false;

foreach ($weeklyRecords as $weeklyRecord) {
    $recordDate = new DateTimeImmutable($weeklyRecord['exercise_date']);
    $dayIndex = (int) $recordDate->format('N') - 1;
    $weeklyDistances[$dayIndex] = (float) $weeklyRecord['distance'];
    $weeklyHasRecords = $weeklyHasRecords || (int) $weeklyRecord['record_count'] > 0;
}

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/dashboard.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
