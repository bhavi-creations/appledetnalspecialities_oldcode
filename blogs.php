<?php
require_once __DIR__.'/includes/articles.php';
$items = articles();
$service = is_string($_GET['service'] ?? null) ? trim($_GET['service']) : '';
$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$categories = array_unique(array_filter(array_column($items, 'category')));
natcasesort($categories);
require __DIR__.'/header.php';
?>
<main class="blog_section_stylings container py-5">
    <h1 class="text-center"><?= esc($page['h1']) ?></h1>
    <?php introduction($page); relatedReading($page); ?>
    <form action="<?= esc(sitePath('/blogs')) ?>" method="get" class="row g-3 mb-4 align-items-end">
        <div class="col-md-6">
            <label for="article-query">Search articles</label>
            <input type="search" id="article-query" name="q" class="form-control" value="<?= esc($search) ?>">
        </div>
        <div class="col-md-4">
            <label for="article-category">Topic</label>
            <select id="article-category" name="service" class="form-select">
                <option value="">All topics</option>
                <?php foreach ($categories as $category): ?>
                    <option <?= strcasecmp($service, $category) === 0 ? 'selected' : '' ?>><?= esc($category) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
    </form>
    <div class="row g-4">
        <?php $matches = 0;
        foreach ($items as $item):
            if ($service && strcasecmp($service, (string)$item['category']) !== 0) continue;
            $text = $item['h1'].' '.$item['intro'].' '.($item['te']['h'] ?? '');
            if ($search !== '' && mb_stripos($text, $search) === false) continue;
            $matches++; ?>
            <div class="col-md-6 col-lg-4"><?php articleCard($item); ?></div>
        <?php endforeach ?>
        <?php if (!$matches): ?><p>No articles found. <a href="<?= esc(sitePath('/blogs')) ?>">See all topics</a></p><?php endif ?>
    </div>
    <?php questions($page); ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
