<?php
require_once __DIR__ . '/config/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Frontend-only: accept any non-empty email + password
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (empty($password)) {
        $errors[] = 'Password is required.';
    } else {
        // Set demo session
        session_regenerate_id(true);
        $_SESSION['demo_logged_in'] = true;
        $_SESSION['flash_message']  = 'Welcome back! You are now logged in (demo mode).';
        $_SESSION['flash_type']     = 'success';

        $redirect = filter_var($_GET['redirect'] ?? '', FILTER_SANITIZE_URL);
        $safe     = (strpos($redirect, BASE_URL) === 0) ? $redirect : BASE_URL . '/dashboard.php';
        header('Location: ' . $safe);
        exit;
    }
}

$pageTitle = 'Log In';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <!-- Logo -->
        <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center gap-2 text-decoration-none mb-4">
            <div class="brand-icon"><i class="fas fa-brain"></i></div>
            <span class="brand-text fs-5"><?= SITE_NAME ?></span>
        </a>

        <h1 class="auth-title">Welcome back</h1>
        <p class="text-muted mb-4" style="font-size:.9rem;">Log in to continue your learning journey.</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= sanitize($errors[0]) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <!-- Social Login (UI only) -->
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <button type="button" class="btn-social d-flex align-items-center justify-content-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                        Google
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn-social d-flex align-items-center justify-content-center gap-2">
                        <i class="fab fa-github"></i> GitHub
                    </button>
                </div>
            </div>

            <div class="divider">or continue with email</div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input type="email" id="email" name="email" class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                       value="<?= sanitize($email) ?>" placeholder="you@example.com" required autocomplete="email">
            </div>

            <!-- Password -->
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label" for="loginPassword">Password</label>
                    <a href="#" class="text-muted" style="font-size:.82rem;">Forgot password?</a>
                </div>
                <div class="input-group">
                    <input type="password" id="loginPassword" name="password" class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                           placeholder="Enter your password" required autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="loginPassword">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <!-- Remember me -->
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                    <label class="form-check-label text-muted" for="rememberMe" style="font-size:.88rem;">
                        Keep me logged in
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="fas fa-sign-in-alt me-2"></i>Log In
            </button>
        </form>

        <p class="text-center mt-4 mb-0" style="font-size:.88rem;color:var(--muted-foreground);">
            Don't have an account?
            <a href="register.php" style="color:var(--foreground);font-weight:600;">Sign up free</a>
        </p>
    </div>
</div>

<!-- Bootstrap JS only (no full footer needed on auth pages) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
