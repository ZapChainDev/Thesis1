    <!-- FOOTER -->
    <footer class="footer-main">
        <div class="footer-top">
            <div class="container">
                <div class="row g-5">
                    <!-- Brand Column -->
                    <div class="col-lg-4">
                        <a class="d-flex align-items-center gap-2 text-decoration-none mb-3" href="<?= BASE_URL ?>/index.php">
                            <div class="brand-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <span class="brand-text text-white fs-5 fw-bold"><?= SITE_NAME ?></span>
                        </a>
                        <p class="text-muted mb-4">
                            The next-generation AI-augmented learning platform. Personalized paths,
                            intelligent tutoring, and real-world skills — all in one place.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                        </div>
                    </div>

                    <!-- Links -->
                    <div class="col-6 col-lg-2">
                        <h6 class="footer-heading">Platform</h6>
                        <ul class="footer-links">
                            <li><a href="<?= BASE_URL ?>/courses.php">Browse Courses</a></li>
                            <li><a href="<?= BASE_URL ?>/courses.php?category=ai-ml">AI & ML</a></li>
                            <li><a href="<?= BASE_URL ?>/courses.php?category=web-dev">Web Dev</a></li>
                            <li><a href="#">Become Instructor</a></li>
                            <li><a href="#">For Business</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-lg-2">
                        <h6 class="footer-heading">AI Features</h6>
                        <ul class="footer-links">
                            <li><a href="#">AI Tutor</a></li>
                            <li><a href="#">Smart Quizzes</a></li>
                            <li><a href="#">Learning Paths</a></li>
                            <li><a href="#">Progress Analytics</a></li>
                            <li><a href="#">Code Assistant</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-lg-2">
                        <h6 class="footer-heading">Support</h6>
                        <ul class="footer-links">
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Community</a></li>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Status</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-lg-2">
                        <h6 class="footer-heading">Legal</h6>
                        <ul class="footer-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                            <li><a href="#">Accessibility</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <p class="mb-0 text-muted small">
                    &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved. Built with <i class="fas fa-heart text-danger mx-1"></i> &amp; AI.
                </p>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge" style="background:hsl(222 47% 22%);color:hsl(215 20% 75%);border:1px solid hsl(222 47% 28%);">
                        <i class="fas fa-robot me-1"></i>AI-Powered
                    </span>
                    <span style="color:hsl(215 20% 55%);font-size:.8rem;">v1.0.0</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <?php if (isset($extraScript)) echo $extraScript; ?>
</body>
</html>
