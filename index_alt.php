<?php
// index.php
require 'db.php';
$key = "index";
$indexPostStatement = $pdo->prepare('
    SELECT bp.id, bp.title, bp.content, bp.url_key, bp.created_at, u.full_name
    FROM blog_posts bp
    JOIN users u ON u.id = bp.author_id
    WHERE bp.url_key = ?
    LIMIT 1
');
$indexPostStatement->execute([$key]);
$indexPost = $indexPostStatement->fetch();


$stmt = $pdo->query('
    SELECT bp.id, bp.title, bp.content, bp.url_key, bp.created_at, u.full_name
    FROM blog_posts bp
    JOIN users u ON u.id = bp.author_id
    ORDER BY bp.created_at DESC
');
$posts = $stmt->fetchAll();


// İçerikten kısa özet üretmek için küçük helper:
function excerpt($text, $length = 200) {
    $plain = strip_tags($text);
    if (mb_strlen($plain) <= $length) {
        return $plain;
    }
    return mb_substr($plain, 0, $length) . '...';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Bartın Tanıtım Blogu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bartın hakkında gezi yazıları, tanıtım ve blog içerikleri.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Bartın Tarihi</a>
        <div class="d-flex">
            <a href="/login.php" class="btn btn-sm btn-outline-light">Yönetici Girişi</a>
        </div>
    </div>
</nav>

<header class="bg-white border-bottom">
    <div class="container py-4">
        <h1 class="mb-1">Bartın Tanıtım Blogu</h1>
        <p class="text-muted mb-0">
            Bartın'ın doğal güzellikleri, tarihi mekanları ve şehir yaşamı hakkında yazılar.
        </p>
    </div>
</header>

<main class="container my-4">
    <?php if (empty($posts)): ?>
        <div class="alert alert-info">Henüz yazı eklenmemiş. Lütfen daha sonra tekrar ziyaret edin.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($posts as $post): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="post.php?key=<?= urlencode($post['url_key']) ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                <?= htmlspecialchars($post['full_name']) ?> ·
                                <?= date('d.m.Y', strtotime($post['created_at'])) ?>
                            </h6>
                            <p class="card-text flex-grow-1">
                                <?= htmlspecialchars(excerpt($post['content'])) ?>
                            </p>
                            <a href="post.php?key=<?= urlencode($post['url_key']) ?>" class="btn btn-sm btn-primary mt-2">
                                Devamını oku →
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="bg-dark text-light py-3 mt-4">
    <div class="container text-center">
        <small>&copy; <?= date('Y') ?> Bartın Tanıtım Blogu</small>
    </div>
</footer>

</body>
</html>
