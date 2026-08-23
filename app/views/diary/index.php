<?php

/** @var array{type: string, message: string}|null $flash */
/** @var list<string> $moods */
/** @var list<int> $moodCounts */
/** @var array{id: int, title: string, meta: string, preview: string}|null $latestEntry */
/** @var string $sortOrder */
/** @var string $csrfToken */
/** @var int $totalEntries */
/** @var bool $showDestressPrompt */

?>
<main class="diary-main py-5">
    <div class="container">
        <section class="diary-hero mb-4">
            <div>
                <p class="section-kicker mb-2">Personal reflections and mood tracking</p>
                <h1 class="display-6 fw-bold mb-2">Diary Journal</h1>
                <p class="mb-0 text-secondary">Record private reflections, attachments and daily moods in one journal.</p>
            </div>
            <a class="btn btn-primary btn-lg" href="create_diary.php">
                <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Create Entry
            </a>
        </section>

        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section class="row g-4 mb-4" aria-label="Diary summary">
            <div class="col-md-4">
                <article class="dashboard-summary-card diary-summary-card diary-summary-total h-100">
                    <div class="diary-summary-heading">
                        <div class="dashboard-summary-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Total entries</span>
                    </div>
                    <strong class="dashboard-summary-value" id="totalDiaryEntries"><?= $totalEntries ?></strong>
                    <span class="diary-summary-caption">Journal records</span>
                </article>
            </div>

            <div class="col-md-4">
                <article class="dashboard-summary-card diary-summary-card diary-summary-mood h-100">
                    <span class="dashboard-label">Mood summary</span>
                    <div class="diary-mood-chart"><canvas id="moodChart" aria-label="Diary mood distribution"></canvas></div>
                </article>
            </div>

            <div class="col-md-4">
                <article class="dashboard-summary-card diary-summary-card diary-summary-latest h-100">
                    <div class="diary-summary-heading">
                        <div class="dashboard-summary-icon diary-summary-latest-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></div>
                        <span class="dashboard-label">Latest entry</span>
                    </div>
                    <div class="diary-latest-details">
                        <span class="diary-latest-label">Title</span>
                        <strong id="latestDiaryTitle"><?= htmlspecialchars($latestEntry['title'] ?? 'No entry yet', ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="diary-latest-label">Date &amp; Mood</span>
                        <span class="text-secondary small" id="latestDiaryMeta"><?= htmlspecialchars($latestEntry['meta'] ?? '—', ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="diary-latest-label">Content</span>
                        <span class="text-secondary small" id="latestDiaryPreview"><?= htmlspecialchars($latestEntry['preview'] ?? 'Create your first reflection.', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <a class="diary-latest-link <?= $latestEntry === null ? 'd-none' : '' ?>" id="latestDiaryRead" href="<?= $latestEntry === null ? '#' : 'view_diary.php?id=' . $latestEntry['id'] ?>">Read entry <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>
        </section>

        <section class="diary-filter-card mb-4" aria-labelledby="diaryFilterHeading">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                <div>
                    <p class="section-kicker mb-2">AJAX filtering</p>
                    <h2 class="h4 fw-bold mb-0" id="diaryFilterHeading">Find diary entries</h2>
                </div>
                <span class="text-secondary small">Results update without reloading the page</span>
            </div>

            <div class="row g-3">
                <div class="col-lg-6">
                    <label class="form-label" for="diarySearch">Live title search</label>
                    <input class="form-control" type="search" id="diarySearch" maxlength="100" placeholder="Search entry title">
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="moodFilter">Mood</label>
                    <select class="form-select" id="moodFilter">
                        <option value="">All moods</option>
                        <?php foreach ($moods as $mood): ?>
                            <option value="<?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="sortOrder">Sort order</label>
                    <select class="form-select" id="sortOrder">
                        <option value="newest" <?= $sortOrder === 'newest' ? 'selected' : '' ?>>Newest first</option>
                        <option value="oldest" <?= $sortOrder === 'oldest' ? 'selected' : '' ?>>Oldest first</option>
                        <option value="updated" <?= $sortOrder === 'updated' ? 'selected' : '' ?>>Recently updated</option>
                    </select>
                </div>
            </div>
        </section>

        <section aria-labelledby="diaryEntriesHeading">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h2 class="h4 fw-bold mb-0" id="diaryEntriesHeading">Your diary entries</h2>
                <span class="text-secondary small" id="diaryPageInfo" aria-live="polite">Loading entries...</span>
            </div>

            <div class="row g-4" id="diaryEntriesContainer" aria-live="polite"></div>

            <nav class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-4" aria-label="Diary pagination">
                <button class="btn btn-outline-primary" type="button" id="previousDiaryPage">Previous</button>
                <div class="d-flex flex-wrap gap-2" id="diaryPageNumbers"></div>
                <button class="btn btn-outline-primary" type="button" id="nextDiaryPage">Next</button>
            </nav>
        </section>
    </div>
</main>

<div class="modal fade" id="diaryDestressModal" tabindex="-1" aria-labelledby="diaryDestressTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h4 fw-bold" id="diaryDestressTitle">Take a small break</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <p class="text-secondary">You recorded a difficult mood. A simple activity may help you reset and feel more in control.</p>
                <div class="d-grid gap-2">
                    <a class="btn btn-primary" href="exercise.php">🏃 Go to Exercise Tracker to Destress</a>
                    <a class="btn btn-outline-primary" href="habit.php">🎯 Check Your Habits</a>
                    <button class="btn btn-link text-secondary" type="button" data-bs-dismiss="modal">Maybe later</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.diaryConfig = <?= json_encode([
    'serverUrl' => 'diary_server.php',
    'csrfToken' => $csrfToken,
    'sortOrder' => $sortOrder,
    'moods' => $moods,
    'moodCounts' => $moodCounts,
    'showDestressPrompt' => $showDestressPrompt,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
</script>
