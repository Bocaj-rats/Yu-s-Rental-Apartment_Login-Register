<?php
require_once __DIR__ . '/config.php';
require_guest();

$documentTitle = 'Create account | ' . APP_NAME;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    set_old([
        'full_name' => $fullName,
        'email' => $email,
    ]);

    if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
        $errors['full_name'] = 'Enter your full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);

        if ($check->fetch()) {
            $errors['email'] = 'An account already exists with this email.';
        }
    }

    if (!password_is_strong($password)) {
        $errors['password'] = 'Use at least 8 characters with uppercase, lowercase, and a number.';
    }

    if ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO users (full_name, email, password, role, status)
             VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $fullName,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            'tenant',
            'active',
        ]);

        $userId = (int)db()->lastInsertId();
        log_activity($userId, 'registration', 'Tenant account created');

        clear_old();
        flash('success', 'Account created. You can now sign in.');
        redirect('login.php');
    }
}

require __DIR__ . '/includes/head.php';
?>
<main class="auth" id="main">
    <div class="auth-art" aria-hidden="true">
        <?php $facadeSeed = 4; require __DIR__ . '/includes/facade.php'; ?>
    </div>

    <div class="auth-main">
        <?php ui_brand(); ?>

        <div class="auth-body">
            <h1 class="auth-title">Create your account</h1>
            <p class="lede">Use an email address you can check.</p>

            <form method="POST" class="stack" novalidate>
                <?= csrf_field() ?>

                <?php ui_field([
                    'id' => 'full_name', 'label' => 'Full name',
                    'value' => $_SESSION['old']['full_name'] ?? '',
                    'autocomplete' => 'name', 'error' => $errors['full_name'] ?? '',
                    'autofocus' => !$errors,
                ]); ?>

                <?php ui_field([
                    'id' => 'email', 'label' => 'Email', 'type' => 'email',
                    'value' => $_SESSION['old']['email'] ?? '',
                    'autocomplete' => 'email', 'error' => $errors['email'] ?? '',
                ]); ?>

                <?php ui_field([
                    'id' => 'password', 'label' => 'Password', 'type' => 'password',
                    'autocomplete' => 'new-password', 'reveal' => true, 'rules' => true,
                    'error' => $errors['password'] ?? '',
                ]); ?>

                <?php ui_field([
                    'id' => 'confirm_password', 'label' => 'Confirm password', 'type' => 'password',
                    'autocomplete' => 'new-password', 'reveal' => true, 'match' => 'password',
                    'error' => $errors['confirm_password'] ?? '',
                ]); ?>

                <button class="btn btn-primary btn-block" type="submit">Create account</button>
            </form>

            <p class="aside-line">
                Already have an account? <a href="<?= e(APP_URL) ?>/login.php">Sign in</a>
            </p>
        </div>
    </div>
</main>
</body>
</html>
