<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $mobile   = trim($_POST['mobile']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT * FROM members 
        WHERE mobile = ? 
        ORDER BY 
            CASE 
                WHEN status = 'approved' THEN 1 
                ELSE 2 
            END
        LIMIT 1
    ");
    $stmt->execute([$mobile]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($member && password_verify($password, $member['password'])) {

        if ($member['status'] === 'approved') {

            $_SESSION['member_id']     = $member['id'];
            $_SESSION['member_name']   = $member['name'];
            $_SESSION['member_mobile'] = $member['mobile'];

            header("Location: /kgvs-ngo/member/dashboard.php");
            exit;

        } else {
            $error = "आपका आवेदन अभी स्वीकृति में है।";
        }

    } else {
        $error = "गलत मोबाइल नंबर या पासवर्ड।";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="form-container">
    <h2>सदस्य लॉगिन</h2>

    <?php if ($error): ?>
        <div class="form-alert error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="mobile" placeholder="मोबाइल नंबर" required>
        <input type="password" name="password" placeholder="पासवर्ड" required>
        <button type="submit">लॉगिन करें</button>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
