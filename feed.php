<?php
// RSS feed of videos and clippings, built from the same JSON as their pages.
require __DIR__ . '/lib/videos.php';

const SITE = 'https://azmanov.net';
// Item IDs keep the old domain, so feed readers don't show old items as new.
const GUID_SITE = 'https://vjbe.net';

function x(string $s): string
{
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// "YYYY", "YYYY-MM" or "YYYY-MM-DD" -> timestamp; null if there is no usable date.
function feed_time(string $date): ?int
{
    if (!preg_match('/^(\d{4})(?:-(\d{2}))?(?:-(\d{2}))?$/', $date, $m)) return null;
    return gmmktime(0, 0, 0, (int)($m[2] ?? 1), (int)($m[3] ?? 1), (int)$m[1]);
}

$items = [];

foreach (load_videos() as $v) {
    $items[] = [
        'title' => 'Video: ' . $v['title'],
        'link'  => $v['page'] ?? SITE . '/' . video_url($v['slug']),
        'time'  => feed_time($v['added'] ?? $v['date']),
        'html'  => $v['description'] ?? $v['note'] ?? '',
        'tags'  => $v['tags'],
    ];
}

$clippings = json_decode(file_get_contents(__DIR__ . '/data/clippings.json'), true) ?? [];
foreach ($clippings as $c) {
    $items[] = [
        'title' => 'Clipping: ' . $c['title'],
        'link'  => $c['url'],
        'time'  => feed_time($c['added'] ?? ''),
        'html'  => h(implode(' · ', array_filter([$c['author'] ?? '', $c['type'], $c['note'] ?? '']))),
        'tags'  => $c['tags'] ?? [],
    ];
}

// Newest first; undated items last.
usort($items, fn($a, $b) => ($b['time'] ?? PHP_INT_MIN) <=> ($a['time'] ?? PHP_INT_MIN));

header('Content-Type: application/rss+xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Victor Azmanov</title>
    <link><?= SITE ?>/</link>
    <description>Videos and web clippings from azmanov.net.</description>
    <language>en</language>
    <atom:link href="<?= SITE ?>/feed" rel="self" type="application/rss+xml"/>
<?php foreach ($items as $i): ?>
    <item>
        <title><?= x($i['title']) ?></title>
        <link><?= x($i['link']) ?></link>
        <guid><?= x(str_replace(SITE . '/', GUID_SITE . '/', $i['link'])) ?></guid>
<?php if ($i['time'] !== null): ?>
        <pubDate><?= gmdate(DATE_RSS, $i['time']) ?></pubDate>
<?php endif; ?>
<?php if ($i['html'] !== ''): ?>
        <description><?= x($i['html']) ?></description>
<?php endif; ?>
<?php foreach ($i['tags'] as $t): ?>
        <category><?= x($t) ?></category>
<?php endforeach; ?>
    </item>
<?php endforeach; ?>
</channel>
</rss>
