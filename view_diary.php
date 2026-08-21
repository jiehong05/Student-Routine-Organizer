<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/DiaryController.php';

require_authentication();

$entryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$controller = new DiaryController();
$controller->view(is_int($entryId) ? $entryId : 0, (int) current_user()['id']);
