<?php

session_start();

date_default_timezone_set('Asia/Kuala_Lumpur');

include(__DIR__ . "/dashboard-header.php");
require_once(__DIR__ . "/../config.php");
require_once(__DIR__ . "/../model/Habit.php");
require_once(__DIR__ . "/../controller/HabitController.php");

// Create model
$habitModel = new Habit($con);

// Create controller
$habitController = new HabitController($habitModel);

// Handle POST
$habitController->handleRequest();

// Create today's habit logs
$habitController->initializeTodayLogs();

// Get habits for display
$habits = $habitController->getHabits();

// Get current day abbreviation (e.g., 'mon', 'tue', etc.) for day matching
$currentDay = strtolower(date('D'));

// Counts for ALL Missions
$allCompletedCount = 0;
$allFailedCount = 0;
$allInProgressCount = 0;
$allTotalCount = 0;

// Counts for TODAY Missions
$todayCompletedCount = 0;
$todayFailedCount = 0;
$todayInProgressCount = 0;
$todayTotalCount = 0;

foreach ($habits as $habit) {
    $status = $habit['status'] ?? '';

    // --- ALL MISSIONS COUNTS ---
    if ($status === 'Completed') {
        $allCompletedCount++;
    } elseif ($status === 'Failed') {
        $allFailedCount++;
    } else {
        $allInProgressCount++;
    }
    $allTotalCount++;

    // --- TODAY'S MISSIONS CHECK ---
    $isToday = false;
    $freq = $habit['frequency'] ?? '';
    $selectedDays = array_map('trim', explode(',', $habit['selected_days'] ?? ''));

    if ($freq === 'daily') {
        $isToday = true;
    } elseif ($freq === 'weekdays' && !in_array($currentDay, ['sat', 'sun'])) {
        $isToday = true;
    } elseif ($freq === 'weekends' && in_array($currentDay, ['sat', 'sun'])) {
        $isToday = true;
    } elseif ($freq === 'specific_days' && in_array($currentDay, $selectedDays)) {
        $isToday = true;
    }

    if ($isToday) {
        if ($status === 'Completed') {
            $todayCompletedCount++;
        } elseif ($status === 'Failed') {
            $todayFailedCount++;
        } else {
            $todayInProgressCount++;
        }
        $todayTotalCount++;
    }
}

// Today Hero Percentage Calculation
$progressPercentage = ($todayTotalCount > 0) ? round(($todayCompletedCount / $todayTotalCount) * 100) : 0;

?>

<body>

    <section class="dashboard-hero">

        <!-- LEFT: GREETING -->

        <div class="greeting-header">

            <span class="hero-label">
                Habit Tracker On Duty
            </span>

            <h1>
                Don't stop when you're tired, stop when you're done.
            </h1>

            <p>
                Track out your habit everyday New day, new targets. Let's get to work!
            </p>

            <span class="hero-date">
                <?php echo date("l, d F Y"); ?>
            </span>

        </div>


        <!-- RIGHT: TODAY'S PROGRESS -->
        <div class="progress-header">

            <!-- Top Row: Title & Circle -->
            <div class="progress-top-row">

                <div class="progress-header-title">
                    <span class="hero-label">TODAY'S MISSION</span>
                    <h2>
                        <?php echo $todayCompletedCount; ?>
                        <span>/ <?php echo $todayTotalCount; ?></span>
                    </h2>
                    <p>Missions Completed</p>
                </div>

                <!-- Small Circular Progress -->
                <div class="hero-progress-circle" style="--progress: <?php echo $progressPercentage; ?>%;">
                    <div class="hero-progress-content">
                        <strong><?php echo $progressPercentage; ?>%</strong>
                        <span>Done</span>
                    </div>
                </div>

            </div>

            <!-- Bottom Row: Stats Boxes -->
            <div class="hero-stats-boxes">
                <!-- Box 1: Completed Work -->
                <div class="stat-box completed-box">
                    <span class="stat-number"><?php echo $todayCompletedCount; ?></span>
                    <span class="stat-label">Completed Work</span>
                </div>

                <!-- Box 2: Failed Work -->
                <div class="stat-box failed-box">
                    <span class="stat-number"><?php echo $todayFailedCount; ?></span>
                    <span class="stat-label">Failed Work</span>
                </div>
            </div>

        </div>

        <div class="hero-section-action">
            <a href="#habit-section" class="btn-start-tracking">
                <b>Start Tracking</b> <i class="bi bi-arrow-down-short"></i>
            </a>
        </div>
    </section>

    <!-- TARGET SECTION TO SCROLL TO -->
    <!-- ==========================================
     SECTION 1: TODAY'S MISSIONS
