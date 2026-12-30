<?php
$title = "Code";
$description = "Web apps and experiments by Victor Azmanov, including Penny Post, Timeline and Plain Old Text.";
include "partials/header.php";
?>
    <h1><?= htmlspecialchars($title) ?></h1>

<?php /* Retired quote:
<p><em>I am not a visionary. I'm an engineer. I'm happy with the people who are wandering around looking at the stars but I am looking at the ground and I want to fix the pothole before I fall in.</em><br>
<span class="attribution">— Linus Torvalds, “The mind behind Linux”, TED interview (2016)</span></p>
*/ ?>
<div class="code-intro">
<figure class="code-figure">
    <a href="https://memes.vjbe.net/m/how-to-build-software"><img src="/how-to-build-software.webp" alt="Cartoon. Not like this: a wheel, two wheels, a car body, then a car, with an unhappy customer until the end. Like this: a skateboard, a scooter, a bicycle, a motorbike, then a car, with a customer who gets happier at each step." width="1400" height="891"></a>
    <figcaption class="attribution">Drawing by Henrik Kniberg</figcaption>
</figure>
<blockquote class="code-quote">
    <p>Test in production.</p>
    <footer class="attribution">— <a href="https://github.com/foamdino">Kev Jackson</a></footer>
</blockquote>
</div>

<section class="project-grid">
    <a class="project-tile" href="https://timeline.app.vjbe.net/">
        <h2>Timeline <span class="tile-emoji" aria-hidden="true">⏳</span></h2>
        <p>Map a person’s life, letters, and publications.</p>
    </a>
    <a class="project-tile" href="https://pennypost.vjbe.net">
        <h2>Penny Post <span class="tile-emoji" aria-hidden="true">📮</span></h2>
        <p>Write letters.</p>
    </a>
    <a class="project-tile" href="https://bookmarks.vjbe.net">
        <h2>Bookmarks <span class="tile-emoji" aria-hidden="true">🔖</span></h2>
        <p>Save bookmarks</p>
    </a>
    <a class="project-tile" href="https://lib.vjbe.net">
        <h2>Plain Old Text <span class="tile-emoji" aria-hidden="true">📜</span></h2>
        <p>Plain text descriptions of historic sources.</p>
    </a>
    <a class="project-tile" href="https://on2.vjbe.net">
        <h2>On2 Salsa Practice <span class="tile-emoji" aria-hidden="true">💃</span></h2>
        <p>Practice on-2 salsa</p>
    </a>
    <a class="project-tile" href="https://invertlogarithmicpowerseries-btifvhzwbwwcgt6zvpw8r2.streamlit.app/">
        <h2>Inverting Power Series <span class="tile-emoji" aria-hidden="true">🧮</span></h2>
        <p>A Streamlit app for inverting the power series of ln(1+x).</p>
    </a>
    <a class="project-tile" href="https://recipes.vjbe.net">
        <h2>Victor's Recipes <span class="tile-emoji" aria-hidden="true">🍲</span></h2>
        <p>Simple recipes</p>
    </a>
    <a class="project-tile" href="https://ahmed-awad-photo.vjbe.net/">
        <h2>Ahmed Abu Awad's Photo Portfolio <span class="tile-emoji" aria-hidden="true">📷</span></h2>
        <p>A photography portfolio site.</p>
    </a>
    <a class="project-tile" href="https://azmanov.vjbe.net/">
        <h2>Azmanov Sculptures <span class="tile-emoji" aria-hidden="true">🗿</span></h2>
        <p>My grandfather's personal website for his sculptures. Maintained backup of azmanov.com.</p>
    </a>
    <a class="project-tile" href="https://github.com/veazmanov/tufte-css">
        <h2>Tufte CSS <span class="tile-emoji" aria-hidden="true">📊</span></h2>
        <p>Fork of Tufte CSS: style your webpage like Edward Tufte's handouts.</p>
    </a>
    <a class="project-tile" href="https://github.com/veazmanov/personal_home_page">
        <h2>This Website <span class="tile-emoji" aria-hidden="true">🏠</span></h2>
        <p>The source code of azmanov.net, on GitHub.</p>
    </a>
</section>
<?php include "partials/footer.php"; ?>

