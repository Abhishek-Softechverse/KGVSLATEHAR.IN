<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

/* Fetch donations */
$donations = $pdo->query(
    "SELECT * FROM donations ORDER BY created_at DESC"
)->fetchAll();

/* Calculate total donation */
$totalAmount = $pdo->query(
    "SELECT SUM(amount) FROM donations"
)->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Donations</title>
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
            <h3>Donations</h3>
            <strong>Total Collected: ₹<?= $totalAmount ?? 0; ?></strong>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Donor Name</th>
                    <th>Email</th>
                    <th>Amount (₹)</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($donations) > 0): ?>
                    <?php foreach ($donations as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['donor_name']); ?></td>
                            <td><?= htmlspecialchars($d['email']); ?></td>
                            <td><?= htmlspecialchars($d['amount']); ?></td>
                            <td><?= date("d M Y", strtotime($d['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No donations recorded.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
