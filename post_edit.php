<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

requireLogin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = :id');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    die('Post not found.');
}

// Task 4: role-based access - only the author or an admin may edit
if ($post['user_id'] !== $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('You do not have permission to edit this post.');
}

$errors = [];
$title = $post['title'];
$content = $post['content'];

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
        $update = $pdo->prepare(
            'UPDATE posts SET title = :title, content = :content WHERE id = :id'
        );
        $update->execute([
            'title'   => $title,
            'content' => $content,
            'id'      => $id,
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
<title>Edit Post - Blog</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container narrow">
    <h1>Edit Post</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="post_edit.php?id=<?= (int) $id ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= e($title) ?>" maxlength="255" required>

        <label for="content">Content</label>
        <textarea id="content" name="content" rows="8" required><?= e($content) ?></textarea>

        <button type="submit">Save Changes</button>
        <a href="index.php" class="cancel-link">Cancel</a>
    </form>
</div>
</body>
</html>
