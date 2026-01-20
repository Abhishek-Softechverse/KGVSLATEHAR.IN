<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM members WHERE mobile = ?");
    $stmt->execute([$mobile]);
    $member = $stmt->fetch();

    if (!$member) {
        $error = "मोबाइल नंबर गलत है";
    } elseif ($member['status'] !== 'approved') {
        $error = "आपका आवेदन अभी स्वीकृत नहीं हुआ है";
    } elseif (!password_verify($password, $member['password'])) {
        $error = "पासवर्ड गलत है";
    } else {
        $_SESSION['member_id'] = $member['id'];
        header("Location: member-dashboard.php");
        exit;
    }
}
?>

<section class="section-block">
    <h1 class="page-title">सदस्य लॉगिन</h1>

    <?php if ($error): ?>
        <div class="form-alert error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="membership-form">

        <label>मोबाइल नंबर</label>
        <input type="text" name="mobile" required>

        <label>पासवर्ड</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn" style="margin-top:20px;">
            लॉगिन करें
        </button>

    </form>
</section>

<?php include "../includes/footer.php"; ?>
