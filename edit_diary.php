<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/DiaryController.php';

require_authentication();

$entryId = filter_var($_GET['id'] ?? $_POST['entry_id'] ?? null, FILTER_VALIDATE_INT);
$controller = new DiaryController();
$controller->edit(is_int($entryId) ? $entryId : 0, (int) current_user()['id']);
