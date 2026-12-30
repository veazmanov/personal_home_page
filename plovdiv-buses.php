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

<p><strong>The municipality answered on 11 December 2026, within its extended deadline, and released its timetable data.</strong> I found the decision in my account on the national platform on 30 December.</p>

<h3>What I received</h3>

<ul>
    <li>Timetables for 29 bus lines and the locations of 489 stops, in the standard GTFS format, covering 9 December 2026 to 7 June 2027.</li>
    <li>Confirmation that the city collects the position, speed and direction of its buses in real time.</li>
    <li>Confirmation that it sends live data to Google over a private connection, but has no public live feed.</li>
</ul>

<h3>What is still missing</h3>

<ul>
    <li>The GPS records I asked for, for October 2026. The municipality says it has no ready-made extract, and that the law does not require it to compile one.</li>
    <li>A letter from its transport department, listed as an attachment to the decision but not in the files I downloaded.</li>
</ul>

<h3>What I am asking for</h3>

<p>The city already shares live bus data with Google. It should publish that data openly, so that anyone can build on it.</p>

<h3>Timeline</h3>

<ul class="bare-links">
    <li>16 November 2026: Request sent to the municipality.
        <ul>
            <li><a href="https://drive.vjbe.net/2026-11-16-zayavlenie-zdoi-redacted.pdf">https://drive.vjbe.net/2026-11-16-zayavlenie-zdoi-redacted.pdf</a></li>
        </ul>
    </li>
    <li>17 November 2026: Request registered by the municipality (no. 26ДОИ-254).</li>
    <li>1 December 2026: Original deadline for a decision, 14 days after registration.</li>
    <li>2 December 2026: The municipality emailed me a 10-day extension, in a letter signed on 1 December.
        <ul>
            <li><a href="https://drive.vjbe.net/2026-12-07-pismo-26-254-..pdf">https://drive.vjbe.net/2026-12-07-pismo-26-254-..pdf</a></li>
        </ul>
    </li>
    <li>11 December 2026: Decision issued through the national platform, granting most of the request.
        <ul>
            <li><a href="https://pitay.government.bg/application/22771/view">https://pitay.government.bg/application/22771/view</a></li>
        </ul>
    </li>
</ul>
<?php include "partials/footer.php"; ?>
