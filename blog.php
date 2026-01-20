<?php
include "../includes/header.php";
require __DIR__ . '/includes/db.php';";

$posts = $pdo->query(
    "SELECT * FROM posts ORDER BY created_at DESC"
)->fetchAll();
?>

<section class="section-block">
    <h1 class="page-title">Blog</h1>

    <?php foreach ($posts as $post): ?>
        <div class="info-card">
            <h3><?= htmlspecialchars($post['title']); ?></h3>
            <small><?= date("d M Y", strtotime($post['created_at'])); ?></small>
            <p><?= substr(strip_tags($post['content']), 0, 200); ?>...</p>

            <a href="blog_detail.php?id=<?= $post['id']; ?>" class="btn">
                Read More
            </a>
        </div>
    <?php endforeach; ?>
</section>

<?php include "../includes/footer.php"; ?>
