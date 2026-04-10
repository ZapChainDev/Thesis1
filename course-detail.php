<?php
require_once __DIR__ . '/config/db.php';

$slug = isset($_GET['slug']) ? trim(strip_tags($_GET['slug'])) : '';
if (empty($slug)) {
    header('Location: courses.php');
    exit;
}

// Placeholder course data keyed by slug
function getCourseBySlug(string $slug): ?array {
    $courses = [
        'ml-ai-bootcamp' => [
            'id'=>1,'title'=>'Complete Machine Learning & AI Bootcamp',
            'slug'=>'ml-ai-bootcamp','instructor_name'=>'Dr. Sarah Chen',
            'instructor_title'=>'Principal AI Researcher | PhD Stanford',
            'instructor_avatar'=>'S','instructor_color'=>'#6C63FF',
            'instructor_bio'=>'Dr. Sarah Chen has 12+ years of experience in ML research and has published over 30 papers in top AI journals. She has taught 80,000+ students worldwide.',
            'instructor_rating'=>4.9,'instructor_students'=>80400,'instructor_courses'=>8,
            'category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning',
            'level'=>'Beginner','thumbnail_color'=>'#6C63FF','thumb_icon'=>'🤖',
            'price'=>89.99,'original_price'=>199.99,
            'avg_rating'=>4.8,'review_count'=>3241,'student_count'=>18420,
            'duration_hours'=>42,'lectures'=>320,'last_updated'=>'March 2025',
            'ai_enhanced'=>1,'language'=>'English',
            'description'=>'Master machine learning from the ground up — from Python basics and statistics all the way to deploying production-grade neural networks and large language models.',
            'what_you_learn'=>[
                'Build and train neural networks from scratch with NumPy and PyTorch',
                'Implement supervised, unsupervised, and reinforcement learning algorithms',
                'Master the full ML pipeline: data collection, cleaning, feature engineering',
                'Deploy ML models to the cloud with REST APIs and Docker',
                'Understand and implement Transformers, BERT, and GPT architectures',
                'Build computer vision systems with CNNs and transfer learning',
                'Work with real datasets from Kaggle competitions',
                'Automate ML workflows with MLflow and DVC',
            ],
            'requirements'=>[
                'Basic Python knowledge (functions, loops, data structures)',
                'High school math (algebra) — calculus is a plus but not required',
                'A computer with internet access (Windows, Mac, or Linux)',
            ],
            'curriculum'=>[
                ['section'=>'Getting Started','lessons'=>[
                    ['title'=>'Welcome & Course Overview','duration'=>'5:20','type'=>'video','free'=>true],
                    ['title'=>'Setting Up Your Python Environment','duration'=>'12:45','type'=>'video','free'=>true],
                    ['title'=>'Python Refresher for ML','duration'=>'45:00','type'=>'video','free'=>false],
                ]],
                ['section'=>'Mathematics for ML','lessons'=>[
                    ['title'=>'Linear Algebra Fundamentals','duration'=>'38:10','type'=>'video','free'=>false],
                    ['title'=>'Statistics & Probability','duration'=>'52:30','type'=>'video','free'=>false],
                    ['title'=>'Calculus Intuition','duration'=>'29:00','type'=>'video','free'=>false],
                    ['title'=>'Math Quiz','duration'=>'10 questions','type'=>'quiz','free'=>false],
                ]],
                ['section'=>'Supervised Learning','lessons'=>[
                    ['title'=>'Linear Regression Deep Dive','duration'=>'41:15','type'=>'video','free'=>false],
                    ['title'=>'Logistic Regression & Classification','duration'=>'37:20','type'=>'video','free'=>false],
                    ['title'=>'Decision Trees & Random Forests','duration'=>'55:10','type'=>'video','free'=>false],
                    ['title'=>'Support Vector Machines','duration'=>'43:00','type'=>'video','free'=>false],
                    ['title'=>'Hands-On Project: House Price Predictor','duration'=>'90 min','type'=>'project','free'=>false],
                ]],
                ['section'=>'Neural Networks & Deep Learning','lessons'=>[
                    ['title'=>'Intro to Neural Networks','duration'=>'48:30','type'=>'video','free'=>false],
                    ['title'=>'Backpropagation from Scratch','duration'=>'62:00','type'=>'video','free'=>false],
                    ['title'=>'PyTorch fundamentals','duration'=>'55:20','type'=>'video','free'=>false],
                    ['title'=>'CNNs for Image Recognition','duration'=>'67:15','type'=>'video','free'=>false],
                ]],
            ],
            'tags'=>['Python','Machine Learning','Deep Learning','TensorFlow','Neural Networks','Data Science','AI'],
            'reviews'=>[
                ['name'=>'Michael Torres','rating'=>5,'date'=>'2 weeks ago','avatar'=>'M','color'=>'#4ECDC4','text'=>'Best ML course I\'ve taken, and I\'ve tried them all. Sarah explains everything so clearly!'],
                ['name'=>'Yuki Nakamura','rating'=>5,'date'=>'1 month ago','avatar'=>'Y','color'=>'#FF6B6B','text'=>'The AI tutor feature saved me so many times when I was stuck. Absolutely worth the price.'],
                ['name'=>'Emma Wilson','rating'=>4,'date'=>'1 month ago','avatar'=>'E','color'=>'#6C63FF','text'=>'Very comprehensive. Some sections could be a bit shorter but overall excellent quality.'],
            ],
        ],
        // ... more courses could be added here
    ];
    return $courses[$slug] ?? null;
}

