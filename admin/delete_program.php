<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM programs WHERE id=?");
$stmt->execute([$id]);

header("Location: programs.php");
exit;
