<?php
require_once __DIR__.'/includes/articles.php';
$key = $_GET['id'] ?? null;
if (!is_string($key) || $key === '') unavailable();
$items = articles();
$page = $items[articlePath($key)] ?? null;
if (!$page && ctype_digit($key)) {
    foreach ($items as $entry) {
        if ((string)($entry['db_id'] ?? '') === $key) {
            $page = $entry;
            break;
        }
    }
}
if (!$page) unavailable();
$counts = ['like'=>0, 'dislike'=>0];
$body = [];
if (isset($page['db_id'])) {
    $id = $page['db_id'];
    if ($page['id'] === null) {
        $stmt = $conn->prepare('SELECT * FROM blogs WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $body['en'] = articleBody($record['full_content']);
        if (!empty($page['te'])) $body['te'] = articleBody($record['telugu_full_content'] ?? '');
    }
    $stmt = $conn->prepare('SELECT reaction, COUNT(*) AS total FROM blog_reactions WHERE blog_id = ? GROUP BY reaction');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    foreach ($stmt->get_result() as $reaction) $counts[$reaction['reaction']] = $reaction['total'];
}
$video = articleMedia($page, 'videos');
$cover = $video ? null : articleMedia($page);
if ($cover) $page['image'] = SITE_ORIGIN.'/'.str_replace(' ', '%20', $cover);
$te = $page['te'] ?? null;
require __DIR__.'/header.php';
?>
<main class="fullblogs_section container py-5">
    <article class="patient-article">
        <?php if ($te): ?>
            <div class="text-center mb-4" role="group" aria-label="Article language">
                <button type="button" id="english-btn" class="lang-btn btn btn-outline-primary active" aria-pressed="true" aria-controls="title-en main-en full-en">English</button>
                <button type="button" id="telugu-btn" class="lang-btn btn btn-outline-primary" lang="te" aria-pressed="false" aria-controls="title-te main-te full-te">తెలుగు</button>
            </div>
        <?php endif ?>
        <h1 class="blog-title text-center mb-3">
            <span id="title-en" lang="en"><?= esc($page['h1']) ?></span>
            <?php if ($te): ?><span id="title-te" lang="te" hidden><?= esc($te['h']) ?></span><?php endif ?>
        </h1>
        <p class="text-center">
            <?php if (!empty($page['authorName'])): ?>By <?= esc($page['authorName']) ?> · <?php endif ?>
            <?php if (!empty($page['datePublished'])): ?>
                Published <time datetime="<?= esc($page['datePublished']) ?>"><?= date('j F Y', strtotime($page['datePublished'])) ?></time>
            <?php endif ?>
        </p>
        <?php if ($video || $cover): ?>
            <div class="text-center mb-5">
                <?php if ($video): ?>
                    <video class="w-100 shadow" controls preload="metadata" src="<?= esc($video) ?>"></video>
                <?php else: ?>
                    <img class="shadow article-cover" src="<?= esc($cover) ?>" <?= mediaDimensions($cover) ?> alt="<?= esc($page['cover_alt']) ?>" decoding="async">
                <?php endif ?>
            </div>
        <?php endif ?>
        <div class="content-wrapper">
            <?php foreach (array_filter(['en'=>$page, 'te'=>$te]) as $lang => $version):
                $faq = $version['faq'] ?? [];
                if (isset($version['q'])) $faq = array_merge([$version], $version['extra'] ?? []); ?>
                <div id="main-<?= $lang ?>" lang="<?= $lang ?>" <?= $lang === 'te' ? 'hidden' : '' ?>>
                    <?php if (!empty($version['short'])): ?><strong>తెలుగు సారాంశం</strong><?php endif ?>
                    <p class="lead"><?= esc($version['intro']) ?></p>
                </div>
                <div id="full-<?= $lang ?>" lang="<?= $lang ?>" <?= $lang === 'te' ? 'hidden' : '' ?>>
                    <?php foreach ($version['paragraphs'] as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach ?>
                    <?= $body[$lang] ?? '' ?>
                    <?php foreach ($faq as $question): ?>
                        <h2 class="h4"><?= esc($question['q']) ?></h2>
                        <p><?= esc($question['a']) ?></p>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </div>
        <?php if (!empty($page['source'])): ?>
            <p>Source <a href="<?= esc($page['source']) ?>"><?= esc(parse_url($page['source'], PHP_URL_HOST)) ?></a></p>
        <?php endif ?>
        <?php relatedReading($page); ?>
        <?php if (isset($id)): ?>
            <div class="text-center" id="article-feedback" data-blog-id="<?= (int)$id ?>">
                <button type="button" class="btn btn-outline-success" data-vote="like">Like (<span><?= (int)$counts['like'] ?></span>)</button>
                <button type="button" class="btn btn-outline-danger" data-vote="dislike">Dislike (<span><?= (int)$counts['dislike'] ?></span>)</button>
                <p role="status"></p>
            </div>
        <?php endif ?>
    </article>
    <section>
        <h2 class="d-flex justify-content-center py-5 blogs_color">Latest articles</h2>
        <div class="swiper blog-swiper">
            <div class="swiper-wrapper">
                <?php unset($items[$page['path']]); foreach (array_slice($items, 0, 10) as $item): ?>
                    <div class="swiper-slide"><?php articleCard($item, true); ?></div>
                <?php endforeach ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
</main>
<script src="js/article.js"></script>
<?php require __DIR__.'/footer.php'; ?>
