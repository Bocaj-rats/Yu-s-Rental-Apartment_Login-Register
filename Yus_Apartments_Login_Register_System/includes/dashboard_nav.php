<?php $activePage = $activePage ?? ''; ?>
<header class="topbar">
    <div class="wrap">
        <?php ui_brand(APP_URL . '/dashboard.php'); ?>

        <nav class="topnav" aria-label="Main">
            <a href="<?= e(APP_URL) ?>/dashboard.php"<?= $activePage === 'dashboard' ? ' aria-current="page"' : '' ?>>Account</a>
            <a href="<?= e(APP_URL) ?>/profile.php"<?= $activePage === 'profile' ? ' aria-current="page"' : '' ?>>Profile</a>
            <a class="btn btn-sm" href="<?= e(APP_URL) ?>/logout.php">Sign out</a>
        </nav>
    </div>
</header>
