<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

$programs = $pdo->query(
    "SELECT * FROM programs ORDER BY created_at DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Programs</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">

    <div class="admin-sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="members.php">Members</a>
        <a href="programs.php">Programs</a>
        <a href="posts.php">Blog</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="admin-content">
        <div class="admin-topbar">
            <h3>Programs</h3>
            <a href="add_program.php" class="admin-btn">+ Add Program</a>
        </div>

        <table class="admin-table">
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php foreach ($programs as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['title']); ?></td>
                <td><?= date("d M Y", strtotime($p['created_at'])); ?></td>
                <td>
                    <a href="edit_program.php?id=<?= $p['id']; ?>" class="admin-btn">Edit</a>
                    <a href="delete_program.php?id=<?= $p['id']; ?>"
                       class="admin-btn"
                       onclick="return confirm('Delete this program?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
