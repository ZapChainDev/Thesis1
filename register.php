<?php
require_once __DIR__ . '/config/db.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$errors = [];
$formData = ['name'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $agree    = isset($_POST['agree_terms']);

        $formData = ['name'=>$name,'email'=>$email];

        // Validation
        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            $errors['name'] = 'Name must be between 2 and 80 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors['confirm'] = 'Passwords do not match.';
        }
        if (!$agree) {
            $errors['terms'] = 'You must accept the Terms of Service.';
        }

        if (empty($errors)) {
            // Frontend-only: skip DB, just start demo session
            session_regenerate_id(true);
            $_SESSION['demo_logged_in'] = true;
            $_SESSION['flash_message']  = "Welcome to EduSphere AI, {$name}! Your account has been created (demo mode).";
            $_SESSION['flash_type']     = 'success';

            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Create Account';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page" style="align-items:flex-start;padding:2rem 1rem;">
    <div class="auth-card" style="max-width:500px;">
        <!-- Logo -->
        <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center gap-2 text-decoration-none mb-4">
            <div class="brand-icon"><i class="fas fa-brain"></i></div>
            <span class="brand-text fs-5"><?= SITE_NAME ?></span>
        </a>

        <h1 class="auth-title">Create your account</h1>
        <p class="text-muted mb-4" style="font-size:.9rem;">Join 50,000+ learners. First month free, no credit card required.</p>

        <?php if (isset($errors[0])): ?>
        <div class="alert alert-danger py-2 px-3 mb-3">
            <i class="fas fa-exclamation-circle me-2"></i><?= sanitize($errors[0]) ?>
        </div>
        <?php endif; ?>

        <!-- Social signup -->
        <div class="row g-2 mb-3">
            <div class="col-6">
                <button type="button" class="btn-social d-flex align-items-center justify-content-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Sign up with Google
                </button>
            </div>
            <div class="col-6">
                <button type="button" class="btn-social d-flex align-items-center justify-content-center gap-2">
                    <i class="fab fa-github"></i> GitHub
                </button>
            </div>
        </div>

        <div class="divider">or register with email</div>

        <form method="POST" action="register.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label" for="name">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" id="name" name="name"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= sanitize($formData['name']) ?>"
                           placeholder="John Doe" required maxlength="80" autocomplete="name">
                </div>
                <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback d-block"><?= sanitize($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label" for="regEmail">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="regEmail" name="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= sanitize($formData['email']) ?>"
                           placeholder="you@example.com" required autocomplete="email">
                </div>
                <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback d-block"><?= sanitize($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password"
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                           placeholder="At least 8 characters" required minlength="8" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="password">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
                <div class="password-strength strength-0" id="passwordStrength"></div>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted" style="font-size:.75rem;">Use 8+ chars, uppercase, numbers & symbols</small>
                    <small id="strengthText" style="font-size:.75rem;font-weight:600;"></small>
                </div>
                <?php if (isset($errors['password'])): ?>
                <div class="invalid-feedback d-block"><?= sanitize($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label" for="confirmPassword">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" id="confirmPassword" name="confirm_password"
                           class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                           placeholder="Repeat password" required autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="confirmPassword">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
                <?php if (isset($errors['confirm'])): ?>
                <div class="invalid-feedback d-block"><?= sanitize($errors['confirm']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Terms -->
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input <?= isset($errors['terms']) ? 'is-invalid' : '' ?>"
                           type="checkbox" id="agreeTerms" name="agree_terms" required>
                    <label class="form-check-label" for="agreeTerms" style="font-size:.85rem;color:var(--muted-foreground);">
                        I agree to the <a href="#" style="color:var(--foreground);font-weight:600;">Terms of Service</a> and
                        <a href="#" style="color:var(--foreground);font-weight:600;">Privacy Policy</a>
                    </label>
                </div>
                <?php if (isset($errors['terms'])): ?>
                <div class="invalid-feedback d-block"><?= sanitize($errors['terms']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="fas fa-user-plus me-2"></i>Create Free Account
            </button>
        </form>

        <p class="text-center mt-4 mb-0" style="font-size:.88rem;color:var(--muted-foreground);">
            Already have an account?
            <a href="login.php" style="color:var(--foreground);font-weight:600;">Log in</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
