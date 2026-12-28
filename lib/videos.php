<?php
// Videos live in data/videos/<slug>.json, one file per video.
//
// Fields:
//   title        (required)
//   src          URL of the video file (required unless youtube or page is set)
//   youtube      YouTube video ID, embedded when there is no src
//   page         URL of the video's own site. Shown with its poster under
//                "Captioned by me" instead of being played here
//   poster       image URL, poster_alt its description (only with page)
//   captions     URL of an .srt or .vtt file, to make what is said searchable
//   added        "YYYY-MM-DD" it went online here, if not date (used by the RSS feed)
//   date         "YYYY-MM-DD", "YYYY-MM" or "YYYY" — newest first
//   tags         ["talk", ...]
//   note         short line shown next to the date (HTML allowed)
//   description  paragraph(s) under the video (HTML allowed)
//   slides       URL of the slides, linked next to the date
//   links        [{ "label": "YouTube", "url": "..." }]
//
// The filename (minus .json) is the video's slug: video?v=<slug>.
// HTML in note/description is output as-is, so only put your own markup there.

function load_videos(): array
{
    $videos = [];
    foreach (glob(__DIR__ . '/../data/videos/*.json') as $file) {
        $v = json_decode(file_get_contents($file), true);
        if (!is_array($v) || empty($v['title']) || (empty($v['src']) && empty($v['youtube']) && empty($v['page']))) {
            continue; // skip broken files rather than break the page
        }
        $v['slug'] = basename($file, '.json');
        $v['tags'] = $v['tags'] ?? [];
        $v['date'] = (string)($v['date'] ?? '');
        $videos[] = $v;
    }

    usort($videos, fn($a, $b) => [$b['date'], $b['slug']] <=> [$a['date'], $a['slug']]);
    return $videos;
}

function find_video(string $slug): ?array
{
    foreach (load_videos() as $v) {
        if ($v['slug'] === $slug) return $v;
    }
    return null;
}

function video_date(string $date): string
{
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return date('j F Y', strtotime($date));
    if (preg_match('/^\d{4}-\d{2}$/', $date))       return date('F Y', strtotime("$date-01"));
    return $date;
}

function video_url(string $slug): string
{
    return 'video?v=' . rawurlencode($slug);
}

function videos_url(string $tag = ''): string
{
    return 'videos' . ($tag !== '' ? '?tag=' . rawurlencode($tag) : '');
}

if (!function_exists('h')) {
    function h(?string $s): string
    {
        return htmlspecialchars($s ?? '', ENT_QUOTES);
    }
}

// The <video> element plus its fallback, or a YouTube embed if there's no file.
// #t=0.1 makes Safari show the first frame as a thumbnail instead of a black box.
function video_player(array $v): string
{
    if (empty($v['src'])) {
        $id = rawurlencode($v['youtube']);
        $title = h($v['title']);
        return <<<HTML
        <iframe class="video-player" src="https://www.youtube-nocookie.com/embed/{$id}" title="{$title}" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
        HTML;
    }

    $src = h($v['src']);
    return <<<HTML
    <video class="video-player" controls preload="metadata" playsinline src="{$src}#t=0.1">
        Your browser can't play this video. <a href="{$src}">Download it instead</a>.
    </video>
    HTML;
}

function video_meta(array $v): string
{
    $slides = !empty($v['slides']) ? '<a href="' . h($v['slides']) . '">Slides</a>' : '';
    $parts = array_filter([h(video_date($v['date'])), $v['note'] ?? '', $slides]);
    return implode(' · ', $parts);
}
