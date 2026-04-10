# EduSphere AI — Copilot Workspace Instructions

## Project Overview

EduSphere AI is a PHP-based e-learning platform (courses, AI tutor, dashboard).  
The **frontend is complete** and fully styled (shadcn/ui design system). The **backend is currently frontend-only (demo mode)** — all data is hardcoded in PHP arrays and sessions. Your job is to wire up the real database.

---

## Current State: Frontend-Only Demo Mode

`config/db.php` is the single config file. Key stubs to know:

| Function            | Current behaviour                                      | What it should do                                     |
| ------------------- | ------------------------------------------------------ | ----------------------------------------------------- |
| `getDBConnection()` | Throws `RuntimeException` always                       | Return a real PDO instance                            |
| `isLoggedIn()`      | Returns `true` if `$_SESSION['demo_logged_in']` is set | Check `$_SESSION['user_id']` exists                   |
| `getCurrentUser()`  | Returns the `DEMO_USER` constant array                 | Query `users` by `$_SESSION['user_id']`               |
| `verifyCSRFToken()` | Always returns `true`                                  | Actually compare token with `$_SESSION['csrf_token']` |
| `requireLogin()`    | Redirects to login but doesn't truly block             | Same, but rely on real `isLoggedIn()`                 |

The demo session is set in two places:

- `login.php` — sets `$_SESSION['demo_logged_in'] = true` on any POST
- `dashboard.php` line ~7 — auto-sets the demo session if not logged in (remove this)

---

## Database

Schema is fully written in `database.sql`. Run it against MySQL 8+ / MariaDB 10.6+:

```sql
CREATE DATABASE edusphere_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- then run database.sql
```

### Tables

| Table                  | Purpose                                           |
| ---------------------- | ------------------------------------------------- |
| `users`                | Accounts (student / instructor / admin)           |
| `categories`           | Course categories with slug + icon                |
| `courses`              | Course catalogue, linked to instructor + category |
| `course_sections`      | Ordered sections within a course                  |
| `lessons`              | Video / quiz / project lessons inside sections    |
| `enrollments`          | User ↔ course with `progress_pct`                 |
| `lesson_progress`      | Per-lesson completion per user                    |
| `reviews`              | Star rating + text review per user per course     |
| `certificates`         | UUID cert issued on 100% completion               |
| `ai_chat_history`      | AI tutor messages (user + assistant roles)        |
| `tags` / `course_tags` | Many-to-many course tagging                       |

Seed data (categories + admin user) is included at the bottom of `database.sql`.  
Admin credentials: `admin@edusphere.ai` / `Admin@123`

---

## File Map

```
config/
  db.php              ← REPLACE stubs here first
database.sql          ← Full schema + seed data

index.php             ← Homepage (hardcoded placeholder courses array)
courses.php           ← Browse/filter page (getAllPlaceholderCourses() function to replace)
course-detail.php     ← Detail page (getCourseBySlug() stub to replace)
dashboard.php         ← User dashboard ($myCoursesData, $achievements hardcoded arrays)
login.php             ← Auth — demo session only, needs real password_verify()
register.php          ← Auth — skips DB insert, needs real INSERT + session

auth/
  logout.php          ← Clears session (already works, no changes needed)

includes/
  header.php          ← <head> + CSS links
  navbar.php          ← Top navigation (uses isLoggedIn() / getCurrentUser())
  footer.php          ← Footer
```

---

## Backend Integration Steps (Recommended Order)

### 1. Real DB connection (`config/db.php`)

Replace `getDBConnection()` with:

```php
function getDBConnection(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
```

