<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['member_id'])) {
    header("Location: member-login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch();

include "../includes/header.php";
?>

<section class="section-block">

    <h1 class="page-title">सदस्य डैशबोर्ड</h1>

    <p><strong>नाम:</strong> <?= htmlspecialchars($member['name']); ?></p>
    <p><strong>मोबाइल:</strong> <?= htmlspecialchars($member['mobile']); ?></p>
    <p><strong>स्थिति:</strong> <?= htmlspecialchars($member['status']); ?></p>

    <a href="member-logout.php" class="btn" style="margin-top:20px;">
        लॉगआउट
    </a>

</section>

<?php include "../includes/footer.php"; ?>
