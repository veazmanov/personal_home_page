<?php
// Makes data/search-index.json for search.php. deploy.sh runs this every time:
//   php lib/build-search.php
//
// What goes in:
//   - the text of the pages (all except $skip below)
//   - data/videos/*.json, with the transcript if a video has "captions"
//   - data/clippings.json
//   - the PDFs listed in data/search-pdfs.json, and no others
//   - the web versions of papers that writing.vjbe.net/academic links to, so
//     deploy the essays before this site
//
// PDFs, captions, papers and OCR text are kept in .search-cache/ and only
// downloaded again when they change. Needs pdftotext (brew install poppler).
// A scanned PDF has no text; it is OCR'd with tesseract, if the entry in
// data/search-pdfs.json has an "ocr" language like "bul+eng"
// (brew install tesseract tesseract-lang). If anything goes wrong
// the old index stays as it was.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/videos.php';
require __DIR__ . '/search.php';

$root = dirname(__DIR__);
chdir($root);

// Pages made from JSON, pages without text of their own, and unlinked ones
$skip = ['index', '404', 'feed', 'search', 'video', 'videos', 'clippings', 'wip'];

function fail(string $message): never
{
    fwrite(STDERR, "Search index NOT updated: $message\n");
    exit(1);
}

function part(string $text, array $extra = []): array
{
    $t = search_clean($text);
    return ['t' => $t, 'f' => search_fold($t)] + $extra;
}

function text_of(string $html): string
{
    return search_clean(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5));
}

function download(string $url): string
{
    @mkdir('.search-cache');
    $file = '.search-cache/' . preg_replace('/[^\w.-]+/', '_', preg_replace('#^https?://#', '', $url));
    $args = is_file($file) ? '-z ' . escapeshellarg($file) : '';
    exec("curl -sfLR --max-time 60 $args -o " . escapeshellarg("$file.new") . ' ' . escapeshellarg($url), $_, $code);
    if ($code === 0 && is_file("$file.new") && filesize("$file.new") > 0) rename("$file.new", $file);
    @unlink("$file.new");
    if (!is_file($file)) fail("couldn't download $url");
    if ($code !== 0) echo "  couldn't check $url, using the saved copy\n";
    return $file;
}

// The text of a scanned PDF: pdftoppm renders each page, tesseract reads it.
// The OCR text is cached next to the download, so it runs only once per file.
function ocr_pages(string $url, string $file, string $lang): array
{
    $cache = preg_replace('/\.pdf$/', '', $file) . ".$lang.txt";
    if (is_file($cache) && filemtime($cache) >= filemtime($file)) return explode("\f", file_get_contents($cache));

    exec('pdftoppm -r 200 -gray -png ' . escapeshellarg($file) . ' ' . escapeshellarg("$file.ocr"), $_, $code);
    if ($code !== 0) fail("pdftoppm couldn't render $url");
    $pages = [];
    foreach (glob("$file.ocr-*.png") as $png) {
        unset($out);
        exec('tesseract ' . escapeshellarg($png) . ' - -l ' . escapeshellarg($lang) . ' 2>/dev/null', $out, $code);
        if ($code !== 0) fail("couldn't OCR $url (is tesseract installed with '$lang' language data?)");
        $pages[] = implode("\n", $out);
        unlink($png);
    }
    if (!$pages) fail("no pages rendered from $url");
    file_put_contents($cache, implode("\f", $pages));
    return $pages;
}

function pdf_parts(array $pdf): array
{
    $url = $pdf['url'];
    $file = download($url);
    exec('pdftotext -enc UTF-8 ' . escapeshellarg($file) . ' -', $out, $code);
    if ($code !== 0) fail("pdftotext couldn't read $url (is it installed?)");
    $pages = explode("\f", implode("\n", $out));

    // No letters anywhere: a scan. OCR it, if the entry asks for it.
    if (!array_filter($pages, fn($t) => preg_match('/\p{L}/u', $t))) {
        echo "  no text in $url, running OCR (" . ($pdf['ocr'] ?? 'eng') . ")\n";
        $pages = ocr_pages($url, $file, $pdf['ocr'] ?? 'eng');
    }

    // Leave out page numbers, and footers that are on more than half of the pages
    $seen = [];
    foreach ($pages as $p) {
        foreach (array_unique(array_map('trim', explode("\n", $p))) as $line) $seen[$line] = ($seen[$line] ?? 0) + 1;
    }
    $limit = max(3, count($pages) / 2);

    $parts = [];
    foreach ($pages as $n => $p) {
        $lines = array_filter(array_map('trim', explode("\n", $p)), fn($l) => !ctype_digit($l) && $seen[$l] <= $limit);
        $text = preg_replace('/\S+@\S+\.\w+/', '', implode("\n", $lines)); // no e-mail addresses
        $part = part($text, ['l' => 'p. ' . ($n + 1), 'u' => "$url#page=" . ($n + 1)]);
        if ($part['t'] !== '') $parts[] = $part;
    }
    return $parts;
}

