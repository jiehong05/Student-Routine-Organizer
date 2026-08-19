
    <?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    session_start();

    require_once __DIR__ . "/config.php";
    require_once __DIR__ . "/model/Habit.php";
    require_once __DIR__ . "/controller/HabitController.php";

    $habitModel = new Habit($con);

    $habitController = new HabitController($habitModel);

    $habitController->handleRequest();

    $success = isset($_GET['success']) && $_GET['success'] == '1';

    ?>
