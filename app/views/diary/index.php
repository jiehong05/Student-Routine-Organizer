<main class="diary-main py-5">
    <div class="container">
        <section class="diary-hero mb-4">
            <div>
                <p class="section-kicker mb-2">Personal reflections and mood tracking</p>
                <h1 class="display-6 fw-bold mb-2">Diary Journal</h1>
                <p class="mb-0 text-secondary">Record your thoughts, experiences and mood in one private journal.</p>
            </div>
            <a class="btn btn-primary btn-lg" href="diary.php?action=create">
                <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Create Entry
            </a>
        </section>

        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section class="diary-filter-card mb-4" aria-labelledby="diaryFilterHeading">
            <h2 class="h5 fw-bold mb-3" id="diaryFilterHeading">Find diary entries</h2>
            <form method="get" action="diary.php">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-5">
                        <label class="form-label" for="diarySearch">Search</label>
                        <input class="form-control" type="search" id="diarySearch" name="q" maxlength="100" placeholder="Search title or content" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="diaryMoodFilter">Mood</label>
                        <select class="form-select" id="diaryMoodFilter" name="mood">
                            <option value="">All moods</option>
                            <?php foreach ($moods as $mood): ?>
                                <option value="<?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?>" <?= $moodFilter === $mood ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label" for="diarySort">Sort</label>
                        <select class="form-select" id="diarySort" name="sort">
                            <option value="newest" <?= $sortOrder === 'newest' ? 'selected' : '' ?>>Newest entry first</option>
                            <option value="oldest" <?= $sortOrder === 'oldest' ? 'selected' : '' ?>>Oldest entry first</option>
                            <option value="updated" <?= $sortOrder === 'updated' ? 'selected' : '' ?>>Recently updated</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary flex-grow-1" type="submit">Apply</button>
                            <a class="btn btn-outline-secondary" href="diary.php?sort=newest" aria-label="Clear Diary filters">Clear</a>
                        </div>
                    </div>
                </div>
            </form>
            <p class="small text-secondary mb-0 mt-3"><i class="bi bi-cookie me-1" aria-hidden="true"></i>Your sorting choice is remembered for 30 days.</p>
        </section>

        <section aria-labelledby="diaryEntriesHeading">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 fw-bold mb-0" id="diaryEntriesHeading">Your diary entries</h2>
                <?php if ($userMessage === ''): ?>
                    <span class="badge rounded-pill diary-count-badge">
                        <?= count($entries) ?> <?= count($entries) === 1 ? 'entry' : 'entries' ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($userMessage !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8') ?></div>
            <?php elseif ($entries === []): ?>
                <div class="diary-empty-state text-center">
                    <span class="diary-empty-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
                    <?php if ($searchTerm !== '' || $moodFilter !== ''): ?>
                        <h2 class="h5 fw-bold mt-3">No matching entries</h2>
                        <p class="text-secondary">No diary entries match the selected search or mood.</p>
                        <a class="btn btn-outline-primary" href="diary.php?sort=newest">Clear filters</a>
                    <?php else: ?>
                        <h2 class="h5 fw-bold mt-3">Your journal is ready</h2>
                        <p class="text-secondary">Create your first entry and begin recording your daily experiences.</p>
                        <a class="btn btn-primary" href="diary.php?action=create">Write your first entry</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($entries as $entry): ?>
                        <div class="col-lg-6">
                            <article class="diary-entry-card h-100">
                                <div class="d-flex justify-content-between gap-3 align-items-start mb-3">
                                    <div>
                                        <h2 class="h4 fw-bold mb-1"><?= htmlspecialchars($entry['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                                        <p class="small text-secondary mb-0">
                                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                            <?= htmlspecialchars(date('d M Y', strtotime($entry['entry_date'])), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    </div>
                                    <span class="diary-mood diary-mood-<?= strtolower(htmlspecialchars($entry['mood'], ENT_QUOTES, 'UTF-8')) ?>">
                                        <?= htmlspecialchars($entry['mood'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </div>

                                <p class="diary-entry-content mb-4"><?= nl2br(htmlspecialchars($entry['content'], ENT_QUOTES, 'UTF-8')) ?></p>

                                <div class="diary-entry-footer d-flex flex-wrap justify-content-between align-items-center gap-3 mt-auto pt-3">
                                    <small class="text-secondary">Updated <?= htmlspecialchars(date('d M Y, g:i a', strtotime($entry['updated_at'])), ENT_QUOTES, 'UTF-8') ?></small>
                                    <div class="d-flex gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="diary.php?action=edit&amp;id=<?= (int) $entry['id'] ?>">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit
                                        </a>
                                        <a class="btn btn-sm btn-outline-danger" href="diary.php?action=delete&amp;id=<?= (int) $entry['id'] ?>">
                                            <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Delete
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
