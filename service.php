<?php require __DIR__.'/header.php'; ?>
<main>
    <?php hero($page); ?>
    <section class="services-section container" id="services">
        <?php introduction($page); ?>
        <div class="row g-4 justify-content-center">
            <?php foreach (treatments() as $item): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <a href="<?= esc(sitePath($item['path'])) ?>" class="anchor_tag d-block h-100">
                        <div class="service-box h-100">
                            <?php if ($item['id'] !== 'S17'): ?>
                                <img src="images1/services/<?= $item['card'] ?>.png" loading="lazy" alt="" class="img-fluid">
                            <?php else: ?>
                                <div class="enquiry-icon" aria-hidden="true"><i class="icon-info-circle"></i></div>
                            <?php endif ?>
                            <div class="service-content">
                                <h3 class="service-title"><?= esc(treatmentName($item)) ?></h3>
                                <p class="service-description"><?= esc(rtrim(explode('. ', $item['intro'], 2)[0], '.')) ?>.</p>
                                <span class="highlight">Explore <?= esc(treatmentName($item)) ?> →</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <?php questions($page); relatedReading($page); ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
