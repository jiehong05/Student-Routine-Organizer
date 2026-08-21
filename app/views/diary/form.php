<?php

/** @var string $heading */
/** @var string $description */
/** @var string $headingIcon */
/** @var string $formAction */
/** @var string $submitLabel */
/** @var int $entryId */
/** @var string|null $oldAttachment */
/** @var array<string, mixed> $values */
/** @var array<string, string> $errors */
/** @var list<string> $moods */
/** @var string $csrfToken */

?>
<main class="diary-main py-5">
    <div class="container diary-form-container">
        <div class="mb-4"><a class="diary-back-link" href="diary.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Diary Journal</a></div>

        <section class="diary-form-card">
            <div class="diary-form-heading mb-4">
                <span class="diary-form-heading-icon"><i class="bi bi-<?= htmlspecialchars($headingIcon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i></span>
                <div>
                    <p class="section-kicker mb-2">Diary Journal</p>
                    <h1 class="h2 fw-bold mb-1"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="text-secondary mb-0"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($entryId > 0): ?><input type="hidden" name="entry_id" value="<?= $entryId ?>"><?php endif; ?>

                <div class="diary-form-section diary-form-section-blue mb-4">
                    <div class="mb-4">
                        <label class="form-label" for="diaryTitle">Title</label>
                        <input class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" type="text" id="diaryTitle" name="title" minlength="3" maxlength="150" value="<?= htmlspecialchars((string) $values['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                        <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['title'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>

                    <div>
                        <label class="form-label" for="diaryContent">Journal content</label>
                        <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" id="diaryContent" name="content" rows="10" minlength="10" maxlength="5000" required><?= htmlspecialchars((string) $values['content'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        <?php if (isset($errors['content'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['content'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="diary-form-section diary-form-section-yellow mb-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="diaryMood">Mood</label>
                            <select class="form-select <?= isset($errors['mood']) ? 'is-invalid' : '' ?>" id="diaryMood" name="mood" required>
                                <?php foreach ($moods as $mood): ?><option value="<?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?>" <?= $values['mood'] === $mood ? 'selected' : '' ?>><?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['mood'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['mood'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="diaryEntryDate">Entry date</label>
                            <input class="form-control <?= isset($errors['entry_date']) ? 'is-invalid' : '' ?>" type="date" id="diaryEntryDate" name="entry_date" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars((string) $values['entry_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <?php if (isset($errors['entry_date'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['entry_date'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="diary-form-section diary-form-section-pink mb-4">
                    <label class="form-label" for="diaryFile"><?= $entryId > 0 ? 'Replace image or PDF' : 'Image or PDF attachment' ?> <span class="text-secondary fw-normal">optional</span></label>
                    <?php if ($oldAttachment !== null && $oldAttachment !== ''): ?>
                        <div class="mb-2"><a href="uploads/<?= rawurlencode(basename($oldAttachment)) ?>" target="_blank" rel="noopener"><i class="bi bi-paperclip me-1" aria-hidden="true"></i>View current attachment</a></div>
                    <?php endif; ?>
                    <input class="form-control <?= isset($errors['file']) ? 'is-invalid' : '' ?>" type="file" id="diaryFile" name="file" accept=".jpg,.jpeg,.png,.pdf" data-diary-attachment>
                    <div class="form-text"><?= $entryId > 0 ? 'Leave empty to keep the current file. ' : '' ?>Allowed: JPG, JPEG, PNG or PDF. Maximum 5 MB.</div>
                    <?php if (isset($errors['file'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['file'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                </div>

                <div class="diary-form-section diary-form-section-mint form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="diaryPrivate" name="is_private" value="1" <?= (int) $values['is_private'] === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="diaryPrivate"><i class="bi bi-lock me-1" aria-hidden="true"></i>Encrypt this private journal entry</label>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-check2-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
                    <a class="btn btn-outline-secondary btn-lg" href="diary.php">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</main>