=========================================== -->
    <section id="habit-section" class="habit-container mb-5">

        <div class="habit-section-header">
            <div>
                <h2>Today's Missions</h2>
                <p>Missions scheduled specifically for today (<?php echo date("l"); ?>)</p>
            </div>

            <button type="button" class="btn-add-habit open-habit-modal" data-bs-toggle="modal"
                data-bs-target="#habitModal" data-action="create">
                <i class="bi bi-plus-lg"></i>
                Add New Habit
            </button>
        </div>

        <!-- TODAY STATUS TABS -->
        <ul class="nav nav-tabs habit-tabs" id="todayHabitTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="today-in-progress-tab" data-bs-toggle="tab"
                    data-bs-target="#today-in-progress" type="button" role="tab">
                    <i class="bi bi-hourglass-split"></i> In Progress
                    <span class="tab-count"><?php echo $todayInProgressCount; ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="today-completed-tab" data-bs-toggle="tab" data-bs-target="#today-completed"
                    type="button" role="tab">
                    <i class="bi bi-check-circle"></i> Completed
                    <span class="tab-count"><?php echo $todayCompletedCount; ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="today-failed-tab" data-bs-toggle="tab" data-bs-target="#today-failed"
                    type="button" role="tab">
                    <i class="bi bi-x-circle"></i> Failed
                    <span class="tab-count"><?php echo $todayFailedCount; ?></span>
                </button>
            </li>
        </ul>

        <!-- TODAY TAB CONTENT -->
        <div class="tab-content habit-tab-content" id="todayHabitTabContent">

            <!-- TODAY: IN PROGRESS -->
            <div class="tab-pane fade show active" id="today-in-progress" role="tabpanel">
                <div class="habit-table-wrapper">
                    <table class="habit-table">
                        <thead>
                            <tr>
                                <th>Habit Name</th>
                                <th>Category</th>
                                <th>Target</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $hasTodayInProgress = false;
                            foreach ($habits as $habit):
                                $status = $habit['status'] ?? 'In Progress';
                                if ($status === 'Completed' || $status === 'Failed')
                                    continue;

                                // Filter for Today
                                $freq = $habit['frequency'] ?? '';
                                $selectedDays = array_map('trim', explode(',', $habit['selected_days'] ?? ''));
                                $isToday = ($freq === 'daily') ||
                                    ($freq === 'weekdays' && !in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'weekends' && in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'specific_days' && in_array($currentDay, $selectedDays));

                                if (!$isToday)
                                    continue;
                                $hasTodayInProgress = true;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($habit['habit_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['category'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['target_value'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= htmlspecialchars($habit['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td><span class="habit-status in-progress">In Progress</span></td>
                                    <td class="habit-actions">
                                        <button type="button" class="btn-icon btn-complete" title="Complete Habit"
                                            data-habit-id="<?= htmlspecialchars($habit['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-habit-name="<?= htmlspecialchars($habit['habit_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><i
                                                class="bi bi-check-lg"></i></button>

                                        <button type="button" class="btn-icon btn-cancel-habit" title="Cancel Habit"
                                            data-habit-id="<?= htmlspecialchars(
                                                $habit['id'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>" data-habit-name="<?= htmlspecialchars(
                                                 $habit['habit_name'] ?? '',
                                                 ENT_QUOTES,
                                                 'UTF-8'
                                             ) ?>">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$hasTodayInProgress): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No missions in progress for today.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TODAY: COMPLETED -->
            <div class="tab-pane fade" id="today-completed" role="tabpanel">
                <div class="habit-table-wrapper">
                    <table class="habit-table">
                        <thead>
                            <tr>
                                <th>Habit Name</th>
                                <th>Category</th>
                                <th>Target</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $hasTodayCompleted = false;
                            foreach ($habits as $habit):
                                if (($habit['status'] ?? '') !== 'Completed')
                                    continue;

                                $freq = $habit['frequency'] ?? '';
                                $selectedDays = array_map('trim', explode(',', $habit['selected_days'] ?? ''));
                                $isToday = ($freq === 'daily') ||
                                    ($freq === 'weekdays' && !in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'weekends' && in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'specific_days' && in_array($currentDay, $selectedDays));

                                if (!$isToday)
                                    continue;
                                $hasTodayCompleted = true;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($habit['habit_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['category'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['target_value'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= htmlspecialchars($habit['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td><span class="habit-status completed">Completed</span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$hasTodayCompleted): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No completed missions today.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TODAY: FAILED -->
            <div class="tab-pane fade" id="today-failed" role="tabpanel">
                <div class="habit-table-wrapper">
                    <table class="habit-table">
                        <thead>
                            <tr>
                                <th>Habit Name</th>
                                <th>Category</th>
                                <th>Target</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $hasTodayFailed = false;
                            foreach ($habits as $habit):
                                if (($habit['status'] ?? '') !== 'Failed')
                                    continue;

                                $freq = $habit['frequency'] ?? '';
                                $selectedDays = array_map('trim', explode(',', $habit['selected_days'] ?? ''));
                                $isToday = ($freq === 'daily') ||
                                    ($freq === 'weekdays' && !in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'weekends' && in_array($currentDay, ['sat', 'sun'])) ||
                                    ($freq === 'specific_days' && in_array($currentDay, $selectedDays));

                                if (!$isToday)
                                    continue;
                                $hasTodayFailed = true;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($habit['habit_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['category'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($habit['target_value'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        <?= htmlspecialchars($habit['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td><span class="habit-status failed">Failed</span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$hasTodayFailed): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No failed missions today.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================
     SECTION 2: ALL MISSIONS
=========================================== -->
    <section id="all-habit-section" class="habit-container">

        <!-- ==========================================
         SECTION HEADER
    =========================================== -->
        <div class="habit-section-header">

            <div>
                <h2>Habit Master List</h2>
                <p>
                    Overview of all active and past habits in your system
                </p>
            </div>

        </div>


        <!-- ==========================================
         ALL MISSIONS TABLE
    =========================================== -->
        <div class="habit-table-wrapper">

            <table class="habit-table">

                <thead>

                    <tr>
                        <th>Habit Name</th>
                        <th>Category</th>
                        <th>Target</th>
                        <th>Frequency</th>
                        <th>Actions</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if (empty($habits)): ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                No habits found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($habits as $habit): ?>

                            <tr>

                                <!-- ==================================
                                 HABIT NAME
                            =================================== -->
                                <td>
                                    <?= htmlspecialchars(
                                        $habit['habit_name'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <!-- ==================================
                                 CATEGORY
                            =================================== -->
                                <td>
                                    <?= htmlspecialchars(
                                        $habit['category'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <!-- ==================================
                                 TARGET
                            =================================== -->
                                <td>
                                    <?= htmlspecialchars(
                                        $habit['target_value'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                    <?= htmlspecialchars(
                                        $habit['unit'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <!-- ==================================
                                 FREQUENCY
                            =================================== -->
                                <td>

                                    <?php
                                    $frequency = $habit['frequency'] ?? '';

                                    if ($frequency === 'daily') {

                                        echo 'Daily';

                                    } elseif ($frequency === 'weekdays') {

                                        echo 'Mon - Fri';

                                    } elseif ($frequency === 'weekends') {

                                        echo 'Sat - Sun';

                                    } elseif ($frequency === 'specific_days') {

                                        $selectedDays =
                                            $habit['selected_days'] ?? '';

                                        if (!empty($selectedDays)) {

                                            $dayMap = [
                                                'mon' => 'Mon',
                                                'tue' => 'Tue',
                                                'wed' => 'Wed',
                                                'thu' => 'Thu',
                                                'fri' => 'Fri',
                                                'sat' => 'Sat',
                                                'sun' => 'Sun'
                                            ];

                                            $daysArray =
                                                explode(
                                                    ',',
                                                    $selectedDays
                                                );

                                            $displayDays = [];

                                            foreach ($daysArray as $day) {

                                                $day = strtolower(
                                                    trim($day)
                                                );

                                                if (isset($dayMap[$day])) {

                                                    $displayDays[] =
                                                        $dayMap[$day];
                                                }
                                            }

                                            echo htmlspecialchars(
                                                implode(
                                                    ', ',
                                                    $displayDays
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            );

                                        } else {

                                            echo 'Specific Days';
                                        }

                                    } else {

                                        echo htmlspecialchars(
                                            $frequency,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                    }
                                    ?>

                                </td>


                                <!-- ==================================
                                 ACTIONS
                            =================================== -->
                                <td>

                                    <div class="habit-actions">

                                        <!-- DELETE -->
                                        <button type="button" class="btn-icon btn-delete-habit" title="Delete Habit"
                                            data-habit-id="<?= htmlspecialchars(
                                                $habit['id'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>" data-habit-name="<?= htmlspecialchars(
                                                 $habit['habit_name'] ?? '',
                                                 ENT_QUOTES,
                                                 'UTF-8'
                                             ) ?>">

                                            <i class="bi bi-trash"></i>

                                        </button>


                                        <!-- EDIT -->
                                        <button type="button" class="btn-icon open-habit-modal" title="Edit Habit"
                                            data-bs-toggle="modal" data-bs-target="#habitModal" data-action="edit"
                                            data-habit-id="<?= htmlspecialchars(
                                                $habit['id'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>" data-habit-name="<?= htmlspecialchars(
                                                 $habit['habit_name'] ?? '',
                                                 ENT_QUOTES,
                                                 'UTF-8'
                                             ) ?>" data-category="<?= htmlspecialchars(
                                                  $habit['category'] ?? '',
                                                  ENT_QUOTES,
                                                  'UTF-8'
                                              ) ?>" data-target-value="<?= htmlspecialchars(
                                                   $habit['target_value'] ?? '',
                                                   ENT_QUOTES,
                                                   'UTF-8'
                                               ) ?>" data-unit="<?= htmlspecialchars(
                                                    $habit['unit'] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>" data-frequency="<?= htmlspecialchars(
                                                     $habit['frequency'] ?? '',
                                                     ENT_QUOTES,
                                                     'UTF-8'
                                                 ) ?>" data-selected-days="<?= htmlspecialchars(
                                                      $habit['selected_days'] ?? '',
                                                      ENT_QUOTES,
                                                      'UTF-8'
                                                  ) ?>" data-habit-time="<?= htmlspecialchars(
                                                       $habit['habit_time'] ?? '',
                                                       ENT_QUOTES,
                                                       'UTF-8'
                                                   ) ?>">

                                            <i class="bi bi-pencil"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- ==========================================
   DYNAMIC MODAL (CREATE / EDIT HABIT)
========================================== -->
    <div class="modal fade" id="habitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content glass-modal">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New Mission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <form id="habitForm" action="../index.php" method="POST">
                    <!-- Hidden inputs for backend state and updates -->
                    <input type="hidden" name="new" value="1">
                    <input type="hidden" name="habit_id" id="modal_habit_id" value="">
                    <input type="hidden" name="action_type" id="modal_action_type" value="create">

                    <div class="modal-body">
                        <!-- Habit Name -->
                        <div class="mb-3">
                            <label for="habit_name" class="form-label">Habit Name</label>
                            <input type="text" id="habit_name" name="habit_name" class="form-control glass-input"
                                placeholder="e.g., Morning Reading" required>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select id="category" name="category" class="form-select glass-input" required>
                                <option value="" disabled selected>Select a category</option>
                                <option value="Health & Fitness">Health & Fitness</option>
                                <option value="Mind & Mental Health">Mind & Mental Health</option>
                                <option value="Finance">Finance</option>
                                <option value="Career & Study">Career & Study</option>
                                <option value="Household/Chores">Household/Chores</option>
                            </select>
                        </div>

                        <!-- Target Value & Unit -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="targetValue" class="form-label">Target Value</label>
                                <input type="number" id="targetValue" name="target_value"
                                    class="form-control glass-input" placeholder="e.g., 15" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" id="unit" name="unit" class="form-control glass-input"
                                    placeholder="e.g., Steps/ Pages/ Milliliter (ML)" required>
                            </div>
                        </div>

                        <!-- Target Frequency -->
                        <div class="mb-3">
                            <label for="frequency" class="form-label">Target Frequency</label>
                            <select id="frequency" name="frequency" class="form-select glass-input"
                                onchange="toggleDaysSelector()" required>
                                <option value="" disabled selected>Select frequency</option>
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>
                                <option value="daily">Daily</option>
                                <option value="weekdays">Weekdays (Mon-Fri)</option>
                                <option value="weekends">Weekends (Sat-Sun)</option>
                                <option value="specific_days">Specific Days</option>
                            </select>
                        </div>

                        <!-- Specific Days Checkbox Selector -->
                        <div id="daysSelector" class="days-checkboxes mb-3" style="display: none;">
                            <label class="form-label d-block">Select Days</label>
                            <div class="checkbox-grid">
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="mon">
                                    Mon</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="tue">
                                    Tue</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="wed">
                                    Wed</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="thu">
                                    Thu</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="fri">
                                    Fri</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="sat">
                                    Sat</label>
                                <label class="checkbox-card"><input type="checkbox" name="days[]" value="sun">
                                    Sun</label>
                            </div>
                        </div>

                        <!-- Reminder Time -->
                        <div class="mb-2">
                            <label for="habit_time" class="form-label">Reminder Time</label>
                            <input id="habit_time" type="time" name="habit_time" class="form-control glass-input"
                                required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn-modal-primary" id="modalSubmitBtn">Save Habit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- ==========================================
        COMPLETE CONFIRMATION MODAL
    ========================================== -->

    <div class="modal fade" id="completeHabitModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content glass-modal">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Complete Habit
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body text-center">

                    <div class="complete-confirm-icon">
                        <i class="bi bi-check-lg"></i>
                    </div>

                    <h5 class="mt-3">
                        Complete this habit?
                    </h5>

                    <p class="text-muted mb-0">
                        Are you sure you have completed
                        <strong id="completeHabitName"></strong>?
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button onclick="completeHabit()" type="button" class="btn-modal-primary" id="confirmCompleteBtn">

                        <i class="bi bi-check-lg"></i>
                        Yes, Complete

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- ==========================================
     DELETE HABIT CONFIRMATION MODAL
========================================== -->

    <div class="modal fade" id="deleteHabitModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content glass-modal">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Delete Habit
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>

                </div>


                <div class="modal-body">

                    <p>
                        Are you sure you want to delete
                        <strong id="deleteHabitName"></strong>?
                    </p>

                    <p class="text-danger mb-0">
                        This action cannot be undone.
                    </p>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <button type="button" class="btn-modal-primary" id="confirmDeleteHabit">

                        <i class="bi bi-trash"></i>
                        Delete Habit

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- ==========================================
     CANCEL HABIT CONFIRMATION MODAL
========================================== -->

    <div class="modal fade" id="cancelHabitModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content glass-modal">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Cancel Habit
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>

                </div>


                <div class="modal-body text-center">

                    <div class="cancel-confirm-icon">
                        <i class="bi bi-x-lg"></i>
                    </div>

                    <h5 class="mt-3">
                        Cancel this habit?
                    </h5>

                    <p class="text-muted mb-0">

                        Are you sure you want to mark

                        <strong id="cancelHabitName"></strong>

                        as failed for today?

                    </p>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">

                        No, Keep It

                    </button>


                    <button type="button" class="btn-modal-primary" id="confirmCancelBtn">

                        <i class="bi bi-x-lg"></i>
                        Yes, Cancel

                    </button>

                </div>

            </div>

        </div>

    </div>
    <!-- Bootstrap 5 JS Bundle (Includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Your Custom Habit JS -->
    <script src="../assets/js/habit.js"></script>
</body>
<?php include(__DIR__ . "/footer.php"); ?>