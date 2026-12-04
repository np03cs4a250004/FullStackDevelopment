<?php
  require_once 'functions.php';
  require_once 'functions.php'; // a second time: no "already defined" error

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn to build web pages with HTML and CSS. This is a good first course for beginners.",
      "image" => "images/coding.svg",
      "alt" => "Code editor showing HTML and CSS",
      "category" => ["Level" => "Beginner", "Length" => formatDuration(6)],
      "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development",
      "link_text" => "Start learning on MDN"
    ],
    [
      "title" => "Databases",
      "description" => "Understand tables, keys and how to write SQL queries.",
      "image" => "images/database.svg",
      "alt" => "Stacked database cylinders",
      "category" => ["Level" => "Intermediate", "Length" => formatDuration(8)],
      "link" => "https://www.w3schools.com/sql/",
      "link_text" => "SQL tutorial"
    ],
    [
      "title" => "Academic Skills",
      "description" => "Improve your note taking, writing and exam preparation.",
      "image" => "images/books.svg",
      "alt" => "A row of colourful study books",
      "category" => ["Level" => "Beginner", "Length" => formatDuration(4)],
      "link" => "#materials",
      "link_text" => "See study materials"
    ],
    [
      "title" => "Responsive Design",
      "description" => "Make pages that work on phones, tablets and desktops.",
      "image" => "images/design.svg",
      "alt" => "A laptop showing a page layout",
      "category" => ["Level" => "Intermediate", "Length" => formatDuration(5)],
      "link" => "https://web.dev/learn/design",
      "link_text" => "Read the web.dev course"
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest - Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="brand">
            <h1>StudyNest</h1>
            <p>Your place to learn, practise and grow</p>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#beginner">Beginner</a></li>
                <li><a href="#materials">Materials</a></li>
                <li><a href="#video">Video</a></li>
                <li><a href="#audio">Audio</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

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
                <div class="course-grid">
                    <?php foreach ($featuredCourses as $i => $course): ?>
                    <article class="card<?= $i === 0 ? ' featured' : '' ?>">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></span>
                        <p><?= $course["description"] ?></p>
                        <a href="<?= $course["link"] ?>"<?= str_starts_with($course["link"], "http") ? ' target="_blank"' : '' ?>><?= $course["link_text"] ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></span>
                        <p><?= $course["description"] ?></p>
                        <a href="<?= $course["link"] ?>"<?= str_starts_with($course["link"], "http") ? ' target="_blank"' : '' ?>><?= $course["link_text"] ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Courses at a Glance</h2>
                <ul class="glance">
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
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

    <footer id="contact">
        <div>
            <h3>StudyNest</h3>
            <p>A workshop project for student learning.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <p><a href="#home">Back to top</a></p>
        </div>
        <div>
            <h3>Contact</h3>
            <p><a href="mailto:help@studynest.example">help@studynest.example</a></p>
        </div>
        <p class="copyright">&copy; 2026 StudyNest</p>
    </footer>

</body>
</html>
