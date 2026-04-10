<?php
require_once __DIR__ . '/config/db.php';

// Input sanitization
$search   = isset($_GET['q'])        ? trim(strip_tags($_GET['q']))        : '';
$category = isset($_GET['category']) ? trim(strip_tags($_GET['category'])) : 'all';
$sort     = isset($_GET['sort'])     ? trim(strip_tags($_GET['sort']))     : 'popular';
$level    = isset($_GET['level'])    ? trim(strip_tags($_GET['level']))    : 'all';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 12;

$pageTitle = 'Browse Courses';
$pageDescription = 'Explore 1,200+ AI-enhanced courses in web development, data science, machine learning, and more.';

// ── All placeholder courses (16 items for demo) ───────────
function getAllPlaceholderCourses(): array {
    return [
        ['id'=>1,'title'=>'Complete Machine Learning & AI Bootcamp','slug'=>'ml-ai-bootcamp','instructor_name'=>'Dr. Sarah Chen','category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning','level'=>'Beginner','thumbnail_color'=>'#6C63FF','thumb_icon'=>'🤖','price'=>89.99,'original_price'=>199.99,'avg_rating'=>4.8,'review_count'=>3241,'student_count'=>18420,'duration_hours'=>42,'ai_enhanced'=>1,'description'=>'Master machine learning from foundations to advanced neural networks.'],
        ['id'=>2,'title'=>'Full Stack Web Development with React & Node.js','slug'=>'fullstack-react-node','instructor_name'=>'Marcus Williams','category_slug'=>'web-dev','category_name'=>'Web Development','level'=>'Intermediate','thumbnail_color'=>'#4ECDC4','thumb_icon'=>'💻','price'=>79.99,'original_price'=>179.99,'avg_rating'=>4.7,'review_count'=>2891,'student_count'=>14230,'duration_hours'=>56,'ai_enhanced'=>1,'description'=>'Build production-ready full-stack applications with modern tools.'],
        ['id'=>3,'title'=>'Data Science with Python – From Zero to Hero','slug'=>'data-science-python','instructor_name'=>'Lisa Park','category_slug'=>'data-science','category_name'=>'Data Science','level'=>'Beginner','thumbnail_color'=>'#FF6B6B','thumb_icon'=>'📊','price'=>74.99,'original_price'=>149.99,'avg_rating'=>4.9,'review_count'=>4102,'student_count'=>22100,'duration_hours'=>38,'ai_enhanced'=>1,'description'=>'Go from absolute beginner to confident data scientist.'],
        ['id'=>4,'title'=>'Ethical Hacking & Cybersecurity Masterclass','slug'=>'cybersecurity-masterclass','instructor_name'=>'Alex Rodriguez','category_slug'=>'cybersecurity','category_name'=>'Cybersecurity','level'=>'Advanced','thumbnail_color'=>'#0f3460','thumb_icon'=>'🔐','price'=>94.99,'original_price'=>249.99,'avg_rating'=>4.6,'review_count'=>1876,'student_count'=>9870,'duration_hours'=>65,'ai_enhanced'=>0,'description'=>'Learn ethical hacking, penetration testing, and security defense.'],
        ['id'=>5,'title'=>'AWS Cloud Practitioner + Solutions Architect','slug'=>'aws-cloud','instructor_name'=>'James Okonkwo','category_slug'=>'cloud','category_name'=>'Cloud Computing','level'=>'Beginner','thumbnail_color'=>'#FF9F43','thumb_icon'=>'☁️','price'=>84.99,'original_price'=>199.99,'avg_rating'=>4.7,'review_count'=>2234,'student_count'=>12450,'duration_hours'=>31,'ai_enhanced'=>1,'description'=>'Prepare for AWS certifications with hands-on labs.'],
        ['id'=>6,'title'=>'iOS & Android App Dev with Flutter','slug'=>'flutter-mobile','instructor_name'=>'Emily Tanaka','category_slug'=>'mobile','category_name'=>'Mobile Dev','level'=>'Intermediate','thumbnail_color'=>'#00b4d8','thumb_icon'=>'📱','price'=>69.99,'original_price'=>159.99,'avg_rating'=>4.8,'review_count'=>1654,'student_count'=>8930,'duration_hours'=>44,'ai_enhanced'=>1,'description'=>'Build beautiful cross-platform apps with Flutter and Dart.'],
        ['id'=>7,'title'=>'Deep Learning with TensorFlow & PyTorch','slug'=>'deep-learning','instructor_name'=>'Dr. Sarah Chen','category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning','level'=>'Advanced','thumbnail_color'=>'#7c3aed','thumb_icon'=>'🧠','price'=>99.99,'original_price'=>229.99,'avg_rating'=>4.9,'review_count'=>3892,'student_count'=>20100,'duration_hours'=>52,'ai_enhanced'=>1,'description'=>'Build and deploy state-of-the-art deep learning models.'],
        ['id'=>8,'title'=>'UI/UX Design Masterclass – Figma to Code','slug'=>'uiux-figma','instructor_name'=>'Nina Patel','category_slug'=>'design','category_name'=>'Design','level'=>'Beginner','thumbnail_color'=>'#F72585','thumb_icon'=>'🎨','price'=>64.99,'original_price'=>139.99,'avg_rating'=>4.7,'review_count'=>2014,'student_count'=>11200,'duration_hours'=>28,'ai_enhanced'=>0,'description'=>'Design stunning interfaces and bring them to life with code.'],
        ['id'=>9,'title'=>'Docker, Kubernetes & DevOps Pipeline','slug'=>'docker-k8s','instructor_name'=>'Carlos Rivera','category_slug'=>'devops','category_name'=>'DevOps','level'=>'Intermediate','thumbnail_color'=>'#2ecc71','thumb_icon'=>'⚙️','price'=>79.99,'original_price'=>169.99,'avg_rating'=>4.7,'review_count'=>1523,'student_count'=>7800,'duration_hours'=>36,'ai_enhanced'=>1,'description'=>'Master modern DevOps practices with containers and orchestration.'],
        ['id'=>10,'title'=>'Advanced SQL & Database Design','slug'=>'advanced-sql','instructor_name'=>'Rachel Thompson','category_slug'=>'data-science','category_name'=>'Data Science','level'=>'Intermediate','thumbnail_color'=>'#e67e22','thumb_icon'=>'🗄️','price'=>54.99,'original_price'=>119.99,'avg_rating'=>4.6,'review_count'=>987,'student_count'=>5430,'duration_hours'=>22,'ai_enhanced'=>0,'description'=>'Master complex queries, optimization, and database architecture.'],
        ['id'=>11,'title'=>'Natural Language Processing with Transformers','slug'=>'nlp-transformers','instructor_name'=>'Dr. Wei Zhang','category_slug'=>'ai-ml','category_name'=>'AI & Machine Learning','level'=>'Advanced','thumbnail_color'=>'#8e44ad','thumb_icon'=>'💬','price'=>109.99,'original_price'=>249.99,'avg_rating'=>4.9,'review_count'=>2341,'student_count'=>11200,'duration_hours'=>48,'ai_enhanced'=>1,'description'=>'Build and fine-tune transformer models for real-world NLP tasks.'],
        ['id'=>12,'title'=>'React Native – Build Mobile Apps 2025','slug'=>'react-native','instructor_name'=>'Marcus Williams','category_slug'=>'mobile','category_name'=>'Mobile Dev','level'=>'Intermediate','thumbnail_color'=>'#3498db','thumb_icon'=>'📲','price'=>74.99,'original_price'=>159.99,'avg_rating'=>4.6,'review_count'=>1432,'student_count'=>7650,'duration_hours'=>40,'ai_enhanced'=>1,'description'=>'Create cross-platform mobile apps with React Native.'],
        ['id'=>13,'title'=>'Blockchain & Web3 Development','slug'=>'blockchain-web3','instructor_name'=>'David Chen','category_slug'=>'web-dev','category_name'=>'Web Development','level'=>'Advanced','thumbnail_color'=>'#f39c12','thumb_icon'=>'⛓️','price'=>89.99,'original_price'=>199.99,'avg_rating'=>4.5,'review_count'=>876,'student_count'=>4320,'duration_hours'=>35,'ai_enhanced'=>1,'description'=>'Build decentralized apps and smart contracts on Ethereum.'],
        ['id'=>14,'title'=>'Google Cloud Professional Architect','slug'=>'gcp-architect','instructor_name'=>'Natalie Singh','category_slug'=>'cloud','category_name'=>'Cloud Computing','level'=>'Advanced','thumbnail_color'=>'#1abc9c','thumb_icon'=>'🌐','price'=>94.99,'original_price'=>219.99,'avg_rating'=>4.7,'review_count'=>1102,'student_count'=>5670,'duration_hours'=>42,'ai_enhanced'=>0,'description'=>'Design scalable, reliable systems on Google Cloud Platform.'],
        ['id'=>15,'title'=>'Motion Graphics & Video Editing in Premiere & AE','slug'=>'motion-graphics','instructor_name'=>'Sofia Laurent','category_slug'=>'design','category_name'=>'Design','level'=>'Intermediate','thumbnail_color'=>'#e74c3c','thumb_icon'=>'🎬','price'=>69.99,'original_price'=>149.99,'avg_rating'=>4.8,'review_count'=>1789,'student_count'=>9100,'duration_hours'=>33,'ai_enhanced'=>0,'description'=>'Create stunning motion graphics and professional video edits.'],
        ['id'=>16,'title'=>'Zero to One: Startup Product Management','slug'=>'product-management','instructor_name'=>'Adam Foster','category_slug'=>'business','category_name'=>'Business','level'=>'Beginner','thumbnail_color'=>'#27ae60','thumb_icon'=>'📈','price'=>59.99,'original_price'=>129.99,'avg_rating'=>4.7,'review_count'=>2312,'student_count'=>13400,'duration_hours'=>20,'ai_enhanced'=>1,'description'=>'Learn how to build and launch products users love.'],
    ];
}

