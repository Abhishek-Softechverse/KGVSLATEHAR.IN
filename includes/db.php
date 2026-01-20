<?php
$host = "localhost";
$user = "csdlmhrl_Abhishek";
$pass = "Abhi@8709";
$dbname = "csdlmhrl_kgvsngo";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
