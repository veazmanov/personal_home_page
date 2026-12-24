<?php
// Shown by Caddy's handle_errors (and lib/dev-router.php) for any missing page.
http_response_code(404);
$title = "Page not found";
include __DIR__ . "/partials/header.php";
?>
<h1><?= htmlspecialchars($title) ?></h1>

<p>There is nothing at this address. It may have moved, or the link may have a typo in it.</p>

<p>Try the <a href="/">home page</a>, or <a href="/contact">let me know</a> if you followed a link that should work.</p>
<?php include __DIR__ . "/partials/footer.php"; ?>
