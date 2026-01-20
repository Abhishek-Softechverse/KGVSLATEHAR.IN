<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['member_id'])) {
    header("Location: /kgvs-ngo/public/login.php");
    exit;
}
