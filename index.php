<?php
$title = "Victor Azmanov";
$description = "The personal home page of Victor Azmanov: writing, slides, videos, web apps, campaigns and web clippings.";
$showSiteHeader = true;
$intro = 'I study the <a href="https://essays.vjbe.net">history and philosophy of science</a> in Utrecht. I also <a href="https://lib.vjbe.net">transcribe old texts</a>, build <a href="code">small web apps</a>, and write to municipalities <a href="https://azmanov.net/plovdiv-buses">about buses</a>.';
include "partials/header.php";
?>
<div class="top-links">
    <a href="search" class="top-contact-link"><span aria-hidden="true">🔍</span> Search</a>
    <a href="contact" class="top-contact-link"><span aria-hidden="true">✉️</span> Contact</a>
</div>
<section class="home-grid">
<div class="home-links">
    <a class="home-tile" href="now">
        <h2>Now <span class="tile-emoji" aria-hidden="true">📍</span></h2>
        <p>A timeline of my projects, courses and campaigns.</p>
    </a>
    <a class="home-tile" href="text">
        <h2>Text <span class="tile-emoji" aria-hidden="true">📝</span></h2>
        <p>Blog & essays.</p>
    </a>
    <a class="home-tile" href="slides">
        <h2>Slides <span class="tile-emoji" aria-hidden="true">📽️</span></h2>
        <p>Slides from presentations and talks.</p>
    </a>
    <a class="home-tile" href="videos">
        <h2>Videos <span class="tile-emoji" aria-hidden="true">🎬</span></h2>
        <p>Educational videos & animations.</p>
    </a>
    <a class="home-tile" href="code">
        <h2><code>code <span class="tile-emoji code-brackets" aria-hidden="true">&lt;/&gt;</span></code></h2>
        <p>Web apps & experiments.</p>
    </a>
    <a class="home-tile" href="campaigns">
        <h2>Campaigns <span class="tile-emoji" aria-hidden="true">📣</span></h2>
        <p>Advocacy projects.</p>
    </a>
      <a class="home-tile" href="clippings">
          <h2>Web Clippings <span class="tile-emoji" aria-hidden="true">✂️</span></h2>
          <p>Cool stuff on the 'net, and memes.</p>
      </a>
</div>
</section>
<?php include "partials/footer.php"; ?>
