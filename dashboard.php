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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $userId = (int) $currentUser['id'];

    if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        set_flash('danger', 'The form session expired. Please refresh and try again.');
        redirect('dashboard.php#exercise');
    }

    try {
        if ($action === 'add_exercise') {
            $exerciseErrors = $exerciseController->create($_POST, $userId);

            if ($exerciseErrors !== []) {
                set_old_input($_POST);
                set_validation_errors($exerciseErrors);
                set_flash('danger', 'Please correct the highlighted exercise fields.');
                set_open_modal('addExerciseModal');
            } else {
                set_flash('success', 'Exercise added successfully.');
            }
        } elseif ($action === 'update_exercise') {
            $exerciseErrors = $exerciseController->update($_POST, $userId);
            set_flash(
                $exerciseErrors === [] ? 'success' : 'danger',
                $exerciseErrors === []
                    ? 'Exercise updated successfully.'
                    : implode(' ', $exerciseErrors)
            );
        } elseif ($action === 'delete_exercise') {
            $exerciseId = filter_var($_POST['exercise_id'] ?? null, FILTER_VALIDATE_INT);
            $deleted = $exerciseId !== false
                && $exerciseId !== null
                && $exerciseController->delete($exerciseId, $userId);
            set_flash(
                $deleted ? 'success' : 'danger',
                $deleted
                    ? 'Exercise deleted successfully.'
                    : 'The exercise was not found or does not belong to your account.'
            );
        } else {
            set_flash('danger', 'Invalid exercise action.');
        }
    } catch (Throwable $exception) {
        error_log('Exercise action failed: ' . $exception->getMessage());
        set_flash('danger', 'The exercise action could not be completed. Please try again later.');
    }

    redirect('dashboard.php#exercise');
}

$flash = pull_flash();
$openModal = pull_open_modal();
$oldInput = pull_old_input();
$exerciseErrors = pull_validation_errors();
$exerciseRecords = $exerciseController->recordsForUser((int) $currentUser['id']);
$exerciseTypes = $exerciseController->exerciseTypes();
$csrfToken = csrf_token();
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
