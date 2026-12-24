<?php
$title = "Plovdiv Buses";
$description = "A campaign for better public transport in Plovdiv, starting with open timetables and bus GPS data.";
$backHref = "campaigns";
$backLabel = "Campaigns";
include "partials/header.php";
?>
<h1><?= htmlspecialchars($title) ?></h1>

<p>Pushing for better public transport in Plovdiv, starting with open timetables and bus GPS data.</p>

<h2>Plovdiv Transit</h2>

<p>I mapped the city's bus network from open data.</p>

<ul class="bare-links">
    <li><a href="https://plovdiv-transit.azmanov.net/">https://plovdiv-transit.azmanov.net/</a></li>
</ul>

<h2>Freedom-of-information request</h2>

<p>I asked the municipality, under Bulgaria's freedom-of-information law, for its timetables and bus GPS data.</p>

<ul class="bare-links">
    <li>16 November 2026: Request sent to the municipality.
        <ul>
            <li><a href="https://drive.vjbe.net/2026-11-16-zayavlenie-zdoi-16.11.2026.pdf">https://drive.vjbe.net/2026-11-16-zayavlenie-zdoi-16.11.2026.pdf</a></li>
        </ul>
    </li>
    <li>30 November 2026: Original reply deadline.</li>
    <li>7 December 2026: The municipality requested a 10-day extension.
        <ul>
            <li><a href="https://drive.vjbe.net/2026-12-07-pismo-26-254-..pdf">https://drive.vjbe.net/2026-12-07-pismo-26-254-..pdf</a></li>
        </ul>
    </li>
</ul>
<?php include "partials/footer.php"; ?>
