<?php
$title = "Plovdiv Buses";
$description = "A campaign for better public transport in Plovdiv, starting with open timetables and bus GPS data.";
$backHref = "campaigns";
$backLabel = "Campaigns";
include "partials/header.php";
?>
<h1><?= htmlspecialchars($title) ?></h1>

<p>Pushing for better public transport in Plovdiv, starting with open timetables and bus GPS data.</p>

<p><strong>Status, December 2026:</strong> this is paused for January. I plan to continue in February 2027, starting with a new request for the live bus data. The plan is under <a href="#next-steps">next steps</a>, and help is welcome.</p>

<h2>Contents</h2>

<ul>
    <li><a href="#why">Why this matters</a></li>
    <li><a href="#timetables">What the timetables show</a></li>
    <li><a href="#ask">What I am asking for</a></li>
    <li><a href="#map">The map</a></li>
    <li><a href="#request">The freedom-of-information request</a></li>
    <li><a href="#next-steps">Next steps</a></li>
</ul>

<h2 id="why">Why this matters</h2>

<p><strong>Plovdiv's buses are bad.</strong> The press describes <a href="https://www.segabg.com/hot/category-bulgaria/plovdiv-xxi-vek-putnicite-cherpyat-ako-avtobusut-spre-na-spirkata">old, polluting buses that sometimes come every 30 minutes and sometimes drive straight past the stop</a>. In March 2026, <a href="https://www.mediapool.bg/v-plovdiv-transportat-e-zle-no-pak-mozhe-da-poskapne-news381640.html">thousands of people protested</a> about the poor service.</p>

<p>Plovdiv is also <a href="https://www.mediapool.bg/v-plovdiv-transportat-e-zle-no-pak-mozhe-da-poskapne-news381640.html">the only large city in Bulgaria where public transport is entirely private</a>, according to Mediapool in March 2026. The municipality sold its own bus company in 2007. It has since set up a new one, Ecobus, but in March that company still had no buses.</p>

<p>The city still pays for the service, so its residents should be able to see what they are getting. Open timetables and GPS data would let anyone check whether buses turn up, and on time.</p>

<h2 id="timetables">What the timetables show</h2>

<p><strong>Plovdiv's buses stop early.</strong> Campaigners want them to <a href="https://plovdivzahorata.org/trasnportniqt-paradoks-na-plovdiv/">run until 23:00</a>. I checked <a href="#request">the city's own timetable</a> for a normal weekday, Monday 14 December 2026:</p>

<ul>
    <li>The last bus on the whole network sets off at 22:55, on line 21.</li>
    <li>On 22 of the 29 lines, the last bus sets off before 22:00.</li>
    <li>On seven lines (15, 24, 25, 36, 93, 99 and 113), it sets off before 21:00.</li>
    <li>Line 15 finishes first, at 20:07.</li>
</ul>

<p>These are planned departures from the first stop. They don't show whether the buses actually ran, which is why the GPS data matters.</p>

<h2 id="ask">What I am asking for</h2>

<p><strong>The city already sends live bus data to Google. It should make that data public, and the law appears to require it.</strong></p>

<p>Article 41а¹, paragraph 1, of Bulgaria's Access to Public Information Act (ЗДОИ) says that public bodies must provide "dynamic data", which includes real-time data, for reuse:</p>

<blockquote lang="bg">
    <p>„Организациите от обществения сектор предоставят динамични данни за повторно използване с помощта на подходящи приложно-програмни интерфейси (API) непосредствено след придобиването на данните, а когато е приложимо - под формата на информационен масив за изтегляне.“</p>
</blockquote>

<p>In short: through an API, immediately after the data is collected. If that would take a disproportionate effort, the law allows a delay or temporary technical limits. The municipality's decision says it has no public API, but it does not mention this article or claim that exception.</p>

<p>I am not a lawyer, and the quote is from the <a href="https://lex.bg/laws/ldoc/2134929408">text of the law on lex.bg</a>, which includes amendments up to June 2026. Have a lawyer check it before relying on it.</p>

<h2 id="map">The map</h2>

<p>I mapped the city's bus network from open data.</p>

<ul class="bare-links">
    <li><a href="https://plovdiv-transit.azmanov.net/">https://plovdiv-transit.azmanov.net/</a></li>
</ul>

<h2 id="request">The freedom-of-information request</h2>

<p>I asked the municipality, under Bulgaria's freedom-of-information law, for its timetables and bus GPS data.</p>

<p><strong>The municipality answered on 11 December 2026, within its extended deadline, and released its timetable data.</strong> I found the decision in my account on the national platform on 30 December.</p>

<h3>What I received</h3>

<ul>
    <li>Timetables for 29 bus lines and the locations of 489 stops, in the standard GTFS format, covering 9 December 2026 to 7 June 2027.
        <ul>
            <li><a href="https://drive.vjbe.net/2026-12-09-plovdiv-gtfs.zip">Download the timetable data</a> (GTFS, 135 MB). Source: Община Пловдив, as of 9 December 2026.</li>
        </ul>
    </li>
    <li>Confirmation that the city collects the position, speed and direction of its buses in real time.</li>
    <li>Confirmation that it sends live data to Google over a private connection, but has no public live feed. From the decision:
        <blockquote lang="bg">
            <p>„Общината не разполага с публичен набор от динамични данни и не поддържа публично достъпен приложно-програмен интерфейс (API) за свободен достъп на неограничен кръг лица. В рамките на съществуващата интеграция с Google Transit динамичните данни за движението се предават единствено като директен, защитен и автентикиран криптиран поток към съответния конкретен сървър без публичен интернет адрес.“</p>
        </blockquote>
    </li>
</ul>

