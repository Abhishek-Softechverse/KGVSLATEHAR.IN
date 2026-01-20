<?php
require_once "../includes/auth_member.php";
include "../includes/db.php";

$stmt = $pdo->prepare("
    SELECT name, mobile, status, profile_photo 
    FROM members 
    WHERE id = ?
");
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include "../includes/header.php"; ?>

<div class="dashboard-container">

    <div class="dashboard-card">

        <?php
        if (!empty($member['profile_photo'])) {
            $photoPath = "/kgvs-ngo/uploads/members/" . $member['profile_photo'];
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . $photoPath)) {
                echo "<img src='$photoPath' alt='Profile Photo'>";
            }
        } else {
            echo "<img src='/kgvs-ngo/assets/images/user.png' alt='Default Photo'>";
        }
        ?>

        <h2>स्वागत है, <?= htmlspecialchars($member['name']); ?> 👋</h2>

        <p><strong>मोबाइल नंबर:</strong> <?= htmlspecialchars($member['mobile']); ?></p>

        <p>
            <strong>सदस्य स्थिति:</strong>
            <span class="member-status"><?= ucfirst($member['status']); ?></span>
        </p>

    </div>

    <div class="dashboard-actions">

        <a href="/kgvs-ngo/member/profile.php" class="dashboard-btn">
            👤 मेरी प्रोफ़ाइल
        </a>

        <a href="/kgvs-ngo/member/upload_photo.php" class="dashboard-btn">
            📷 प्रोफ़ाइल फोटो अपलोड करें
        </a>

        <a href="/kgvs-ngo/member/membership_card.php" target="_blank" class="dashboard-btn">
            🪪 सदस्यता कार्ड डाउनलोड करें
        </a>

        <a href="/kgvs-ngo/public/logout.php" class="dashboard-btn logout">
            🚪 लॉगआउट
        </a>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
