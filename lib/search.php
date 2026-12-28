<?php
// Full-text search over data/search-index.json, which lib/build-search.php makes.
//
// Every text is stored twice: "t" as shown, and "f" folded for matching
// (lower case, no accents). Folding never changes the number of characters,
// so a match in "f" is at the same place in "t".

const SEARCH_INDEX = __DIR__ . '/../data/search-index.json';

function search_clean(string $s): string
{
    $s = Normalizer::normalize($s, Normalizer::FORM_KC) ?: ''; // also splits ligatures like "ﬁ"
    return trim(preg_replace('/[\s\p{C}]+/u', ' ', $s));
}

function search_fold(string $s): string
{
    static $map = ['’' => "'", '‘' => "'", '“' => '"', '”' => '"', '„' => '"', '‐' => '-', '‑' => '-', '–' => '-', '—' => '-'];
    $out = '';
    foreach (mb_str_split($s) as $c) {
        if (!isset($map[$c])) {
            $f = mb_strtolower(preg_replace('/\p{M}/u', '', Normalizer::normalize($c, Normalizer::FORM_D)));
            $map[$c] = mb_strlen($f) === 1 ? $f : $c;
        }
        $out .= $map[$c];
    }
    return $out;
}

// 'bell "hidden variables"' -> ['hidden variables', 'bell']
function search_terms(string $query): array
{
    $q = search_fold(search_clean(mb_substr($query, 0, 200)));
    $terms = [];
    $q = preg_replace_callback('/"([^"]*)"/u', function ($m) use (&$terms) {
        $terms[] = $m[1];
        return ' ';
    }, $q);
    $terms = array_merge($terms, explode(' ', $q));
    $terms = array_map(fn($t) => preg_replace('/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/u', '', $t), $terms);
    return array_slice(array_values(array_unique(array_filter($terms, fn($t) => $t !== ''))), 0, 8);
}

// Matches from the start of a word: "wave" finds "waves" but not "microwave".
function search_pattern(array $terms): string
{
    usort($terms, fn($a, $b) => strlen($b) <=> strlen($a));
    return '/(?<![\p{L}\p{N}])(?:' . implode('|', array_map(fn($t) => preg_quote($t, '/'), $terms)) . ')/u';
}

// Documents containing every term, best first. Each gets "hits": its matching parts.
function search(array $docs, array $terms): array
{
    if (!$terms) return [];
    $results = [];

    foreach ($docs as $i => $doc) {
        $title = search_fold($doc['title']);
        $about = search_fold($doc['about']);
        $score = 0;
        $found = []; // part number => how many different terms it has

        foreach ($terms as $term) {
            $p = search_pattern([$term]);
            $inTitle = preg_match($p, $title);
            $inAbout = preg_match($p, $about);
            $count = 0;
            foreach ($doc['parts'] as $n => $part) {
                if ($c = preg_match_all($p, $part['f'])) {
                    $count += $c;
                    $found[$n] = ($found[$n] ?? 0) + 1;
                }
            }
            if (!$inTitle && !$inAbout && !$count) continue 2; // a term is missing
            $score += 10 * $inTitle + 5 * $inAbout + log(1 + $count);
        }
        if ($found) $score += 2 * max($found);

        // Parts with the most terms first, otherwise in reading order
        ksort($found);
        arsort($found);
        $doc['hits'] = array_map(fn($n) => $doc['parts'][$n], array_keys($found));
        $results[] = [$score, $doc['date'], -$i, $doc];
    }

    usort($results, fn($a, $b) => array_slice($b, 0, 3) <=> array_slice($a, 0, 3));
    return array_column($results, 3);
}

// Around the first match, with matches in <mark>. Returns safe HTML.
function search_snippet(array $part, array $terms, int $length = 220): string
{
    preg_match_all(search_pattern($terms), $part['f'], $m, PREG_OFFSET_CAPTURE);
    $spans = array_map(fn($x) => [mb_strlen(substr($part['f'], 0, $x[1])), mb_strlen($x[0])], $m[0]);

    $total = mb_strlen($part['t']);
    $start = 0;
    $end = $total;
    if ($total > $length) {
        $start = max(0, min(($spans[0][0] ?? 0) - 70, $total - $length));
        $end = $start + $length;
        // Move to the nearest spaces, so no word is cut in half
        if ($start > 0 && ($s = mb_strpos($part['t'], ' ', $start)) !== false && $s < ($spans[0][0] ?? $end)) $start = $s + 1;
        if ($end < $total && ($s = mb_strrpos(mb_substr($part['t'], 0, $end), ' ')) > $start) $end = $s;
    }

    $e = fn($a, $b) => htmlspecialchars(mb_substr($part['t'], $a, $b - $a), ENT_QUOTES);
    $html = $start > 0 ? '… ' : '';
    $at = $start;
    foreach ($spans as [$pos, $len]) {
        if ($pos < $at || $pos + $len > $end) continue;
        $html .= $e($at, $pos) . '<mark>' . $e($pos, $pos + $len) . '</mark>';
        $at = $pos + $len;
    }
    return $html . $e($at, $end) . ($end < $total ? ' …' : '');
}