// Captions (.srt or .vtt), joined into passages of a sentence or more
function caption_parts(string $url, string $video): array
{
    $srt = str_replace("\r", '', file_get_contents(download($url)));
    preg_match_all('/^(?:(\d+):)?(\d\d):(\d\d)[.,]\d+ -->.*\n((?:.+\n?)+)/m', $srt, $cues, PREG_SET_ORDER);
    if (!$cues) fail("no captions found in $url");

    $parts = [];
    $text = '';
    foreach ($cues as $i => [, $hours, $min, $sec, $words]) {
        $time = (int)$hours * 3600 + (int)$min * 60 + (int)$sec;
        if ($text === '') $start = $time;
        $text .= ' ' . strip_tags($words);
        $done = preg_match('/[.?!]["”’]?\s*$/u', $text) && $time - $start >= 8;
        if ($done || $time - $start >= 40 || $i === count($cues) - 1) {
            $label = $start >= 3600 ? gmdate('G:i:s', $start) : ltrim(gmdate('i:s', $start), '0');
            if ($label[0] === ':') $label = "0$label";
            $parts[] = part($text, ['l' => $label, 'u' => "$video#t=$start"]);
            $text = '';
        }
    }
    return $parts;
}

// A paper on writing.vjbe.net/academic, by paragraph, with links to its sections
function paper(string $url): array
{
    $page = Dom\HTMLDocument::createFromString(file_get_contents(download($url)), LIBXML_NOERROR);
    $article = $page->querySelector('article') ?? fail("no <article> in $url");
    $meta = fn($name) => $page->querySelector("meta[name=\"$name\"], meta[property=\"$name\"]")?->getAttribute('content') ?? '';

    $parts = [];
    foreach ($article->querySelectorAll('section') as $section) {
        $h2 = $section->querySelector('h2');
        if ($h2?->id === 'contents' || $section->querySelector('.byline')) continue;
        $label = $h2 ? search_clean($h2->textContent) : '';
        if (mb_strlen($label) > 45) $label = preg_replace('/[\s,:;]+\S*$/u', '', mb_substr($label, 0, 45)) . '…';
        $extra = $label === '' ? [] : ['l' => $label, 'u' => $url . ($h2->id ? "#{$h2->id}" : '')];
        $h2?->remove();

        // Notes are in the middle of sentences: take them out and put them after the text
        $notes = [];
        foreach ($section->querySelectorAll('.sidenote, .marginnote') as $note) {
            $notes[] = $note->innerHTML;
            $note->remove();
        }
        $html = preg_replace('/\s+/', ' ', $section->innerHTML);
        $blocks = preg_split('#</?(?:p|h\d|ul|ol|li|dl|dt|dd|div|figure|figcaption|blockquote|table|tr|br)\b[^>]*>#', $html);
        foreach (array_merge($blocks, $notes) as $block) {
            $text = preg_replace('/\S+@\S+\.\w+/', '', text_of($block)); // no e-mail addresses
            if (preg_match('/\p{L}/u', $text)) $parts[] = part($text, $extra);
        }
    }
    if (!$parts) fail("no text found in $url");

    return [
        'type' => 'Paper', 'title' => $meta('og:title') ?: $page->title, 'url' => $url,
        'date' => $meta('article:published_time'), 'meta' => '', 'about' => $meta('description'), 'parts' => $parts,
    ];
}

