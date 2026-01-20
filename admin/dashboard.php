<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

/* ===== DYNAMIC COUNTS ===== */
$totalMembers = $pdo->query(
    "SELECT COUNT(*) FROM members"
)->fetchColumn();

$activeMembers = $pdo->query(
    "SELECT COUNT(*) FROM members WHERE status='active'"
)->fetchColumn();

$totalPosts = $pdo->query(
    "SELECT COUNT(*) FROM posts"
)->fetchColumn();

$totalMessages = $pdo->query(
    "SELECT COUNT(*) FROM contact_messages"
)->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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
            <h3>Dashboard Overview</h3>
            <span><?= date("d M Y"); ?></span>
        </div>

        <!-- DASHBOARD STATS -->
        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Total Members</h3>
                <p><?= $totalMembers; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Active Members</h3>
                <p><?= $activeMembers; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Blog Posts</h3>
                <p><?= $totalPosts; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Contact Messages</h3>
                <p><?= $totalMessages; ?></p>
            </div>

        </div>

    </div>
</div>

</body>
</html>
