
<?php
$title = "Text";
$description = "Blog posts and essays by Victor Azmanov, including the history of science and mathematics.";
include "partials/header.php";
?>
<h1><?= htmlspecialchars($title) ?></h1>

<p class="site-quote">&ldquo;In the beginning was the Word&rdquo;</p>

<section class="project-grid">
    <a class="project-tile" href="writing">
        <h2>Academic Writing <span class="tile-emoji" aria-hidden="true">🎓</span></h2>
        <p>Essays for school: history of science, mathematics.</p>
    </a>
    <a class="project-tile" href="https://blog.azmanov.net/">
        <h2>Blog <span class="tile-emoji" aria-hidden="true">✍️</span></h2>
        <p>Short essays, opinion pieces and talk write-ups.</p>
    </a>
</section>

<?php include "partials/footer.php"; ?>
