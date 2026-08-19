<main class="diary-main py-5">
    <div class="container diary-form-container">
        <div class="mb-4">
            <a class="diary-back-link" href="diary.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Diary Journal</a>
        </div>

        <section class="diary-form-card">
            <p class="section-kicker mb-2">Diary Journal</p>
            <h1 class="h2 fw-bold mb-2"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-secondary mb-4">All fields are checked by PHP before the entry is saved.</p>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="mb-4">
                    <label class="form-label" for="diaryTitle">Title</label>
                    <input class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" type="text" id="diaryTitle" name="title" minlength="3" maxlength="150" value="<?= htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                    <div class="form-text">Use 3 to 150 characters.</div>
                    <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['title'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="diaryContent">Journal content</label>
                    <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" id="diaryContent" name="content" rows="10" minlength="10" maxlength="5000" required><?= htmlspecialchars($values['content'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    <div class="form-text">Use 10 to 5000 characters.</div>
                    <?php if (isset($errors['content'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['content'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="diaryMood">Mood</label>
                        <select class="form-select <?= isset($errors['mood']) ? 'is-invalid' : '' ?>" id="diaryMood" name="mood" required>
                            <?php foreach ($moods as $mood): ?>
                                <option value="<?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?>" <?= $values['mood'] === $mood ? 'selected' : '' ?>><?= htmlspecialchars($mood, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['mood'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['mood'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="diaryEntryDate">Entry date</label>
                        <input class="form-control <?= isset($errors['entry_date']) ? 'is-invalid' : '' ?>" type="date" id="diaryEntryDate" name="entry_date" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($values['entry_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                        <?php if (isset($errors['entry_date'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['entry_date'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-check2-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
                    <a class="btn btn-outline-secondary btn-lg" href="diary.php">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</main>
