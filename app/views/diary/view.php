<?php

/** @var array<string, mixed> $entry */
/** @var string $attachment */
/** @var string $extension */

?>
<main class="diary-main py-5">
    <div class="container diary-form-container">
        <div class="mb-4">
            <a class="diary-back-link" href="diary.php">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Diary Journal
            </a>
        </div>

        <article class="diary-form-card">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="section-kicker mb-2">Diary Journal</p>
                    <h1 class="h2 fw-bold mb-2"><?= htmlspecialchars((string) $entry['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="text-secondary mb-0">
                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                        <?= htmlspecialchars(date('d M Y', strtotime((string) $entry['entry_date'])), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="diary-mood diary-mood-<?= strtolower(htmlspecialchars((string) $entry['mood'], ENT_QUOTES, 'UTF-8')) ?>">
                        <?= htmlspecialchars((string) $entry['mood'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php if ((int) $entry['is_private'] === 1): ?>
                        <span class="badge text-bg-light border"><i class="bi bi-lock-fill me-1" aria-hidden="true"></i>Private</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="diary-reading-content mb-4">
                <?= nl2br(htmlspecialchars((string) $entry['content'], ENT_QUOTES, 'UTF-8')) ?>
            </div>

            <?php if (in_array($entry['mood'], ['Sad', 'Stressed'], true)): ?>
                <aside class="diary-form-section diary-form-section-yellow mb-4" aria-labelledby="destressTitle">
                    <h2 class="h5 fw-bold mb-2" id="destressTitle">Take a small break</h2>
                    <p class="text-secondary mb-3">A simple activity may help you reset and feel more in control.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary" href="exercise.php">🏃 Go to Exercise Tracker to Destress</a>
                        <a class="btn btn-outline-primary" href="habit.php">🎯 Check Your Habits</a>
                    </div>
                </aside>
            <?php endif; ?>

            <?php if ($attachment !== ''): ?>
                <div class="mb-4">
                    <a class="btn btn-outline-secondary" href="uploads/<?= rawurlencode($attachment) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-<?= $extension === 'pdf' ? 'file-earmark-pdf' : 'image' ?> me-2" aria-hidden="true"></i>Open attachment
                    </a>
                </div>
            <?php endif; ?>

            <div class="diary-entry-footer d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3">
                <small class="text-secondary">
                    Created <?= htmlspecialchars(date('d M Y, g:i a', strtotime((string) $entry['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                    · Updated <?= htmlspecialchars(date('d M Y, g:i a', strtotime((string) $entry['updated_at'])), ENT_QUOTES, 'UTF-8') ?>
                </small>
                <a class="btn btn-primary" href="edit_diary.php?id=<?= (int) $entry['id'] ?>">
                    <i class="bi bi-pencil me-2" aria-hidden="true"></i>Edit Entry
                </a>
            </div>
        </article>
    </div>
</main>
