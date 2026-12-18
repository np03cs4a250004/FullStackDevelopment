<?php
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, Image, Alt, LevelID, DurationWeeks, Link, LinkText
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM Level ORDER BY LevelID');
$stmt->execute();
$levels = $stmt->fetchAll();
$levelIds = array_map(fn($l) => (int) $l['LevelID'], $levels);

$errors = [];
$values = $record;
$currentImage = $record['Image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validateCourse($_POST, $levelIds);

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description,
                     Image = COALESCE(:image, Image), Alt = :alt,
                     LevelID = :level, DurationWeeks = :weeks, Link = :link, LinkText = :link_text
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $values['Title'],
                'description' => $values['Description'],
                'image'       => $imageFile !== null ? 'uploads/' . $imageFile : null, // NULL keeps the current image
                'alt'         => $values['Alt'],
                'level'       => (int) $values['LevelID'],
                'weeks'       => (int) $values['DurationWeeks'],
                'link'        => $values['Link'],
                'link_text'   => $values['LinkText'],
                'id'          => $id,
            ]);
            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>
            <section>
                <h2>Edit Course</h2>
                <?php require __DIR__ . '/form.php'; ?>
            </section>
<?php require __DIR__ . '/footer.php'; ?>