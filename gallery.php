<?php
require __DIR__.'/header.php';
$gallery = [
    1 => 'Teeth whitening with before and after views',
    2 => 'Composite restoration with before and after views',
    3 => 'Front tooth gap closure with before and after views',
    4 => 'Crowns, bridges and veneers with before and after views',
    5 => 'Zirconia crown with before and after views',
];
if (!localPreview()) {
    $approved = explode(',', (string)getenv('APPROVED_GALLERY_IMAGES'));
    $gallery = array_intersect_key($gallery, array_flip($approved));
}
?>
<main>
    <?php hero($page); ?>
    <section class="NR-gallery-section container">
        <?php if ($gallery): ?>
            <?php introduction($page); ?>
        <?php else: ?>
            <p class="page-intro">Please contact reception to ask about treatment examples.</p>
        <?php endif ?>
        <div class="row g-4 justify-content-center">
            <?php foreach ($gallery as $index => $caption):
                $src = "images1/before-after$index.jpg"; ?>
                <figure class="col-md-6 col-lg-4 mb-0">
                    <div class="NR-gallery-item">
                        <img src="<?= esc($src) ?>" alt="<?= esc($caption) ?>" <?= mediaDimensions($src) ?> class="img-fluid" loading="lazy">
                        <div class="NR-overlay" aria-hidden="true"><div class="NR-overlay-text"><?= esc($caption) ?></div></div>
                    </div>
                    <figcaption class="mt-2 text-center" aria-hidden="true"><?= esc($caption) ?></figcaption>
                </figure>
            <?php endforeach ?>
        </div>
    </section>
    <?php questions($page); relatedReading($page); ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
