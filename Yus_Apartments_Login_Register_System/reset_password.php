<?php
require_once __DIR__ . '/config.php';
require_guest();

$documentTitle = 'New password | ' . APP_NAME;
$rawToken = trim($_GET['token'] ?? $_POST['token'] ?? '');
$error = '';
$tokenRecord = null;

if ($rawToken !== '') {
    $tokenHash = hash('sha256', $rawToken);
    $stmt = db()->prepare(
        'SELECT id, user_id, expires_at, used_at
         FROM password_resets WHERE token_hash = ? LIMIT 1'
    );
    $stmt->execute([$tokenHash]);
    $tokenRecord = $stmt->fetch();

    if (
        !$tokenRecord ||
        $tokenRecord['used_at'] !== null ||
        strtotime($tokenRecord['expires_at']) < time()
    ) {
        $tokenRecord = null;
        $error = 'This reset link is invalid or has expired.';
    }
} else {
    $error = 'Missing reset token.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenRecord) {
    verify_csrf();

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!password_is_strong($password)) {
        $error = 'Use 8+ characters with uppercase, lowercase, and a number.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        db()->beginTransaction();

        try {
            $updateUser = db()->prepare(
                'UPDATE users SET password = ?, login_attempts = 0, locked_until = NULL WHERE id = ?'
            );
            $updateUser->execute([
                password_hash($password, PASSWORD_DEFAULT),
                $tokenRecord['user_id'],
            ]);

            $updateToken = db()->prepare(
                'UPDATE password_resets SET used_at = NOW() WHERE id = ?'
            );
            $updateToken->execute([$tokenRecord['id']]);

            db()->commit();

            log_activity((int)$tokenRecord['user_id'], 'password_reset_completed', 'Password updated');
            flash('success', 'Password updated successfully. You can now sign in.');
            redirect('login.php');
        } catch (Throwable $e) {
            db()->rollBack();
            $error = 'Unable to update the password. Please try again.';
        }
    }
}

require __DIR__ . '/includes/head.php';
?>
<main class="auth" id="main">
    <div class="auth-art" aria-hidden="true">
        <?php $facadeSeed = 2; require __DIR__ . '/includes/facade.php'; ?>
    </div>

    <div class="auth-main">
        <?php ui_brand(); ?>

        <div class="auth-body">
            <h1 class="auth-title"><?= $tokenRecord ? 'Choose a new password' : 'Link expired' ?></h1>

            <?php if ($tokenRecord): ?>
                <p class="lede">You will sign in with it next.</p>

                <?php if ($error) { ui_notice('error', $error); } ?>

                <form method="POST" class="stack" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($rawToken) ?>">

                    <?php ui_field([
                        'id' => 'password', 'label' => 'New password', 'type' => 'password',
                        'autocomplete' => 'new-password', 'reveal' => true, 'rules' => true,
                        'autofocus' => true,
                    ]); ?>

                    <?php ui_field([
                        'id' => 'confirm_password', 'label' => 'Confirm new password', 'type' => 'password',
                        'autocomplete' => 'new-password', 'reveal' => true, 'match' => 'password',
                    ]); ?>

                    <button class="btn btn-primary btn-block" type="submit">Save new password</button>
                </form>

                <p class="aside-line"><a href="<?= e(APP_URL) ?>/login.php">Back to sign in</a></p>
            <?php else: ?>
                <p class="lede">A reset link works once and expires after 30 minutes.</p>

                <?php if ($error) { ui_notice('error', $error); } ?>

                <a class="btn btn-primary btn-block" href="<?= e(APP_URL) ?>/forgot_password.php">Request a new link</a>

                <p class="aside-line"><a href="<?= e(APP_URL) ?>/login.php">Back to sign in</a></p>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
