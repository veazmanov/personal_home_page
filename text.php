
<?php
$title = "Text";
$description = "Blog posts and essays by Victor Azmanov, including the history of science and mathematics.";
include "partials/header.php";
?>
<h1><?= htmlspecialchars($title) ?></h1>

<p class="site-quote">&ldquo;In the beginning was the Word&rdquo;</p>

<section class="project-grid">
    <a class="project-tile" href="https://blog.vjbe.net/">
        <h2>Wordpress Blog</h2>
        <p>Posts and talk write-ups (WordPress).</p>
    </a>
    <a class="project-tile" href="https://words.vjbe.net/">
        <h2>Hugo Blog</h2>
        <p>Short essays and opinion pieces.</p>
    </a>
    <a class="project-tile" href="writing">
        <h2>Academic Writing</h2>
        <p>Essays for school: history of science, mathematics.</p>
    </a>
</section>

<?php include "partials/footer.php"; ?>
