<?php
require __DIR__ . '/includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = trim($_POST['donor_name']);
    $email  = trim($_POST['email']);
    $amount = intval($_POST['amount']);

    // Save donation record
    $stmt = $pdo->prepare(
        "INSERT INTO donations (donor_name, email, amount)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$name, $email, $amount]);

    // Redirect to PhonePe payment link
    header("Location: https://phon.pe/lfza7xxh");
    exit;
}
