<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/upload.php';

$errors = [];
$levels = getLevels($pdo);
$data = array_fill_keys(['Title', 'Description', 'LevelID', 'DurationWeeks', 'Alt', 'Link', 'LinkText'], '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = readCourseForm();
    $errors = validateCourse($data, $levels);

    $imageFile = saveUpload($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (Title, Description, LevelID, DurationWeeks, Alt, Link, LinkText, Image)
                 VALUES (:title, :description, :level, :weeks, :alt, :link, :linktext, :image)'
            );
            $stmt->execute([
                'title' => $data['Title'],
                'description' => $data['Description'],
                'level' => (int) $data['LevelID'],
                'weeks' => (int) $data['DurationWeeks'],
                'alt' => $data['Alt'],
                'link' => $data['Link'],
                'linktext' => $data['LinkText'],
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeUpload($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$buttonText = 'Add';
require __DIR__ . '/header.php';
?>
<div class="form-page">
    <h2>Add Course</h2>
    <?php require __DIR__ . '/form.php'; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>
