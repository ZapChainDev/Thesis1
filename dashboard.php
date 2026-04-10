<?php
require_once __DIR__ . '/config/db.php';

// Frontend-only: auto-set demo session so dashboard is
// always visible without going through login first.
if (!isLoggedIn()) {
    $_SESSION['demo_logged_in'] = true;
}
$currentUser = getCurrentUser();
$pageTitle = 'Dashboard';

// Placeholder learning data
$myCoursesData = [
    ['id'=>1,'title'=>'Complete Machine Learning & AI Bootcamp','icon'=>'🤖','color'=>'#6C63FF','progress'=>72,'last_lesson'=>'Deep Learning with PyTorch','slug'=>'ml-ai-bootcamp','total_hours'=>42,'completed_hours'=>30],
    ['id'=>2,'title'=>'Full Stack Web Development','icon'=>'💻','color'=>'#4ECDC4','progress'=>45,'last_lesson'=>'Building REST APIs with Node','slug'=>'fullstack-react-node','total_hours'=>56,'completed_hours'=>25],
    ['id'=>3,'title'=>'Data Science with Python','icon'=>'📊','color'=>'#FF6B6B','progress'=>15,'last_lesson'=>'Pandas DataFrames','slug'=>'data-science-python','total_hours'=>38,'completed_hours'=>6],
];

$achievements = [
    ['icon'=>'🏆','title'=>'First Certificate','desc'=>'Completed your first course','earned'=>true],
    ['icon'=>'🔥','title'=>'7-Day Streak','desc'=>'Learned 7 days in a row','earned'=>true],
    ['icon'=>'⚡','title'=>'Fast Learner','desc'=>'Finished a module in record time','earned'=>true],
    ['icon'=>'🤖','title'=>'AI Explorer','desc'=>'Used AI Tutor 50+ times','earned'=>false],
    ['icon'=>'🎓','title'=>'3 Courses Done','desc'=>'Complete 3 courses','earned'=>false],
    ['icon'=>'🌟','title'=>'Top 10%','desc'=>'Ranked in top 10% of learners','earned'=>false],
];

