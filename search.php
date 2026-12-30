<?php
require __DIR__ . '/lib/videos.php';
require __DIR__ . '/lib/search.php';

$q = $_GET['q'] ?? '';
$q = is_string($q) ? trim(mb_scrub($q)) : ''; // ?q[]=x arrives as an array

$docs = is_file(SEARCH_INDEX) ? json_decode(file_get_contents(SEARCH_INDEX), true) : null;
$terms = search_terms($q);
$results = search($docs ?? [], $terms);

if ($q !== '') header('X-Robots-Tag: noindex'); // keep result pages out of search engines

$title = $q !== '' ? "Search: $q" : "Search";
$description = "Search the pages, papers, slides, documents, videos and web clippings on azmanov.net.";
include "partials/header.php";

function search_hit(array $part, array $terms): string
{
    $label = ($part['l'] ?? '') !== '' ? '<a href="' . h($part['u']) . '">' . h($part['l']) . '</a> ' : '';
    $text = search_snippet($part, $terms);
    if (isset($part['u']) && $label === '') $text = '<a href="' . h($part['u']) . '">' . $text . '</a>';
    return "<li>$label$text</li>";
}
?>
<h1>Search</h1>

<form class="search-form" action="/search" role="search">
    <input type="search" name="q" value="<?= h($q) ?>" aria-label="Search this site" maxlength="200" <?= $q === '' ? 'autofocus' : '' ?>>
    <button type="submit">Search</button>
</form>

<?php if ($docs === null): ?>
<p class="clip-empty">Search isn't working at the moment.</p>
<?php elseif ($q === ''): ?>
<p class="clip-empty">Searches the pages here, my academic writing, slides and other PDFs, video descriptions and transcripts, and web clippings. Use "quotation marks" for an exact phrase.</p>
<?php else: ?>
<p class="clip-empty"><?= $results ? count($results) . (count($results) === 1 ? ' result' : ' results') : 'Nothing found. Try fewer or shorter words.' ?></p>

<ul class="clip-list">
    <?php foreach ($results as $r): ?>
    <li class="clip">
        <div class="clip-head">
            <span class="clip-type"><?= h($r['type']) ?></span>
            <a class="clip-title" href="<?= h($r['url']) ?>"><?= h($r['title']) ?></a>
        </div>
        <?php if ($meta = implode(' · ', array_filter([$r['meta'], video_date($r['date'])]))): ?>
        <div class="clip-meta"><?= h($meta) ?></div>
        <?php endif; ?>
        <?php if ($r['hits']): ?>
        <ul class="search-hits">
            <?php foreach (array_slice($r['hits'], 0, 3) as $part) echo search_hit($part, $terms); ?>
        </ul>
        <?php if ($more = array_slice($r['hits'], 3)): ?>
        <details class="search-more">
            <summary><?= count($more) ?> more</summary>
            <ul class="search-hits">
                <?php foreach ($more as $part) echo search_hit($part, $terms); ?>
            </ul>
        </details>
        <?php endif; ?>
        <?php endif; ?>
    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<?php include "partials/footer.php"; ?>
