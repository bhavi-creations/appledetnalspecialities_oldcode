<?php
function hero(array $page): void { ?>
    <section class="dsdl-hero text-center">
        <h1><?= esc($page['h1']) ?></h1>
    </section>
<?php }

function introduction(array $page): void { ?>
    <div class="page-intro">
        <p><?= esc($page['intro']) ?></p>
        <h2 class="section-title"><?= esc($page['subheading']) ?></h2>
        <p><?= esc($page['body']) ?></p>
    </div>
<?php }

function questions(array $page): void {
    $picture = $page['picture'] ?? null; ?>
    <section class="patient-questions <?= $picture ? 'service_bg_page' : '' ?>" aria-labelledby="patient-questions">
        <div class="container">
            <h2 id="patient-questions" class="text-center mb-4">Common questions</h2>
            <div class="question-grid <?= $picture ? 'with-picture' : '' ?>">
                <?php foreach ($page['faq'] as $item): ?>
                    <div class="card p-4">
                        <h3 class="card-title h5"><?= esc($item['q']) ?></h3>
                        <p class="card-text"><?= esc($item['a']) ?></p>
                    </div>
                <?php endforeach ?>
                <?php if ($picture):
                    $src = 'images1/services/services_img/'.$picture; ?>
                    <img src="<?= esc($src) ?>" <?= mediaDimensions($src) ?> class="img-fluid rounded" alt="<?= esc(treatmentName($page)) ?>">
                <?php endif ?>
            </div>
        </div>
    </section>
<?php }

function relatedReading(array $page): void {
    $links = $page['related'];
    $cta = null;
    if (isset($page['card']) || $page['kind'] === 'home' || $page['id'] === 'S01') {
        $cta = '/appointment';
    }
    if (in_array($page['id'], ['S14','S16','S17','B41'], true)) $cta = '/Contact';
    if ($cta) unset($links[$cta]);
    if ($page['id'] === 'S32') unset($links['/appointment']);
    $groups = ['Related reading'=>$links];
    if (isset($page['cleaning'])) {
        $cleaning = array_flip($page['cleaning']);
        $groups = [
            'Cleaning and prevention'=>array_intersect_key($links, $cleaning),
            'Changes to your gums'=>array_diff_key($links, $cleaning),
        ];
    }
    ?>
    <nav class="container related-reading" aria-label="Related reading">
        <?php foreach ($groups as $heading => $items): ?>
            <h2 class="h4"><?= esc($heading) ?></h2>
            <ul>
                <?php foreach ($items as $path => $label): ?>
                    <li><a href="<?= esc(sitePath($path)) ?>"><?= esc($label) ?></a></li>
                <?php endforeach ?>
            </ul>
        <?php endforeach ?>
        <?php if ($cta): ?>
            <a class="btn btn-primary" href="<?= esc(sitePath($cta)) ?>">
                <?= $cta === '/Contact' ? 'Contact reception' : 'Request an appointment' ?>
            </a>
        <?php endif ?>
    </nav>
<?php }
