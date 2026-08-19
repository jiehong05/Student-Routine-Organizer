<main class="diary-main py-5">
    <div class="container diary-form-container">
        <div class="mb-4">
            <a class="diary-back-link" href="diary.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Diary Journal</a>
        </div>

        <section class="diary-form-card">
            <span class="diary-delete-icon"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
            <h1 class="h2 fw-bold mt-3">Delete Diary Entry</h1>
            <p class="text-secondary">Review the selected entry before permanently deleting it.</p>

            <?php if ($userMessage !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <div class="diary-delete-summary my-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Title</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entry['title'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt class="col-sm-4">Mood</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entry['mood'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt class="col-sm-4">Entry date</dt>
                    <dd class="col-sm-8 mb-0"><?= htmlspecialchars(date('d M Y', strtotime($entry['entry_date'])), ENT_QUOTES, 'UTF-8') ?></dd>
                </dl>
            </div>

            <p class="fw-semibold text-danger">This action cannot be undone.</p>
            <form method="post" action="diary.php?action=delete&amp;id=<?= (int) $entry['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-danger btn-lg" type="submit"><i class="bi bi-trash3 me-2" aria-hidden="true"></i>Delete Entry</button>
                    <a class="btn btn-outline-secondary btn-lg" href="diary.php">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</main>