$allCourses = getAllPlaceholderCourses();

// Try real DB
try {
    $pdo  = getDBConnection();
    // (real query would go here)
} catch (Exception $e) { /* use placeholder */ }

// Filter
$filtered = array_filter($allCourses, function($c) use ($search, $category, $level) {
    if ($search && stripos($c['title'] . $c['instructor_name'], $search) === false) return false;
    if ($category !== 'all' && $c['category_slug'] !== $category) return false;
    if ($level !== 'all' && strtolower($c['level']) !== strtolower($level)) return false;
    return true;
});

// Sort
usort($filtered, function($a, $b) use ($sort) {
    return match($sort) {
        'newest'   => $b['id'] - $a['id'],
        'rating'   => $b['avg_rating'] <=> $a['avg_rating'],
        'price_lo' => $a['price'] <=> $b['price'],
        'price_hi' => $b['price'] <=> $a['price'],
        default    => $b['student_count'] - $a['student_count'],
    };
});

$totalCourses = count($filtered);
$totalPages   = max(1, ceil($totalCourses / $perPage));
$page         = min($page, $totalPages);
$courses      = array_slice(array_values($filtered), ($page - 1) * $perPage, $perPage);

$allCategories = [
    ['slug'=>'all','name'=>'All','icon'=>'✨'],
    ['slug'=>'ai-ml','name'=>'AI & ML','icon'=>'🤖'],
    ['slug'=>'web-dev','name'=>'Web Dev','icon'=>'💻'],
    ['slug'=>'data-science','name'=>'Data Science','icon'=>'📊'],
    ['slug'=>'cybersecurity','name'=>'Security','icon'=>'🔐'],
    ['slug'=>'cloud','name'=>'Cloud','icon'=>'☁️'],
    ['slug'=>'mobile','name'=>'Mobile','icon'=>'📱'],
    ['slug'=>'devops','name'=>'DevOps','icon'=>'⚙️'],
    ['slug'=>'design','name'=>'Design','icon'=>'🎨'],
    ['slug'=>'business','name'=>'Business','icon'=>'📈'],
];

