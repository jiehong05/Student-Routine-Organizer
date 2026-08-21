<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/DiaryController.php';

require_authentication();

$action = (string) ($_POST['action'] ?? $_GET['action'] ?? '');
$controller = new DiaryController();
$controller->ajax((int) current_user()['id'], $action);
