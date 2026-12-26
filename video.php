<?php
require __DIR__ . '/lib/videos.php';

$slug = $_GET['v'] ?? '';
$v = is_string($slug) ? find_video($slug) : null; // ?v[]=x arrives as an array

if (!$v) {
    http_response_code(404);
    $title = "Video not found";
    $backHref = "videos";
    $backLabel = "All videos";
    include "partials/header.php";
    echo '<h1>Video not found</h1>';
    include "partials/footer.php";
    exit;
}

// Videos with their own site don't have a page here
if (!empty($v['page'])) {
    header('Location: ' . $v['page']);
    exit;
}

$title = $v['title'];
$description = "Watch “{$v['title']}”, a video by Victor Azmanov.";
$canonicalPath = '/' . video_url($v['slug']);
$backHref = "videos";
$backLabel = "All videos";
include "partials/header.php";
?>
<h1><?= h($v['title']) ?></h1>
<p class="video-meta"><?= video_meta($v) ?></p>

<?php if (!empty($v['description'])): ?>
    <p><?= $v['description'] ?></p>
<?php endif; ?>

<div class="video-container">
    <?= video_player($v) ?>
</div>

<?php if ($v['tags']): ?>
<div class="clip-inline-tags video-page-tags">
    <?php foreach ($v['tags'] as $t): ?>
        <a href="<?= h(videos_url($t)) ?>">#<?= h($t) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<h2 class="video-sources-heading">Watch elsewhere</h2>
<ul class="video-sources">
    <?php foreach ($v['links'] ?? [] as $link): ?>
        <li><a href="<?= h($link['url']) ?>" target="_blank" rel="noopener"><?= h($link['label']) ?></a></li>
    <?php endforeach; ?>
    <?php if (!empty($v['src'])): ?>
        <li><a href="<?= h($v['src']) ?>">Direct download</a></li>
    <?php endif; ?>
</ul>

<?php include "partials/footer.php"; ?>
