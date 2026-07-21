<main>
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
            <div class="row g-4">
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total exercises</span>
                        <strong class="dashboard-summary-value">24</strong>
                        <span class="dashboard-summary-note">All-time activities</span>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-fire" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total calories burned</span>
                        <strong class="dashboard-summary-value">8,460</strong>
                        <span class="dashboard-summary-note">Estimated calories</span>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-signpost-2" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total distance</span>
                        <strong class="dashboard-summary-value">126.8 km</strong>
                        <span class="dashboard-summary-note">Across all activities</span>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <article class="dashboard-summary-card h-100">
                        <div class="dashboard-summary-icon"><i class="bi bi-calendar-week" aria-hidden="true"></i></div>
                        <span class="dashboard-label">This week's sessions</span>
                        <strong class="dashboard-summary-value">4</strong>
                        <span class="dashboard-summary-note">Goal: 5 sessions</span>
                    </article>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-xl-7">
                    <section class="dashboard-panel h-100" aria-labelledby="recentExercisesTitle">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <p class="section-kicker mb-2">Keep your rhythm</p>
                                <h2 class="h3 fw-bold mb-0" id="recentExercisesTitle">Recent exercises</h2>
                            </div>
                            <button class="btn btn-outline-primary btn-sm" type="button">View history <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></button>
                        </div>

                        <div class="table-responsive">
                            <table class="table dashboard-exercise-table align-middle mb-0">
                                <caption class="visually-hidden">Recent exercise records</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Activity</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Distance</th>
                                        <th scope="col">Calories</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><th scope="row"><i class="bi bi-person-walking me-2" aria-hidden="true"></i>Walking</th><td>Jul 20, 2026</td><td>4.2 km</td><td>280 kcal</td></tr>
                                    <tr><th scope="row"><i class="bi bi-bicycle me-2" aria-hidden="true"></i>Cycling</th><td>Jul 18, 2026</td><td>12.5 km</td><td>410 kcal</td></tr>
                                    <tr><th scope="row"><i class="bi bi-water me-2" aria-hidden="true"></i>Swimming</th><td>Jul 17, 2026</td><td>1.6 km</td><td>360 kcal</td></tr>
                                    <tr><th scope="row"><i class="bi bi-person-arms-up me-2" aria-hidden="true"></i>Strength</th><td>Jul 15, 2026</td><td>3.0 km</td><td>325 kcal</td></tr>
                                    <tr><th scope="row"><i class="bi bi-stopwatch me-2" aria-hidden="true"></i>Running</th><td>Jul 14, 2026</td><td>6.8 km</td><td>520 kcal</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                <div class="col-xl-5">
                    <section class="dashboard-panel h-100" aria-labelledby="weeklyProgressTitle">
                        <p class="section-kicker mb-2">A steady view forward</p>
                        <h2 class="h3 fw-bold mb-2" id="weeklyProgressTitle">Weekly progress</h2>
                        <p class="text-secondary mb-4">Your weekly activity chart will appear here in a future step.</p>
                        <div class="chart-placeholder">
                            <canvas id="weeklyProgressChart" aria-label="Weekly progress chart placeholder"></canvas>
                            <div class="chart-placeholder-content">
                                <i class="bi bi-bar-chart-line mb-2" aria-hidden="true"></i>
                                <span>Chart.js placeholder</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <section class="dashboard-panel quick-actions-panel mt-4" aria-labelledby="quickActionsTitle">
                <div class="row align-items-center g-4">
                    <div class="col-lg-4">
                        <p class="section-kicker mb-2">Make your next move</p>
                        <h2 class="h3 fw-bold mb-2" id="quickActionsTitle">Quick actions</h2>
                        <p class="text-secondary mb-0">Shortcuts for the parts of your routine you use most.</p>
                    </div>
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <button class="btn btn-primary" type="button"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add exercise</button>
                            <button class="btn btn-outline-primary" type="button"><i class="bi bi-clock-history me-2" aria-hidden="true"></i>View history</button>
                            <button class="btn btn-outline-primary" type="button"><i class="bi bi-person me-2" aria-hidden="true"></i>Profile</button>
                            <button class="btn btn-outline-primary" type="button"><i class="bi bi-share me-2" aria-hidden="true"></i>Shared records</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
</main>
