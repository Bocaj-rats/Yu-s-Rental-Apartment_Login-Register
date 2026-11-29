<?php
require_once __DIR__ . '/config.php';
require_auth();

$user = current_user();

if (!$user) {
    session_destroy();
    redirect('login.php');
}

$activePage = 'profile';
$documentTitle = 'Profile | ' . APP_NAME;
$profileErrors = [];
$passwordErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form = $_POST['form'] ?? '';

    if ($form === 'profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));

        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
            $profileErrors['full_name'] = 'Enter your full name.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $profileErrors['email'] = 'Enter a valid email address.';
        } else {
            $check = db()->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
            $check->execute([$email, $user['id']]);

            if ($check->fetch()) {
                $profileErrors['email'] = 'That email is already in use.';
            }
        }

        if (!$profileErrors) {
            $update = db()->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
            $update->execute([$fullName, $email, $user['id']]);

            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;

            log_activity((int)$user['id'], 'profile_updated', 'Name or email updated');
            flash('success', 'Profile saved.');
            redirect('profile.php');
        }
    }

    if ($form === 'password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $passwordStmt = db()->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
        $passwordStmt->execute([$user['id']]);
        $passwordRow = $passwordStmt->fetch();

        if (!$passwordRow || !password_verify($currentPassword, $passwordRow['password'])) {
            $passwordErrors['current_password'] = 'That is not your current password.';
        }

        if (!password_is_strong($newPassword)) {
            $passwordErrors['new_password'] = 'Use 8+ characters with uppercase, lowercase, and a number.';
        }

        if ($newPassword !== $confirmPassword) {
            $passwordErrors['confirm_password'] = 'Passwords do not match.';
        }

        if (!$passwordErrors) {
            $update = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
            $update->execute([password_hash($newPassword, PASSWORD_DEFAULT), $user['id']]);

            log_activity((int)$user['id'], 'password_changed', 'Password changed from profile');
            flash('success', 'Password changed.');
            redirect('profile.php');
        }
    }

    $user = current_user();
}

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/dashboard_nav.php';
?>
<main id="main">
    <div class="band">
        <div class="wrap">
            <div>
                <h1>Profile and password</h1>
                <p>Change how you appear on your account, or set a new password.</p>
            </div>
            <a class="btn btn-on-teal" href="<?= e(APP_URL) ?>/dashboard.php">Back to account</a>
        </div>
    </div>

    <div class="page">
        <div class="wrap">
            <?php require __DIR__ . '/includes/flash.php'; ?>

            <div class="cols cols-even">
                <section class="sec" aria-labelledby="profile-h">
                    <h2 id="profile-h">Name and email</h2>

                    <form method="POST" class="stack" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="form" value="profile">

                        <?php ui_field([
                            'id' => 'full_name', 'label' => 'Full name', 'autocomplete' => 'name',
                            'value' => ($form ?? '') === 'profile' ? ($_POST['full_name'] ?? $user['full_name']) : $user['full_name'],
                            'error' => $profileErrors['full_name'] ?? '',
                        ]); ?>

                        <?php ui_field([
                            'id' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email',
                            'value' => ($form ?? '') === 'profile' ? ($_POST['email'] ?? $user['email']) : $user['email'],
                            'error' => $profileErrors['email'] ?? '',
                        ]); ?>

                        <button class="btn btn-primary" type="submit">Save changes</button>
                    </form>
                </section>

                <section class="sec" aria-labelledby="password-h">
                    <h2 id="password-h">Password</h2>

                    <form method="POST" class="stack" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="form" value="password">

                        <?php ui_field([
                            'id' => 'current_password', 'label' => 'Current password', 'type' => 'password',
                            'autocomplete' => 'current-password', 'reveal' => true,
                            'error' => $passwordErrors['current_password'] ?? '',
                        ]); ?>

                        <?php ui_field([
                            'id' => 'new_password', 'label' => 'New password', 'type' => 'password',
                            'autocomplete' => 'new-password', 'reveal' => true, 'rules' => true,
                            'error' => $passwordErrors['new_password'] ?? '',
                        ]); ?>

                        <?php ui_field([
                            'id' => 'confirm_password', 'label' => 'Confirm new password', 'type' => 'password',
                            'autocomplete' => 'new-password', 'reveal' => true, 'match' => 'new_password',
                            'error' => $passwordErrors['confirm_password'] ?? '',
                        ]); ?>

                        <button class="btn btn-primary" type="submit">Save new password</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>
</body>
</html>
