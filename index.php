<?php
require_once 'db.php';
$perPage = 4;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

// последняя новость,самая свежая в базе
$stmt = $pdo->query("SELECT * FROM news ORDER BY date DESC LIMIT 1");
$latestNews = $stmt->fetch();

$totalNews = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$totalPages = ceil($totalNews / $perPage);
$stmt = $pdo->prepare("SELECT * FROM news ORDER BY date DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$news = $stmt->fetchAll();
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
    <title>Галактический вестник</title>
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
    <?php if ($latestNews): ?>
    <section class="hero">
        <img src="images/<?php echo htmlspecialchars($latestNews['image']); ?>" alt="" class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo htmlspecialchars($latestNews['title']); ?></h1>
                <p class="hero-desc"><?php echo htmlspecialchars($latestNews['announce']); ?></p>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <section class="news-section">
        <div class="container">
            <h2 class="section-title">Новости</h2>
            <div class="news-grid">
                <?php foreach ($news as $item): ?>
                <article class="news-card">
                    <span class="news-date"><?php echo formatDate($item['date']); ?></span>
                    <h3 class="news-title">
                        <a href="detail.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['title']); ?></a>
                    </h3>
                    <p class="news-announce"><?php echo htmlspecialchars($item['announce']); ?></p>
                    <a href="detail.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-arrow">Подробнее</a>
                </article>
                <?php endforeach; ?>
            </div>
            <?php if ($totalPages > 1): ?>
            <nav class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="index.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="index.php?page=<?php echo $page + 1; ?>" class="btn-arrow">→</a>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        </div>
    </section>
    <footer class="footer">
        <div class="container">
            <p class="footer-text">© 2023 — 2412 «Галактический вестник»</p>
        </div>
    </footer>
</body>
</html>