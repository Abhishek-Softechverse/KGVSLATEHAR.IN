<?php
include "../includes/header.php";
require __DIR__ . '/includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch();
?>

<section class="section-block">
    <h1><?= htmlspecialchars($post['title']); ?></h1>
    <small><?= date("d M Y", strtotime($post['created_at'])); ?></small>

    <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
</section>

<?php include "../includes/footer.php"; ?>
