<?php
include "../includes/header.php";
?>

<section class="section-block">
    <div class="content-center">
        <h2><?= ($lang=='hi') ? 'धन्यवाद!' : 'Thank You for Your Support'; ?></h2>
        <p>
            <?= ($lang=='hi')
                ? 'आपके योगदान से ग्रामीण भारत का भविष्य बेहतर होगा।'
                : 'Your contribution helps build a better future for rural India.'; ?>
        </p>

        <a href="index.php" class="btn" style="margin-top:20px;">
            <?= ($lang=='hi') ? 'मुखपृष्ठ पर जाएं' : 'Return to Home'; ?>
        </a>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
