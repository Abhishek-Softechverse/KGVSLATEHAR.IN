<?php
include_once __DIR__ . "/lang.php";
?>
<!DOCTYPE html>
<html lang="<?= ($lang=='hi') ? 'hi' : 'en'; ?>">
<head>
    <meta charset="UTF-8">
    <title>Krishi Gram Vikash Samiti, Latehar</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans&family=Noto+Sans+Devanagari&display=swap" rel="stylesheet">

    <!-- ✅ SINGLE SOURCE OF CSS (DO NOT CHANGE PATH) -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

<header class="header">

    <div class="logo">
        <?= ($lang=='hi')
            ? 'कृषि ग्राम विकास समिति, लातेहार'
            : 'Krishi Gram Vikash Samiti, Latehar'; ?>
    </div>

    <nav class="header-nav">
        <a href="/">Home</a>
        <a href="/about.php">About</a>
        <a href="/programs.php">Programs</a>
        <a href="/blog.php">Blog</a>
        <a href="/gallery.php">Gallery</a>
        <a href="/contact.php">Contact</a>
        <a href="/donate.php">Donate</a>
    </nav>

    <div class="header-right">
        <div class="lang-switch">
            <a href="?lang=hi">हिन्दी</a> |
            <a href="?lang=en">English</a>
        </div>

        <a href="/membership.php" class="header-member-btn">
            <?= ($lang=='hi') ? 'सदस्य बनें' : 'Become a Member'; ?>
        </a>
        <a href="/member/member-login.php" class="header-member-btn">
    Member Login
</a>


        <a href="../admin/login.php" class="admin-login-btn">
            Admin
        </a>
    </div>

</header>
