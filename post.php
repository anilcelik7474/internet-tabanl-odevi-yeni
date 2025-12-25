<?php
// post.php
require 'db.php';

$key = $_GET['key'] ?? '';



if ($key === '') {
    header('Location: /index.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT bp.id, bp.title, bp.content, bp.url_key, bp.created_at, u.full_name
    FROM blog_posts bp
    JOIN users u ON u.id = bp.author_id
    WHERE bp.url_key = ?
    LIMIT 1
');
$stmt->execute([$key]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <?php if ($post): ?>
        <title><?= htmlspecialchars($post['title']) ?> - Bartın Tanıtım Blogu</title>
        <meta name="description" content="<?= htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 150)) ?>">
    <?php else: ?>
        <title>Yazı Bulunamadı - Bartın Tanıtım Blogu</title>
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0d47a1;">
    <div class="container">
        <a class="navbar-brand" href="/">Bartın Tarihi</a>
        <div class="d-flex">
            <a href="/login.php" class="btn btn-sm btn-outline-light">Girişi Yap</a>
        </div>
    </div>
</nav>

<main class="container my-4">
    <?php if (!$post): ?>
        <div class="alert alert-danger">
            Aradığınız yazı bulunamadı.
        </div>
        <a href="index.php" class="btn btn-secondary">← Ana sayfaya dön</a>
    <?php else: ?>
        <article class="bg-white p-4 rounded shadow-sm">
            <h1 class="mb-3"><?= htmlspecialchars($post['title']) ?></h1>
            <p class="text-muted">
                <strong><?= htmlspecialchars($post['full_name']) ?></strong> ·
                <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
            </p>
            <hr>
            <div class="mt-3" style="white-space: pre-wrap;">
                <?= nl2br($post['content']) ?>
            </div>
        </article>

        <div class="mt-3">
            <a href="index.php" class="btn btn-link">← Ana sayfaya dön</a>
        </div>
    <?php endif; ?>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 Bartın Tarihi (BPR201 Projesi) | Anıl ÇELİK</p>
        
    </div>
</footer>
</body>
</html>
