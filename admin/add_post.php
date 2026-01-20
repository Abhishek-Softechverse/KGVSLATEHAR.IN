<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $pdo->prepare(
        "INSERT INTO posts (title, content) VALUES (?, ?)"
    );
    $stmt->execute([$title, $content]);

    header("Location: posts.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Post</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-content">
    <h2>Add Blog Post</h2>

    <form method="post">
        <input type="text" name="title" placeholder="Post Title" required>
        <textarea name="content" rows="10" placeholder="Post Content" required></textarea>
        <button class="admin-btn">Publish</button>
    </form>
</div>

</body>
</html>
