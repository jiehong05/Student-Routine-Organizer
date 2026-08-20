<?php

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);
$currentDay = strtolower(date('D'));
$isScheduledToday = static function (array $habit) use ($currentDay): bool {
    $frequency = (string) ($habit['frequency'] ?? '');
    $selectedDays = array_filter(array_map(
        'trim',
        explode(',', (string) ($habit['selected_days'] ?? ''))
    ));

    return $frequency === 'daily'
        || ($frequency === 'weekdays' && !in_array($currentDay, ['sat', 'sun'], true))
        || ($frequency === 'weekends' && in_array($currentDay, ['sat', 'sun'], true))
        || ($frequency === 'specific_days' && in_array($currentDay, $selectedDays, true));
};
$frequencyLabel = static function (array $habit): string {
    $frequency = (string) ($habit['frequency'] ?? '');
    $labels = [
        'daily' => 'Daily',
        'weekdays' => 'Mon - Fri',
        'weekends' => 'Sat - Sun',
    ];

    if (isset($labels[$frequency])) {
        return $labels[$frequency];
    }

    if ($frequency === 'specific_days') {
        $dayLabels = [
            'mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu',
            'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun',
        ];
        $days = array_filter(array_map('trim', explode(',', (string) ($habit['selected_days'] ?? ''))));
        $displayDays = array_map(
            static fn (string $day): string => $dayLabels[$day] ?? ucfirst($day),
            $days
        );

        return $displayDays === [] ? 'Specific days' : implode(', ', $displayDays);
    }

    return ucfirst(str_replace('_', ' ', $frequency));
};
$targetLabel = static function (mixed $value): string {
    $number = (float) $value;

    return floor($number) === $number
        ? number_format($number, 0)
        : rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
};

$todayHabits = array_values(array_filter($habits, $isScheduledToday));
$todayByStatus = [
    'In Progress' => [],
    'Completed' => [],
    'Failed' => [],
];

foreach ($todayHabits as $habit) {
    $status = (string) ($habit['status'] ?? 'In Progress');
    if (!isset($todayByStatus[$status])) {
        $status = 'In Progress';
    }
    $todayByStatus[$status][] = $habit;
}

$todayTotalCount = count($todayHabits);
$todayCompletedCount = count($todayByStatus['Completed']);
$todayFailedCount = count($todayByStatus['Failed']);
$todayInProgressCount = count($todayByStatus['In Progress']);
$progressPercentage = $todayTotalCount > 0
    ? (int) round(($todayCompletedCount / $todayTotalCount) * 100)
    : 0;
$weeklyPercentage = ($weeklyProgress['total'] ?? 0) > 0
    ? (int) round(($weeklyProgress['completed'] / $weeklyProgress['total']) * 100)
    : 0;
?>

