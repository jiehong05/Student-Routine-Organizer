<?php
$exerciseInput = [
    'exercise_type' => $oldInput['exercise_type'] ?? '',
    'exercise_date' => $oldInput['exercise_date'] ?? '',
    'start_time' => $oldInput['start_time'] ?? '',
    'end_time' => $oldInput['end_time'] ?? '',
    'distance' => $oldInput['distance'] ?? '',
    'calories' => $oldInput['calories'] ?? '',
];
$hasExerciseError = ($flash['type'] ?? '') === 'danger' && $openModal === 'addExerciseModal';
?>

<main>
    <?php if (!empty($flash) && !$hasExerciseError): ?>
        <div class="container pt-4">
            <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> mb-0" role="alert">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="dashboard-welcome-section py-5" aria-labelledby="dashboardWelcomeTitle">
        <div class="container py-3 py-lg-4">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <p class="section-kicker mb-2">Your fitness overview</p>
                    <h1 class="display-5 fw-bold mb-3" id="dashboardWelcomeTitle">Welcome Back, <?= htmlspecialchars($currentUser['full_name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="dashboard-welcome-copy mb-0">Small, consistent actions add up. Keep showing up for the routine you are building.</p>
                </div>
                <div class="col-lg-4">
                    <div class="dashboard-date-card d-flex align-items-center gap-3">
                        <span class="dashboard-date-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
                        <div>
                            <span class="dashboard-label d-block">Today</span>
                        <strong><?= date('F j, Y') ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="dashboard-content-section pb-5" aria-label="Dashboard summary">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                <div>
                    <p class="section-kicker mb-2">Everything in one place</p>
                    <h2 class="h3 fw-bold mb-0">Routine modules</h2>
                </div>
                <span class="text-secondary small">Choose a module to continue</span>
            </div>
            <div class="row g-3 mb-4" aria-label="Routine module shortcuts">
                <?php foreach ([
                    ['dashboard.php#exercise', 'activity', 'Exercise Tracker', 'Record workouts and fitness progress.'],
                    ['diary.php', 'journal-text', 'Diary Journal', 'Write reflections and track your mood.'],
                    ['Money_Tracker.php', 'wallet2', 'Money Manager', 'Monitor income and expenses.'],
                    ['habit.php', 'check2-circle', 'Habit Tracker', 'Build routines and track completion.'],
                ] as [$url, $icon, $title, $description]): ?>
                    <div class="col-sm-6 col-xl-3">
                        <a class="text-decoration-none text-reset" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>">
                            <article class="dashboard-summary-card h-100">
                                <div class="dashboard-summary-icon"><i class="bi bi-<?= $icon ?>" aria-hidden="true"></i></div>
                                <strong class="d-block mb-1"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong>
                                <span class="text-secondary small"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></span>
                            </article>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Today's distance</span>
                        <strong class="dashboard-summary-value"><?= number_format((float) $dashboardSummary['today_distance'], 1) ?> km</strong>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-clipboard2-pulse" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total exercises</span>
                        <strong class="dashboard-summary-value"><?= number_format((int) $dashboardSummary['total_exercises']) ?></strong>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-signpost-2" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total distance</span>
                        <strong class="dashboard-summary-value"><?= number_format((float) $dashboardSummary['total_distance'], 1) ?> km</strong>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-person-heart" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Current BMI</span>
                        <strong class="dashboard-summary-value"><?= $currentBmi === null ? '-' : number_format($currentBmi, 1) ?></strong>
                    </article>
                </div>
            </div>

            <div class="row g-4 mt-1" id="exercise">
                <div class="col-12">
                    <section class="dashboard-panel" aria-labelledby="recentExercisesTitle">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <p class="section-kicker mb-2">Keep your rhythm</p>
                                <h2 class="h3 fw-bold mb-0" id="recentExercisesTitle">Exercise records</h2>
                            </div>
                            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addExerciseModal">
                                <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add exercise
                            </button>
                        </div>

                        <div class="dashboard-records-scroll table-responsive">
                            <table class="table dashboard-exercise-table align-middle mb-0">
                                <caption class="visually-hidden">Your exercise records</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Exercise date</th>
                                        <th scope="col">Exercise type</th>
                                        <th scope="col">Start time</th>
                                        <th scope="col">End time</th>
                                        <th scope="col">Duration</th>
                                        <th scope="col">Distance</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($exerciseRecords === []): ?>
                                        <tr>
                                            <td class="exercise-records-empty" colspan="7">
                                                <span>No exercise records yet.<br>Start your fitness journey today.</span>
                                                <button class="btn btn-outline-primary mt-3" type="button" data-bs-toggle="modal" data-bs-target="#addExerciseModal">Add exercise</button>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($exerciseRecords as $record): ?>
                                            <tr>
                                                <td><?= htmlspecialchars(date('M j, Y', strtotime($record['exercise_date'])), ENT_QUOTES, 'UTF-8') ?></td>
                                                <th scope="row"><?= htmlspecialchars($record['exercise_type'], ENT_QUOTES, 'UTF-8') ?></th>
                                                <td><?= htmlspecialchars(substr($record['start_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars(substr($record['end_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= number_format((float) $record['duration'], 0) ?> min</td>
                                                <td><?= $record['distance'] === null ? '—' : number_format((float) $record['distance'], 2) . ' km' ?></td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <button class="btn btn-sm btn-outline-primary edit-exercise-button" type="button"
                                                                data-bs-toggle="modal" data-bs-target="#editExerciseModal"
                                                                data-exercise-id="<?= (int) $record['id'] ?>"
                                                                data-exercise-type="<?= htmlspecialchars($record['exercise_type'], ENT_QUOTES, 'UTF-8') ?>"
                                                                data-exercise-date="<?= htmlspecialchars($record['exercise_date'], ENT_QUOTES, 'UTF-8') ?>"
                                                                data-start-time="<?= htmlspecialchars(substr($record['start_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?>"
                                                                data-end-time="<?= htmlspecialchars(substr($record['end_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?>"
                                                                data-distance="<?= htmlspecialchars($record['distance'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                                data-calories="<?= htmlspecialchars($record['calories'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit
                                                        </button>
                                                        <form action="dashboard.php#exercise" method="post" onsubmit="return confirm('Delete this exercise record?');">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="action" value="delete_exercise">
                                                            <input type="hidden" name="exercise_id" value="<?= (int) $record['id'] ?>">
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">
                                                                <i class="bi bi-trash me-1" aria-hidden="true"></i>Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-lg-7">
                    <section class="dashboard-panel h-100" aria-labelledby="weeklyProgressTitle">
                        <p class="section-kicker mb-2">A steady view forward</p>
                        <h2 class="h3 fw-bold mb-2" id="weeklyProgressTitle">Weekly progress</h2>
                        <p class="text-secondary mb-4">Distance recorded from Monday to Sunday.</p>
                        <?php if (!$weeklyHasRecords): ?>
                            <div class="dashboard-empty-state">
                                <strong>No exercise records this week.</strong>
                                <span>Start your fitness journey today!</span>
                            </div>
                        <?php else: ?>
                            <div class="dashboard-chart">
                                <canvas
                                    id="weeklyProgressChart"
                                    aria-label="Weekly distance progress chart"
                                    data-chart-labels="<?= htmlspecialchars(json_encode($weeklyLabels), ENT_QUOTES, 'UTF-8') ?>"
                                    data-chart-values="<?= htmlspecialchars(json_encode($weeklyDistances), ENT_QUOTES, 'UTF-8') ?>"
                                ></canvas>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>

                <div class="col-lg-5">
                    <section class="dashboard-panel h-100" aria-labelledby="recentActivitiesTitle">
                        <p class="section-kicker mb-2">Keep your rhythm</p>
                        <h2 class="h3 fw-bold mb-4" id="recentActivitiesTitle">Recent activities</h2>
                        <?php if ($recentActivities === []): ?>
                            <div class="dashboard-empty-state dashboard-empty-state-compact">
                                <span>No recent activities.</span>
                            </div>
                        <?php else: ?>
                            <div class="dashboard-recent-list">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <article class="dashboard-recent-item">
                                        <div>
                                            <strong><?= htmlspecialchars($activity['exercise_type'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            <span><?= htmlspecialchars(date('d M Y', strtotime($activity['exercise_date'])), ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                        <span class="dashboard-recent-distance"><?= $activity['distance'] === null ? '—' : number_format((float) $activity['distance'], 1) . ' km' ?></span>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="addExerciseModal" tabindex="-1" aria-labelledby="addExerciseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content auth-modal-content">
            <div class="modal-header border-0">
                <div>
                    <p class="section-kicker mb-2">Keep moving</p>
                    <h2 class="modal-title h3 fw-bold" id="addExerciseModalLabel">Add exercise</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close add exercise modal"></button>
            </div>
            <div class="modal-body pt-0">
                <?php if ($hasExerciseError): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= nl2br(htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8')) ?>
                    </div>
                <?php endif; ?>

                <form id="exerciseForm" action="dashboard.php#exercise" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="add_exercise">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseType">Exercise type</label>
                            <select class="form-select <?= isset($exerciseErrors['exercise_type']) ? 'is-invalid' : '' ?>" id="exerciseType" name="exercise_type" required>
                                <option value="">Select exercise type</option>
                                <?php foreach ($exerciseTypes as $exerciseType): ?>
                                    <option value="<?= htmlspecialchars($exerciseType, ENT_QUOTES, 'UTF-8') ?>" <?= $exerciseInput['exercise_type'] === $exerciseType ? 'selected' : '' ?>><?= htmlspecialchars($exerciseType, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['exercise_type'] ?? 'Please select an exercise type.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseDate">Exercise date</label>
                            <input class="form-control <?= isset($exerciseErrors['exercise_date']) ? 'is-invalid' : '' ?>" id="exerciseDate" name="exercise_date" type="date" value="<?= htmlspecialchars($exerciseInput['exercise_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['exercise_date'] ?? 'Please enter a valid exercise date.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseStartTime">Start time</label>
                            <input class="form-control <?= isset($exerciseErrors['start_time']) ? 'is-invalid' : '' ?>" id="exerciseStartTime" name="start_time" type="time" value="<?= htmlspecialchars($exerciseInput['start_time'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['start_time'] ?? 'Please enter a valid start time.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseEndTime">End time</label>
                            <input class="form-control <?= isset($exerciseErrors['end_time']) ? 'is-invalid' : '' ?>" id="exerciseEndTime" name="end_time" type="time" value="<?= htmlspecialchars($exerciseInput['end_time'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['end_time'] ?? 'Please enter a valid end time.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="col-12">
                            <div class="exercise-duration-preview" aria-live="polite">
                                <i class="bi bi-stopwatch me-2" aria-hidden="true"></i>
                                <span id="exerciseDurationPreview">Duration will be calculated automatically.</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseDistance">Distance (km) <span class="text-secondary fw-normal">optional</span></label>
                            <input class="form-control <?= isset($exerciseErrors['distance']) ? 'is-invalid' : '' ?>" id="exerciseDistance" name="distance" type="number" min="0" step="0.01" value="<?= htmlspecialchars($exerciseInput['distance'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['distance'] ?? 'Distance must be a non-negative number.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exerciseCalories">Calories burned <span class="text-secondary fw-normal">optional</span></label>
                            <input class="form-control <?= isset($exerciseErrors['calories']) ? 'is-invalid' : '' ?>" id="exerciseCalories" name="calories" type="number" min="0" step="1" value="<?= htmlspecialchars($exerciseInput['calories'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="invalid-feedback"><?= htmlspecialchars($exerciseErrors['calories'] ?? 'Calories must be a non-negative number.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Save exercise</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editExerciseModal" tabindex="-1" aria-labelledby="editExerciseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content auth-modal-content">
            <div class="modal-header border-0">
                <div>
                    <p class="section-kicker mb-2">Refine your record</p>
                    <h2 class="modal-title h3 fw-bold" id="editExerciseModalLabel">Edit exercise</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close edit exercise modal"></button>
            </div>
            <div class="modal-body pt-0">
                <form id="editExerciseForm" action="dashboard.php#exercise" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="update_exercise">
                    <input type="hidden" name="exercise_id" id="editExerciseId">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseType">Exercise type</label>
                            <select class="form-select" id="editExerciseType" name="exercise_type" required>
                                <option value="">Select exercise type</option>
                                <?php foreach ($exerciseTypes as $exerciseType): ?>
                                    <option value="<?= htmlspecialchars($exerciseType, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($exerciseType, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseDate">Exercise date</label>
                            <input class="form-control" id="editExerciseDate" name="exercise_date" type="date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseStartTime">Start time</label>
                            <input class="form-control" id="editExerciseStartTime" name="start_time" type="time" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseEndTime">End time</label>
                            <input class="form-control" id="editExerciseEndTime" name="end_time" type="time" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseDistance">Distance (km) <span class="text-secondary fw-normal">optional</span></label>
                            <input class="form-control" id="editExerciseDistance" name="distance" type="number" min="0" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editExerciseCalories">Calories burned <span class="text-secondary fw-normal">optional</span></label>
                            <input class="form-control" id="editExerciseCalories" name="calories" type="number" min="0" step="1">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Update exercise</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editExerciseModal');
    if (!editModal) return;

    editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;

        document.getElementById('editExerciseId').value = button.dataset.exerciseId || '';
        document.getElementById('editExerciseType').value = button.dataset.exerciseType || '';
        document.getElementById('editExerciseDate').value = button.dataset.exerciseDate || '';
        document.getElementById('editExerciseStartTime').value = button.dataset.startTime || '';
        document.getElementById('editExerciseEndTime').value = button.dataset.endTime || '';
        document.getElementById('editExerciseDistance').value = button.dataset.distance || '';
        document.getElementById('editExerciseCalories').value = button.dataset.calories || '';
    });
});
</script>
