<?php
require_once "auth.php";
include "../includes/db.php";

$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

$allowed = ['approved', 'rejected', 'disabled'];

if ($id && in_array($status, $allowed)) {
    $stmt = $pdo->prepare("UPDATE members SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: members.php");
exit;
