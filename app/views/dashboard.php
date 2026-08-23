<main>
    <section class="dashboard-welcome-section py-5" aria-labelledby="dashboardWelcomeTitle">
        <div class="container py-3 py-lg-4">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <p class="section-kicker mb-2">Your routine overview</p>
                    <h1 class="display-5 fw-bold mb-3" id="dashboardWelcomeTitle">Welcome Back, <?= htmlspecialchars($currentUser['full_name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="dashboard-welcome-copy mb-0">Choose a module and continue organizing your student routine.</p>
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

    <section class="py-4" aria-labelledby="todayOverviewTitle">
        <div class="container">
            <div class="dashboard-panel dashboard-today-panel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <p class="section-kicker mb-1">Daily progress</p>
                        <h2 class="h2 fw-bold mb-0" id="todayOverviewTitle">Today's Overview</h2>
                    </div>
                    <span class="text-secondary small"><?= date('F j, Y') ?></span>
                </div>

                <?php if ($hasTodayRecords): ?>
                    <div class="dashboard-today-items d-flex flex-wrap gap-3">
                        <a class="dashboard-today-item rounded-4 bg-light border text-decoration-none" href="exercise.php">
                            🏃 <?= (int) $todaySummary['exercise']['workouts'] ?> workouts
                            · <?= number_format((float) $todaySummary['exercise']['duration']) ?> min
                            · <?= (int) $todaySummary['exercise']['calories'] ?> kcal
                        </a>
                        <a class="dashboard-today-item rounded-4 bg-light border text-decoration-none" href="habit.php">
                            🎯 <?= (int) $todaySummary['habits']['completed'] ?>/<?= (int) $todaySummary['habits']['total'] ?> habits done
                        </a>
                        <a class="dashboard-today-item rounded-4 bg-light border text-decoration-none" href="Money_Tracker.php">
                            💰 Spent RM <?= number_format((float) $todaySummary['money']['expenses'], 2) ?>
                            · Income RM <?= number_format((float) $todaySummary['money']['income'], 2) ?>
                        </a>
                        <a class="dashboard-today-item rounded-4 bg-light border text-decoration-none" href="diary.php">
                            📖 Mood: <?= htmlspecialchars((string) ($todaySummary['mood'] ?? 'Not recorded'), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-secondary mb-3">No activities recorded yet today.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-primary" href="exercise.php">Add exercise</a>
                        <a class="btn btn-sm btn-outline-primary" href="habit.php">Check habits</a>
                        <a class="btn btn-sm btn-outline-primary" href="Money_Tracker.php">Add transaction</a>
                        <a class="btn btn-sm btn-outline-primary" href="create_diary.php">Write diary</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="dashboard-content-section pb-5" aria-labelledby="routineModulesTitle">
        <div class="container">
            <div class="mb-4">
                <p class="section-kicker mb-2">Everything in one place</p>
                <h2 class="h3 fw-bold mb-0" id="routineModulesTitle">Routine modules</h2>
            </div>

            <div class="row g-4">
                <?php foreach ([
                    ['exercise.php', 'activity', 'Exercise Tracker', 'Record workouts and fitness progress.'],
                    ['diary.php', 'journal-text', 'Diary Journal', 'Write reflections and track your mood.'],
                    ['Money_Tracker.php', 'wallet2', 'Money Manager', 'Monitor income and expenses.'],
                    ['habit.php', 'check2-circle', 'Habit Tracker', 'Build routines and track completion.'],
                ] as [$url, $icon, $title, $description]): ?>
                    <div class="col-sm-6 col-xl-3">
                        <a class="text-decoration-none text-reset" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>">
                            <article class="dashboard-summary-card h-100">
                                <div class="dashboard-summary-icon"><i class="bi bi-<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i></div>
                                <strong class="d-block mb-1"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong>
                                <span class="text-secondary small"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></span>
                            </article>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
