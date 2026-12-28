<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LevelID, DurationWeeks, Alt, Link, LinkText, Image
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = getLevels($pdo);
$data = $record;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourseForm();
    $errors = validateCourse($data, $levels);

    $imageFile = saveUpload($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title,
                     Description = :description,
                     LevelID = :level,
                     DurationWeeks = :weeks,
                     Alt = :alt,
                     Link = :link,
                     LinkText = :linktext,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $data['Title'],
                'description' => $data['Description'],
                'level' => (int) $data['LevelID'],
                'weeks' => (int) $data['DurationWeeks'],
                'alt' => $data['Alt'],
                'link' => $data['Link'],
                'linktext' => $data['LinkText'],
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);
            if ($imageFile !== null) {
                removeUpload($record['Image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeUpload($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>
<div class="form-page">
    <h2>Edit Course</h2>
    <?php require __DIR__ . '/form.php'; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>
