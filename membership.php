<?php 
require __DIR__ . '/includes/header.php';
?>
<section class="section-block">

    <h1 class="page-title">
        <?= ($lang=='hi') ? 'सदस्य बनें' : 'Become a Member'; ?>
    </h1>

    <div class="breadcrumb">
        <a href="index.php"><?= ($lang=='hi') ? 'होम' : 'Home'; ?></a>
        <span>›</span>
        <span><?= ($lang=='hi') ? 'सदस्य बनें' : 'Become a Member'; ?></span>
    </div>

    <form
        action="membership_process.php"
        method="POST"
        class="membership-form"
        style="max-width:600px; margin:40px auto;"
    >

        <!-- NAME -->
        <label><?= ($lang=='hi') ? 'पूरा नाम' : 'Full Name'; ?></label>
        <input type="text" name="name" required>

        <!-- FATHER NAME -->
        <label><?= ($lang=='hi') ? 'पिता का नाम' : 'Father’s Name'; ?></label>
        <input type="text" name="father_name" required>

        <!-- MOBILE -->
        <label><?= ($lang=='hi') ? 'मोबाइल नंबर' : 'Mobile Number'; ?></label>
        <input type="text" name="mobile" maxlength="10" required>

        <!-- ADDRESS -->
        <label><?= ($lang=='hi') ? 'पूरा पता' : 'Address'; ?></label>
        <textarea name="address" rows="3" required></textarea>

        <!-- AADHAAR LAST 4 -->
        <label>
            <?= ($lang=='hi')
                ? 'आधार नंबर के अंतिम 4 अंक'
                : 'Last 4 digits of Aadhaar'; ?>
        </label>
        <input type="text" name="aadhaar_last4" maxlength="4" required>

        <!-- PASSWORD (IMPORTANT FIX) -->
        <label><?= ($lang=='hi') ? 'पासवर्ड बनाएँ' : 'Create Password'; ?></label>
        <input type="password" name="password" required>

        <!-- TERMS -->
        <label style="margin-top:15px;">
            <input type="checkbox" required>
            <?= ($lang=='hi')
                ? 'मैं नियम और शर्तें स्वीकार करता/करती हूँ'
                : 'I accept the terms and conditions'; ?>
        </label>

        <!-- SUBMIT -->
        <button type="submit" class="btn" style="margin-top:25px;">
            <?= ($lang=='hi') ? 'आवेदन करें' : 'Submit Application'; ?>
        </button>

    </form>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
