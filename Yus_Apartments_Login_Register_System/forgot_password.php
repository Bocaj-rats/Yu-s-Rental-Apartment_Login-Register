<?php
require_once __DIR__ . '/config.php';
require_guest();

$documentTitle = 'Reset password | ' . APP_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? AND status = ? LIMIT 1');
        $stmt->execute([$email, 'active']);
        $user = $stmt->fetch();

        if ($user) {
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);
            $expiresAt = date('Y-m-d H:i:s', time() + 30 * 60);

            $invalidate = db()->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE user_id = ? AND used_at IS NULL'
            );
            $invalidate->execute([$user['id']]);

            $insert = db()->prepare(
                'INSERT INTO password_resets (user_id, token_hash, expires_at)
                 VALUES (?, ?, ?)'
            );
            $insert->execute([$user['id'], $tokenHash, $expiresAt]);

            log_activity((int)$user['id'], 'password_reset_requested', 'Password reset requested');

            if (DISPLAY_RESET_LINK) {
                redirect('reset_password.php?token=' . urlencode($rawToken));
            }
        }

        flash('success', 'If the email matches an account, the reset request has been processed.');
        redirect('login.php');
    }
}

require __DIR__ . '/includes/head.php';
?>
<main class="auth" id="main">
    <div class="auth-art" aria-hidden="true">
        <?php $facadeSeed = 7; require __DIR__ . '/includes/facade.php'; ?>
    </div>

    <div class="auth-main">
        <?php ui_brand(); ?>

        <div class="auth-body">
            <h1 class="auth-title">Reset your password</h1>
            <p class="lede">Enter the email you registered with and we will start a reset.</p>

            <form method="POST" class="stack" novalidate>
                <?= csrf_field() ?>

                <?php ui_field([
                    'id' => 'email', 'label' => 'Email', 'type' => 'email',
                    'value' => $_POST['email'] ?? '', 'autocomplete' => 'email',
                    'error' => $error, 'autofocus' => true,
                ]); ?>

                <button class="btn btn-primary btn-block" type="submit">Reset password</button>
            </form>

            <p class="aside-line">
                Remembered it? <a href="<?= e(APP_URL) ?>/login.php">Back to sign in</a>
            </p>
        </div>
    </div>
</main>
</body>
</html>
