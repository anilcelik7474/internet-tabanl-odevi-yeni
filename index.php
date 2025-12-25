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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bartın Tarihi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* Proje Temasına Özel Stiller */
        body {
            background-color: #f8f9fa; /* Açık Gri Arka Plan */
            color: #343a40;
        }
        .navbar-custom {
            background-color: #0d47a1; /* Derin Deniz Mavisi */
        }
        .navbar-custom .nav-link, .navbar-custom .navbar-brand {
            color: #ffffff;
        }
        .main-content {
            padding-top: 50px;
        }
        .card-img-top-custom {
            height: 400px; /* Görseli sabitlemek ve kırpmak için */
            object-fit: cover;
        }
        .btn-custom-success {
            background-color: #1b5e20; /* Orman Yeşili */
            border-color: #1b5e20;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Bartın Tarihi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="ilce_detay.php?ilce=amasra"> Amasra</a></li>
        <li><a class="dropdown-item" href="ilce_detay.php?ilce=kurucasile">Kurucaşile</a></li>
        <li><a class="dropdown-item" href="ilce_detay.php?ilce=ulus">Ulus</a></li>
        <li><hr class="dropdown-divider"></li>
    </ul>
</li>
                
                <li class="nav-item">
                    <a class="nav-link" href="post.php?key=yeme-icme">Yeme & İçme</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="post.php?key=konaklama">Konaklama</a>
                </li>
                <li class="nav-item">
                    <button type="button" href="login.php" class="btn btn-outline-light ms-2" >
                        Giriş Yap
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-lg mb-5">
                
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h2 mb-0">Bartın Hakkında</h1>
                    </div>
                    <div class="mt-2">
                    </div>
                </div>

                <img src="https://upload.wikimedia.org/wikipedia/commons/3/33/Amasra_%289310207038%29.jpg" class="card-img-top-custom" alt="Görseller" >

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p> ”Sular İlahı veya Bartın, Türkiye'nin Karadeniz Bölgesi'nde Batı Karadeniz Bölümü'ndeki bir ildir. 1991 yılında Zonguldak ilinden ayrılarak Türkiye'nin 74. ili olmuştur. Doğusunda Kastamonu, güneyinde Karabük, batısında Zonguldak illeri, kuzeyinde Karadeniz bulunur. Orman bakımından zengin olan ilin büyük bir kısmı Küre Dağları Millî Parkı sınırları içerisinde yer almaktadır. Bartın Çayı, Türkiye'de üzerinde taşımacılık yapılan tek akarsudur</p>
                            <h3 class="h4 text-custom-success mb-3">Etimoloji</h3>
                            <p>Parthenia"dan Bartın'a dönüşen adın kaynağı "Parthenios"dur. Bartın Irmağının Antik Çağ'daki adı olan Parthenios, Yunan mitolojisinde Tanrıların Babası Okeanos'un çocukları olan yüzlerce tanrıdan birisi ve "Sular Tanrısıdır. ”Sular İlahı veya Muhteşem Akan Su "anlamlarına gelir. Romalılar devrinde Bartın Çayı'na Parthenius deniliyordu. Çayın kıyısında kurulan şehre ise Parthenia adı verildi. Bu isim zamanla Bartın'a dönüşmüştür. Bartın ili, tarihi Paphlagonia antik kentlerinden Sesamos (Amasra), Kromna (Kurucaşile) ve Erythinoi (Çakraz)'ı sınırları içerisinde bulundurmaktadır.</p>
                            <hr>
                            
                            <h4 class="mt-4 mb-3">Konum</h4>
                            <div class="ratio ratio-16x9 mb-4">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d198816.60228020846!2d32.22744315266858!3d41.76104117565551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x409b307ff0554c0b%3A0x629555c4d29124be!2zR8O8emVsY2VoaXNhciBMYXYgU8O8dHVubGFyxLE!5e0!3m2!1str!2str!4v1628173426868!5m2!1str!2str" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Ziyaret Bilgileri</h5>
                                    <ul class="list-group list-group-flush">
                                         
                                        <li class="list-group-item">Ziyaret Saatleri: *09:00 - 21:00*</li>
                                        <li class="list-group-item">Tesis Durumu: *WC, Kafe Mevcut*</li>
                                    </ul>
                                    <button class="btn btn-danger w-100 mt-3">
                                        <i class="fas fa-heart"></i> Favorilerime Ekle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white">
                    <h4 class="mb-3">Ziyaretçi Yorumları</h4>
                    
                    <p>
                        <button class="btn btn-custom-success" type="button" data-bs-toggle="collapse" data-bs-target="#yorumForm" aria-expanded="false" aria-controls="yorumForm">
                            Yorum Yap
                        </button>
                    </p>
                    <div class="collapse" id="yorumForm">
                        <div class="card card-body mb-3">
                            <form>
                                <div class="mb-3">
                                    <label for="yorumMetni" class="form-label">Yorumunuz</label>
                                    <textarea class="form-control" id="yorumMetni" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="puan" class="form-label">Puanınız</label>
                                    
                                </div>
                                <button type="submit" class="btn btn-primary">Yorumu Gönder</button>
                            </form>
                        </div>
                    </div>

                    <div class="container mt-5">
    <h2 class="text-center mb-4">Diğer yazılarımız</h2>
    <!-- <div class="row"> -->
        
        <!-- <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x250?text=Amasra" class="card-img-top" alt="Amasra">
                <div class="card-body">
                    <h5 class="card-title">Amasra</h5>
                    <p class="card-text">Karadeniz'in incisi, tarihi kalesi ve eşsiz manzarasıyla ünlü turistik merkez.</p>
                    <a href="ilce_detay.php?ilce=amasra" class="btn btn-custom-success">Keşfet </a> 
                    </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x250?text=Kurucasile" class="card-img-top" alt="Kurucaşile">
                <div class="card-body">
                    <h5 class="card-title">Kurucaşile</h5>
                    <p class="card-text">Ahşap tekne yapımcılığının merkezi ve sakin sahil kasabası.</p>
                    <a href="ilce_detay.php?ilce=kurucasile" class="btn btn-custom-success">Keşfet</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x250?text=Ulus" class="card-img-top" alt="Ulus">
                <div class="card-body">
                    <h5 class="card-title">Ulus</h5>
                    <p class="card-text">Küre Dağları Milli Parkı'na açılan kapı, yemyeşil doğası ve şelaleleri.</p>
                    <a href="ilce_detay.php?ilce=ulus" class="btn btn-custom-success">Keşfet</a>
                </div>
            </div>
        </div> -->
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
                                <?= excerpt($post['content']) ?>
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

    <!-- </div> -->
</div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 Bartın Tarihi (BPR201 Projesi) | Anıl ÇELİK</p>
        
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Üye Girişi</h5>
        </div>
          
        </div>
        
        <div class="modal-content">
            
            <div class="modal-body">
                <form action="islem_giris.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="kullanici_adi" class="form-label">Kullanıcı Adı veya E-posta</label>
                        <input type="text" class="form-control" id="kullanici_adi" name="kullanici_adi" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="parola" class="form-label">Parola</label>
                        <input type="password" class="form-control" id="parola" name="parola" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="giris_yap" class="btn btn-primary">Giriş Yap</button>
                    </div>

                    <p class="mt-3 text-center">
                        Hesabınız yok mu? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Kayıt Ol</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div> </button>
        </div>
      </div>
    </div>
  </div>

</body>
</html>