<p>The routes and most departure times were already public: the city publishes <a href="https://www.plovdiv.bg/item/transport/mass-public-transport/">a PDF for each line</a>. What the release adds is a time for every stop, in one file that software can read.</p>

<h3>What is still missing</h3>

<ul>
    <li>The GPS records I asked for, for October 2026. The municipality says it has no ready-made extract, and that the law does not require it to compile one.</li>
    <li>A letter from its transport department, listed as an attachment to the decision but not in the files I downloaded.</li>
</ul>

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
            <li><a href="https://drive.vjbe.net/2026-12-11-plovdiv-decision-redacted.pdf">https://drive.vjbe.net/2026-12-11-plovdiv-decision-redacted.pdf</a></li>
            <li><a href="https://pitay.government.bg/application/22771/view">https://pitay.government.bg/application/22771/view</a></li>
        </ul>
    </li>
</ul>

<h2 id="next-steps">Next steps</h2>

<p>I have not done any of these yet, and plan to start in February 2027. If you want to do one sooner, you don't need my permission, but <a href="contact">let me know</a> if you do, so that nobody does the same work twice.</p>

<ol>
    <li><strong>Ask for the live data under Article 41а¹.</strong> This is the most important step. The <a href="#request-text">request text</a> below includes it.</li>
    <li><strong>Request a small sample of GPS records.</strong> The municipality refused a full month for the whole network, but said its system can produce reports for a single vehicle, trip or date. Ask for one line on one day. There is a <a href="#request-text">text you can use</a> below.</li>
    <li><strong>Ask on what terms live data goes to Google.</strong> The same text asks for the agreement, the technical documentation, and whether anyone else receives the data.</li>
    <li><strong>Ask for the missing letter.</strong> It is no. 8861-1 of 9 December 2026, from the municipal transport enterprise (ОП „Организация и контрол на транспорта“). Quote my request, no. 26ДОИ-254/17.11.2026.</li>
    <li><strong>Ask for a permanent link to the timetables.</strong> The decision says the data is updated daily for Google. Ask the city to publish the same file at a fixed web address, and to confirm the reuse terms. The decision sets no conditions.</li>
    <li><strong>Read the bus contract.</strong> The municipality says it is public at <a href="https://app.eop.bg/today/544808">app.eop.bg/today/544808</a>. Look for what it says about GPS tracking and who may use the data.</li>
    <li><strong>Check the national access point.</strong> The municipality says it has submitted its timetable data there. I have not verified this.</li>
</ol>

<h3 id="how-to-file">How to file a request</h3>

<ul>
    <li>Register and submit it at <a href="https://pitay.government.bg/new-application">pitay.government.bg</a>, addressed to „Общинска администрация - Пловдив“.</li>
    <li>The municipality has 14 days from registration to decide. It can extend this by up to 10 days for large requests.</li>
    <li>When the status changes, log in and open „Електронно досие“ on your request. The decision and files were there, but not in the notification email I received.</li>
    <li>Check quickly: a decision can be appealed within 14 days of notification. If there is no decision at all, the period is one month from the missed deadline. This is not legal advice.</li>
</ul>

<h3 id="request-text">Text for the next request</h3>

<p>Change the line and date as you like.</p>

<blockquote lang="bg">
    <p>Уважаеми господин Кмет,</p>
    <p>На основание чл. 24 и чл. 41е от Закона за достъп до обществена информация (ЗДОИ) желая да ми бъде предоставена, включително за повторно използване, следната информация относно градския автобусен транспорт в Пловдив.</p>
    <p>В решението по заявление с вх. № 26ДОИ-254/17.11.2026 г. се посочва, че общината събира и съхранява GPS данни за превозните средства и че оперативната база данни позволява генериране на индивидуални справки за отделно превозно средство, конкретен курс или дата. С оглед на това моля за:</p>
    <ol>
        <li>Справката или справките с GPS данни за линия № 1 за една дата – 14.10.2026 г., във вида, в който системата ги генерира: час на записа, географски координати, скорост, посока, линия и курс, доколкото тези полета се съдържат в нея. Ако справка по линия и дата не може да се генерира, моля за справките за отделните превозни средства, обслужвали линия № 1 на тази дата.</li>
        <li>Наличната справка за спазване на разписанията по линия № 1 за същата дата.</li>
        <li>Наличен документ, който описва видовете справки и полетата с данни в системата за автоматично позициониране на превозните средства (AVL), например ръководство или техническа спецификация.</li>
        <li>Договора, споразумението или условията, въз основа на които данните в реално време се предават на Google, както и наличната техническа документация за формата на този поток.</li>
        <li>Информация дали данни в реално време се предоставят на други лица или приложения освен Google, и ако да – на кои и при какви условия.</li>
        <li>На основание чл. 41а¹ от ЗДОИ – данните в реално време за местоположението на автобусите да бъдат предоставени за повторно използване чрез приложно-програмен интерфейс (API). Ако общината счита, че това изисква непропорционално усилие по смисъла на чл. 41а¹, ал. 2, моля да посочи мотивите си, както и в какъв срок и с какви временни технически ограничения ще предостави данните.</li>
    </ol>
    <p>По т. 1 и т. 2 не искам изготвяне на обобщен масив или допълнителна обработка на данните. Не искам имена или други лични данни на водачите; ако се съдържат в документите, моля да бъдат заличени и да ми бъде предоставен достъп до останалата част.</p>
    <p>Предпочитана форма: електронно копие, публикувано в Платформата и изпратено на посочения в профила адрес на електронна поща. За т. 1 и т. 2 моля за CSV, Excel или друг наличен машинночетим формат.</p>
</blockquote>
<?php include "partials/footer.php"; ?>