$aiSuggestions = [
    ['icon'=>'🧠','title'=>'Natural Language Processing','reason'=>'Based on your ML progress','color'=>'#8e44ad','price'=>109.99],
    ['icon'=>'⚙️','title'=>'MLOps & Model Deployment','reason'=>'Next step after ML Bootcamp','color'=>'#2ecc71','price'=>84.99],
    ['icon'=>'📈','title'=>'Advanced Statistics for ML','reason'=>'Fill your knowledge gaps','color'=>'#e67e22','price'=>59.99],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="dashboard-layout">
    <!-- ── Sidebar ── -->
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
            </div>
            <div class="sidebar-name"><?= sanitize($currentUser['name']) ?></div>
            <div class="sidebar-role"><i class="fas fa-graduation-cap me-1"></i>Student</div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Learning</div>
            <button class="sidebar-nav-item" data-tab="overview">
                <i class="fas fa-tachometer-alt"></i> Overview
            </button>
            <button class="sidebar-nav-item" data-tab="my-courses">
                <i class="fas fa-play-circle"></i> My Courses
            </button>
            <button class="sidebar-nav-item" data-tab="ai-tutor">
                <i class="fas fa-robot"></i> AI Tutor
                <span class="badge ms-auto" style="background:var(--muted);color:var(--ai-color);font-size:.65rem;">NEW</span>
            </button>
            <button class="sidebar-nav-item" data-tab="paths">
                <i class="fas fa-route"></i> Learning Paths
            </button>
            <button class="sidebar-nav-item" data-tab="achievements">
                <i class="fas fa-trophy"></i> Achievements
            </button>

            <div class="sidebar-section-label mt-2">Account</div>
            <button class="sidebar-nav-item" data-tab="profile">
                <i class="fas fa-user"></i> Profile
            </button>
            <button class="sidebar-nav-item" data-tab="settings">
                <i class="fas fa-cog"></i> Settings
            </button>
            <a href="auth/logout.php" class="sidebar-nav-item text-danger text-decoration-none" style="color:#e53e3e !important;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- ── Main Content ── -->
    <main class="dashboard-main">

        <!-- ══ OVERVIEW ══════════════════════════════════════ -->
        <div class="tab-content-section" data-tab="overview">
            <!-- Welcome Banner -->
            <div class="dash-welcome mb-4">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                    <div>
                        <h2 style="font-weight:800;font-size:1.5rem;margin-bottom:.35rem;">
                            Good afternoon, <?= sanitize(explode(' ', $currentUser['name'])[0]) ?>! 👋
                        </h2>
                        <p style="color:hsl(215 20% 65%);margin:0;font-size:.92rem;">
                            You're on a <strong style="color:#FFBE0B;">3-day learning streak</strong>. Keep it up!
                        </p>
                    </div>
                    <a href="courses.php" class="btn btn-light btn-sm px-3" style="color:var(--primary);font-weight:600;">
                        <i class="fas fa-plus me-1"></i>Browse Courses
                    </a>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-3 mb-4">
                <?php
                $stats = [
                    ['icon'=>'fas fa-play-circle','bg'=>'var(--muted)','color'=>'var(--primary)','value'=>'3','label'=>'Courses Enrolled'],
                    ['icon'=>'fas fa-check-circle','bg'=>'var(--muted)','color'=>'var(--ai-color)','value'=>'1','label'=>'Completed'],
                    ['icon'=>'fas fa-clock','bg'=>'var(--muted)','color'=>'#d69e2e','value'=>'61h','label'=>'Hours Learned'],
                    ['icon'=>'fas fa-certificate','bg'=>'var(--muted)','color'=>'#e53e3e','value'=>'1','label'=>'Certificates'],
                ];
                foreach ($stats as $s):
                ?>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background:<?= $s['bg'] ?>;">
                            <i class="<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i>
                        </div>
                        <div class="stat-card-value"><?= $s['value'] ?></div>
                        <div class="stat-card-label"><?= $s['label'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Continue Learning -->
            <div class="bg-white rounded-xl border p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-700 mb-0" style="font-weight:700;">Continue Learning</h5>
                    <button class="sidebar-nav-item px-0 py-0 text-primary fw-semibold" data-tab="my-courses" style="font-size:.85rem;">View all</button>
                </div>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($myCoursesData as $c): ?>
                    <a href="course-detail.php?slug=<?= urlencode($c['slug']) ?>" class="course-progress-card">
                        <div class="progress-thumb" style="background:<?= sanitize($c['color']) ?>18;">
                            <span style="font-size:1.5rem;"><?= $c['icon'] ?></span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate mb-1" style="font-size:.88rem;"><?= sanitize($c['title']) ?></div>
                            <div class="text-muted mb-2" style="font-size:.78rem;">Last: <?= sanitize($c['last_lesson']) ?></div>
                            <div class="progress-bar-custom">
                                <div class="progress-bar-fill" style="width:<?= $c['progress'] ?>%"></div>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div style="font-size:.9rem;font-weight:700;color:var(--primary);"><?= $c['progress'] ?>%</div>
                            <div style="font-size:.72rem;color:var(--muted-foreground);"><?= $c['completed_hours'] ?>/<?= $c['total_hours'] ?>h</div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- AI Recommendations -->
            <div class="bg-white rounded-xl border p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="font-size:1rem;">🤖</span>
                    <h5 class="fw-700 mb-0" style="font-weight:700;">AI Recommendations for You</h5>
                    <span class="badge ms-1" style="background:var(--muted);color:var(--ai-color);font-size:.7rem;">Personalized</span>
                </div>
                <div class="row g-3">
                    <?php foreach ($aiSuggestions as $s): ?>
                    <div class="col-md-4">
                        <div class="card-hover border rounded-xl p-3">
                            <div style="width:44px;height:44px;border-radius:10px;background:<?= $s['color'] ?>18;display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin-bottom:.75rem;">
                                <?= $s['icon'] ?>
                            </div>
                            <div class="fw-semibold mb-1" style="font-size:.88rem;color:var(--foreground);"><?= sanitize($s['title']) ?></div>
                            <div class="text-muted mb-2" style="font-size:.78rem;"><?= sanitize($s['reason']) ?></div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-700" style="color:var(--foreground);">$<?= $s['price'] ?></span>
                                <a href="courses.php" class="btn btn-primary btn-sm" style="font-size:.78rem;padding:.25rem .65rem;">Enroll</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Achievements preview -->
            <div class="bg-white rounded-xl border p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-700 mb-0" style="font-weight:700;">Achievements</h5>
                    <span class="text-muted" style="font-size:.82rem;">3 / 6 earned</span>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <?php foreach ($achievements as $a): ?>
                    <div class="text-center" style="width:80px;">
                        <div style="width:56px;height:56px;border-radius:50%;background:<?= $a['earned'] ? 'var(--primary)' : 'var(--muted)' ?>;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:0 auto .5rem;filter:<?= $a['earned'] ? 'none' : 'grayscale(1)' ?>;opacity:<?= $a['earned'] ? '1' : '.4' ?>;">
                            <?= $a['icon'] ?>
                        </div>
                        <div style="font-size:.7rem;color:var(--muted-foreground);font-weight:600;line-height:1.2;"><?= sanitize($a['title']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ══ MY COURSES ════════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="my-courses">
            <h4 class="fw-800 mb-4" style="font-weight:800;">My Courses</h4>
            <div class="row g-4">
                <?php foreach ($myCoursesData as $c): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="bg-white rounded-xl border overflow-hidden card-hover">
                        <div style="aspect-ratio:16/9;background:linear-gradient(135deg,<?= sanitize($c['color']) ?>22,<?= sanitize($c['color']) ?>44);display:flex;align-items:center;justify-content:center;font-size:4rem;position:relative;">
                            <?= $c['icon'] ?>
                            <div style="position:absolute;bottom:0;left:0;right:0;height:4px;background:#e2e8f0;">
                                <div style="height:100%;width:<?= $c['progress'] ?>%;background:linear-gradient(90deg,<?= sanitize($c['color']) ?>,var(--accent));"></div>
                            </div>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-700 mb-1" style="font-weight:700;"><?= sanitize($c['title']) ?></h6>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted" style="font-size:.8rem;"><?= $c['completed_hours'] ?>/<?= $c['total_hours'] ?>h</span>
                                <span class="fw-700" style="font-size:.9rem;color:var(--primary);"><?= $c['progress'] ?>%</span>
                            </div>
                            <a href="course-detail.php?slug=<?= urlencode($c['slug']) ?>" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-play me-2"></i>Continue
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <!-- Add more courses CTA -->
                <div class="col-md-6 col-xl-4">
                        <a href="courses.php" class="d-flex flex-column align-items-center justify-content-center text-decoration-none bg-white rounded-xl border card-hover p-4 text-center" style="aspect-ratio:auto;min-height:240px;border-style:dashed !important;">
                        <div style="width:56px;height:56px;border-radius:50%;background:var(--muted);display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin-bottom:1rem;">
                            <i class="fas fa-plus" style="color:var(--primary);"></i>
                        </div>
                        <div class="fw-semibold" style="color:var(--primary);">Browse More Courses</div>
                        <div class="text-muted mt-1" style="font-size:.82rem;">1,200+ courses available</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- ══ AI TUTOR ══════════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="ai-tutor">
            <h4 class="fw-800 mb-4" style="font-weight:800;">AI Tutor</h4>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div style="background:linear-gradient(135deg,#0f0f1a,#16213e);border:1px solid rgba(0,212,170,.2);border-radius:var(--radius-lg);overflow:hidden;height:500px;display:flex;flex-direction:column;">
                        <!-- Chat header -->
                        <div style="padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:.75rem;">
                            <div style="width:36px;height:36px;border-radius:50%;background:rgba(0,212,170,.15);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-robot" style="color:var(--ai-color);"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:#fff;font-size:.9rem;">EduSphere AI Tutor</div>
                                <div style="font-size:.72rem;color:var(--ai-color);">● Online — Ready to help</div>
                            </div>
                        </div>

                        <!-- Messages area -->
                        <div id="chatMessages" style="flex:1;overflow-y:auto;padding:1.25rem;display:flex;flex-direction:column;gap:.75rem;">
                            <div style="display:flex;gap:.75rem;align-items:flex-start;">
                                <div style="width:32px;height:32px;border-radius:50%;background:rgba(0,212,170,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-robot" style="color:var(--ai-color);font-size:.75rem;"></i>
                                </div>
                                <div style="background:rgba(255,255,255,.06);border-radius:0 var(--radius-md) var(--radius-md) var(--radius-md);padding:.75rem 1rem;max-width:80%;">
                                    <p style="color:#ccd6f6;font-size:.88rem;margin:0;line-height:1.6;">
                                        Hi <?= sanitize(explode(' ', $currentUser['name'])[0]) ?>! 👋 I'm your AI tutor. I have full context of all your enrolled courses.
                                        Ask me anything — from concept explanations to code debugging and exam prep!
                                    </p>
                                </div>
                            </div>
                            <!-- Quick suggestion chips -->
                            <div style="display:flex;flex-wrap:wrap;gap:.5rem;padding-left:44px;">
                                <?php foreach (['Explain backpropagation','Debug my Python code','Quiz me on ML basics','Suggest what to study next'] as $q): ?>
                                <button onclick="document.getElementById('chatInput').value='<?= htmlspecialchars($q, ENT_QUOTES) ?>'" style="background:rgba(108,99,255,.15);border:1px solid rgba(108,99,255,.3);border-radius:50px;padding:.25rem .75rem;color:#a78bfa;font-size:.78rem;cursor:pointer;transition:all .2s;">
                                    <?= $q ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Input -->
                        <div style="padding:1rem;border-top:1px solid rgba(255,255,255,.08);">
                            <div class="input-group">
                                <input type="text" id="chatInput" class="form-control"
                                       placeholder="Ask anything about your courses..."
                                       style="border-color:rgba(255,255,255,.12);">
                                <button class="btn btn-ai px-3" onclick="sendAIMessage()">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                            <div class="text-center mt-2" style="font-size:.72rem;color:var(--muted-foreground);">
                                <i class="fas fa-shield-alt me-1"></i>AI responses are for learning purposes. Always verify critical information.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-white rounded-xl border p-4 mb-3">
                        <h6 class="fw-700 mb-3" style="font-weight:700;">AI Tutor Capabilities</h6>
                        <?php foreach ([['fas fa-lightbulb','#FFBE0B','Concept Explanations','Clear, simple explanations with analogies'],['fas fa-code','#4ECDC4','Code Review','Paste your code for instant feedback'],['fas fa-clipboard-question','#6C63FF','Practice Quizzes','Generate custom quizzes on any topic'],['fas fa-route','#00D4AA','Study Plans','Get a personalized daily study schedule']] as $f): ?>
                        <div class="d-flex gap-3 mb-3">
                            <div style="width:36px;height:36px;border-radius:8px;background:<?= $f[1] ?>18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="<?= $f[0] ?>" style="color:<?= $f[1] ?>;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:.85rem;"><?= $f[2] ?></div>
                                <div class="text-muted" style="font-size:.78rem;"><?= $f[3] ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="bg-white rounded-xl border p-4">
                        <h6 class="fw-700 mb-2" style="font-weight:700;">Context: Your Courses</h6>
                        <?php foreach ($myCoursesData as $c): ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span style="font-size:1rem;"><?= $c['icon'] ?></span>
                            <span style="font-size:.82rem;color:var(--foreground);" class="text-truncate"><?= sanitize($c['title']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ LEARNING PATHS ════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="paths">
            <h4 class="fw-800 mb-4" style="font-weight:800;">AI Learning Paths</h4>
            <div class="row g-4">
                <?php
                $paths = [
                    ['icon'=>'🤖','title'=>'ML Engineer','color'=>'#6C63FF','courses'=>5,'weeks'=>16,'progress'=>40],
                    ['icon'=>'🌐','title'=>'Full Stack Developer','color'=>'#4ECDC4','courses'=>6,'weeks'=>20,'progress'=>25],
                    ['icon'=>'📊','title'=>'Data Scientist','color'=>'#FF6B6B','courses'=>4,'weeks'=>12,'progress'=>0],
                    ['icon'=>'🔐','title'=>'Cybersecurity Specialist','color'=>'#0f3460','courses'=>5,'weeks'=>18,'progress'=>0],
                ];
                foreach ($paths as $p):
                ?>
                <div class="col-md-6">
                    <div class="bg-white rounded-xl border p-4 card-hover">
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <div style="width:56px;height:56px;border-radius:var(--radius-md);background:<?= $p['color'] ?>18;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;"><?= $p['icon'] ?></div>
                            <div>
                                <h5 class="fw-700 mb-1" style="font-weight:700;"><?= sanitize($p['title']) ?> Path</h5>
                                <div class="text-muted" style="font-size:.82rem;"><?= $p['courses'] ?> courses · <?= $p['weeks'] ?> weeks · AI-curated</div>
                            </div>
                        </div>
                        <div class="progress-bar-custom mb-2">
                            <div class="progress-bar-fill" style="width:<?= $p['progress'] ?>%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted" style="font-size:.8rem;"><?= $p['progress'] ?>% complete</span>
                            <a href="courses.php" class="btn <?= $p['progress'] > 0 ? 'btn-primary' : 'btn-outline-primary' ?> btn-sm">
                                <?= $p['progress'] > 0 ? 'Continue' : 'Start Path' ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ══ ACHIEVEMENTS ══════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="achievements">
            <h4 class="fw-800 mb-4" style="font-weight:800;">Your Achievements</h4>
            <div class="row g-3">
                <?php foreach ($achievements as $a): ?>
                <div class="col-sm-6 col-md-4">
                    <div class="bg-white rounded-xl border p-4 d-flex gap-3 align-items-center <?= $a['earned'] ? 'card-hover' : '' ?>"
                         style="<?= !$a['earned'] ? 'opacity:.5;' : '' ?>">
                        <div style="width:56px;height:56px;border-radius:50%;background:<?= $a['earned'] ? 'var(--primary)' : 'var(--muted)' ?>;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">
                            <?= $a['icon'] ?>
                        </div>
                        <div>
                            <div class="fw-700" style="font-weight:700;font-size:.92rem;"><?= sanitize($a['title']) ?></div>
                            <div class="text-muted" style="font-size:.8rem;"><?= sanitize($a['desc']) ?></div>
                            <?php if ($a['earned']): ?>
                            <span class="badge bg-success-subtle text-success mt-1" style="font-size:.7rem;">Earned</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ══ PROFILE ═══════════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="profile">
            <h4 class="fw-800 mb-4" style="font-weight:800;">Your Profile</h4>
            <div class="bg-white rounded-xl border p-4" style="max-width:600px;">
                <div class="text-center mb-4">
                        <div style="width:56px;height:56px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:var(--primary-foreground);margin:0 auto 1rem;">
                        <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-700" style="font-weight:700;"><?= sanitize($currentUser['name']) ?></h5>
                    <p class="text-muted" style="font-size:.88rem;"><?= sanitize($currentUser['email']) ?></p>
                </div>
                <form>
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label text-dark">Full Name</label>
                            <input type="text" class="form-control bg-white text-dark border" value="<?= sanitize($currentUser['name']) ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label text-dark">Email</label>
                            <input type="email" class="form-control bg-white text-dark border" value="<?= sanitize($currentUser['email']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-dark">Bio</label>
                            <textarea class="form-control bg-white text-dark border" rows="3" placeholder="Tell us about yourself..."></textarea>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary mt-3" onclick="showToast('Profile updated!','success')">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- ══ SETTINGS ══════════════════════════════════════ -->
        <div class="tab-content-section d-none" data-tab="settings">
            <h4 class="fw-800 mb-4" style="font-weight:800;">Settings</h4>
            <div class="bg-white rounded-xl border p-4" style="max-width:600px;">
                <h6 class="fw-700 mb-3 text-uppercase text-muted" style="font-size:.78rem;letter-spacing:.8px;">Notifications</h6>
                <?php foreach (['Course reminders','New course recommendations','Achievement unlocked','Weekly progress report'] as $n): ?>
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <span style="font-size:.9rem;color:var(--foreground);"><?= $n ?></span>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" checked>
                    </div>
                </div>
                <?php endforeach; ?>

                <h6 class="fw-700 mb-3 mt-4 text-uppercase text-muted" style="font-size:.78rem;letter-spacing:.8px;">AI Features</h6>
                <?php foreach (['AI personalized recommendations','AI learning path suggestions','AI difficulty adaptation'] as $f): ?>
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <span style="font-size:.9rem;color:var(--foreground);"><?= $f ?></span>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" checked>
                    </div>
                </div>
                <?php endforeach; ?>

                <button type="button" class="btn btn-primary mt-4" onclick="showToast('Settings saved!','success')">
                    Save Settings
                </button>
            </div>
        </div>

    </main>
</div>

<script>
function sendAIMessage() {
    const input = document.getElementById('chatInput');
    const messages = document.getElementById('chatMessages');
    const text = input.value.trim();
    if (!text) return;

    // User message
    messages.innerHTML += `
        <div style="display:flex;gap:.75rem;align-items:flex-start;flex-direction:row-reverse;">
            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;color:#fff;font-size:.75rem;">
                ${<?= json_encode(strtoupper(substr($currentUser['name'], 0, 1))) ?>}
            </div>
            <div style="background:rgba(108,99,255,.2);border-radius:var(--radius-md) 0 var(--radius-md) var(--radius-md);padding:.75rem 1rem;max-width:80%;">
                <p style="color:#ccd6f6;font-size:.88rem;margin:0;">${text.replace(/</g,'&lt;').replace(/>/g,'&gt;')}</p>
            </div>
        </div>`;
    input.value = '';
    messages.scrollTop = messages.scrollHeight;

    // Simulated AI response after short delay
    setTimeout(() => {
        const responses = [
            "Great question! Let me break that down for you with a simple analogy...",
            "Based on your current progress in the ML Bootcamp, here's what I'd suggest...",
            "I can see you're working through the neural networks section. Here's a clear explanation...",
            "That's a common point of confusion. Let me clarify with an example from your course materials...",
        ];
        const response = responses[Math.floor(Math.random() * responses.length)];
        messages.innerHTML += `
            <div style="display:flex;gap:.75rem;align-items:flex-start;">
                <div style="width:32px;height:32px;border-radius:50%;background:rgba(0,212,170,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-robot" style="color:var(--ai-color);font-size:.75rem;"></i>
                </div>
                <div style="background:rgba(255,255,255,.06);border-radius:0 var(--radius-md) var(--radius-md) var(--radius-md);padding:.75rem 1rem;max-width:80%;">
                    <p style="color:#ccd6f6;font-size:.88rem;margin:0;line-height:1.6;">${response}</p>
                    <small style="color:var(--ai-color);font-size:.7rem;margin-top:.4rem;display:block;">EduSphere AI — just now</small>
                </div>
            </div>`;
        messages.scrollTop = messages.scrollHeight;
    }, 1000);
}

document.getElementById('chatInput')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') sendAIMessage();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
