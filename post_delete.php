<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    die('Invalid request.');
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = :id');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit;
}

// Task 4: only the author or an admin may delete
if ($post['user_id'] !== $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('You do not have permission to delete this post.');
}

$delete = $pdo->prepare('DELETE FROM posts WHERE id = :id');
$delete->execute(['id' => $id]);

header('Location: index.php');
exit;
