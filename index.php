<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Home';
$pageDescription = 'EduSphere AI – Learn smarter with AI-powered courses in Web Dev, Data Science, Machine Learning and more.';

// Fetch featured courses (gracefully handles missing DB)
$featuredCourses = [];
$categories = [];
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT c.*, u.name AS instructor_name,
               (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS student_count,
               (SELECT COALESCE(AVG(r.rating),0) FROM reviews r WHERE r.course_id = c.id) AS avg_rating,
               (SELECT COUNT(*) FROM reviews r WHERE r.course_id = c.id) AS review_count
        FROM courses c
        JOIN users u ON u.id = c.instructor_id
        WHERE c.status = 'published'
        ORDER BY student_count DESC
        LIMIT 8
    ");
    $featuredCourses = $stmt->fetchAll();

    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC LIMIT 10");
    $categories = $catStmt->fetchAll();
} catch (Exception $e) {
    // DB not connected yet — use placeholder data
    $featuredCourses = _getPlaceholderCourses();
    $categories      = _getPlaceholderCategories();
}

// ── Placeholder helpers (for demo/development) ────────────
function _getPlaceholderCourses(): array {
    return [
        ['id'=>1,'title'=>'Complete Machine Learning & AI Bootcamp','slug'=>'ml-ai-bootcamp','instructor_name'=>'Dr. Sarah Chen','category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning','level'=>'Beginner','thumbnail_color'=>'#6C63FF','thumb_icon'=>'🤖','price'=>89.99,'original_price'=>199.99,'avg_rating'=>4.8,'review_count'=>3241,'student_count'=>18420,'duration_hours'=>42,'ai_enhanced'=>1],
        ['id'=>2,'title'=>'Full Stack Web Development with React & Node.js','slug'=>'fullstack-react-node','instructor_name'=>'Marcus Williams','category_slug'=>'web-dev','category_name'=>'Web Development','level'=>'Intermediate','thumbnail_color'=>'#4ECDC4','thumb_icon'=>'💻','price'=>79.99,'original_price'=>179.99,'avg_rating'=>4.7,'review_count'=>2891,'student_count'=>14230,'duration_hours'=>56,'ai_enhanced'=>1],
        ['id'=>3,'title'=>'Data Science with Python – From Zero to Hero','slug'=>'data-science-python','instructor_name'=>'Lisa Park','category_slug'=>'data-science','category_name'=>'Data Science','level'=>'Beginner','thumbnail_color'=>'#FF6B6B','thumb_icon'=>'📊','price'=>74.99,'original_price'=>149.99,'avg_rating'=>4.9,'review_count'=>4102,'student_count'=>22100,'duration_hours'=>38,'ai_enhanced'=>1],
        ['id'=>4,'title'=>'Ethical Hacking & Cybersecurity Masterclass','slug'=>'cybersecurity-masterclass','instructor_name'=>'Alex Rodriguez','category_slug'=>'cybersecurity','category_name'=>'Cybersecurity','level'=>'Advanced','thumbnail_color'=>'#0f3460','thumb_icon'=>'🔐','price'=>94.99,'original_price'=>249.99,'avg_rating'=>4.6,'review_count'=>1876,'student_count'=>9870,'duration_hours'=>65,'ai_enhanced'=>0],
        ['id'=>5,'title'=>'AWS Cloud Practitioner + Solutions Architect','slug'=>'aws-cloud','instructor_name'=>'James Okonkwo','category_slug'=>'cloud','category_name'=>'Cloud Computing','level'=>'Beginner','thumbnail_color'=>'#FF9F43','thumb_icon'=>'☁️','price'=>84.99,'original_price'=>199.99,'avg_rating'=>4.7,'review_count'=>2234,'student_count'=>12450,'duration_hours'=>31,'ai_enhanced'=>1],
        ['id'=>6,'title'=>'iOS & Android App Dev with Flutter','slug'=>'flutter-mobile','instructor_name'=>'Emily Tanaka','category_slug'=>'mobile','category_name'=>'Mobile Dev','level'=>'Intermediate','thumbnail_color'=>'#00b4d8','thumb_icon'=>'📱','price'=>69.99,'original_price'=>159.99,'avg_rating'=>4.8,'review_count'=>1654,'student_count'=>8930,'duration_hours'=>44,'ai_enhanced'=>1],
        ['id'=>7,'title'=>'Deep Learning with TensorFlow & PyTorch','slug'=>'deep-learning','instructor_name'=>'Dr. Sarah Chen','category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning','level'=>'Advanced','thumbnail_color'=>'#7c3aed','thumb_icon'=>'🧠','price'=>99.99,'original_price'=>229.99,'avg_rating'=>4.9,'review_count'=>3892,'student_count'=>20100,'duration_hours'=>52,'ai_enhanced'=>1],
        ['id'=>8,'title'=>'UI/UX Design Masterclass – Figma to Code','slug'=>'uiux-figma','instructor_name'=>'Nina Patel','category_slug'=>'design','category_name'=>'Design','level'=>'Beginner','thumbnail_color'=>'#F72585','thumb_icon'=>'🎨','price'=>64.99,'original_price'=>139.99,'avg_rating'=>4.7,'review_count'=>2014,'student_count'=>11200,'duration_hours'=>28,'ai_enhanced'=>0],
    ];
}

