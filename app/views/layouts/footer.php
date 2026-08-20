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
                <div class="col-6 col-md-3">
                    <h2 class="footer-heading">Quick links</h2>
                    <div class="d-flex flex-column gap-2">
                        <a href="#home" class="footer-link">Home</a>
                        <a href="#about" class="footer-link">About</a>
                        <a href="#features" class="footer-link">Features</a>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="footer-heading">Project</h2>
                    <p class="text-secondary small mb-0">UCCD3243 Group Assignment</p>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-5 pt-4">
                <p class="mb-0 text-secondary small">&copy; 2026 Student Routine Organizer.</p>
                <span class="text-secondary small">Built for UCCD3243</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/chart.min.js"></script>
    <script src="public/js/app.js?v=10-final"></script>
    <?php foreach (($additionalScripts ?? []) as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES, 'UTF-8') ?>"></script>
    <?php endforeach; ?>
</body>
</html>
