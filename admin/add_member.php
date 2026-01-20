<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare(
        "INSERT INTO members (name, email, status) VALUES (?, ?, ?)"
    );
    $stmt->execute([$name, $email, $status]);

    header("Location: members.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-content">
    <h2>Add Member</h2>

    <form method="post">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>

        <select name="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button class="admin-btn">Add Member</button>
    </form>
</div>

</body>
</html>
