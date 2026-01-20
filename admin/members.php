<?php
require_once "auth.php";
include "../includes/db.php";

/* Fetch all members */
$stmt = $pdo->query("SELECT id, name, mobile, status FROM members ORDER BY id DESC");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Members Management</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">

    <div class="admin-sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="members.php" class="active">Members</a>
        <a href="messages.php">Messages</a>
        <a href="posts.php">Blog Posts</a>
        <a href="programs.php">Programs</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="admin-content">

        <div class="admin-topbar">
            <h3>Members Management</h3>
            <span><?= date("d M Y"); ?></span>
        </div>

        <table class="admin-table">
            <tr>
                <th>Name</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['name']) ?></td>
                    <td><?= htmlspecialchars($m['mobile']) ?></td>
                    <td>
                        <strong><?= ucfirst($m['status']) ?></strong>
                    </td>
                    <td>
                        <a class="btn approve"
                           href="update_status.php?id=<?= $m['id'] ?>&status=approved">
                           Approve
                        </a>

                        <a class="btn reject"
                           href="update_status.php?id=<?= $m['id'] ?>&status=rejected">
                           Reject
                        </a>

                        <a class="btn disable"
                           href="update_status.php?id=<?= $m['id'] ?>&status=disabled">
                           Disable
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    </div>
</div>

</body>
</html>
