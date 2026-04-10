<?php
/**
 * EduSphere AI — App Config
 * ─────────────────────────
 * FRONTEND-ONLY MODE (no database required).
 * All auth & user data is simulated via PHP session so the
 * full UI flow is visible. Replace these stubs with real
 * PDO calls when you integrate the backend later.
 */

define('BASE_URL',    'http://localhost:8000');
define('SITE_NAME',   'EduSphere AI');
define('SITE_TAGLINE','Learn Smarter with AI');

// ── Demo user shown everywhere in the UI ─────────────────────
define('DEMO_USER', [
    'id'         => 1,
    'name'       => 'Alex Johnson',
    'email'      => 'alex@example.com',
    'role'       => 'student',
    'avatar'     => null,
    'created_at' => '2026-01-01 00:00:00',
]);

// ── Session ──────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}

// ── CSRF (still generated so forms look real) ────────────────
function generateCSRFToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken(string $token): bool {
    // Frontend-only: always pass so forms can be submitted
    return true;
}

// ── Auth stubs ───────────────────────────────────────────────
// isLoggedIn() returns true when the demo session is active.
// Visiting login.php sets the demo session; logout clears it.
function isLoggedIn(): bool {
    return isset($_SESSION['demo_logged_in']) && $_SESSION['demo_logged_in'] === true;
}

function getCurrentUser(): ?array {
    return isLoggedIn() ? DEMO_USER : null;
}

// requireLogin() just redirects to login — no hard block,
// so you can still browse all pages freely if you visit them
// directly (useful for design review).
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

// ── DB stub (no-op — keeps pages that wrap calls in try/catch happy) ─
function getDBConnection(): never {
    throw new RuntimeException('Database not connected — frontend-only mode.');
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