function buildQuery(array $override = []): string {
    global $search, $category, $sort, $level, $page;
    $params = array_merge(['q'=>$search,'category'=>$category,'sort'=>$sort,'level'=>$level,'page'=>$page], $override);
    return '?' . http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== 'all' && $v !== 1));
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<div style="background:var(--muted);border-bottom:1px solid var(--border);padding:2.5rem 0 2rem;">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size:.82rem;">
                <li class="breadcrumb-item"><a href="index.php" style="color:var(--muted-foreground);">Home</a></li>
                <li class="breadcrumb-item active" style="color:var(--foreground);">Courses</li>
            </ol>
        </nav>
        <h1 class="fw-800 mb-1" style="font-size:1.75rem;font-weight:800;color:var(--foreground);">
            <?php if ($search): ?>
                Search: "<?= sanitize($search) ?>"
            <?php elseif ($category !== 'all'): ?>
                <?= sanitize(ucwords(str_replace('-', ' ', $category))) ?> Courses
            <?php else: ?>
                All Courses
            <?php endif; ?>
        </h1>
        <p class="text-muted mb-0"><?= number_format($totalCourses) ?> courses found</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- ── Sidebar Filters ── -->
        <div class="col-lg-3">
            <div class="bg-white rounded-xl border p-3 sticky-top" style="top:80px;">
                <h6 class="fw-700 mb-3" style="font-weight:700;">Filters</h6>

                <!-- Category -->
                <div class="mb-4">
                    <div class="text-muted fw-semibold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;">Category</div>
                    <?php foreach ($allCategories as $cat): ?>
                    <a href="courses.php<?= buildQuery(['category'=>$cat['slug'],'page'=>1]) ?>"
                       class="d-flex align-items-center justify-content-between py-1 px-2 rounded text-decoration-none mb-1
                              <?= $category === $cat['slug'] ? 'bg-primary text-white' : 'text-secondary' ?>"
                       style="font-size:.88rem;transition:all .2s;<?= $category !== $cat['slug'] ? '' : '' ?>">
                        <span><?= $cat['icon'] ?> <?= sanitize($cat['name']) ?></span>
                        <?php if ($category === $cat['slug']): ?><i class="fas fa-check" style="font-size:.7rem;"></i><?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Level -->
                <div class="mb-4">
                    <div class="text-muted fw-semibold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;">Level</div>
                    <?php foreach (['all'=>'All Levels','beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced'] as $val => $label): ?>
                    <a href="courses.php<?= buildQuery(['level'=>$val,'page'=>1]) ?>"
                       class="d-flex align-items-center py-1 px-2 rounded text-decoration-none mb-1
                              <?= $level === $val ? 'bg-primary text-white' : 'text-secondary' ?>"
                       style="font-size:.88rem;">
                        <?= $label ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- AI Feature only -->
                <div class="mb-2">
                    <div class="text-muted fw-semibold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;">Features</div>
                    <label class="d-flex align-items-center gap-2 cursor-pointer" style="font-size:.88rem;color:var(--foreground);">
                        <input type="checkbox" class="form-check-input m-0">
                        <span><i class="fas fa-robot me-1" style="color:var(--ai-color);"></i>AI Enhanced</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- ── Course Grid ── -->
        <div class="col-lg-9">
            <!-- Sort Bar -->
            <div class="d-flex align-items-center justify-content-between gap-3 mb-4 flex-wrap">
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach ($allCategories as $cat): ?>
                    <a href="courses.php<?= buildQuery(['category'=>$cat['slug'],'page'=>1]) ?>"
                       class="category-pill <?= $category === $cat['slug'] ? 'active' : '' ?>"
                       style="padding:.3rem .85rem;font-size:.78rem;">
                        <?= $cat['icon'] ?> <?= sanitize($cat['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <label class="text-muted" style="font-size:.85rem;white-space:nowrap;">Sort by:</label>
                    <select class="form-select form-select-sm" style="width:auto;"
                            onchange="window.location='courses.php<?= buildQuery(['sort'=>'']) ?>'+this.value">
                        <option value="popular" <?= $sort==='popular'?'selected':'' ?>>Most Popular</option>
                        <option value="newest"  <?= $sort==='newest'?'selected':'' ?>>Newest</option>
                        <option value="rating"  <?= $sort==='rating'?'selected':'' ?>>Highest Rated</option>
                        <option value="price_lo"<?= $sort==='price_lo'?'selected':'' ?>>Price: Low to High</option>
                        <option value="price_hi"<?= $sort==='price_hi'?'selected':'' ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <?php if (empty($courses)): ?>
            <div class="text-center py-5">
                <div style="font-size:4rem;margin-bottom:1rem;">🔍</div>
                <h4 class="fw-700">No courses found</h4>
                <p class="text-muted">Try adjusting your search or filters.</p>
                <a href="courses.php" class="btn btn-primary">Clear Filters</a>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($courses as $course): ?>
                <div class="col-sm-6 col-xl-4 course-item" data-category="<?= sanitize($course['category_slug']) ?>">
                    <div class="course-card" onclick="window.location='course-detail.php?slug=<?= urlencode($course['slug']) ?>'">
                        <div class="course-card-thumb">
                            <div class="thumb-placeholder" style="background:linear-gradient(135deg,<?= sanitize($course['thumbnail_color']) ?>22,<?= sanitize($course['thumbnail_color']) ?>44);">
                                <span style="font-size:3rem;"><?= $course['thumb_icon'] ?></span>
                            </div>
                            <div class="course-badge">
                                <?php if ($course['ai_enhanced']): ?>
                                <span class="badge-ai"><i class="fas fa-robot"></i> AI</span>
                                <?php endif; ?>
                                <span class="badge-level"><?= sanitize($course['level']) ?></span>
                            </div>
                            <div class="course-card-overlay">
                                <a href="course-detail.php?slug=<?= urlencode($course['slug']) ?>"
                                   class="btn btn-light btn-sm px-3" onclick="event.stopPropagation()">
                                    <i class="fas fa-eye me-2"></i>Preview
                                </a>
                            </div>
                        </div>
                        <div class="course-card-body">
                            <div class="course-category"><?= sanitize($course['category_name']) ?></div>
                            <h3 class="course-title"><?= sanitize($course['title']) ?></h3>
                            <p class="course-instructor"><i class="fas fa-user-tie me-1"></i><?= sanitize($course['instructor_name']) ?></p>
                            <div class="course-rating">
                                <span class="rating-score"><?= number_format($course['avg_rating'], 1) ?></span>
                                <span class="stars">
                                    <?php for ($s = 1; $s <= 5; $s++) echo $s <= round($course['avg_rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                </span>
                                <span class="rating-count">(<?= number_format($course['review_count']) ?>)</span>
                            </div>
                            <div class="course-meta">
                                <span><i class="fas fa-users me-1"></i><?= number_format($course['student_count']) ?></span>
                                <span><i class="fas fa-clock me-1"></i><?= $course['duration_hours'] ?>h</span>
                            </div>
                        </div>
                        <div class="course-card-footer">
                            <div>
                                <span class="course-price-original">$<?= number_format($course['original_price'], 2) ?></span>
                                <span class="course-price">$<?= number_format($course['price'], 2) ?></span>
                            </div>
                            <a href="course-detail.php?slug=<?= urlencode($course['slug']) ?>"
                               class="btn btn-primary btn-sm" onclick="event.stopPropagation()">Enroll</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5 d-flex justify-content-center" aria-label="Page navigation">
                <ul class="pagination gap-1">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link rounded" href="courses.php<?= buildQuery(['page'=>$page-1]) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link rounded" href="courses.php<?= buildQuery(['page'=>$p]) ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link rounded" href="courses.php<?= buildQuery(['page'=>$page+1]) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
