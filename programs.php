<?php
include "../includes/header.php";
include "../includes/db.php";

$programs = $pdo->query(
    "SELECT * FROM programs ORDER BY created_at DESC"
)->fetchAll();
?>

<section class="section-block">
    <h1 class="page-title">Our Programs</h1>

    <div class="program-grid">
        <?php foreach ($programs as $p): ?>
            <div class="program-item">
                <h3><?= htmlspecialchars($p['title']); ?></h3>
                <p><?= nl2br(htmlspecialchars($p['description'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
