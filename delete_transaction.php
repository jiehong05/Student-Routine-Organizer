<?php

declare(strict_types=1);

require_once __DIR__ . '/app/controllers/MoneyController.php';

$controller = new MoneyController();
$controller->delete($_POST);