Add DB constants before it:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'edusphere_ai');
define('DB_USER', 'root');       // change to real credentials
define('DB_PASS', '');
```

### 2. Fix CSRF verification

```php
function verifyCSRFToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
```

### 3. Real login (`login.php`)

In the POST handler, replace the demo session block with:

```php
$stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND is_active = 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    // redirect to dashboard
}
```

### 4. Real registration (`register.php`)

```php
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $hash]);
$userId = $pdo->lastInsertId();
session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
```

Check for duplicate email with a unique constraint catch (`PDOException` code `23000`).

### 5. Fix `isLoggedIn()` and `getCurrentUser()`

```php
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    static $user = null;
    if ($user === null) {
        $pdo  = getDBConnection();
        $stmt = $pdo->prepare('SELECT id, name, email, role, avatar FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}
```

### 6. Courses page (`courses.php`)

Replace `getAllPlaceholderCourses()` with a real query:

```php
$pdo  = getDBConnection();
$sql  = 'SELECT c.*, cat.name AS category_name, cat.slug AS category_slug,
                u.name AS instructor_name,
                AVG(r.rating) AS avg_rating, COUNT(DISTINCT r.id) AS review_count,
                COUNT(DISTINCT e.id) AS student_count
         FROM courses c
         JOIN categories cat ON cat.id = c.category_id
         JOIN users u        ON u.id   = c.instructor_id
         LEFT JOIN reviews r   ON r.course_id = c.id
         LEFT JOIN enrollments e ON e.course_id = c.id
         WHERE c.status = "published"
         GROUP BY c.id';
```

Apply `$search`, `$category`, `$level`, `$sort` as WHERE/ORDER BY clauses. Use prepared statements with `?` placeholders for all user inputs.

### 7. Dashboard (`dashboard.php`)

- Remove the auto-login block at the top (lines 5–8).
- Add `requireLogin()` as the first line after `require_once`.
- Replace `$myCoursesData` with a real query on `enrollments` JOIN `courses`.
- Replace `$achievements` with logic based on actual completion counts.

### 8. AI Tutor (`dashboard.php` — AI Tutor tab)

The chat UI is complete. Wire up `sendAIMessage()` to a real `/api/ai-chat.php` endpoint:

- Accept `message` + `course_id` via POST JSON.
- Store messages in `ai_chat_history`.
- Call your chosen LLM API (OpenAI, Ollama, etc.) with course context as system prompt.
- Return `{"reply": "..."}` as JSON.

---

## Design System

**Do not change the CSS.** The design uses shadcn/ui tokens defined in `assets/css/style.css`:

| Token          | Value              | Use                       |
| -------------- | ------------------ | ------------------------- |
| `--background` | `hsl(0 0% 100%)`   | Page background           |
| `--foreground` | `hsl(222 84% 5%)`  | Dark text / dark sections |
| `--primary`    | `hsl(222 47% 11%)` | Buttons, links            |
| `--muted`      | `hsl(210 40% 96%)` | Card/section backgrounds  |
| `--border`     | `hsl(214 32% 91%)` | Borders                   |
| `--ai-color`   | `hsl(160 64% 40%)` | AI badge / tutor accent   |
| `--radius`     | `0.5rem`           | Border radius             |

Use `var(--foreground)` / `var(--muted-foreground)` for text instead of hardcoded hex values.

---

## Security Checklist (before going live)

- [ ] All SQL queries use PDO prepared statements — no string interpolation with user input
- [ ] `verifyCSRFToken()` is actually checking the token (stub currently bypasses it)
- [ ] Passwords stored with `password_hash(..., PASSWORD_BCRYPT)`
- [ ] `session_regenerate_id(true)` called after every login
- [ ] `sanitize()` used on all output (already in place throughout templates)
- [ ] Set `BASE_URL` to the production domain in `config/db.php`
- [ ] Remove the auto-login block from `dashboard.php`
- [ ] Set `display_errors = Off` in `php.ini` for production
- [ ] HTTPS only — set `session.cookie_secure = 1` in `php.ini`

---

## Tech Stack

| Layer              | Tech                                                    |
| ------------------ | ------------------------------------------------------- |
| Language           | PHP 8.3                                                 |
| Database           | MySQL 8+ / MariaDB 10.6+                                |
| Frontend framework | Bootstrap 5.3.3 (layout only, overridden by custom CSS) |
| Icons              | Font Awesome 6                                          |
| Font               | Inter (Google Fonts)                                    |
| CSS tokens         | shadcn/ui design system (custom properties)             |
| No build step      | Plain PHP + vanilla JS — no npm, no bundler             |
