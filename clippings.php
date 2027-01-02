<?php
$title = "Web Clippings";
$description = "Articles, audio and videos from around the web, collected by Victor Azmanov.";

$clippings = json_decode(file_get_contents(__DIR__ . '/data/clippings.json'), true) ?? [];
$types = ['text' => 'Text', 'audio' => 'Audio', 'video' => 'Video'];

$type = $_GET['type'] ?? '';
$tag  = $_GET['tag'] ?? '';
$q    = $_GET['q'] ?? '';
if (!is_string($type) || !isset($types[$type])) $type = ''; // ?type[]=x arrives as an array
if (!is_string($tag)) $tag = '';
$q = is_string($q) ? trim(mb_scrub($q)) : ''; // ?q[]=x arrives as an array

if ($q !== '') header('X-Robots-Tag: noindex'); // keep search-result pages out of search engines

include "partials/header.php";

// Count tags among clippings of the current type
$tagCounts = [];
foreach ($clippings as $c) {
    if ($type && $c['type'] !== $type) continue;
    foreach ($c['tags'] ?? [] as $t) {
        $tagCounts[$t] = ($tagCounts[$t] ?? 0) + 1;
    }
}
ksort($tagCounts);

$shown = array_filter($clippings, function ($c) use ($type, $tag) {
    return (!$type || $c['type'] === $type)
        && (!$tag || in_array($tag, $c['tags'] ?? [], true));
});

function clip_url(array $params): string {
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return 'clippings' . ($params ? '?' . http_build_query($params) : '');
}

function clip_domain(string $url): string {
    $host = parse_url($url, PHP_URL_HOST) ?? '';
    return preg_replace('/^www\./', '', $host);
}

function h(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES);
}

// A search narrows the current type/tag selection, best matches first.
// Each clipping is searched in its title, author, domain, tags and note,
// using the same matcher as /search (lib/search.php).
$terms = [];
$noteParts = [];
if ($q !== '') {
    require_once __DIR__ . '/lib/search.php';
    $terms = search_terms($q);
    $docs = [];
    foreach ($shown as $c) {
        $note = search_clean($c['note'] ?? '');
        $docs[] = [
            'title' => $c['title'],
            'about' => implode(' ', array_filter([$c['author'] ?? '', clip_domain($c['url']), ...($c['tags'] ?? [])])),
            'parts' => $note === '' ? [] : [['t' => $note, 'f' => search_fold($note)]],
            'date' => $c['added'] ?? '',
            'clip' => $c,
        ];
    }
    $shown = [];
    foreach (search($docs, $terms) as $r) {
        $shown[] = $r['clip'];
        $noteParts[] = $r['hits'][0] ?? null; // a clipping's only searchable part is its note
    }
}
?>
<h1><?= h($title) ?></h1>
<p class="clip-intro">Cool stuff I've found on the 'net.</p>

<form class="search-form" action="/clippings" role="search">
<?php if ($type !== ''): ?><input type="hidden" name="type" value="<?= h($type) ?>"><?php endif; ?>
<?php if ($tag !== ''): ?><input type="hidden" name="tag" value="<?= h($tag) ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= h($q) ?>" aria-label="Search the clippings" maxlength="200">
    <button type="submit">Search</button>
</form>

<nav class="clip-filters">
    <a class="clip-pill <?= $type === '' ? 'is-active' : '' ?>" href="<?= h(clip_url(['tag' => $tag, 'q' => $q])) ?>">All</a>
    <?php foreach ($types as $key => $label): ?>
        <a class="clip-pill <?= $type === $key ? 'is-active' : '' ?>" href="<?= h(clip_url(['type' => $key, 'tag' => $tag, 'q' => $q])) ?>"><?= h($label) ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($tagCounts): ?>
<nav class="clip-tags">
    <?php foreach ($tagCounts as $t => $n): ?>
        <a class="clip-tag <?= $tag === $t ? 'is-active' : '' ?>"
           href="<?= h(clip_url(['type' => $type, 'tag' => $tag === $t ? '' : $t, 'q' => $q])) ?>">#<?= h($t) ?> <span><?= $n ?></span></a>
    <?php endforeach; ?>
</nav>
<?php endif; ?>

<?php if ($q !== ''): ?>
<p class="clip-active-filter">Searching for <strong><?= h($q) ?></strong> · <a href="<?= h(clip_url(['type' => $type, 'tag' => $tag])) ?>">clear</a></p>
<?php endif; ?>
<?php if ($tag): ?>
<p class="clip-active-filter">Tagged <strong>#<?= h($tag) ?></strong> · <a href="<?= h(clip_url(['type' => $type, 'q' => $q])) ?>">clear</a></p>
<?php endif; ?>

<?php if (!$shown): ?>
<p class="clip-empty"><?= $q !== '' ? 'Nothing found. Try fewer or different words.' : 'Nothing here yet.' ?></p>
<?php else: ?>
<?php if ($q !== ''): ?><p class="clip-empty"><?= count($shown) ?> <?= count($shown) === 1 ? 'result' : 'results' ?></p><?php endif; ?>
<ul class="clip-list">
    <?php foreach ($shown as $n => $c): ?>
    <li class="clip">
        <div class="clip-head">
            <span class="clip-type"><?= h($types[$c['type']] ?? $c['type']) ?></span>
            <a class="clip-title" href="<?= h($c['url']) ?>" target="_blank" rel="noopener"><?= h($c['title']) ?></a>
        </div>
        <div class="clip-meta">
            <?php
            $meta = array_filter([
                !empty($c['author']) ? $c['author'] : null,
                clip_domain($c['url']),
                !empty($c['added']) ? date('M Y', strtotime($c['added'])) : null,
            ]);
            echo h(implode(' · ', $meta));
            ?>
        </div>
        <?php if (!empty($c['note'])): ?>
            <p class="clip-note"><?= ($noteParts[$n] ?? null) ? search_snippet($noteParts[$n], $terms, 400) : h($c['note']) ?></p>
        <?php endif; ?>
        <?php if (!empty($c['tags'])): ?>
        <div class="clip-inline-tags">
            <?php foreach ($c['tags'] as $t): ?>
                <a href="<?= h(clip_url(['type' => $type, 'tag' => $t, 'q' => $q])) ?>">#<?= h($t) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<?php include "partials/footer.php"; ?>
