<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM programs WHERE id=?");
$stmt->execute([$id]);
$program = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare(
        "UPDATE programs SET title=?, description=? WHERE id=?"
    );
    $stmt->execute([$title, $description, $id]);

    header("Location: programs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Program</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-content">
    <h2>Edit Program</h2>

    <form method="post">
        <input type="text" name="title"
               value="<?= htmlspecialchars($program['title']); ?>" required>

        <textarea name="description" rows="6" required><?= htmlspecialchars($program['description']); ?></textarea>

        <button class="admin-btn">Update Program</button>
    </form>
</div>

</body>
</html>