<main id="habitApp"
      data-endpoint="habit.php"
      data-csrf-token="<?= $escape($csrfToken) ?>">
    <section class="dashboard-hero" aria-labelledby="habitHeroTitle">
        <div class="greeting-header">
            <span class="hero-label">Habit Tracker</span>
            <h1 id="habitHeroTitle">Small routines create meaningful progress.</h1>
            <p>Plan your habits, complete today's targets, and build consistency one day at a time.</p>
            <span class="hero-date"><?= $escape(date('l, d F Y')) ?></span>
        </div>

        <div class="progress-header" aria-label="Today's habit progress">
            <div class="progress-top-row">
                <div class="progress-header-title">
                    <span class="hero-label">Today's progress</span>
                    <h2><?= $todayCompletedCount ?> <span>/ <?= $todayTotalCount ?></span></h2>
                    <p>Habits completed</p>
                </div>
                <div class="hero-progress-circle" style="--progress: <?= $progressPercentage ?>%;">
                    <div class="hero-progress-content">
                        <strong><?= $progressPercentage ?>%</strong>
                        <span>Done</span>
                    </div>
                </div>
            </div>
            <div class="hero-stats-boxes">
                <div class="stat-box completed-box">
                    <span class="stat-number"><?= $todayCompletedCount ?></span>
                    <span class="stat-label">Completed today</span>
                </div>
                <div class="stat-box failed-box">
                    <span class="stat-number"><?= $weeklyPercentage ?>%</span>
                    <span class="stat-label">7-day completion</span>
                </div>
            </div>
        </div>

        <div class="hero-section-action">
            <a href="#habit-section" class="btn-start-tracking">
                <strong>Start Tracking</strong> <i class="bi bi-arrow-down-short" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <div class="habit-container habit-feedback" aria-live="polite">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $escape($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                <?= $escape($flash['message'] ?? '') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($userMessage !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= $escape($userMessage) ?></div>
        <?php endif; ?>
        <div class="alert d-none" id="habitAjaxMessage" role="alert"></div>
    </div>

    <section id="habit-section" class="habit-container mb-5" aria-labelledby="todayHabitsTitle">
        <div class="habit-section-header">
            <div>
                <h2 id="todayHabitsTitle">Today's Habits</h2>
                <p>Habits scheduled for <?= $escape(date('l')) ?></p>
            </div>
            <button type="button" class="btn-add-habit" data-bs-toggle="modal"
                    data-bs-target="#habitModal" data-action="create">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Add New Habit
            </button>
        </div>

        <ul class="nav nav-tabs habit-tabs" id="todayHabitTabs" role="tablist">
            <?php foreach ([
                ['In Progress', 'in-progress', 'hourglass-split', $todayInProgressCount],
                ['Completed', 'completed', 'check-circle', $todayCompletedCount],
                ['Failed', 'failed', 'x-circle', $todayFailedCount],
            ] as $index => [$label, $slug, $icon, $count]): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $index === 0 ? 'active' : '' ?>"
                            id="today-<?= $slug ?>-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#today-<?= $slug ?>"
                            type="button" role="tab"
                            aria-selected="<?= $index === 0 ? 'true' : 'false' ?>">
                        <i class="bi bi-<?= $icon ?>" aria-hidden="true"></i>
                        <?= $label ?> <span class="tab-count"><?= $count ?></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="tab-content habit-tab-content" id="todayHabitTabContent">
            <?php foreach ([
                ['In Progress', 'in-progress'],
                ['Completed', 'completed'],
                ['Failed', 'failed'],
            ] as $index => [$status, $slug]): ?>
                <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>"
                     id="today-<?= $slug ?>" role="tabpanel"
                     aria-labelledby="today-<?= $slug ?>-tab" tabindex="0">
                    <div class="habit-table-wrapper">
                        <table class="habit-table">
                            <thead>
                                <tr>
                                    <th scope="col">Habit Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Target</th>
                                    <th scope="col">Reminder</th>
                                    <th scope="col">Status</th>
                                    <?php if ($status === 'In Progress'): ?><th scope="col">Actions</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($todayByStatus[$status] === []): ?>
                                    <tr>
                                        <td colspan="<?= $status === 'In Progress' ? 6 : 5 ?>" class="text-center">
                                            No <?= strtolower($status) ?> habits for today.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($todayByStatus[$status] as $habit): ?>
                                        <tr>
                                            <td><?= $escape($habit['habit_name']) ?></td>
                                            <td><?= $escape($habit['category']) ?></td>
                                            <td><?= $escape($targetLabel($habit['target_value'])) ?> <?= $escape($habit['unit']) ?></td>
                                            <td><?= $escape(date('g:i A', strtotime((string) $habit['habit_time']))) ?></td>
                                            <td><span class="habit-status <?= $slug ?>"><?= $escape($status) ?></span></td>
                                            <?php if ($status === 'In Progress'): ?>
                                                <td>
                                                    <div class="habit-actions">
                                                        <button type="button" class="btn-icon btn-complete"
                                                                title="Mark as completed"
                                                                data-habit-id="<?= (int) $habit['id'] ?>"
                                                                data-habit-name="<?= $escape($habit['habit_name']) ?>"
                                                                data-status="Completed">
                                                            <i class="bi bi-check-lg" aria-hidden="true"></i>
                                                        </button>
                                                        <button type="button" class="btn-icon btn-cancel-habit"
                                                                title="Mark as failed"
                                                                data-habit-id="<?= (int) $habit['id'] ?>"
                                                                data-habit-name="<?= $escape($habit['habit_name']) ?>"
                                                                data-status="Failed">
                                                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="all-habit-section" class="habit-container" aria-labelledby="allHabitsTitle">
        <div class="habit-section-header">
            <div>
                <h2 id="allHabitsTitle">Habit Master List</h2>
                <p>View and manage all habits belonging to your account</p>
            </div>
        </div>
        <div class="habit-table-wrapper">
            <table class="habit-table">
                <thead>
                    <tr>
                        <th scope="col">Habit Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Target</th>
                        <th scope="col">Frequency</th>
                        <th scope="col">Reminder</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($habits === []): ?>
                        <tr><td colspan="6" class="text-center">No habits found. Add your first habit above.</td></tr>
                    <?php else: ?>
                        <?php foreach ($habits as $habit): ?>
                            <tr>
                                <td><?= $escape($habit['habit_name']) ?></td>
                                <td><?= $escape($habit['category']) ?></td>
                                <td><?= $escape($targetLabel($habit['target_value'])) ?> <?= $escape($habit['unit']) ?></td>
                                <td><?= $escape($frequencyLabel($habit)) ?></td>
                                <td><?= $escape(date('g:i A', strtotime((string) $habit['habit_time']))) ?></td>
                                <td>
                                    <div class="habit-actions">
                                        <button type="button" class="btn-icon btn-edit-habit" title="Edit habit"
                                                data-bs-toggle="modal" data-bs-target="#habitModal" data-action="edit"
                                                data-habit-id="<?= (int) $habit['id'] ?>"
                                                data-habit-name="<?= $escape($habit['habit_name']) ?>"
                                                data-category="<?= $escape($habit['category']) ?>"
                                                data-target-value="<?= $escape($habit['target_value']) ?>"
                                                data-unit="<?= $escape($habit['unit']) ?>"
                                                data-frequency="<?= $escape($habit['frequency']) ?>"
                                                data-selected-days="<?= $escape($habit['selected_days']) ?>"
                                                data-habit-time="<?= $escape($habit['habit_time']) ?>">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn-icon btn-delete-habit" title="Delete habit"
                                                data-habit-id="<?= (int) $habit['id'] ?>"
                                                data-habit-name="<?= $escape($habit['habit_name']) ?>">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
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

    <div class="modal fade" id="habitModal" tabindex="-1" aria-labelledby="habitModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content glass-modal">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="habitModalTitle">Add New Habit</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="habitForm" action="habit.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <input type="hidden" name="habit_id" id="modal_habit_id" value="">
                    <input type="hidden" name="action_type" id="modal_action_type" value="create">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="habit_name" class="form-label">Habit Name</label>
                            <input type="text" id="habit_name" name="habit_name" class="form-control glass-input"
                                   placeholder="e.g. Morning reading" minlength="3" maxlength="120" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select id="category" name="category" class="form-select glass-input" required>
                                <option value="" disabled selected>Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $escape($category) ?>"><?= $escape($category) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="targetValue" class="form-label">Target Value</label>
                                <input type="number" id="targetValue" name="target_value" class="form-control glass-input"
                                       placeholder="e.g. 15" min="0.01" max="999999.99" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" id="unit" name="unit" class="form-control glass-input"
                                       placeholder="e.g. pages" maxlength="50" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="frequency" class="form-label">Target Frequency</label>
                            <select id="frequency" name="frequency" class="form-select glass-input" required>
                                <option value="" disabled selected>Select frequency</option>
                                <option value="daily">Daily</option>
                                <option value="weekdays">Weekdays (Mon-Fri)</option>
                                <option value="weekends">Weekends (Sat-Sun)</option>
                                <option value="specific_days">Specific Days</option>
                            </select>
                        </div>
                        <fieldset id="daysSelector" class="days-checkboxes mb-3" hidden>
                            <legend class="form-label">Select Days</legend>
                            <div class="checkbox-grid">
                                <?php foreach ([
                                    'mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu',
                                    'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun',
                                ] as $dayValue => $dayLabel): ?>
                                    <label class="checkbox-card">
                                        <input type="checkbox" name="days[]" value="<?= $dayValue ?>"> <?= $dayLabel ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                        <div class="mb-2">
                            <label for="habit_time" class="form-label">Reminder Time</label>
                            <input id="habit_time" type="time" name="habit_time" class="form-control glass-input" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-modal-primary" id="habitModalSubmit">Save Habit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="habitConfirmModal" tabindex="-1" aria-labelledby="habitConfirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-modal">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="habitConfirmTitle">Confirm Action</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="complete-confirm-icon" id="habitConfirmIcon">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                    </div>
                    <h3 class="h5 mt-3" id="habitConfirmQuestion">Confirm this action?</h3>
                    <p class="text-muted mb-0" id="habitConfirmMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal-primary" id="habitConfirmButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</main>
