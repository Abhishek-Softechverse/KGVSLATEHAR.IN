<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: members.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM members WHERE id=?");
$stmt->execute([$id]);

header("Location: members.php");
exit;
