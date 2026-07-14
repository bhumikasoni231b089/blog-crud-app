<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

$search = trim($_GET['q'] ?? '');

$postsPerPage = 5;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $postsPerPage;

$params = [];
$whereClause = '';

if ($search !== '') {
    $whereClause = "WHERE p.title LIKE :search1 OR p.content LIKE :search2";

    $params[':search1'] = "%{$search}%";
    $params[':search2'] = "%{$search}%";
}

/* Count Posts */

$countSql = "
SELECT COUNT(*)
FROM posts p
{$whereClause}
";

$countStmt = $pdo->prepare($countSql);

foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value, PDO::PARAM_STR);
}

$countStmt->execute();

$totalPosts = (int)$countStmt->fetchColumn();

$totalPages = max(1, ceil($totalPosts / $postsPerPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $postsPerPage;

/* Fetch Posts */

$sql = "
SELECT
    p.id,
    p.title,
    p.content,
    p.created_at,
    p.user_id,
    u.username
FROM posts p
JOIN users u
ON u.id = p.user_id

{$whereClause}

ORDER BY p.created_at DESC

LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $postsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$posts = $stmt->fetchAll();

$user = currentUser();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Blog</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

<header class="topbar">

<h1>Blog</h1>

<nav>

<?php if ($user): ?>

<span>
Hello <?= e($user['username']) ?>
(<?= e($user['role']) ?>)
</span>

<a href="post_create.php">New Post</a>

<a href="logout.php">Logout</a>

<?php else: ?>

<a href="login.php">Log in</a>

<a href="register.php">Register</a>

<?php endif; ?>

</nav>

</header>

<form method="GET" action="index.php" class="search-form">

<input
type="text"
name="q"
placeholder="Search posts..."
value="<?= e($search) ?>"
>

<button type="submit">

Search

</button>

<?php if ($search !== ''): ?>

<a href="index.php">

Clear

</a>

<?php endif; ?>

</form>

<?php if (empty($posts)): ?>

<p class="empty">

No posts found.

</p>

<?php endif; ?>

<?php foreach ($posts as $post): ?>

<article class="post-card">

<h2>

<?= e($post['title']) ?>

</h2>

<p class="meta">

By

<?= e($post['username']) ?>

on

<?= date('M j, Y', strtotime($post['created_at'])) ?>

</p>

<p>

<?= nl2br(e($post['content'])) ?>

</p>

<?php if ($user): ?>

<div class="post-actions">

<a href="post_edit.php?id=<?= $post['id'] ?>">

Edit

</a>

<form
method="POST"
action="post_delete.php"
onsubmit="return confirm('Delete this post?')"
>

<input
type="hidden"
name="csrf_token"
value="<?= e(generateCsrfToken()) ?>"
>

<input
type="hidden"
name="id"
value="<?= $post['id'] ?>"
>

<button
type="submit"
class="link-button"
>

Delete

</button>

</form>

</div>

<?php endif; ?>

</article>

<?php endforeach; ?>

<?php if ($totalPages > 1): ?>

<div class="pagination">

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

<a
href="index.php?page=<?= $i ?>&q=<?= urlencode($search) ?>"
class="<?= $i == $page ? 'active' : '' ?>"
>

<?= $i ?>

</a>

<?php endfor; ?>

</div>

<?php endif; ?>

</div>

</body>

</html>