$course = getCourseBySlug($slug);

// Try real DB
try {
    $pdo = getDBConnection();
    // Real query would go here
} catch (Exception $e) { /* use placeholder */ }

if (!$course) {
    // Fallback generic course
    $course = getCourseBySlug('ml-ai-bootcamp');
    $course['title'] = ucwords(str_replace('-', ' ', $slug)) . ' Course';
    $course['slug'] = $slug;
}

$pageTitle = $course['title'];
$pageDescription = $course['description'] ?? '';
$enrollUrl = isLoggedIn() ? '#' : 'register.php?redirect=' . urlencode($_SERVER['REQUEST_URI']);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Course Hero -->
<section class="course-hero">
    <div class="container">
        <div class="row align-items-start g-5">
            <div class="col-lg-7">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0" style="font-size:.82rem;">
                        <li class="breadcrumb-item"><a href="index.php" class="text-muted">Home</a></li>
                        <li class="breadcrumb-item"><a href="courses.php?category=<?= urlencode($course['category_slug']) ?>" class="text-muted"><?= sanitize($course['category_name']) ?></a></li>
                        <li class="breadcrumb-item active text-white" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= sanitize($course['title']) ?></li>
                    </ol>
                </nav>

                <!-- Badges -->
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <?php if ($course['ai_enhanced']): ?>
                    <span class="badge-ai"><i class="fas fa-robot"></i> AI Enhanced</span>
                    <?php endif; ?>
                    <span class="badge bg-warning text-dark fw-semibold" style="font-size:.75rem;">Bestseller</span>
                    <span class="badge bg-light text-dark fw-semibold" style="font-size:.75rem;"><?= sanitize($course['level']) ?></span>
                </div>

                <h1 style="font-size:clamp(1.5rem,3.5vw,2.25rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:1rem;">
                    <?= sanitize($course['title']) ?>
                </h1>
                <p style="color:hsl(215 20% 65%);font-size:1rem;margin-bottom:1.25rem;">
                    <?= sanitize($course['description']) ?>
                </p>

                <!-- Rating row -->
                <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
                    <div class="d-flex align-items-center gap-1">
                        <span style="color:#f6ad55;font-weight:700;"><?= number_format($course['avg_rating'], 1) ?></span>
                        <span class="stars" style="color:#f6ad55;">
                            <?php for ($i = 1; $i <= 5; $i++) echo $i <= round($course['avg_rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                        </span>
                        <span style="color:hsl(215 20% 65%);font-size:.85rem;">(<?= number_format($course['review_count']) ?> ratings)</span>
                    </div>
                    <span style="color:hsl(215 20% 65%);font-size:.88rem;"><i class="fas fa-users me-1"></i><?= number_format($course['student_count']) ?> students</span>
                    <span style="color:hsl(215 20% 65%);font-size:.88rem;"><i class="fas fa-globe me-1"></i><?= sanitize($course['language']) ?></span>
                </div>

                <!-- Instructor -->
                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar-sm" style="background:linear-gradient(135deg,<?= sanitize($course['instructor_color']) ?>,<?= sanitize($course['instructor_color']) ?>99);width:34px;height:34px;font-size:.9rem;">
                        <?= sanitize($course['instructor_avatar']) ?>
                    </div>
                    <span style="color:hsl(215 20% 65%);font-size:.88rem;">Created by
                        <strong style="color:var(--primary-light);"><?= sanitize($course['instructor_name']) ?></strong>
                    </span>
                </div>

                <!-- Meta -->
                <div class="d-flex gap-3 mt-3 flex-wrap" style="font-size:.82rem;color:hsl(215 20% 65%);">
                    <span><i class="fas fa-sync-alt me-1"></i>Updated <?= sanitize($course['last_updated']) ?></span>
                    <span><i class="fas fa-clock me-1"></i><?= $course['duration_hours'] ?> total hours</span>
                    <span><i class="fas fa-play-circle me-1"></i><?= $course['lectures'] ?> lectures</span>
                </div>
            </div>

            <!-- ── Sticky Purchase Card ── -->
            <div class="col-lg-5">
                <div class="bg-white rounded-xl shadow-lg p-4 sticky-top" style="top:80px;">
                    <!-- Preview thumbnail -->
                    <div style="aspect-ratio:16/9;border-radius:var(--radius-md);background:linear-gradient(135deg,<?= sanitize($course['thumbnail_color']) ?>22,<?= sanitize($course['thumbnail_color']) ?>55);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;font-size:5rem;position:relative;">
                        <?= $course['thumb_icon'] ?>
                        <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
                            <a href="#" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                               style="width:56px;height:56px;font-size:1.1rem;box-shadow:0 4px 15px rgba(0,0,0,.2);">
                                <i class="fas fa-play ms-1" style="color:var(--primary);"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="font-size:2rem;font-weight:800;color:var(--foreground);">$<?= number_format($course['price'], 2) ?></span>
                        <span style="font-size:1rem;text-decoration:line-through;color:var(--muted-foreground);">$<?= number_format($course['original_price'], 2) ?></span>
                        <span class="badge bg-danger ms-1"><?= round((1 - $course['price']/$course['original_price'])*100) ?>% OFF</span>
                    </div>
                    <p class="text-danger" style="font-size:.82rem;"><i class="fas fa-fire me-1"></i><strong>2 days</strong> left at this price!</p>

                    <!-- Enroll CTA -->
                    <a href="<?= isLoggedIn() ? '#' : 'register.php' ?>" class="btn btn-primary w-100 py-3 mb-2" style="font-size:1rem;font-weight:700;">
                        <i class="fas fa-graduation-cap me-2"></i>Enroll Now
                    </a>
                    <a href="<?= isLoggedIn() ? '#' : 'register.php' ?>" class="btn btn-outline-secondary w-100 mb-3" style="font-size:.9rem;">
                        Try For Free
                    </a>
                    <p class="text-center text-muted mb-3" style="font-size:.78rem;">30-Day Money-Back Guarantee &nbsp;|&nbsp; Full Lifetime Access</p>

                    <!-- Includes -->
                    <div style="font-size:.85rem;color:var(--foreground);">
                        <div class="fw-semibold mb-2" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;color:var(--muted-foreground);">This course includes:</div>
                        <?php
                        $includes = [
                            ['icon'=>'fas fa-video','text'=>$course['duration_hours'].' hours on-demand video'],
                            ['icon'=>'fas fa-robot','text'=>'24/7 AI Tutor access','ai'=>true],
                            ['icon'=>'fas fa-file-code','text'=>'Downloadable source code'],
                            ['icon'=>'fas fa-tasks','text'=>'15 hands-on projects'],
                            ['icon'=>'fas fa-certificate','text'=>'Certificate of completion'],
                            ['icon'=>'fas fa-mobile-alt','text'=>'Access on mobile & desktop'],
                        ];
                        foreach ($includes as $inc):
                        ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="<?= $inc['icon'] ?>" style="width:16px;color:<?= isset($inc['ai']) ? 'var(--ai-color)' : 'var(--muted-foreground)' ?>;"></i>
                            <span><?= $inc['text'] ?></span>
                            <?php if (isset($inc['ai'])): ?><span class="badge-ai ms-1" style="font-size:.65rem;">AI</span><?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Share -->
                    <div class="d-flex gap-2 mt-3 pt-3 border-top justify-content-center">
                        <span class="text-muted" style="font-size:.82rem;">Share:</span>
                        <a href="#" style="color:var(--foreground);font-size:.9rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color:var(--foreground);font-size:.9rem;"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-secondary" style="font-size:.9rem;"><i class="fas fa-link"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Course Body -->
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7">

            <!-- What You'll Learn -->
            <div class="bg-white rounded-xl border p-4 mb-4">
                <h3 class="fw-800 mb-3" style="font-weight:800;font-size:1.15rem;">What You'll Learn</h3>
                <div class="row g-2">
                    <?php foreach ($course['what_you_learn'] as $item): ?>
                    <div class="col-sm-6">
                        <div class="d-flex gap-2">
                            <i class="fas fa-check-circle mt-1 flex-shrink-0" style="color:var(--ai-color);font-size:.9rem;"></i>
                            <span style="font-size:.88rem;color:var(--foreground);"><?= sanitize($item) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Skills -->
            <div class="mb-4">
                <div class="d-flex flex-wrap gap-1">
                    <?php foreach ($course['tags'] as $tag): ?>
                    <span class="skill-chip"><?= sanitize($tag) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-xl border p-4 mb-4">
                <h3 class="fw-800 mb-3" style="font-weight:800;font-size:1.15rem;">Requirements</h3>
                <ul class="mb-0" style="font-size:.9rem;color:var(--foreground);padding-left:1.25rem;">
                    <?php foreach ($course['requirements'] as $req): ?>
                    <li class="mb-1"><?= sanitize($req) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Curriculum -->
            <div class="bg-white rounded-xl border overflow-hidden mb-4">
                <div class="p-4 border-bottom">
                    <h3 class="fw-800 mb-1" style="font-weight:800;font-size:1.15rem;">Course Curriculum</h3>
                    <span class="text-muted" style="font-size:.85rem;"><?= $course['lectures'] ?> lectures • <?= $course['duration_hours'] ?> hours total</span>
                </div>

                <?php
                $iconMap = ['video'=>'fas fa-play-circle','quiz'=>'fas fa-clipboard-question','project'=>'fas fa-code'];
                $colorMap = ['video'=>'#6C63FF','quiz'=>'#FF9F43','project'=>'#4ECDC4'];
                foreach ($course['curriculum'] as $section):
                ?>
                <div class="accordion" id="curriculumAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-light fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#section-<?= sanitize(preg_replace('/\s+/', '-', $section['section'])) ?>">
                                <i class="fas fa-book-open me-2 text-primary"></i>
                                <?= sanitize($section['section']) ?>
                                <span class="ms-auto text-muted fw-normal" style="font-size:.82rem;">
                                    <?= count($section['lessons']) ?> lessons
                                </span>
                            </button>
                        </h2>
                        <div id="section-<?= sanitize(preg_replace('/\s+/', '-', $section['section'])) ?>" class="accordion-collapse collapse">
                            <div class="accordion-body p-0">
                                <?php foreach ($section['lessons'] as $lesson): ?>
                                <div class="curriculum-item d-flex align-items-center gap-3 px-4 py-3">
                                    <div class="curriculum-icon" style="background:<?= $colorMap[$lesson['type']] ?? '#6C63FF' ?>18;">
                                        <i class="<?= $iconMap[$lesson['type']] ?? 'fas fa-circle' ?>"
                                           style="color:<?= $colorMap[$lesson['type']] ?? '#6C63FF' ?>;font-size:.85rem;"></i>
                                    </div>
                                    <span class="flex-grow-1" style="font-size:.88rem;color:var(--foreground);">
                                        <?= sanitize($lesson['title']) ?>
                                        <?php if ($lesson['free']): ?>
                                        <span class="badge bg-success-subtle text-success ms-2" style="font-size:.7rem;">Free Preview</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="text-muted" style="font-size:.78rem;white-space:nowrap;"><?= sanitize($lesson['duration']) ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Instructor -->
            <div class="bg-white rounded-xl border p-4 mb-4">
                <h3 class="fw-800 mb-4" style="font-weight:800;font-size:1.15rem;">Your Instructor</h3>
                <div class="d-flex gap-4 align-items-start flex-wrap">
                    <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,<?= sanitize($course['instructor_color']) ?>,<?= sanitize($course['instructor_color']) ?>99);display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:700;color:#fff;flex-shrink:0;">
                        <?= sanitize($course['instructor_avatar']) ?>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-700" style="font-weight:700;"><?= sanitize($course['instructor_name']) ?></h5>
                        <p class="text-muted mb-2" style="font-size:.85rem;"><?= sanitize($course['instructor_title']) ?></p>
                        <div class="d-flex gap-3 flex-wrap mb-3" style="font-size:.82rem;color:var(--muted-foreground);">
                            <span><i class="fas fa-star me-1" style="color:#f6ad55;"></i><?= $course['instructor_rating'] ?> Rating</span>
                            <span><i class="fas fa-users me-1"></i><?= number_format($course['instructor_students']) ?> Students</span>
                            <span><i class="fas fa-play-circle me-1"></i><?= $course['instructor_courses'] ?> Courses</span>
                        </div>
                        <p style="font-size:.88rem;color:var(--foreground);margin-bottom:0;"><?= sanitize($course['instructor_bio']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Reviews -->
            <div>
                <h3 class="fw-800 mb-1" style="font-weight:800;font-size:1.15rem;">Student Reviews</h3>
                <div class="d-flex align-items-center gap-4 mb-4 flex-wrap">
                    <div class="text-center">
                        <div style="font-size:4rem;font-weight:800;color:#d69e2e;line-height:1;"><?= number_format($course['avg_rating'], 1) ?></div>
                        <div class="stars" style="color:#f6ad55;font-size:1.1rem;">
                            <?php for ($i=1;$i<=5;$i++) echo $i<=round($course['avg_rating'])?'<i class="fas fa-star"></i>':'<i class="far fa-star"></i>'; ?>
                        </div>
                        <div class="text-muted" style="font-size:.8rem;">Course Rating</div>
                    </div>
                    <div class="flex-grow-1">
                        <?php foreach ([5,4,3,2,1] as $star): $pct = $star===5?72:($star===4?21:($star===3?5:2)); ?>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <div class="progress flex-grow-1" style="height:8px;border-radius:4px;">
                                <div class="progress-bar" style="width:<?= $pct ?>%;background:var(--primary);"></div>
                            </div>
                            <span style="font-size:.78rem;color:var(--muted-foreground);white-space:nowrap;"><?= $star ?> <i class="fas fa-star" style="color:#f6ad55;font-size:.65rem;"></i></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php foreach ($course['reviews'] as $review): ?>
                <div class="d-flex gap-3 mb-4">
                    <div style="width:42px;height:42px;border-radius:50%;background:<?= sanitize($review['color']) ?>;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;flex-shrink:0;font-size:.9rem;">
                        <?= sanitize($review['avatar']) ?>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-semibold" style="font-size:.9rem;"><?= sanitize($review['name']) ?></span>
                            <span class="stars" style="color:#f6ad55;font-size:.75rem;">
                                <?php for ($i=1;$i<=5;$i++) echo $i<=$review['rating']?'<i class="fas fa-star"></i>':'<i class="far fa-star"></i>'; ?>
                            </span>
                            <span class="text-muted" style="font-size:.78rem;"><?= sanitize($review['date']) ?></span>
                        </div>
                        <p class="mb-0" style="font-size:.88rem;color:var(--foreground);"><?= sanitize($review['text']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Sidebar: AI Features -->
        <div class="col-lg-5 d-none d-lg-block">
            <div class="ai-tutor-widget mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:rgba(0,212,170,.15);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-robot" style="color:var(--ai-color);"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:.95rem;">AI Tutor — Always Available</div>
                        <div style="font-size:.75rem;color:var(--muted-foreground);">Powered by EduSphere AI</div>
                    </div>
                    <span class="badge ms-auto" style="background:var(--muted);color:var(--ai-color);font-size:.7rem;">LIVE</span>
                </div>
                <p style="font-size:.88rem;color:var(--muted-foreground);margin-bottom:1rem;">
                    Get instant answers, step-by-step explanations, and personalized hints — 24/7.
                </p>
                <div style="background:rgba(255,255,255,.05);border-radius:var(--radius-md);padding:.75rem 1rem;margin-bottom:.75rem;">
                    <div style="font-size:.78rem;color:hsl(215 20% 65%);margin-bottom:.3rem;">Example question</div>
                    <div style="font-size:.85rem;color:#ccd6f6;">"Can you explain backpropagation with a simple analogy?"</div>
                </div>
                <a href="<?= isLoggedIn() ? '#' : 'register.php' ?>" class="btn btn-ai w-100">
                    <i class="fas fa-commenting me-2"></i>Ask the AI Tutor
                </a>
            </div>

            <!-- Related courses placeholder -->
            <div class="bg-white rounded-xl border p-4">
                <h6 class="fw-700 mb-3" style="font-weight:700;">Students Also Bought</h6>
                <?php
                $related = [
                    ['icon'=>'🧠','title'=>'Deep Learning Foundations','price'=>79.99,'rating'=>4.9,'color'=>'#7c3aed'],
                    ['icon'=>'📊','title'=>'Data Science with Python','price'=>74.99,'rating'=>4.8,'color'=>'#FF6B6B'],
                    ['icon'=>'⚙️','title'=>'MLOps & Model Deployment','price'=>84.99,'rating'=>4.7,'color'=>'#2ecc71'],
                ];
                foreach ($related as $r):
                ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:48px;height:48px;border-radius:10px;background:<?= $r['color'] ?>22;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;"><?= $r['icon'] ?></div>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem;font-weight:600;color:var(--foreground);line-height:1.3;"><?= $r['title'] ?></div>
                        <div class="stars" style="color:#f6ad55;font-size:.7rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span style="color:var(--muted-foreground);"> <?= $r['rating'] ?></span>
                        </div>
                    </div>
                    <span style="font-size:.9rem;font-weight:700;color:var(--foreground);">$<?= $r['price'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
