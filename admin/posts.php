<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

$posts = $pdo->query(
    "SELECT * FROM posts ORDER BY created_at DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Blog Posts</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <div class="admin-sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="members.php">Members</a>
        <a href="messages.php">Messages</a>
        <a href="posts.php">Blog Posts</a>
        <a href="donations.php">Donations</a>
        <a href="logout.php">Logout</a>
        <a href="programs.php">Programs</a>

    </div>

    <!-- CONTENT -->
    <div class="admin-content">

        <div class="admin-topbar">
            <h3>Blog Posts</h3>
            <a href="add_post.php" class="admin-btn">+ Add Post</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= htmlspecialchars($post['title']); ?></td>
                        <td><?= date("d M Y", strtotime($post['created_at'])); ?></td>
                        <td>
                            <a href="edit_post.php?id=<?= $post['id']; ?>" class="admin-btn">Edit</a>
                            <a href="delete_post.php?id=<?= $post['id']; ?>" 
                               class="admin-btn"
                               onclick="return confirm('Delete this post?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
