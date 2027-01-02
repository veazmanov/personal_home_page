<?php
$title = "Now";
$description = "A timeline of Victor Azmanov’s projects, courses and campaigns, starting with the most recent.";
include "partials/header.php";
?>
<div class="now-timeline">
    <h1><?= htmlspecialchars($title) ?></h1>

    <section>
        <h2>January 2027</h2>
        <ol role="list">
            <li>
                <time datetime="2027-01-02">2 January 2027</time>
                I published <a href="https://github.com/veazmanov/mac-sensible">mac-sensible</a>, an AI skill and set of shell scripts for making a Mac simpler, more transparent and easier to reproduce. It starts with a read-only audit, and you approve every change.
            </li>
        </ol>
    </section>

    <section>
        <h2>December 2026</h2>
        <ol role="list">
            <li>
                <time datetime="2026-12-30">30 December 2026</time>
                I published <a href="https://github.com/veazmanov/grandma-phone">grandma-phone</a>, a guide and AI skill for turning an Android phone into a simple audiobook player: one big button that opens Storytel, and nothing else.
            </li>
            <li>
                <time datetime="2026-12-29">29 December 2026</time>
                I published <a href="https://github.com/veazmanov/finder-sensible">finder-sensible</a>, a small shell script that shows the full folder path in macOS Finder window titles and adds a path bar that starts at your home folder.
            </li>
            <li>
                I captioned John Bell’s 1990 CERN talk, <a href="https://bell-1990.vjbe.net/"><cite>Indeterminism and nonlocality</cite></a>.
            </li>
            <li>
                I launched <a href="https://ibid.vjbe.net/">Ibid</a>, the HPS chatbot.
            </li>
            <li>
                I’m taking two courses at Utrecht University. Here are my reading lists for
                <a href="https://notes.vjbe.net/4v5bf/">Philosophy of Science 2</a> and
                <a href="https://notes.vjbe.net/86k4a/">History of Knowledge 2</a>.
            </li>
            <li>
                I’m organising <a href="https://ancient-mathematics.vjbe.net/">Ancient Mathematics</a>, a tutorial in ancient Greek mathematics for next year.
            </li>
            <li>
                With <a href="https://agoodidea.vjbe.net">A Good ID(ea)</a>, I’m campaigning for a physical student card at Utrecht University.
            </li>
            <li>
                I’m pushing for <a href="/plovdiv-buses">better public transport in Plovdiv</a>.
            </li>
        </ol>
    </section>

    <section>
        <h2>November 2026</h2>
        <ol role="list">
            <li>
                I was actively developing <a href="https://pennypost.vjbe.net/correspondence">Penny Post</a>.
            </li>
            <li>
                I was spreading the word about my transcription project, <a href="https://lib.vjbe.net">Plain Old Text</a>.
            </li>
        </ol>
    </section>

    <section>
        <h2>Previously</h2>
        <ol role="list">
            <li>
                I took <em>Philosophy of Science 1</em> and <em>History of Knowledge 1</em> at Utrecht University.
                Here’s my <a href="https://drive.vjbe.net/2026-11-02-reading-list-pos1.pdf">reading list for Philosophy of Science 1</a>.
            </li>
        </ol>
    </section>
</div>
<?php include "partials/footer.php"; ?>