$docs = [];
$pdfs = json_decode(file_get_contents('data/search-pdfs.json'), true) ?? fail('data/search-pdfs.json is not valid JSON');
$listed = array_column($pdfs, 'url');

// Pages: run each one and take the text of its <article>
foreach (glob('*.php') as $file) {
    $name = basename($file, '.php');
    if (in_array($name, $skip, true)) continue;
    $code = '$_SERVER["REQUEST_URI"] = "/' . $name . '"; include "' . $file . '";';
    $html = (string)shell_exec(escapeshellarg(PHP_BINARY) . ' -d display_errors=stderr -r ' . escapeshellarg($code));
    if (trim($html) === '') continue; // a redirect

    $page = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $article = $page->querySelector('article') ?? fail("no <article> in $file");
    foreach ($article->querySelectorAll('.back-link, h1, script, style, svg') as $el) $el->remove();

    foreach ($article->querySelectorAll('a[href*=".pdf"]') as $a) {
        $href = $a->getAttribute('href');
        if (!in_array($href, $listed, true)) echo "  not searchable: $href (on /$name; add it to data/search-pdfs.json if it should be)\n";
    }

    $parts = [];
    foreach ($article->querySelectorAll('.project-tile') as $tile) {
        $label = search_clean($tile->querySelector('h2')->textContent);
        $parts[] = part($label . ': ' . $tile->querySelector('p')->textContent, ['u' => $tile->getAttribute('href'), 'l' => '']);
        $tile->remove();
    }
    $html = preg_replace('/\s+/', ' ', $article->innerHTML);
    foreach (preg_split('#</?(?:p|h\d|ul|ol|li|dl|dt|dd|div|section|br)\b[^>]*>#', $html) as $block) {
        if (($t = text_of($block)) !== '') $parts[] = part($t);
    }

    $docs[] = [
        'type' => 'Page', 'title' => $page->title, 'url' => "/$name", 'date' => '', 'meta' => '',
        'about' => $page->querySelector('meta[name=description]')?->getAttribute('content') ?? '', 'parts' => $parts,
    ];
}

foreach (load_videos() as $v) {
    $parts = [];
    foreach (['description', 'note'] as $key) {
        if (!empty($v[$key])) $parts[] = part(text_of($v[$key]));
    }
    if (!empty($v['captions'])) $parts = array_merge($parts, caption_parts($v['captions'], $v['src'] ?? $v['page']));
    $docs[] = [
        'type' => 'Video', 'title' => $v['title'], 'url' => $v['page'] ?? '/' . video_url($v['slug']),
        'date' => $v['date'], 'meta' => '', 'about' => implode(' ', $v['tags']), 'parts' => $parts,
    ];
}

foreach ($pdfs as $p) {
    $docs[] = [
        'type' => $p['type'], 'title' => $p['title'], 'url' => $p['url'],
        'date' => $p['date'], 'meta' => '', 'about' => '', 'parts' => pdf_parts($p),
    ];
}

$list = file_get_contents(download('https://writing.vjbe.net/academic'));
preg_match_all('#href="(https://writing\.vjbe\.net/academic/[\w-]+/)"#', $list, $m);
if (!$m[1]) fail('no papers found on writing.vjbe.net/academic');
foreach (array_unique($m[1]) as $url) $docs[] = paper($url);

foreach (json_decode(file_get_contents('data/clippings.json'), true) ?? fail('data/clippings.json is not valid JSON') as $c) {
    $host = preg_replace('/^www\./', '', parse_url($c['url'], PHP_URL_HOST) ?? '');
    $docs[] = [
        'type' => 'Clipping', 'title' => $c['title'], 'url' => $c['url'], 'date' => $c['added'] ?? '',
        'meta' => implode(' · ', array_filter([$c['author'] ?? '', $host])),
        'about' => implode(' ', array_merge([$c['author'] ?? '', $host], $c['tags'] ?? [])),
        'parts' => empty($c['note']) ? [] : [part($c['note'])],
    ];
}

$json = json_encode($docs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($json === false) fail(json_last_error_msg());
file_put_contents(SEARCH_INDEX . '.new', $json) ?: fail("couldn't write the file");
rename(SEARCH_INDEX . '.new', SEARCH_INDEX);
printf("Search index: %d items, %d KB\n", count($docs), strlen($json) / 1024);
