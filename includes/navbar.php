<?php if (!isset($currentUser)) $currentUser = getCurrentUser(); ?>
<nav class="navbar navbar-expand-lg navbar-light sticky-top" id="mainNav">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
            <div class="brand-icon">
                <i class="fas fa-brain"></i>
            </div>
            <span class="brand-text"><?= SITE_NAME ?></span>
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <!-- Search Bar -->
            <form class="d-flex mx-auto search-form" action="<?= BASE_URL ?>/courses.php" method="GET">
                <div class="input-group">
                    <input class="form-control search-input" type="search" name="q"
                        placeholder="Search courses, topics, instructors..."
                        value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>"
                        aria-label="Search courses">
                    <button class="btn btn-search" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- Nav Links -->
            <ul class="navbar-nav ms-3 align-items-center gap-1">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Explore
                    </a>
                    <ul class="dropdown-menu dropdown-wide">
                        <li><h6 class="dropdown-header"><i class="fas fa-fire me-2 text-warning"></i>Trending</h6></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=ai-ml">AI & Machine Learning</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=web-dev">Web Development</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=data-science">Data Science</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-th-large me-2"></i>All Categories</h6></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=cybersecurity">Cybersecurity</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=cloud">Cloud Computing</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php?category=mobile">Mobile Development</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/courses.php">View All Courses</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/courses.php">Courses</a>
                </li>

                <?php if ($currentUser): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <div class="user-avatar-sm">
                                <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                            </div>
                            <span><?= sanitize(explode(' ', $currentUser['name'])[0]) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <div class="dropdown-item-text py-2">
                                    <div class="fw-semibold"><?= sanitize($currentUser['name']) ?></div>
                                    <small class="text-muted"><?= sanitize($currentUser['email']) ?></small>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard.php"><i class="fas fa-graduation-cap me-2"></i>My Learning</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard.php?tab=profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard.php?tab=settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/login.php">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm px-3" href="<?= BASE_URL ?>/register.php">
                            Sign Up Free
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Alert Messages -->
<?php if (isset($_SESSION['flash_message'])): ?>
<div class="alert alert-<?= sanitize($_SESSION['flash_type'] ?? 'info') ?> alert-dismissible fade show m-0 rounded-0" role="alert">
    <div class="container">
        <i class="fas fa-<?= $_SESSION['flash_type'] === 'success' ? 'check-circle' : 'info-circle' ?> me-2"></i>
        <?= sanitize($_SESSION['flash_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
endif;
?>
