<?php
include "../includes/header.php";
require __DIR__ . '/includes/db.php';

/* HANDLE FORM SUBMIT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("
        INSERT INTO donations
        (donor_name, donor_email, donor_phone, amount, payment_method)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['donor_name'],
        $_POST['donor_email'],
        $_POST['donor_phone'],
        $_POST['amount'],
        'PhonePe'
    ]);

    // Redirect to PhonePe after saving data
    header("Location: https://phon.pe/lfza7xxh");
    exit;
}
?>

<section class="section-block">
    <h1 class="page-title"><?= ($lang=='hi') ? 'दान करें' : 'Donate'; ?></h1>

    <p style="text-align:center; max-width:700px; margin:20px auto;">
        <?= ($lang=='hi')
            ? 'आपका दान ग्रामीण विकास में महत्वपूर्ण भूमिका निभाता है।'
            : 'Your donation plays a vital role in rural development.'; ?>
    </p>

    <!-- DONATION FORM -->
    <form method="POST" class="membership-form" style="max-width:500px; margin:auto;">

        <label><?= ($lang=='hi') ? 'पूरा नाम' : 'Full Name'; ?></label>
        <input type="text" name="donor_name" required>

        <label>Email</label>
        <input type="email" name="donor_email" required>

        <label><?= ($lang=='hi') ? 'मोबाइल नंबर' : 'Phone Number'; ?></label>
        <input type="text" name="donor_phone" required>

        <label><?= ($lang=='hi') ? 'राशि (₹)' : 'Amount (₹)'; ?></label>
        <input type="number" name="amount" min="1" required>

        <button type="submit" class="btn" style="width:100%; margin-top:20px;">
            <?= ($lang=='hi') ? 'PhonePe से भुगतान करें' : 'Pay via PhonePe'; ?>
        </button>

    </form>
</section>

<?php include "../includes/footer.php"; ?>
