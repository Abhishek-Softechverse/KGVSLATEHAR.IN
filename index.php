<?php
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/db.php';

$lang = $lang ?? 'hi';

/* ===== DYNAMIC COUNTS ===== */
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM members");
$row = mysqli_fetch_assoc($result);
$totalMembers = $row['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM members WHERE status='active'");
$row = mysqli_fetch_assoc($result);
$activeMembers = $row['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM programs");
$row = mysqli_fetch_assoc($result);
$totalPrograms = $row['total'];
?>


<!-- ================= HERO SECTION ================= -->
<section class="hero">
    <h1>
        <?= ($lang=='hi')
            ? 'कृषि ग्राम विकास समिति, लातेहार'
            : 'Krishi Gram Vikash Samiti, Latehar'; ?>
    </h1>

    <p>
        <?= ($lang=='hi')
            ? 'ग्रामीण विकास और सशक्तिकरण के लिए समर्पित'
            : 'Dedicated to rural development and empowerment'; ?>
    </p>

    <div class="hero-buttons">
        <a href="membership.php" class="btn-hero primary">
            <?= ($lang=='hi') ? 'सदस्य बनें' : 'Become a Member'; ?>
        </a>

        <a href="donate.php" class="btn-hero secondary">
            <?= ($lang=='hi') ? 'दान करें' : 'Donate Now'; ?>
        </a>
    </div>
</section>

<!-- ================= IMPACT / STATS ================= -->
<section class="impact-section">

    <div class="impact-stats">

        <div class="impact-box">
            <div class="impact-icon">👥</div>
            <h2><?= $totalMembers; ?></h2>
            <p><?= ($lang=='hi') ? 'कुल सदस्य' : 'Total Members'; ?></p>
        </div>

        <div class="impact-box">
            <div class="impact-icon">✅</div>
            <h2><?= $activeMembers; ?></h2>
            <p><?= ($lang=='hi') ? 'सक्रिय सदस्य' : 'Active Members'; ?></p>
        </div>

        <div class="impact-box">
            <div class="impact-icon">📋</div>
            <h2><?= $totalPrograms; ?></h2>
            <p><?= ($lang=='hi') ? 'कार्यक्रम' : 'Programs'; ?></p>
        </div>

    </div>

    <div class="impact-about">
        <h2><?= ($lang=='hi') ? 'हमारे बारे में' : 'About Us'; ?></h2>

        <p>
            <?= ($lang=='hi')
                ? 'कृषि ग्राम विकास समिति ग्रामीण क्षेत्रों में कृषि, शिक्षा, महिला सशक्तिकरण और सामाजिक विकास के लिए कार्य करने वाला एक गैर-सरकारी संगठन है।'
                : 'Krishi Gram Vikash Samiti is a non-governmental organization working in rural areas for agriculture development, education, women empowerment and social upliftment.'; ?>
        </p>

        <a href="about.php" class="btn-outline">
            <?= ($lang=='hi') ? 'और पढ़ें' : 'Read More'; ?>
        </a>
    </div>

</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="section-block light-bg">

    <h2 class="center-heading">
        <?= ($lang=='hi') ? 'हमें क्यों चुनें' : 'Why Choose Us'; ?>
    </h2>

    <p class="content-center">
        <?= ($lang=='hi')
            ? 'हम पारदर्शिता, स्थानीय भागीदारी और दीर्घकालिक सामाजिक प्रभाव के लिए प्रतिबद्ध हैं।'
            : 'We are committed to transparency, local participation, and long-term social impact.'; ?>
    </p>

    <div class="three-column" style="margin-top:30px;">

        <div class="info-card">
            <h3><?= ($lang=='hi') ? 'पारदर्शिता' : 'Transparency'; ?></h3>
            <p><?= ($lang=='hi') ? 'सभी गतिविधियों और निधियों में पूर्ण पारदर्शिता।' : 'Complete transparency in all funds and activities.'; ?></p>
        </div>

        <div class="info-card">
            <h3><?= ($lang=='hi') ? 'स्थानीय विशेषज्ञता' : 'Local Expertise'; ?></h3>
            <p><?= ($lang=='hi') ? 'स्थानीय समुदायों के साथ मिलकर कार्य।' : 'Working closely with local communities.'; ?></p>
        </div>

        <div class="info-card">
            <h3><?= ($lang=='hi') ? 'स्थायी प्रभाव' : 'Lasting Impact'; ?></h3>
            <p><?= ($lang=='hi') ? 'दीर्घकालिक सकारात्मक परिवर्तन पर केंद्रित।' : 'Focused on long-term positive change.'; ?></p>
        </div>

    </div>

</section>

<!-- ================= WHAT WE DO ================= -->
<section class="section-block">

    <h2 class="center-heading">
        <?= ($lang=='hi') ? 'हम क्या करते हैं' : 'What We Do'; ?>
    </h2>

    <div class="program-grid">

        <div class="program-item">
            <img src="/assets/images/agriculture.jpg" alt="Agriculture">
            <h3><?= ($lang=='hi') ? 'कृषि विकास' : 'Agriculture Development'; ?></h3>
            <p><?= ($lang=='hi')
                ? 'आधुनिक और जैविक कृषि तकनीकों का प्रशिक्षण।'
                : 'Training in modern and organic farming techniques.'; ?></p>
        </div>

        <div class="program-item">
            <img src="/assets/images/women.jpg" alt="Women Empowerment">
            <h3><?= ($lang=='hi') ? 'महिला सशक्तिकरण' : 'Women Empowerment'; ?></h3>
            <p><?= ($lang=='hi')
                ? 'कौशल विकास और आत्मनिर्भरता कार्यक्रम।'
                : 'Skill development and self-reliance programs.'; ?></p>
        </div>

        <div class="program-item">
            <img src="/assets/images/education.jpg" alt="Education">
            <h3><?= ($lang=='hi') ? 'शिक्षा और जागरूकता' : 'Education & Awareness'; ?></h3>
            <p><?= ($lang=='hi')
                ? 'ग्रामीण बच्चों और युवाओं के लिए शिक्षा।'
                : 'Education initiatives for rural children and youth.'; ?></p>
        </div>

    </div>

</section>

<!-- ================= FINAL CTA ================= -->
<section class="footer-cta">
    <div class="footer-cta-content">
        <h2><?= ($lang=='hi') ? 'ग्रामीण परिवर्तन का हिस्सा बनें' : 'Be a Part of Rural Transformation'; ?></h2>
        <p>
            <?= ($lang=='hi')
                ? 'सदस्य बनकर या दान देकर ग्रामीण भारत का भविष्य संवारें।'
                : 'Support rural India by becoming a member or contributing towards sustainable development.'; ?>
        </p>

        <div class="footer-cta-buttons">
            <a href="membership.php" class="btn">
                <?= ($lang=='hi') ? 'सदस्य बनें' : 'Become a Member'; ?>
            </a>

            <a href="donate.php" class="btn btn-outline-light">
                <?= ($lang=='hi') ? 'दान करें' : 'Donate Now'; ?>
            </a>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
