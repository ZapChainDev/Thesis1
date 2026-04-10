-- ============================================================
-- EduSphere AI — Database Schema
-- Run this in your MySQL/MariaDB client after creating the DB
-- CREATE DATABASE edusphere_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ── Users ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(80)  NOT NULL,
    email         VARCHAR(180) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('student','instructor','admin') NOT NULL DEFAULT 'student',
    avatar        VARCHAR(255) DEFAULT NULL,
    bio           TEXT         DEFAULT NULL,
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Categories ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(80)  NOT NULL,
    slug         VARCHAR(100) NOT NULL UNIQUE,
    icon         VARCHAR(10)  DEFAULT '📚',
    color        VARCHAR(20)  DEFAULT '#6C63FF',
    description  TEXT         DEFAULT NULL,
    sort_order   INT          NOT NULL DEFAULT 0,
    course_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Courses ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS courses (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    instructor_id    INT UNSIGNED NOT NULL,
    category_id      INT UNSIGNED NOT NULL,
    title            VARCHAR(200) NOT NULL,
    slug             VARCHAR(220) NOT NULL UNIQUE,
    description      TEXT         DEFAULT NULL,
    short_desc       VARCHAR(500) DEFAULT NULL,
    thumbnail_url    VARCHAR(255) DEFAULT NULL,
    thumbnail_color  VARCHAR(20)  DEFAULT '#6C63FF',
    thumb_icon       VARCHAR(10)  DEFAULT '📚',
    price            DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    original_price   DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    level            ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
    language         VARCHAR(50)  NOT NULL DEFAULT 'English',
    duration_hours   DECIMAL(5,1) NOT NULL DEFAULT 0,
    lectures         INT UNSIGNED NOT NULL DEFAULT 0,
    ai_enhanced      TINYINT(1)   NOT NULL DEFAULT 0,
    status           ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    last_updated     DATE         DEFAULT NULL,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (instructor_id) REFERENCES users(id)       ON DELETE CASCADE,
    FOREIGN KEY (category_id)   REFERENCES categories(id)  ON DELETE RESTRICT,
    INDEX idx_slug   (slug),
    INDEX idx_status (status),
    INDEX idx_instructor (instructor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Course Sections ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS course_sections (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id  INT UNSIGNED NOT NULL,
    title      VARCHAR(200) NOT NULL,
    sort_order INT          NOT NULL DEFAULT 0,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Lessons ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS lessons (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    section_id  INT UNSIGNED NOT NULL,
    course_id   INT UNSIGNED NOT NULL,
    title       VARCHAR(200) NOT NULL,
    type        ENUM('video','quiz','project','reading','assignment') NOT NULL DEFAULT 'video',
    content_url VARCHAR(255) DEFAULT NULL,
    duration    VARCHAR(20)  DEFAULT NULL,   -- e.g. "12:45" or "15 questions"
    is_free     TINYINT(1)   NOT NULL DEFAULT 0,
    sort_order  INT          NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES course_sections(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)         ON DELETE CASCADE,
    INDEX idx_section (section_id),
    INDEX idx_course  (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Enrollments ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS enrollments (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    course_id    INT UNSIGNED NOT NULL,
    enrolled_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME     DEFAULT NULL,
    progress_pct TINYINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_enrollment (user_id, course_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_user   (user_id),
    INDEX idx_course (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Lesson Progress ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS lesson_progress (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    lesson_id    INT UNSIGNED NOT NULL,
    course_id    INT UNSIGNED NOT NULL,
    completed    TINYINT(1)   NOT NULL DEFAULT 0,
    completed_at DATETIME     DEFAULT NULL,
    UNIQUE KEY uq_progress (user_id, lesson_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    INDEX idx_user_course (user_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Reviews ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reviews (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    course_id  INT UNSIGNED NOT NULL,
    rating     TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    body       TEXT         DEFAULT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_review (user_id, course_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course_rating (course_id, rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Certificates ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS certificates (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    course_id     INT UNSIGNED NOT NULL,
    cert_uuid     CHAR(36)     NOT NULL UNIQUE DEFAULT (UUID()),
    issued_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── AI Chat History ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ai_chat_history (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    course_id  INT UNSIGNED DEFAULT NULL,
    role       ENUM('user','assistant') NOT NULL,
    content    TEXT         NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_course (user_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Tags ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS tags (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS course_tags (
    course_id INT UNSIGNED NOT NULL,
    tag_id    INT UNSIGNED NOT NULL,
    PRIMARY KEY (course_id, tag_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id)    REFERENCES tags(id)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ── Seed: Categories ─────────────────────────────────────────
INSERT IGNORE INTO categories (name, slug, icon, color, course_count, sort_order) VALUES
('AI & Machine Learning', 'ai-ml',        '🤖', '#6C63FF', 234, 1),
('Web Development',       'web-dev',      '💻', '#4ECDC4', 512, 2),
('Data Science',          'data-science', '📊', '#FF6B6B', 189, 3),
('Cybersecurity',         'cybersecurity','🔐', '#0f3460',  97, 4),
('Cloud Computing',       'cloud',        '☁️', '#FF9F43', 143, 5),
('Mobile Development',    'mobile',       '📱', '#00b4d8', 176, 6),
('Design',                'design',       '🎨', '#F72585', 214, 7),
('DevOps',                'devops',       '⚙️', '#2ecc71',  88, 8),
('Business',              'business',     '📈', '#27ae60', 152, 9),
('Blockchain',            'blockchain',   '⛓️', '#f39c12',  45, 10);

-- ── Seed: Demo Admin User (password: Admin@123) ──────────────
INSERT IGNORE INTO users (name, email, password_hash, role) VALUES
('Admin User', 'admin@edusphere.ai',
 '$2y$12$LQv3c1yqBUQOA4Pu6e6Q7eM1l3kX0bSnGU9i/eLcxWNMbMtOnWvzm',
 'admin');
