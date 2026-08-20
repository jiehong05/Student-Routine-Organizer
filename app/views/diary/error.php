<main class="diary-main py-5">
    <div class="container diary-form-container">
        <section class="diary-empty-state text-center">
            <span class="diary-empty-icon"><i class="bi bi-question-circle" aria-hidden="true"></i></span>
            <h1 class="h2 fw-bold mt-3">Page not found</h1>
            <p class="text-secondary"><?= htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8') ?></p>
            <a class="btn btn-primary" href="diary.php">Return to Diary Journal</a>
        </section>
    </div>
</main>
