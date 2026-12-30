<?php
require 'auth_check.php';
require 'connect.php';

$title = '';
$url = '';
$date_added = '';
$course_id = '';
$type_id = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $date_added = trim($_POST['date_added'] ?? '');
    $course_id = trim($_POST['course_id'] ?? '');
    $type_id = trim($_POST['type_id'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'A valid URL is required.';
    }
    if ($date_added === '') {
        $errors[] = 'Date added is required.';
    }
    if ($course_id === '' || !ctype_digit($course_id)) {
        $errors[] = 'Valid Course ID is required.';
    }
    if ($type_id === '' || !ctype_digit($type_id)) {
        $errors[] = 'Valid Type ID is required.';
    }

    // Secure image upload validation
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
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
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = $uploadDir . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO resources (title, url, date_added, course_id, type_id, MainImage)
                 VALUES (:title, :url, :date_added, :course_id, :type_id, :image)'
            );
            $stmt->execute([
                'title' => $title,
                'url' => $url,
                'date_added' => $date_added,
                'course_id' => (int) $course_id,
                'type_id' => (int) $type_id,
                'image' => $imageFile,
            ]);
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Resource | ScholarHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Add Resource</h1>
    <nav>
      <a href="index.php">Back to Resources</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

      <label for="url">URL</label>
      <input type="url" id="url" name="url" value="<?= htmlspecialchars($url) ?>">

      <label for="date_added">Date Added</label>
      <input type="date" id="date_added" name="date_added" value="<?= htmlspecialchars($date_added) ?>">

      <label for="course_id">Course ID</label>
      <input type="number" id="course_id" name="course_id" value="<?= htmlspecialchars($course_id) ?>">

      <label for="type_id">Type ID</label>
      <input type="number" id="type_id" name="type_id" value="<?= htmlspecialchars($type_id) ?>">

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit">Add Resource</button>
    </form>
  </main>
</body>
</html>