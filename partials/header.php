<?php
$title = $title ?? "Victor Azmanov";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link rel="stylesheet" href="/style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
    <link rel="me" href="https://orcid.org/0009-0005-2574-3948">
</head>

<body>
<article>
<?php if (!empty($showSiteHeader)): ?>
<div class="site-header">
    <a href="/">
        <img src="https://drive.vjbe.net/2026-12-24-profilepic-288.webp" alt="Victor Azmanov" class="profile-pic" width="96" height="96">
    </a>
    <h3><a href="/" class="site-header-name">Victor Azmanov</a></h3>
</div>
<?php else: ?>
<p class="back-link"><a href="<?= htmlspecialchars($backHref ?? '/') ?>">← <?= htmlspecialchars($backLabel ?? 'Home') ?></a></p>
<?php endif; ?>
