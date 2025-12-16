<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/contact.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body class="contact-page">
    <div class="session">
        <?php if (!empty($success)): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form action="index.php?controller=contact&action=send" method="POST" class="contact-form">
            <form action="index.php?controller=contact&action=send" method="POST" class="contact-form">
                <h2>Liên hệ với chúng tôi</h2>

                <label for="name">Họ và tên:</label>
                <?php if (isset($user)): ?>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" readonly>
                <?php else: ?>
                <input type="text" name="name" required>
                <?php endif; ?>

                <label for="email">Email:</label>
                <?php if (isset($user)): ?>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                <?php else: ?>
                <input type="email" name="email" required>
                <?php endif; ?>

                <label for="subject">Tiêu đề:</label>
                <input type="text" name="subject" required>

                <label for="message">Nội dung:</label>
                <textarea name="message" rows="5" required></textarea>

                <button type="submit">Gửi liên hệ</button>
            </form>

        </form>
    </div>
    <?php include 'views/layouts/newsletter.php'; ?>
    <?php include  'views/layouts/footer.php'; ?>
</body>

</html>