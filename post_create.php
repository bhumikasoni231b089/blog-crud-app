<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

requireLogin();

$errors = [];
$title = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    }

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || strlen($title) > 255) {
        $errors[] = 'Title is required and must be under 255 characters.';
    }
    if ($content === '') {
        $errors[] = 'Content cannot be empty.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO posts (title, content, user_id) VALUES (:title, :content, :user_id)'
        );
        $stmt->execute([
            'title'   => $title,
            'content' => $content,
            'user_id' => $_SESSION['user_id'],
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Post - Blog</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container narrow">
    <h1>New Post</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="post_create.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= e($title) ?>" maxlength="255" required>

        <label for="content">Content</label>
        <textarea id="content" name="content" rows="8" required><?= e($content) ?></textarea>

        <button type="submit">Publish</button>
        <a href="index.php" class="cancel-link">Cancel</a>
    </form>
</div>
</body>
</html>
