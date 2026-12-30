<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM resources WHERE resource_id = :id');
        $stmt->execute(['id' => $id]);

        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'The record could not be deleted. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Resource | ScholarHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Delete Resource</h1>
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

    <p>Are you sure you want to permanently delete <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

    <?php if (!empty($record['MainImage'])): ?>
      <div class="current-image">
        <img src="uploads/<?= rawurlencode($record['MainImage']) ?>" alt="<?= htmlspecialchars($record['title']) ?>">
      </div>
    <?php endif; ?>

    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>