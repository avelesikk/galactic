<?php
require_once 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$newsItem = $stmt->fetch();

if (!$newsItem) {
    header('Location: index.php');
    exit;
}

function formatDate($dateStr) {
    $date = new DateTime($dateStr);
    return $date->format('d.m.Y');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($newsItem['title']); ?> — Галактический вестник</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">
            <img src="images/Layer_x0020_1.png" alt="Логотип" class="logo">
                <span class="logo-text">Галактический<br>вестник</span>
            </a>
        </div>
    </header>
    <div class="container">
        <nav class="breadcrumbs">
            <a href="index.php">Главная</a>
            <span> / </span>
            <span><?php echo htmlspecialchars($newsItem['title']); ?></span>
        </nav>
    </div>
    <article class="news-section">
        <div class="container">
            <h1 class="detail-title"><?php echo htmlspecialchars($newsItem['title']); ?></h1>
            <span class="detail-date"><?php echo formatDate($newsItem['date']); ?></span>
            <div class="detail-content">
                <div class="detail-text">
                    <p class="detail-lead"><?php echo htmlspecialchars($newsItem['announce']); ?></p>
                    <?php 
                    $paragraphs = explode("\n", $newsItem['content']);
                    foreach ($paragraphs as $paragraph) {
                        $paragraph = trim($paragraph);
                        if (!empty($paragraph)) {
                            echo '<p>' . htmlspecialchars($paragraph) . '</p>';
                        }
                    }
                    ?>
                    <a href="index.php" class="btn btn-outline back-link">Назад к новостям</a>
                </div>
                <div class="detail-image-wrap">
                    <img src="images/<?php echo htmlspecialchars($newsItem['image']); ?>" alt="" class="detail-image">
                </div>
            </div>
        </div>
    </article>
    <footer class="footer">
        <div class="container">
            <p class="footer-text">© 2023 — 2412 «Галактический вестник»</p>
        </div>
    </footer>
</body>
</html>
