<?php include "../includes/header.php"; ?>

<section class="section-block light-bg">
    <h1 class="page-title">
        <?= ($lang=='hi') ? 'हमारे बारे में' : 'About Us'; ?>
    </h1>

    <div class="breadcrumb" style="text-align:center;">
        <a href="index.php">Home</a>
        <span>›</span>
        <span><?= ($lang=='hi') ? 'हमारे बारे में' : 'About'; ?></span>
    </div>
</section>

<section class="section-block">
    <div class="two-column">
        <div>
            <h2><?= ($lang=='hi') ? 'हम कौन हैं' : 'Who We Are'; ?></h2>
            <p>
                <?= ($lang=='hi')
                    ? 'कृषि ग्राम विकास समिति, लातेहार एक गैर-सरकारी संगठन है जो ग्रामीण विकास हेतु कृषि, शिक्षा और सामाजिक सशक्तिकरण के क्षेत्र में कार्य करता है।'
                    : 'Krishi Gram Vikash Samiti, Latehar is a non-governmental organization working for agriculture, education and rural empowerment.'; ?>
            </p>
        </div>

        <div class="info-card">
            <h3><?= ($lang=='hi') ? 'कार्य क्षेत्र' : 'Working Areas'; ?></h3>
            <p>Agriculture, Education, Women Empowerment</p>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
