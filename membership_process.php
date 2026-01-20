<?php
require __DIR__ . '/includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $aadhaar_last4 = $_POST['aadhaar_last4'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO members
        (name, father_name, mobile, address, aadhaar_last4, password, status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $name,
        $father_name,
        $mobile,
        $address,
        $aadhaar_last4,
        $password
    ]);

    // ✅ Redirect with success flag
    header("Location: membership.php?success=1");
    exit;
}
