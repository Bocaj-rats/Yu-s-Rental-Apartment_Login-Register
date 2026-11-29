<?php
require_once __DIR__ . '/config.php';
require_auth();

$user = current_user();

if (!$user) {
    session_destroy();
    redirect('login.php');
}

$activePage = 'dashboard';
$documentTitle = 'Account | ' . APP_NAME;

$activityStmt = db()->prepare(
    'SELECT action, details, created_at
     FROM activity_logs
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 6'
);
$activityStmt->execute([$user['id']]);
$activities = $activityStmt->fetchAll();

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/dashboard_nav.php';
?>
<main id="main">
    <div class="band">
        <div class="wrap">
            <div>
                <h1>Hello, <?= e($user['full_name']) ?></h1>
                <p>Your details and the latest activity on your account.</p>
            </div>
            <a class="btn btn-on-teal" href="<?= e(APP_URL) ?>/profile.php">Edit profile</a>
        </div>
    </div>

    <div class="page">
        <div class="wrap">
            <?php require __DIR__ . '/includes/flash.php'; ?>

            <div class="cols">
                <section class="sec" aria-labelledby="details-h">
                    <h2 id="details-h">Account</h2>
                    <dl class="facts">
                        <div><dt>Name</dt><dd><?= e($user['full_name']) ?></dd></div>
                        <div><dt>Email</dt><dd><?= e($user['email']) ?></dd></div>
                        <div><dt>Account type</dt><dd><?= e(ucfirst($user['role'])) ?></dd></div>
                        <div><dt>Status</dt><dd><span class="status"><?= e(ucfirst($user['status'])) ?></span></dd></div>
                        <div><dt>Registered</dt><dd><?= e(format_date($user['created_at'])) ?></dd></div>
                    </dl>
                    <p class="sec-note">
                        Need to change your email or password?
                        <a href="<?= e(APP_URL) ?>/profile.php">Open your profile</a>.
                    </p>
                </section>

                <section class="sec" aria-labelledby="activity-h">
                    <h2 id="activity-h">Recent activity</h2>

                    <?php if ($activities): ?>
                        <ol class="log">
                            <?php foreach ($activities as $activity): $ts = strtotime($activity['created_at']); ?>
                                <li>
                                    <time datetime="<?= e(date('c', $ts)) ?>">
                                        <b><?= e(date('M j, Y', $ts)) ?></b>
                                        <?= e(date('g:i A', $ts)) ?>
                                    </time>
                                    <span class="what">
                                        <?= e(activity_label($activity['action'])) ?>
                                        <?php if ($activity['action'] === 'login_failed' && !empty($activity['details'])): ?>
                                            <small><?= e($activity['details']) ?></small>
                                        <?php endif; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="empty">Nothing yet. Sign-ins and account changes will be listed here.</p>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </div>
</main>
</body>
</html>
