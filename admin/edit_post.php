<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $pdo->prepare(
        "UPDATE posts SET title=?, content=? WHERE id=?"
    );
    $stmt->execute([$title, $content, $id]);

    header("Location: posts.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog Post</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-content">
    <h2>Edit Blog Post</h2>

    <form method="post">
        <input type="text" name="title"
               value="<?= htmlspecialchars($post['title']); ?>" required>

        <textarea name="content" rows="10" required>
<?= htmlspecialchars($post['content']); ?>
        </textarea>

        <button class="admin-btn">Update</button>
    </form>
</div>

</body>
</html>
