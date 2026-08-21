<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/DiaryController.php';

require_authentication();

$controller = new DiaryController();
$controller->create((int) current_user()['id']);
