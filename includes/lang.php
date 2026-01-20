<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Set default language */
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'hi';
}

/* Change language */
if (isset($_GET['lang'])) {
    if ($_GET['lang'] === 'en' || $_GET['lang'] === 'hi') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

/* Language texts */
$lang = $_SESSION['lang'];

$text = [

    'hi' => [
        'site_name' => 'कृषि ग्राम विकास समिति, लातेहार',
        'tagline' => 'ग्रामीण भारत के सतत विकास के लिए समर्पित',
        'home' => 'होम',
        'about' => 'हमारे बारे में',
        'programs' => 'कार्यक्रम',
        'blog' => 'ब्लॉग',
        'contact' => 'संपर्क करें',
        'join' => 'सदस्य बनें',
        'member_login' => 'सदस्य लॉगिन'
    ],

    'en' => [
        'site_name' => 'Krishi Gram Vikash Samiti, Latehar',
        'tagline' => 'Dedicated to sustainable rural development',
        'home' => 'Home',
        'about' => 'About',
        'programs' => 'Programs',
        'blog' => 'Blog',
        'contact' => 'Contact',
        'join' => 'Become a Member',
        'member_login' => 'Member Login'
    ]
];
