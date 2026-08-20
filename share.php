<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/ShareController.php';

require_authentication();

$currentUser = current_user();
$shareController = new ShareController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        set_flash('danger', 'The form session expired. Please refresh and try again.');
        redirect('share');
    }

    $exerciseId = (int) ($_POST['exercise_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'share') {
        $shareController->share($exerciseId, (int) $currentUser['id']);
    } elseif ($action === 'unshare') {
        $shareController->unshare($exerciseId, (int) $currentUser['id']);
    }

    redirect('share');
}

$pageTitle = 'Share';
$activePage = 'share';
$pageClass = 'share-page';
$flash = pull_flash();
$myActivities = $shareController->myActivities((int) $currentUser['id']);
$communityActivities = $shareController->community();

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/share.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