function _getPlaceholderCategories(): array {
    return [
        ['name'=>'AI & Machine Learning','slug'=>'ai-ml','icon'=>'🤖','color'=>'#6C63FF','course_count'=>234],
        ['name'=>'Web Development','slug'=>'web-dev','icon'=>'💻','color'=>'#4ECDC4','course_count'=>512],
        ['name'=>'Data Science','slug'=>'data-science','icon'=>'📊','color'=>'#FF6B6B','course_count'=>189],
        ['name'=>'Cybersecurity','slug'=>'cybersecurity','icon'=>'🔐','color'=>'#0f3460','course_count'=>97],
        ['name'=>'Cloud Computing','slug'=>'cloud','icon'=>'☁️','color'=>'#FF9F43','course_count'=>143],
        ['name'=>'Mobile Dev','slug'=>'mobile','icon'=>'📱','color'=>'#00b4d8','course_count'=>176],
        ['name'=>'Design','slug'=>'design','icon'=>'🎨','color'=>'#F72585','course_count'=>214],
        ['name'=>'DevOps','slug'=>'devops','icon'=>'⚙️','color'=>'#2ecc71','course_count'=>88],
    ];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- ════════════════ HERO ════════════════════════════════ -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Content -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-robot"></i>
                    AI-Powered Learning Platform
                </div>

                <h1 class="hero-title">
                    Learn Smarter,<br>
                    Not Harder<br>
                    <span class="highlight">with AI.</span>
                </h1>

                <p class="hero-subtitle">
                    Personalized learning paths, intelligent tutoring, and real-world projects —
                    powered by cutting-edge AI to help you master any skill faster.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="courses.php" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-rocket me-2"></i>Start Learning Free
                    </a>
                    <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-play-circle me-2"></i>See How It Works
                    </a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number" data-count="50" data-suffix="K+">0</span>
                        <span class="hero-stat-label">Active Learners</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number" data-count="1200" data-suffix="+">0</span>
                        <span class="hero-stat-label">Expert Courses</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number" data-count="4.8" data-suffix="★" data-decimals="1">0</span>
                        <span class="hero-stat-label">Avg. Rating</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-visual position-relative">
                    <!-- Floating mini-cards -->
                    <div class="mini-card mini-card-1">
                        <div class="mini-card-icon" style="background:var(--muted)"><span>🎓</span></div>
                        <div>
                            <div style="font-size:.7rem;color:var(--muted-foreground)">Just enrolled</div>
                            <div>ML Bootcamp</div>
                        </div>
                    </div>
                    <div class="mini-card mini-card-2">
                        <div class="mini-card-icon" style="background:var(--muted)"><i class="fas fa-brain" style="color:var(--foreground);"></i></div>
                        <div>
                            <div style="font-size:.7rem;color:var(--muted-foreground)">AI Tutor Active</div>
                            <div>24/7 Support</div>
                        </div>
                    </div>

                    <!-- Main card -->
                    <div class="hero-card-float">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="fw-semibold" style="font-size:.9rem;color:var(--foreground)">
                                <i class="fas fa-play-circle me-2" style="color:var(--ai-color)"></i>
                                Your AI Learning Path
                            </span>
                            <span class="badge-ai"><i class="fas fa-robot"></i> AI</span>
                        </div>

                        <?php
                        $previewCourses = array_slice($featuredCourses, 0, 3);
                        foreach ($previewCourses as $i => $c):
                            $pct = [72, 45, 15][$i] ?? 30;
                        ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:44px;height:44px;border-radius:10px;background:<?= sanitize($c['thumbnail_color']) ?>;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">
                                <?= $c['thumb_icon'] ?>
                            </div>
                            <div class="flex-grow-1">
                                <div style="font-size:.8rem;color:var(--foreground);font-weight:600;margin-bottom:.25rem;">
                                    <?= sanitize(mb_substr($c['title'], 0, 30)) ?>...
                                </div>
                                <div class="progress-bar-custom">
                                    <div class="progress-bar-fill" style="width:<?= $pct ?>%"></div>
                                </div>
                            </div>
                            <span style="font-size:.75rem;color:hsl(160 64% 36%);font-weight:700;"><?= $pct ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════ TRUSTED BY ══════════════════════════ -->
<section class="trusted-bar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap opacity-75">
            <span class="text-muted small fw-semibold me-2">Trusted by learners at:</span>
            <?php foreach (['Google','Microsoft','Amazon','Meta','Netflix','Spotify'] as $brand): ?>
            <span class="fw-bold text-muted" style="font-size:.95rem;letter-spacing:-.3px;"><?= $brand ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════════════════ CATEGORIES ══════════════════════════ -->
<section class="section-padding-sm bg-white">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-eyebrow">Explore Topics</div>
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Discover 1,200+ courses across the most in-demand skills</p>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center animate-on-scroll">
            <a href="courses.php" class="category-pill active" data-filter="all">
                <span class="pill-icon">✨</span> All Courses
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="courses.php?category=<?= urlencode($cat['slug']) ?>" class="category-pill" data-filter="<?= sanitize($cat['slug']) ?>">
                <span class="pill-icon"><?= $cat['icon'] ?></span>
                <?= sanitize($cat['name']) ?>
                <span class="badge bg-light text-muted ms-1 fw-normal" style="font-size:.7rem;"><?= number_format($cat['course_count']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════════════════ FEATURED COURSES ════════════════════ -->
<section class="section-padding" style="background:var(--muted);">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4 animate-on-scroll">
            <div>
                <div class="section-eyebrow">Top Picks</div>
                <h2 class="section-title mb-0">Featured Courses</h2>
            </div>
            <a href="courses.php" class="btn btn-outline-primary d-none d-md-flex align-items-center gap-2">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredCourses as $course): ?>
            <div class="col-sm-6 col-lg-3 animate-on-scroll">
                <div class="course-card" onclick="window.location='course-detail.php?slug=<?= urlencode($course['slug']) ?>'">
                    <!-- Thumbnail -->
                    <div class="course-card-thumb">
                        <div class="thumb-placeholder" style="background:hsl(from <?= sanitize($course['thumbnail_color']) ?> h s 94%);">
                            <span style="font-size:3rem;"><?= $course['thumb_icon'] ?></span>
                        </div>
                        <div class="course-badge">
                            <?php if ($course['ai_enhanced']): ?>
                            <span class="badge-ai"><i class="fas fa-robot"></i> AI</span>
                            <?php endif; ?>
                            <span class="badge-level"><?= sanitize($course['level']) ?></span>
                        </div>
                        <div class="course-card-overlay">
                            <a href="course-detail.php?slug=<?= urlencode($course['slug']) ?>" class="btn btn-light btn-sm px-3" onclick="event.stopPropagation()">
                                <i class="fas fa-eye me-2"></i>Preview
                            </a>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="course-card-body">
                        <div class="course-category"><?= sanitize($course['category_name']) ?></div>
                        <h3 class="course-title"><?= sanitize($course['title']) ?></h3>
                        <p class="course-instructor"><i class="fas fa-user-tie me-1"></i><?= sanitize($course['instructor_name']) ?></p>

                        <div class="course-rating">
                            <span class="rating-score"><?= number_format($course['avg_rating'], 1) ?></span>
                            <span class="stars">
                                <?php
                                $r = round($course['avg_rating']);
                                for ($s = 1; $s <= 5; $s++) {
                                    echo $s <= $r ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                }
                                ?>
                            </span>
                            <span class="rating-count">(<?= number_format($course['review_count']) ?>)</span>
                        </div>

                        <div class="course-meta">
                            <span><i class="fas fa-users me-1"></i><?= number_format($course['student_count']) ?> students</span>
                            <span><i class="fas fa-clock me-1"></i><?= $course['duration_hours'] ?>h</span>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="course-card-footer">
                        <div>
                            <span class="course-price-original">$<?= number_format($course['original_price'], 2) ?></span>
                            <span class="course-price">$<?= number_format($course['price'], 2) ?></span>
                        </div>
                        <a href="course-detail.php?slug=<?= urlencode($course['slug']) ?>"
                           class="btn btn-primary btn-sm"
                           onclick="event.stopPropagation()">Enroll</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="courses.php" class="btn btn-outline-primary">View All Courses <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- ════════════════ AI FEATURES ══════════════════════════ -->
<section class="ai-features-section" id="how-it-works">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-eyebrow" style="color:hsl(215 20% 65%);">What Makes Us Different</div>
            <h2 class="section-title" style="color:#fff;">AI-Augmented Learning</h2>
            <p class="section-subtitle" style="color:hsl(215 20% 60%);">Our platform uses advanced AI to personalize every aspect of your learning journey.</p>
        </div>

        <div class="row g-4">
            <?php
            $aiFeatures = [
                ['icon'=>'fas fa-brain','color'=>'#6C63FF','bg'=>'rgba(108,99,255,.15)',
                 'title'=>'AI Personal Tutor','desc'=>'Get 24/7 instant answers, explanations, and hints from your AI tutor trained on course content.'],
                ['icon'=>'fas fa-route','color'=>'#00D4AA','bg'=>'rgba(0,212,170,.15)',
                 'title'=>'Smart Learning Paths','desc'=>'AI analyzes your goals and skill level to curate the optimal course sequence just for you.'],
                ['icon'=>'fas fa-chart-line','color'=>'#FF6B6B','bg'=>'rgba(255,107,107,.15)',
                 'title'=>'Progress Analytics','desc'=>'Detailed AI-driven insights into your strengths, weaknesses, and study patterns in real time.'],
                ['icon'=>'fas fa-code','color'=>'#4ECDC4','bg'=>'rgba(78,205,196,.15)',
                 'title'=>'AI Code Assistant','desc'=>'Real-time code review, error detection, and suggestions powered by advanced language models.'],
                ['icon'=>'fas fa-clipboard-question','color'=>'#FFBE0B','bg'=>'rgba(255,190,11,.15)',
                 'title'=>'Adaptive Quizzes','desc'=>'Quizzes that adapt in difficulty based on your performance, maximizing retention and recall.'],
                ['icon'=>'fas fa-language','color'=>'#F72585','bg'=>'rgba(247,37,133,.15)',
                 'title'=>'Auto-Translated Content','desc'=>'AI translates course materials into 30+ languages while preserving context and meaning.'],
                ['icon'=>'fas fa-certificate','color'=>'#7209b7','bg'=>'rgba(114,9,183,.15)',
                 'title'=>'AI-Verified Certificates','desc'=>'Blockchain-backed certificates with AI-verified skill attestation recognized by top employers.'],
                ['icon'=>'fas fa-comments','color'=>'#4361ee','bg'=>'rgba(67,97,238,.15)',
                 'title'=>'Peer AI Matching','desc'=>'AI pairs you with study partners and peer reviewers who complement your learning style.'],
            ];
            foreach ($aiFeatures as $f):
            ?>
            <div class="col-sm-6 col-lg-3 animate-on-scroll">
                <div class="ai-feature-card">
                    <div class="ai-feature-icon" style="background:<?= $f['bg'] ?>;">
                        <i class="<?= $f['icon'] ?>" style="color:<?= $f['color'] ?>;"></i>
                    </div>
                    <h4 class="ai-feature-title"><?= $f['title'] ?></h4>
                    <p class="ai-feature-desc mb-0"><?= $f['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════════════════ STATS BANNER ════════════════════════ -->
<section class="stats-banner">
    <div class="container">
        <div class="row g-4 text-center">
            <?php
            $stats = [
                ['number'=>50000,'suffix'=>'+','label'=>'Active Students','decimals'=>0],
                ['number'=>1200,'suffix'=>'+','label'=>'Expert Courses','decimals'=>0],
                ['number'=>98,'suffix'=>'%','label'=>'Satisfaction Rate','decimals'=>0],
                ['number'=>4.8,'suffix'=>'★','label'=>'Average Rating','decimals'=>1],
            ];
            foreach ($stats as $s): ?>
            <div class="col-6 col-md-3 animate-on-scroll">
                <div class="stat-item">
                    <div class="stat-number"
                         data-count="<?= $s['number'] ?>"
                         data-suffix="<?= $s['suffix'] ?>"
                         data-decimals="<?= $s['decimals'] ?>">
                        <?= $s['number'] . $s['suffix'] ?>
                    </div>
                    <div class="stat-label"><?= $s['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════════════════ TESTIMONIALS ════════════════════════ -->
<section class="section-padding" style="background:var(--background);">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-eyebrow">Social Proof</div>
            <h2 class="section-title">Loved by Learners Worldwide</h2>
        </div>
        <div class="row g-4">
            <?php
            $testimonials = [
                ['name'=>'Aisha Muñoz','role'=>'Data Analyst @ Google','avatar'=>'A','color'=>'#6C63FF',
                 'text'=>'The AI tutor is absolutely game-changing. I went from zero Python to landing my dream job in just 4 months. The personalized paths are uncanny at knowing what I need to learn next.','rating'=>5],
                ['name'=>'James Kim','role'=>'Full Stack Dev @ Startup','avatar'=>'J','color'=>'#4ECDC4',
                 'text'=>'I\'ve tried Udemy, Coursera, and others — EduSphere AI blows them all away. The real-time code assistant helped me fix bugs I\'d been stuck on for hours. Worth every penny.','rating'=>5],
                ['name'=>'Priya Sharma','role'=>'ML Engineer @ Amazon','avatar'=>'P','color'=>'#FF6B6B',
                 'text'=>'The adaptive quizzes really work! My retention jumped massively compared to passive video watching. Finished the ML bootcamp in 6 weeks and got promoted immediately.','rating'=>5],
            ];
            foreach ($testimonials as $t): ?>
            <div class="col-md-4 animate-on-scroll">
                <div class="testimonial-card">
                    <div class="stars mb-3" style="font-size:1rem;">
                        <?php for ($i = 0; $i < $t['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                    </div>
                    <p class="mb-4" style="color:var(--muted-foreground);font-size:.93rem;line-height:1.7;">
                        "<?= sanitize($t['text']) ?>"
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="testimonial-avatar">
                            <?= $t['avatar'] ?>
                        </div>
                        <div>
                            <div class="fw-700 text-dark" style="font-weight:700;"><?= sanitize($t['name']) ?></div>
                            <div class="text-muted" style="font-size:.8rem;"><?= sanitize($t['role']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════════════════ CTA BANNER ═══════════════════════════ -->
<section class="section-padding" style="background:var(--foreground);">
    <div class="container text-center">
        <div class="animate-on-scroll" style="max-width:600px;margin:0 auto;">
            <div class="hero-badge justify-content-center mb-4" style="display:inline-flex;">
                <i class="fas fa-bolt"></i> Limited Time — First Month Free
            </div>
            <h2 style="font-size:clamp(1.75rem,4vw,2.75rem);font-weight:800;color:#fff;margin-bottom:1rem;">
                Ready to Transform Your Career?
            </h2>
            <p style="color:hsl(215 20% 65%);font-size:1.05rem;margin-bottom:2rem);">
                Join 50,000+ learners already using AI to accelerate their careers. No credit card required.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="register.php" class="btn btn-ai btn-lg px-5">
                    <i class="fas fa-rocket me-2"></i>Get Started Free
                </a>
                <a href="courses.php" class="btn btn-outline-light btn-lg px-4">
                    Browse Courses
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
