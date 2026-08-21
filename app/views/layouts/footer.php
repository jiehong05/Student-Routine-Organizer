    <footer class="site-footer py-5" id="footer">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-md-6">
                    <a class="footer-brand d-inline-flex align-items-center gap-2 mb-3" href="#home">
                        <span class="brand-mark"><i class="bi bi-activity" aria-hidden="true"></i></span>
                        <span>Student Routine Organizer</span>
                    </a>
                    <p class="text-secondary mb-0 footer-copy">One organized space for managing exercise, diary entries, money and daily habits.</p>
                </div>

 
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-5 pt-4">
                <p class="mb-0 text-secondary small">&copy; 2026 Student Routine Organizer.</p>
                
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/chart.min.js"></script>
    <script src="public/js/app.js?v=11-diary-file-validation"></script>
    <?php foreach (($additionalScripts ?? []) as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES, 'UTF-8') ?>"></script>
    <?php endforeach; ?>
</body>
</html>
