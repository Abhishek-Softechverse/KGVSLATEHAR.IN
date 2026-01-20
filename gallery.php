<?php include "../includes/header.php"; ?>

<section class="section-block light-bg">
    <h1 class="page-title"><?= ($lang=='hi') ? 'गैलरी' : 'Gallery'; ?></h1>
    <p style="text-align:center;">
        <?= ($lang=='hi') ? 'हमारी गतिविधियों की झलकियाँ' : 'Glimpses of our activities'; ?>
    </p>
</section>

<section class="section-block">
    <div class="gallery">
        <img src="../assets/images/gallery/g1.jpg" alt="Gallery Image 1">
        <img src="../assets/images/gallery/g2.jpg" alt="Gallery Image 2">
        <img src="../assets/images/gallery/g3.jpg" alt="Gallery Image 3">
    </div>
</section>

<?php include "../includes/footer.php"; ?>
