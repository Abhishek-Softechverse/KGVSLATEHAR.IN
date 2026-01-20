<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $stmt = $pdo->prepare(
        "INSERT INTO programs (title, description) VALUES (?, ?)"
    );
    $stmt->execute([$title, $desc]);

    header("Location: programs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Program</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-content">
    <h2>Add Program</h2>

    <form method="post">
        <input type="text" name="title" placeholder="Program Title" required>
        <textarea name="description" rows="6" placeholder="Program Description" required></textarea>
        <button class="admin-btn">Save Program</button>
    </form>
</div>

</body>
</html>
