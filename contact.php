<?php include "../includes/header.php"; ?>

<section class="section-block light-bg">
    <h1 class="page-title">
        <?= ($lang=='hi') ? 'संपर्क करें' : 'Contact Us'; ?>
    </h1>

    <div class="breadcrumb" style="text-align:center;">
        <a href="index.php">Home</a>
        <span>›</span>
        <span><?= ($lang=='hi') ? 'संपर्क' : 'Contact'; ?></span>
    </div>
</section>

<section class="section-block">
    <form action="contact_process.php" method="POST"
          class="membership-form" style="max-width:600px; margin:auto;">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Message</label>
        <textarea name="message" required></textarea>

        <button class="btn" type="submit">
            <?= ($lang=='hi') ? 'भेजें' : 'Send'; ?>
        </button>
    </form>
</section>

<?php include "../includes/footer.php"; ?>
