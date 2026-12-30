<?php
$title = $title ?? "Victor Azmanov";
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang ?? 'en') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>
<?php if (!empty($description)): ?>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">

    <!-- Link previews. A page can set $canonicalPath if its URL needs a query string. -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Victor Azmanov">
    <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars('https://azmanov.net' . ($canonicalPath ?? strtok($_SERVER['REQUEST_URI'] ?? '/', '?'))) ?>">
    <meta property="og:image" content="https://azmanov.net/preview.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Victor Azmanov, azmanov.net">
    <meta name="twitter:card" content="summary_large_image">
<?php endif; ?>

    <script>
        // The light/dark choice (see footer.php) is a cookie. azmanov.net keeps its own;
        // on vjbe.net it is shared by all subdomains (essays, writing, the Tufte CSS theme.js).
        // No cookie means: follow the system.
        const theme = {
            get: () => (document.cookie.match(/(?:^|; )tufte-theme=(light|dark)/) || [])[1],
            set(value) {
                const domain = /(^|\.)vjbe\.net$/.test(location.hostname) ? '; domain=vjbe.net' : '';
                document.cookie = `tufte-theme=${value ?? ''}; path=/; max-age=${value ? 31536000 : 0}; SameSite=Lax${domain}`;
            },
            apply() {
                const value = theme.get();
                if (value) document.documentElement.dataset.theme = value;
                else delete document.documentElement.dataset.theme;
            },
        };
        try { // choices made before the cookie was used
            const old = localStorage.getItem('theme');
            if (old && !theme.get()) theme.set(old);
            localStorage.removeItem('theme');
        } catch {}
        theme.apply();
    </script>
<?php foreach ($translations ?? [] as $code => $path): ?>
    <link rel="alternate" hreflang="<?= htmlspecialchars($code) ?>" href="https://azmanov.net/<?= htmlspecialchars($path) ?>">
<?php endforeach; ?>
    <link rel="stylesheet" href="/style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="Victor Azmanov" href="/feed">
    <link rel="me" href="https://orcid.org/0009-0005-2574-3948">
</head>

<body>
<article>
<?php if (!empty($showSiteHeader)): ?>
<div class="site-header">
    <a href="/">
        <img src="/profilepic-288.webp" alt="Victor Azmanov" class="profile-pic" width="96" height="96">
    </a>
    <h1><a href="/" class="site-header-name">Victor Azmanov</a></h1>
<?php if (!empty($intro)): ?>
    <p class="site-intro"><?= $intro ?></p>
<?php endif; ?>
</div>
<?php else: ?>
<p class="back-link"><a href="<?= htmlspecialchars($backHref ?? '/') ?>">← <?= htmlspecialchars($backLabel ?? 'Home') ?></a></p>
<?php endif; ?>
<?php if (!empty($translations)): ?>
<nav class="lang-switch" aria-label="Language / Език">
<?php foreach ($translations as $code => $path): $name = ["en" => "English", "bg" => "Български"][$code]; ?>
<?php if ($code === ($lang ?? 'en')): ?>
    <strong lang="<?= $code ?>" aria-current="page"><?= $name ?></strong>
<?php else: ?>
    <a href="<?= htmlspecialchars($path) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"><?= $name ?></a>
<?php endif; ?>
<?php endforeach; ?>
</nav>
<?php endif; ?>
