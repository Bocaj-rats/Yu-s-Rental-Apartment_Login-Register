<?php
require_once __DIR__ . '/config.php';
require_guest();

$documentTitle = 'Sign in | ' . APP_NAME;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    set_old(['email' => $email]);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Enter your password.';
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'SELECT id, full_name, email, password, status, login_attempts, locked_until
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $locked = $user && $user['locked_until'] && strtotime($user['locked_until']) > time();

        if ($locked) {
            $errors['general'] = 'Too many failed attempts. Try again after ' .
                date('g:i A', strtotime($user['locked_until'])) . '.';
        } elseif (!$user || !password_verify($password, $user['password'])) {
            if ($user) {
                $attempts = (int)$user['login_attempts'] + 1;

                if ($attempts >= 5) {
                    $lockedUntil = date('Y-m-d H:i:s', time() + 15 * 60);
                    $update = db()->prepare(
                        'UPDATE users SET login_attempts = 0, locked_until = ? WHERE id = ?'
                    );
                    $update->execute([$lockedUntil, $user['id']]);
                } else {
                    $update = db()->prepare(
                        'UPDATE users SET login_attempts = ? WHERE id = ?'
                    );
                    $update->execute([$attempts, $user['id']]);
                }
            }

            $errors['general'] = 'Incorrect email or password.';
            log_activity($user['id'] ?? null, 'login_failed', 'Failed login attempt for ' . $email);
        } elseif ($user['status'] !== 'active') {
            $errors['general'] = 'This account is currently unavailable.';
        } else {
            $reset = db()->prepare(
                'UPDATE users
                 SET login_attempts = 0, locked_until = NULL, last_login_at = NOW()
                 WHERE id = ?'
            );
            $reset->execute([$user['id']]);

            regenerate_session();
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];

            clear_old();
            log_activity((int)$user['id'], 'login_success', 'User signed in');
            redirect('dashboard.php');
        }
    }
}

require __DIR__ . '/includes/head.php';
?>
<main class="auth" id="main">
    <div class="auth-art" aria-hidden="true">
        <?php $facadeSeed = 0; require __DIR__ . '/includes/facade.php'; ?>
    </div>

    <div class="auth-main">
        <?php ui_brand(); ?>

        <div class="auth-body">
            <h1 class="auth-title">Sign in</h1>
            <p class="lede">Use the email and password you registered with.</p>

            <?php require __DIR__ . '/includes/flash.php'; ?>
            <?php if (isset($errors['general'])) { ui_notice('error', $errors['general']); } ?>

            <form method="POST" class="stack" novalidate>
                <?= csrf_field() ?>

                <?php ui_field([
                    'id' => 'email', 'label' => 'Email', 'type' => 'email',
                    'value' => $_SESSION['old']['email'] ?? '',
                    'autocomplete' => 'email', 'error' => $errors['email'] ?? '',
                    'autofocus' => !$errors,
                ]); ?>

                <?php ui_field([
                    'id' => 'password', 'label' => 'Password', 'type' => 'password',
                    'autocomplete' => 'current-password', 'reveal' => true,
                    'error' => $errors['password'] ?? '',
                    'autofocus' => isset($errors['general']),
                    'aside' => '<a href="' . e(APP_URL) . '/forgot_password.php">Forgot password?</a>',
                ]); ?>

                <button class="btn btn-primary btn-block" type="submit">Sign in</button>
            </form>

            <p class="aside-line">
                No account yet? <a href="<?= e(APP_URL) ?>/register.php">Create one</a>
            </p>
        </div>
    </div>
</main>
</body>
</html>
