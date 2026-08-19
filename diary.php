<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/DiaryController.php';

require_authentication();

$currentUser = current_user();
$userId = (int) $currentUser['id'];
$action = (string) ($_GET['action'] ?? 'index');
$entryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$entryId = $entryId === false || $entryId === null ? 0 : $entryId;
$diaryController = new DiaryController();

switch ($action) {
    case 'index':
        $diaryController->index($userId);
        break;

    case 'create':
        $diaryController->create($userId);
        break;

    case 'edit':
        $diaryController->edit($entryId, $userId);
        break;

    case 'delete':
        $diaryController->delete($entryId, $userId);
        break;

    default:
        $diaryController->notFound();
}
