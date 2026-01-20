<?php
require __DIR__ . '/includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if ($name && $email && $message) {

        $stmt = $pdo->prepare(
            "INSERT INTO contact_messages (name, email, message)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $email, $message]);

        header("Location: contact_success.php");
        exit;
    } else {
        echo "All fields are required.";
    }
}
