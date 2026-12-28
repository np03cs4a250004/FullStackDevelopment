<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m JOIN Level l ON l.LevelID = m.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Image, m.Alt, m.DurationWeeks, m.Link, m.LinkText, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// All courses, for the Beginner and At a Glance sections
$all = $pdo->prepare(
    'SELECT m.Title, m.Description, m.Image, m.Alt, m.DurationWeeks, m.Link, m.LinkText, l.LevelName
     FROM Course m JOIN Level l ON l.LevelID = m.LevelID
     ORDER BY m.CourseID'
);
$all->execute();
$allCourses = $all->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

$levels = getLevels($pdo);

require __DIR__ . '/header.php';
?>
    <div class="page">
        <main>

            <section id="home" class="banner">
                <h2>Welcome, Students!</h2>
                <p>StudyNest brings your <strong>course notes, tutorials and study tools together in one place.</strong></p>
                <figure>
                    <img src="images/desk.svg" alt="A study desk with a computer screen and an apple">
                    <figcaption>A tidy study space helps you focus.</figcaption>
                </figure>
            </section>

            <section id="courses">
                <h2>Our Courses</h2>

                <form class="search-form" method="get" action="index.php">
                    <input type="search" name="q" placeholder="Search by title"
                           aria-label="Search by title" value="<?= e($search) ?>">
                    <select name="filter" aria-label="Level">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"<?= $filter === (string) $level['LevelID'] ? ' selected' : '' ?>><?= e($level['LevelName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <div class="course-grid">
                    <?php foreach ($rows as $i => $row): ?>
                    <article class="card<?= $i === 0 ? ' featured' : '' ?>">
                        <?php if (!empty($row['Image'])): ?>
                            <img src="<?= e(imageSrc($row['Image'])) ?>" alt="<?= e($row['Alt']) ?>">
                        <?php endif; ?>
                        <h3><?= e($row['Title']) ?></h3>
                        <span class="tag"><?= e($row['LevelName']) ?> &middot; <?= e(formatDuration($row['DurationWeeks'])) ?></span>
                        <p><?= e($row['Description']) ?></p>
                        <p><a href="<?= e($row['Link']) ?>"<?= str_starts_with($row['Link'], 'http') ? ' target="_blank"' : '' ?>><?= e($row['LinkText']) ?></a></p>
                        <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    </article>
                    <?php endforeach; ?>
                </div>

                <nav class="pagination" aria-label="Pages">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                    $current = $i === $page ? ' aria-current="page"' : '';
                    echo '<a href="' . e($url) . '"' . $current . '>' . $i . '</a> ';
                }
                ?>
                </nav>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <?php if (!empty($course['Image'])): ?>
                            <img src="<?= e(imageSrc($course['Image'])) ?>" alt="<?= e($course['Alt']) ?>">
                        <?php endif; ?>
                        <h3><?= e($course['Title']) ?></h3>
                        <span class="tag"><?= e($course['LevelName']) ?> &middot; <?= e(formatDuration($course['DurationWeeks'])) ?></span>
                        <p><?= e($course['Description']) ?></p>
                        <p><a href="<?= e($course['Link']) ?>"<?= str_starts_with($course['Link'], 'http') ? ' target="_blank"' : '' ?>><?= e($course['LinkText']) ?></a></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Courses at a Glance</h2>
                <ul class="glance">
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= e($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total"><?php echo "Total study time: " . formatDuration($totalWeeks); ?></p>
            </section>

            <section id="materials">
                <h2>Study Materials</h2>
                <div class="card-list">
                    <article class="card">
                        <h3>HTML Notes</h3>
                        <ul>
                            <li>Page structure</li>
                            <li>Semantic elements</li>
                            <li>Links and images</li>
                        </ul>
                    </article>
                    <article class="card">
                        <h3>CSS Notes</h3>
                        <ul>
                            <li>Selectors and the box model</li>
                            <li>Flexbox and Grid</li>
                            <li>Media queries</li>
                        </ul>
                    </article>
                    <article class="card">
                        <h3>Study Routine</h3>
                        <ol>
                            <li>Read the lesson</li>
                            <li>Practise the examples</li>
                            <li>Review after one day</li>
                        </ol>
                    </article>
                </div>
            </section>

            <section id="video">
                <h2>Video Tutorial</h2>
                <figure>
                    <video controls preload="metadata" poster="images/video-cover.png">
                        <source src="media/html-basics.mp4" type="video/mp4">
                        Your browser does not support the video element.
                    </video>
                    <figcaption>A short silent introduction to HTML basics.</figcaption>
                </figure>
            </section>

            <section id="audio">
                <h2>Focus Sound</h2>
                <p>Play this calm background sound while you revise.</p>
                <audio controls>
                    <source src="media/focus-sound.mp3" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </section>

        </main>

        <aside>
            <section>
                <h2>Announcements</h2>
                <ul>
                    <li>Complete the Week 1 workshop.</li>
                    <li>Push your work to GitHub.</li>
                    <li>Test your site on a small screen.</li>
                </ul>
            </section>
            <section>
                <h2>Useful Links</h2>
                <ul>
                    <li><a href="https://fullstack.heraldcollege.edu.np/guide" target="_blank">Student Guide</a></li>
                    <li><a href="https://docs.github.com/en/get-started" target="_blank">GitHub Docs</a></li>
                    <li><a href="https://validator.w3.org/" target="_blank">HTML Validator</a></li>
                </ul>
            </section>
        </aside>
    </div>

<?php require __DIR__ . '/footer.php'; ?>
