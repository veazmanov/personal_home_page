<?php
$title = "Campaigns";
$description = "Advocacy projects by Victor Azmanov: a physical student card in Utrecht and better public transport in Plovdiv.";
include "partials/header.php";
?>
    <h1><?= htmlspecialchars($title) ?></h1>

<p><em>Roll up your sleeves, there's work for everybody.</em><br>
<span class="attribution">— Gianni Rodari, “Universal History”, in <cite>Favole al telefono</cite> (1962)</span></p>

<section class="project-grid">
    <a class="project-tile" href="https://agoodidea.vjbe.net">
        <h2>A Good ID(ea) <span class="tile-emoji" aria-hidden="true">🪪</span></h2>
        <p>Campaign to re-introduce a physical student card at the UU.</p>
    </a>
    <a class="project-tile" href="/plovdiv-buses">
        <h2>Plovdiv Transit <span class="tile-emoji" aria-hidden="true">🚌</span></h2>
        <p>Pushing for better public transport in Plovdiv, starting with open timetables and bus GPS data.</p>
    </a>
    <a class="project-tile" href="/woo-request">
        <h2>How much is the UU paying for its ChatGPT Wrapper? <span class="tile-emoji" aria-hidden="true">💸</span></h2>
        <p>A freedom-of-information request asking Utrecht University what it pays for the AI models behind UU AI-Chat.</p>
    </a>
</section>
<?php include "partials/footer.php"; ?>
