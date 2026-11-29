<?php $documentTitle = $documentTitle ?? APP_NAME; ?>
<!DOCTYPE html>
<html lang="en"<?= ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? ' class="no-enter"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#1f6f78">
    <title><?= e($documentTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(APP_URL) ?>/assets/svg/brand-mark.svg">
    <link rel="preload" href="<?= e(APP_URL) ?>/assets/fonts/big-shoulders-display-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e(APP_URL) ?>/assets/fonts/atkinson-hyperlegible-next-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/style.css">
    <script defer src="<?= e(APP_URL) ?>/assets/js/app.js"></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
