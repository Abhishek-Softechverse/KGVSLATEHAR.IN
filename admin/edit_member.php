<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

/* Validate ID */
if (!isset($_GET['id'])) {
    header("Location: members.php");
    exit;
}

$id = $_GET['id'];

/* Fetch member data */
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    header("Location: members.php");
    exit;
}

/* Update member */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare(
        "UPDATE members SET name=?, email=?, status=? WHERE id=?"
    );
    $stmt->execute([$name, $email, $status, $id]);

    header("Location: members.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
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
    </div>

    <!-- CONTENT -->
    <div class="admin-content">

        <div class="admin-topbar">
            <h3>Edit Member</h3>
            <a href="members.php" class="admin-btn">← Back</a>
        </div>

        <form method="post" style="max-width:500px;">

            <label>Name</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($member['name']); ?>"
                   required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($member['email']); ?>"
                   required>

            <label>Status</label>
            <select name="status">
                <option value="active"
                    <?= ($member['status'] == 'active') ? 'selected' : ''; ?>>
                    Active
                </option>
                <option value="inactive"
                    <?= ($member['status'] == 'inactive') ? 'selected' : ''; ?>>
                    Inactive
                </option>
            </select>

            <button type="submit" class="admin-btn">Update Member</button>

        </form>

    </div>
</div>

</body>
</html>
