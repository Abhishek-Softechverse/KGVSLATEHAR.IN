<?php
require_once "../includes/auth_member.php";
include "../includes/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
        $error = "कृपया एक वैध फोटो चुनें।";
    } else {

        $file = $_FILES['photo'];
        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize = 1024 * 1024; // 1MB

        if (!in_array($file['type'], $allowedTypes)) {
            $error = "केवल JPG या PNG फ़ाइल मान्य है।";
        } elseif ($file['size'] > $maxSize) {
            $error = "फोटो का आकार 1MB से अधिक नहीं होना चाहिए।";
        } else {

            $ext = ($file['type'] === 'image/png') ? '.png' : '.jpg';
            $fileName = 'member_' . $_SESSION['member_id'] . $ext;
            $uploadPath = "../uploads/members/" . $fileName;

            // Delete old photo if exists
            if (file_exists($uploadPath)) {
                unlink($uploadPath);
            }

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

                $stmt = $pdo->prepare(
                    "UPDATE members SET profile_photo = ? WHERE id = ?"
                );
                $stmt->execute([$fileName, $_SESSION['member_id']]);

                $success = "फोटो सफलतापूर्वक अपडेट हो गई है।";
            } else {
                $error = "फोटो अपलोड करने में समस्या आई।";
            }
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="profile-container">
    <h2>प्रोफ़ाइल फोटो अपलोड करें</h2>

    <?php if ($error): ?>
        <div class="form-alert error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="form-alert success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="photo" accept="image/jpeg,image/png" required>
        <button type="submit">फोटो अपलोड करें</button>
    </form>

    <br>
    <a href="/kgvs-ngo/member/dashboard.php" class="dashboard-btn">
        ⬅ डैशबोर्ड पर वापस जाएँ
    </a>
</div>

<?php include "../includes/footer.php"; ?>
