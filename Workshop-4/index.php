<?php

require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $filterId = filter_var($filter, FILTER_VALIDATE_INT);
    if ($filterId !== false && $filterId >= 1) {
        $where[] = 'm.category_id = :filter';
        $params['filter'] = $filterId;
    } else {
        $where[] = '1 = 0';
    }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM resources m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
foreach ($params as $key => $value) {
    $count->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$count->execute();

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.resource_id, m.title, m.resource_url, m.category_id, m.ResourceImage'
    . $fromSql . $whereSql
    . ' ORDER BY m.resource_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll();

$catStmt = $pdo->prepare('SELECT DISTINCT category_id FROM resources ORDER BY category_id ASC');
$catStmt->execute();
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/functions.php';

// ===================== FEATURED COURSES =====================

$featuredCourses = [
    [
        "title" => "HTML & CSS Foundations",
        "description" => "Learn how web pages are built. Start with semantic HTML, then style your pages with Flexbox, Grid and responsive design.",
        "image" => "images/course-html-css.jpg",
        "alt" => "A browser window showing the HTML tag symbol on a purple background",
        "category" => [
            "Type" => "Featured",
            "Level" => "Beginner",
            "Modules" => 6,
            "Length" => 6
        ],
        "url" => "https://developer.mozilla.org/en-US/docs/Learn_web_development"
    ],
    [
        "title" => "Python Basics",
        "description" => "Variables, loops, functions and small projects to build your confidence.",
        "image" => "images/course-python.jpg",
        "alt" => "A dark code editor window with colourful lines of code on an orange background",
        "category" => [
            "Type" => "Programming",
            "Level" => "Beginner",
            "Modules" => 8,
            "Length" => 8
        ],
        "url" => "https://docs.python.org/3/tutorial/"
    ],
    [
        "title" => "Database Systems",
        "description" => "Design tables, write SQL queries and understand how data is stored.",
        "image" => "images/course-database.jpg",
        "alt" => "A stack of database cylinders on a teal background",
        "category" => [
            "Type" => "Data",
            "Level" => "Intermediate",
            "Modules" => 7,
            "Length" => 7
        ],
        "url" => "https://www.w3schools.com/sql/"
    ],
    [
        "title" => "UI & UX Design",
        "description" => "Understand colour, layout and usability to design friendly interfaces.",
        "image" => "images/course-ui-design.jpg",
        "alt" => "Three overlapping coloured circles above a simple interface card on a pink and purple background",
        "category" => [
            "Type" => "Design",
            "Level" => "Beginner",
            "Modules" => 5,
            "Length" => 5
        ],
        "url" => "https://www.interaction-design.org/literature/topics/ui-design"
    ],
    [
        "title" => "Data Structures",
        "description" => "Arrays, stacks, queues and trees explained with simple visual examples.",
        "image" => "images/course-data-structures.jpg",
        "alt" => "A binary tree diagram with numbered circles on a green background",
        "category" => [
            "Type" => "Computer Science",
            "Level" => "Intermediate",
            "Modules" => 9,
            "Length" => 9
        ],
        "url" => "https://www.geeksforgeeks.org/data-structures/"
    ]
];

// ===================== WEEK 2 ARRAY FUNCTIONS =====================

// Beginner courses using array_filter()
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Course summaries using array_map()
$courseSummaries = getCourseSummaries($featuredCourses);

// Total study time using array_reduce()
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="StudyNest is a student learning resource platform with courses, study materials, videos and announcements.">

    <title>StudyNest | Student Learning Resource Platform</title>

    <link rel="icon" type="image/png" href="images/favicon.png">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- ===================== HEADER + NAVIGATION ===================== -->

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header">
        <div class="container header-inner">

            <a class="brand" href="#home" aria-label="StudyNest home">

                <span class="brand-logo" aria-hidden="true">S</span>

                <span class="brand-text">
                    <span class="brand-name">StudyNest</span>
                    <span class="brand-tagline">Learn. Practice. Grow.</span>
                </span>

            </a>

            <nav aria-label="Main navigation">
                <ul class="nav-list">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#database-resources">My Resources</a></li>
                    <li><a href="add.php">Add Resource</a></li>
                    <li><a href="#media">Media</a></li>
                    <li><a href="#announcements">News</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

        </div>
    </header>


    <!-- ===================== MAIN CONTENT ===================== -->

    <main id="main-content">

        <!-- ---------- HERO SECTION ---------- -->

        <section id="home" class="hero">
            <div class="container hero-inner">

                <div class="hero-text">

                    <p class="eyebrow">Student Learning Resource Platform</p>

                    <h1>Everything you need to study smarter, all in one place.</h1>

                    <p class="hero-lead">
                        StudyNest brings together courses, notes, cheat sheets, videos and music
                        to help you learn at your own pace, on any device.
                    </p>

                    <div class="button-row">
                        <a class="btn btn-primary" href="#courses">Explore Courses</a>
                        <a class="btn btn-light" href="#media">Watch the Tour</a>
                    </div>

                </div>

                <figure class="hero-figure">
                    <img
                        src="images/hero-study-desk.jpg"
                        alt="Illustration of a study desk with a laptop showing code, a coffee mug, a stack of books and a plant"
                        width="1400"
                        height="900"
                    >
                </figure>

            </div>
        </section>
        <!-- ===================== DATABASE RESOURCES ===================== -->

        <section id="database-resources" class="section">
            <div class="container">
                <header class="section-header">
                    <p class="eyebrow">Study materials</p>
                    <h2>Learning Resources</h2>
                    <p>Browse and manage your learning resources.</p>
                    <div class="button-row section-actions">
                        <a href="add.php" class="btn btn-primary">+ Add Resource</a>
                    </div>
                </header>

                <form class="search-form" method="get" action="index.php">
                    <label class="sr-only" for="search-q">Search resources</label>
                    <input
                        type="search"
                        id="search-q"
                        name="q"
                        placeholder="Search by title..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <label class="sr-only" for="search-filter">Filter by category</label>
                    <select id="search-filter" name="filter">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $catId): ?>
                            <option
                                value="<?= (int) $catId ?>"
                                <?= ($filter !== '' && (int) $filter === (int) $catId) ? 'selected' : '' ?>
                            >
                                Category <?= (int) $catId ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button class="btn btn-primary" type="submit">Search</button>
                    <a class="btn btn-secondary" href="index.php">Reset</a>
                </form>

                <section class="resource-grid">
                    <?php if (!$rows): ?>
                        <p class="empty-state">No records found.</p>
                    <?php else: ?>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            $safeUrl = '';
                            if (!empty($row['resource_url'])) {
                                $scheme = strtolower((string) parse_url($row['resource_url'], PHP_URL_SCHEME));
                                if (in_array($scheme, ['http', 'https'], true)) {
                                    $safeUrl = $row['resource_url'];
                                }
                            }
                            ?>
                            <article class="card resource-db-card">
                                <?php if (!empty($row['ResourceImage'])): ?>
                                    <img
                                        src="uploads/<?= rawurlencode($row['ResourceImage']) ?>"
                                        alt="<?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                    >
                                <?php endif; ?>

                                <div class="card-body">
                                    <span class="badge">Category <?= (int) $row['category_id'] ?></span>
                                    <h3><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></h3>

                                    <?php if ($safeUrl !== ''): ?>
                                        <a
                                            class="text-link"
                                            href="<?= htmlspecialchars($safeUrl, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >Visit Resource &rarr;</a>
                                    <?php endif; ?>

                                    <div class="button-row card-actions">
                                        <a class="btn btn-secondary" href="edit.php?id=<?= (int) $row['resource_id'] ?>">Edit</a>
                                        <a class="btn btn-danger" href="delete.php?id=<?= (int) $row['resource_id'] ?>">Delete</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>

                <nav class="pagination" aria-label="Resource pagination">
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);
                        $isActive = ($i === $page);
                        $classAttr = $isActive ? ' class="active" aria-current="page"' : '';
                        echo '<a' . $classAttr . ' href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">' . $i . '</a> ';
                    }
                    ?>
                </nav>
            </div>
        </section>

        <!-- ===================== END DATABASE RESOURCES ===================== -->


        <!-- ---------- QUICK NUMBERS ---------- -->

        <section class="stats" aria-label="Platform statistics">
            <div class="container">

                <ul class="stats-list">
                    <li><strong>5</strong><span>Core courses</span></li>
                    <li><strong>120+</strong><span>Study resources</span></li>
                    <li><strong>40</strong><span>Video lessons</span></li>
                    <li><strong>24/7</strong><span>Open access</span></li>
                </ul>

            </div>
        </section>


        <!-- ---------- PAGE LAYOUT ---------- -->

        <div class="container page-layout">

            <div class="content">


                <!-- ===================== COURSES ===================== -->

                <section id="courses" class="section">

                    <header class="section-header">
                        <p class="eyebrow">What you can learn</p>

                        <h2>Popular Courses</h2>

                        <p>
                            Pick a course, follow the modules and build your skills step by step.
                        </p>
                    </header>

                    <div class="course-grid">

                        <?php foreach ($featuredCourses as $index => $course): ?>

                            <article class="card course-card <?= $index === 0 ? 'course-featured' : '' ?>">

                                <img
                                    src="<?= htmlspecialchars($course['image']) ?>"
                                    alt="<?= htmlspecialchars($course['alt']) ?>"
                                    loading="lazy"
                                    width="800"
                                    height="500"
                                >

                                <div class="card-body">

                                    <?php if ($index === 0): ?>

                                        <span class="badge badge-featured">Featured</span>

                                    <?php else: ?>

                                        <span class="badge">
                                            <?= htmlspecialchars($course['category']['Type']) ?>
                                        </span>

                                    <?php endif; ?>

                                    <h3>
                                        <?= htmlspecialchars($course['title']) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course['description']) ?>
                                    </p>

                                    <ul class="meta-list">

                                        <li>
                                            <?= htmlspecialchars($course['category']['Level']) ?>
                                        </li>

                                        <li>
                                            <?= $course['category']['Modules'] ?> modules
                                        </li>

                                        <li>
                                            <?= formatDuration($course['category']['Length']) ?>
                                        </li>

                                    </ul>

                                    <a
                                        class="text-link"
                                        href="<?= htmlspecialchars($course['url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Start learning &rarr;
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- ===================== BEGINNER COURSES ===================== -->

                <section class="section">

                    <header class="section-header">
                        <p class="eyebrow">Start your journey</p>

                        <h2>Beginner Courses</h2>

                        <p>
                            Explore courses designed for students who are just getting started.
                        </p>
                    </header>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="card course-card">

                                <img
                                    src="<?= htmlspecialchars($course['image']) ?>"
                                    alt="<?= htmlspecialchars($course['alt']) ?>"
                                    loading="lazy"
                                    width="800"
                                    height="500"
                                >

                                <div class="card-body">

                                    <span class="badge">
                                        <?= htmlspecialchars($course['category']['Type']) ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($course['title']) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course['description']) ?>
                                    </p>

                                    <ul class="meta-list">

                                        <li>
                                            <?= htmlspecialchars($course['category']['Level']) ?>
                                        </li>

                                        <li>
                                            <?= $course['category']['Modules'] ?> modules
                                        </li>

                                        <li>
                                            <?= formatDuration($course['category']['Length']) ?>
                                        </li>

                                    </ul>

                                    <a
                                        class="text-link"
                                        href="<?= htmlspecialchars($course['url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Start learning &rarr;
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- ===================== COURSE AT A GLANCE ===================== -->

                <section class="section">

                    <header class="section-header">
                        <p class="eyebrow">Course overview</p>

                        <h2>Course at a Glance</h2>

                        <p>
                            A quick overview of all available course durations.
                        </p>
                    </header>

                    <article class="card resource-card">

                        <ul>

                            <?php foreach ($courseSummaries as $summary): ?>

                                <li>
                                    <?= htmlspecialchars($summary) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </article>

                </section>


                <!-- ===================== TOTAL STUDY TIME ===================== -->

                <section class="section">

                    <header class="section-header">
                        <p class="eyebrow">Study statistics</p>

                        <h2>Total Study Time</h2>

                        <p>
                            Calculate the combined duration of all featured courses.
                        </p>
                    </header>

                    <article class="card resource-card">

                        <h3>
                            Total study time:
                            <?= $totalWeeks ?> weeks
                        </h3>

                        <p>
                            Combined duration of all five featured courses.
                        </p>

                    </article>

                </section>


                <!-- ===================== RESOURCES ===================== -->

                <section id="resources" class="section">

                    <header class="section-header">
                        <p class="eyebrow">Study materials</p>

                        <h2>Learning Resources</h2>

                        <p>
                            Trusted guides and references you can open any time.
                        </p>
                    </header>

                    <div class="resource-groups">

                        <article class="card resource-card">

                            <h3>Reference Guides</h3>

                            <ul>
                                <li>
                                    <a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener noreferrer">MDN: HTML Guide</a>
                                </li>

                                <li>
                                    <a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank" rel="noopener noreferrer">MDN: CSS Guide</a>
                                </li>

                                <li>
                                    <a href="https://www.w3.org/standards/webdesign/" target="_blank" rel="noopener noreferrer">W3C Web Standards</a>
                                </li>
                            </ul>

                        </article>


                        <article class="card resource-card">

                            <h3>Cheat Sheets</h3>

                            <ul>
                                <li>
                                    <a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener noreferrer">Flexbox Guide</a>
                                </li>

                                <li>
                                    <a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener noreferrer">CSS Grid Guide</a>
                                </li>

                                <li>
                                    <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design" target="_blank" rel="noopener noreferrer">Responsive Design Basics</a>
                                </li>
                            </ul>

                        </article>


                        <article class="card resource-card">

                            <h3>Practice Sites</h3>

                            <ul>
                                <li>
                                    <a href="https://www.freecodecamp.org/" target="_blank" rel="noopener noreferrer">freeCodeCamp</a>
                                </li>

                                <li>
                                    <a href="https://flexboxfroggy.com/" target="_blank" rel="noopener noreferrer">Flexbox Froggy (game)</a>
                                </li>

                                <li>
                                    <a href="https://cssgridgarden.com/" target="_blank" rel="noopener noreferrer">CSS Grid Garden (game)</a>
                                </li>
                            </ul>

                        </article>

                    </div>


                    <!-- Study Plan -->

                    <article class="card study-plan">

                        <h3>Your 4-Step Study Plan</h3>

                        <ol>
                            <li>
                                <strong>Pick one course</strong> and finish its first module.
                            </li>

                            <li>
                                <strong>Practice daily</strong> for 30 minutes, even a little helps.
                            </li>

                            <li>
                                <strong>Build a mini project</strong> using what you learned.
                            </li>

                            <li>
                                <strong>Review and share</strong> your work with classmates for feedback.
                            </li>
                        </ol>

                    </article>

                </section>


                <!-- ===================== MEDIA ===================== -->

                <section id="media" class="section">

                    <header class="section-header">
                        <p class="eyebrow">Watch &amp; listen</p>

                        <h2>Multimedia Corner</h2>

                        <p>
                            Learn by watching, listening and exploring visual guides.
                        </p>
                    </header>

                    <div class="media-grid">


                        <!-- Learning Path Image -->

                        <figure class="card media-figure">

                            <img
                                src="images/learning-path.jpg"
                                alt="Diagram showing five steps: Learn, Practice, Build, Review and Share"
                                loading="lazy"
                                width="1200"
                                height="560"
                            >

                            <figcaption>
                                Figure 1: The StudyNest learning path, from your first lesson to a finished project.
                            </figcaption>

                        </figure>


                        <!-- Video -->

                        <article class="card media-card">

                            <h3>Platform Tour (Video)</h3>

                            <video controls preload="metadata" poster="images/video-poster.jpg">

                                <source src="media/platform-tour.mp4" type="video/mp4">

                                Your browser does not support the video tag.

                            </video>

                            <p>
                                A short animated tour showing what you can do on StudyNest.
                            </p>

                        </article>


                        <!-- Audio -->

                        <article class="card media-card">

                            <h3>Focus Music (Audio)</h3>

                            <audio controls preload="none">

                                <source src="media/study-focus-music.mp3" type="audio/mpeg">

                                Your browser does not support the audio element.

                            </audio>

                            <p>
                                Calm instrumental music to help you concentrate while studying.
                            </p>

                            <ul class="tip-list">
                                <li>Keep the volume low</li>
                                <li>Study in 25-minute sessions</li>
                                <li>Take a 5-minute break</li>
                            </ul>

                        </article>

                    </div>

                </section>


                <!-- ===================== ANNOUNCEMENTS ===================== -->

                <section id="announcements" class="section">

                    <header class="section-header">
                        <p class="eyebrow">Stay updated</p>

                        <h2>Latest Announcements</h2>
                    </header>

                    <div class="announcement-list">


                        <!-- First Announcement -->

                        <article class="card announcement">

                            <figure class="announcement-image">

                                <img
                                    src="images/course-networking.jpg"
                                    alt="A network diagram with connected circles on a blue background"
                                    loading="lazy"
                                    width="800"
                                    height="500"
                                >

                            </figure>

                            <div class="announcement-text">

                                <time datetime="2026-12-10">10 Dec 2026</time>

                                <h3>Networking Workshop Open for Registration</h3>

                                <p>
                                    Join our hands-on session on how the internet works, from IP addresses to web servers.
                                </p>

                            </div>

                        </article>


                        <!-- Second Announcement -->

                        <article class="card announcement">

                            <div class="announcement-text">

                                <time datetime="2026-12-15">15 Dec 2026</time>

                                <h3>New Video Lessons Added</h3>

                                <p>
                                    Ten new short videos on responsive design and CSS Grid are now available.
                                </p>

                            </div>

                        </article>


                        <!-- Third Announcement -->

                        <article class="card announcement">

                            <div class="announcement-text">

                                <time datetime="2026-12-20">20 Dec 2026</time>

                                <h3>Winter Study Marathon</h3>

                                <p>
                                    Study together online with classmates and win small prizes for completing modules.
                                </p>

                            </div>

                        </article>

                    </div>

                </section>


            </div><!-- /.content -->


            <!-- ===================== SIDEBAR ===================== -->

            <aside class="sidebar" aria-label="Secondary information">


                <!-- Upcoming Deadlines -->

                <section class="card side-card">

                    <h2>Upcoming Deadlines</h2>

                    <ul class="deadline-list">

                        <li>
                            <span>HTML &amp; CSS Workshop</span>
                            <time datetime="2026-12-05">5 Dec</time>
                        </li>

                        <li>
                            <span>Python Quiz</span>
                            <time datetime="2026-12-12">12 Dec</time>
                        </li>

                        <li>
                            <span>Database Assignment</span>
                            <time datetime="2026-12-18">18 Dec</time>
                        </li>

                    </ul>

                </section>


                <!-- Quick Links -->

                <section class="card side-card">

                    <h2>Quick Links</h2>

                    <ul class="link-list">
                        <li><a href="#courses">Browse courses</a></li>
                        <li><a href="#resources">Study resources</a></li>
                        <li><a href="#media">Video &amp; audio</a></li>
                        <li><a href="#contact">Get help</a></li>
                    </ul>

                </section>


                <!-- Popular Topics -->

                <section class="card side-card">

                    <h2>Popular Topics</h2>

                    <ul class="tag-list">
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>Flexbox</li>
                        <li>Grid</li>
                        <li>Python</li>
                        <li>SQL</li>
                        <li>Design</li>
                    </ul>

                </section>


                <!-- Study Tip -->

                <section class="card side-card tip-card">

                    <h2>Study Tip</h2>

                    <p>
                        Explain what you just learned out loud, as if teaching a friend.
                        If you can explain it simply, you understand it.
                    </p>

                </section>

            </aside>

        </div><!-- /.page-layout -->

    </main>


    <!-- ===================== FOOTER ===================== -->

    <footer id="contact" class="site-footer">

        <div class="container footer-grid">


            <!-- About -->

            <div class="footer-about">

                <p class="footer-brand">StudyNest</p>

                <p>
                    A friendly learning platform built for students.
                    Created as the Week 1 and Week 2 workshop project
                    for 5CS045 Full Stack Web Development.
                </p>

            </div>


            <!-- Explore -->

            <nav aria-label="Footer navigation">

                <h2>Explore</h2>

                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#media">Media</a></li>
                    <li><a href="#announcements">News</a></li>
                </ul>

            </nav>


            <!-- Learn More -->

            <div>

                <h2>Learn More</h2>

                <ul>
                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN Web Docs</a>
                    </li>

                    <li>
                        <a href="https://www.freecodecamp.org/" target="_blank" rel="noopener noreferrer">freeCodeCamp</a>
                    </li>

                    <li>
                        <a href="https://www.w3.org/" target="_blank" rel="noopener noreferrer">W3C</a>
                    </li>
                </ul>

            </div>


            <!-- Contact -->

            <address>

                <h2>Contact</h2>

                <ul>
                    <li>
                        <a href="mailto:support@studynest.example">support@studynest.example</a>
                    </li>

                    <li>Mon&ndash;Fri, 9am&ndash;5pm</li>

                    <li>Nepal</li>
                </ul>

            </address>

        </div>


        <!-- Footer Bottom -->

        <div class="container footer-bottom">

            <p>
                &copy; 2026 StudyNest. Built with PHP, HTML and CSS.
            </p>

            <a href="#home">Back to top &uarr;</a>

        </div>

    </footer>

</body>

</html>
