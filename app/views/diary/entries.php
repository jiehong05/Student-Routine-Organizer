<?php

/** @var list<array<string, mixed>> $entries */

?>
<?php if ($entries === []): ?>
    <div class="col-12">
        <div class="diary-empty-state text-center">
            <span class="diary-empty-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
            <h3 class="h5 fw-bold mt-3">No diary entries found</h3>
            <p class="text-secondary mb-0">Create an entry or change the current search filters.</p>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($entries as $entry): ?>
        <div class="col-lg-6">
            <article class="diary-entry-card <?= htmlspecialchars((string) $entry['card_class'], ENT_QUOTES, 'UTF-8') ?> h-100">
                <div class="d-flex justify-content-between gap-3 align-items-start mb-3">
                    <div>
                        <h3 class="h4 fw-bold mb-1"><?= htmlspecialchars((string) $entry['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="small text-secondary"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= htmlspecialchars(date('d M Y', strtotime((string) $entry['entry_date'])), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <span class="diary-mood diary-mood-<?= strtolower(htmlspecialchars((string) $entry['mood'], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars((string) $entry['mood'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <p class="diary-entry-content mb-3"><?= htmlspecialchars((string) $entry['preview'], ENT_QUOTES, 'UTF-8') ?></p>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php if ($entry['attachment'] !== ''): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="uploads/<?= rawurlencode((string) $entry['attachment']) ?>" target="_blank" rel="noopener">
                            <i class="bi bi-<?= $entry['extension'] === 'pdf' ? 'file-earmark-pdf' : 'image' ?> me-1" aria-hidden="true"></i>View attachment
                        </a>
                    <?php endif; ?>
                    <?php if ((int) $entry['is_private'] === 1): ?>
                        <span class="badge text-bg-light border"><i class="bi bi-lock-fill me-1" aria-hidden="true"></i>Private</span>
                    <?php endif; ?>
                </div>

                <div class="diary-entry-footer d-flex flex-wrap justify-content-between align-items-center gap-3 mt-auto pt-3">
                    <small class="text-secondary">Updated <?= htmlspecialchars(date('d M Y, g:i a', strtotime((string) $entry['updated_at'])), ENT_QUOTES, 'UTF-8') ?></small>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm diary-action-read" href="view_diary.php?id=<?= (int) $entry['id'] ?>"><i class="bi bi-book me-1" aria-hidden="true"></i>Read</a>
                        <a class="btn btn-sm diary-action-edit" href="edit_diary.php?id=<?= (int) $entry['id'] ?>"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</a>
                        <button class="btn btn-sm diary-action-delete delete-diary-entry" type="button" data-entry-id="<?= (int) $entry['id'] ?>"><i class="bi bi-trash3 me-1" aria-hidden="true"></i>Delete</button>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
