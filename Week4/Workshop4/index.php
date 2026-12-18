<?php
  require_once 'functions.php';
  require __DIR__ . '/connect.php';

  $search = trim($_GET['q'] ?? '');
  $filter = trim($_GET['filter'] ?? '');
  $page = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 10;

  $where = [];
  $params = [];
  if ($search !== '') {
      $where[] = 'c.Title LIKE :search';
      $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
      $where[] = 'c.LevelID = :filter';
      $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
  $fromSql = ' FROM Course c INNER JOIN Level l ON c.LevelID = l.LevelID';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalRecords = (int) $count->fetchColumn();
  $totalPages = max(1, (int) ceil($totalRecords / $perPage));
  $page = min($page, $totalPages);
  $offset = ($page - 1) * $perPage;

  $sql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt,
                 c.DurationWeeks, c.Link, c.LinkText, l.LevelName'
       . $fromSql . $whereSql
       . ' ORDER BY c.CourseID LIMIT :limit OFFSET :offset';

  $stmt = $pdo->prepare($sql);
  foreach ($params as $key => $value) {
      $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll();

  // All courses (not filtered or paged) for the Beginner, Glance and total sections
  $stmt = $pdo->prepare(
      'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt,
              c.DurationWeeks, c.Link, c.LinkText, l.LevelName'
      . $fromSql . ' ORDER BY c.CourseID'
  );
  $stmt->execute();
  $allCourses = $stmt->fetchAll();

  $stmt = $pdo->prepare('SELECT LevelID, LevelName FROM Level ORDER BY LevelID');
  $stmt->execute();
  $levels = $stmt->fetchAll();

  $beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
  $courseSummaries = getCourseSummaries($allCourses);
  $totalWeeks = getTotalWeeks($allCourses);

  $pageTitle = 'Student Learning Resource Platform';
  require __DIR__ . '/header.php';
?>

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
                <p><a class="btn" href="add.php">+ Add Course</a></p>

                <form method="get" action="index.php" class="search-form">
                    <input type="search" name="q" placeholder="Search by title"
                           value="<?= htmlspecialchars($search) ?>">
                    <select name="filter">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $level): ?>
                            <option value="<?= (int) $level['LevelID'] ?>"
                                <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['LevelName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <div class="course-grid">
                    <?php if (!$rows): ?>
                    <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($rows as $i => $course): ?>
                    <article class="card<?= ($i === 0 && $page === 1) ? ' featured' : '' ?>">
                        <?php if (!empty($course['Image'])): ?>
                        <img src="<?= htmlspecialchars($course['Image']) ?>" alt="<?= htmlspecialchars($course['Alt']) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($course['Title']) ?></h3>
                        <span class="tag"><?= htmlspecialchars($course['LevelName']) ?> &middot; <?= htmlspecialchars(formatDuration((int) $course['DurationWeeks'])) ?></span>
                        <p><?= htmlspecialchars($course['Description']) ?></p>
                        <a href="<?= htmlspecialchars($course['Link']) ?>"<?= str_starts_with($course['Link'], 'http') ? ' target="_blank"' : '' ?>><?= htmlspecialchars($course['LinkText']) ?></a>
                        <div class="actions">
                            <a class="btn" href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                            <a class="btn btn-danger" href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                <nav class="pagination">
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
                    $class = $i === $page ? ' class="current"' : '';
                    echo '<a' . $class . ' href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                }
                ?>
                </nav>
                <?php endif; ?>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="course-grid">
                    <?php if (!$beginnerCourses): ?>
                    <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <?php if (!empty($course['Image'])): ?>
                        <img src="<?= htmlspecialchars($course['Image']) ?>" alt="<?= htmlspecialchars($course['Alt']) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($course['Title']) ?></h3>
                        <span class="tag"><?= htmlspecialchars($course['LevelName']) ?> &middot; <?= htmlspecialchars(formatDuration((int) $course['DurationWeeks'])) ?></span>
                        <p><?= htmlspecialchars($course['Description']) ?></p>
                        <a href="<?= htmlspecialchars($course['Link']) ?>"<?= str_starts_with($course['Link'], 'http') ? ' target="_blank"' : '' ?>><?= htmlspecialchars($course['LinkText']) ?></a>
                        <div class="actions">
                            <a class="btn" href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                            <a class="btn btn-danger" href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Courses at a Glance</h2>
                <ul class="glance">
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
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

<?php require __DIR__ . '/footer.php'; ?>