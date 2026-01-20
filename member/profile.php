<?php
require_once "../includes/auth_member.php";
include "../includes/db.php";

/* Fetch member details */
$stmt = $pdo->prepare("
    SELECT name, father_name, mobile, address, aadhaar_last4, status, profile_photo
    FROM members
    WHERE id = ?
");
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch();
?>

<?php include "../includes/header.php"; ?>

<div class="profile-container">
    <h2>मेरी प्रोफ़ाइल</h2>

    <!-- PROFILE PHOTO SECTION -->
    <div class="profile-photo-section" style="margin-bottom:20px;">
        <?php if (!empty($member['profile_photo'])): ?>
            <img
                src="/kgvs-ngo/uploads/members/<?= htmlspecialchars($member['profile_photo']); ?>"
                alt="Profile Photo"
                style="width:150px;height:150px;object-fit:cover;border-radius:8px;border:1px solid #ccc;"
            >
        <?php else: ?>
            <p><em>कोई प्रोफ़ाइल फोटो अपलोड नहीं की गई है।</em></p>
        <?php endif; ?>
    </div>

    <!-- PROFILE DETAILS -->
    <div class="profile-card">
        <p><strong>पूरा नाम:</strong> <?= htmlspecialchars($member['name']); ?></p>
        <p><strong>पिता का नाम:</strong> <?= htmlspecialchars($member['father_name']); ?></p>
        <p><strong>मोबाइल नंबर:</strong> <?= htmlspecialchars($member['mobile']); ?></p>
        <p><strong>पता:</strong> <?= nl2br(htmlspecialchars($member['address'])); ?></p>
        <p><strong>आधार (अंतिम 4 अंक):</strong> ****<?= htmlspecialchars($member['aadhaar_last4']); ?></p>
        <p><strong>सदस्य स्थिति:</strong> <?= ucfirst($member['status']); ?></p>
    </div>

    <!-- ACTIONS -->
    <div class="profile-actions">
        <a href="/kgvs-ngo/member/dashboard.php" class="dashboard-btn">
            ⬅ डैशबोर्ड पर वापस जाएँ
        </a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
