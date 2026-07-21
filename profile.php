<?php

require_once __DIR__ . '/app/helpers/auth.php';

require_authentication();

$pageTitle = 'Profile';
$activePage = 'profile';
$pageClass = 'profile-page';

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/profile.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
