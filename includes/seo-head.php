<?php
$url = SITE_ORIGIN.$page['path'];
$clinicId = SITE_ORIGIN.'/#clinic';
$isArticle = $page['kind'] === 'article';
$graph = [];
if ($page['kind'] === 'home') {
    $hours = [];
    foreach (CLINIC_CLOSE as $day => $close) {
        $hours[] = ['','Mo','Tu','We','Th','Fr','Sa','Su'][$day]." 09:00-$close:00";
    }
    $clinic = [
        '@type'=>'Dentist', '@id'=>$clinicId, 'name'=>CLINIC_NAME, 'url'=>SITE_ORIGIN.'/',
        'logo'=>SITE_ORIGIN.'/images1/apple-dental-vzm-logo.png',
        'address'=>[
            '@type'=>'PostalAddress', 'streetAddress'=>CLINIC_STREET,
            'addressLocality'=>'Vizianagaram', 'addressRegion'=>'Andhra Pradesh',
            'postalCode'=>'535002', 'addressCountry'=>'IN',
        ],
        'openingHours'=>$hours,
    ];
    if (getenv('CLINIC_PHONE') === clinicNumber()) {
        $clinic['telephone'] = clinicNumber();
    }
    $graph[] = $clinic;
}
$graph[] = [
    '@type'=>'WebPage', '@id'=>$url.'#page', 'url'=>$url,
    'name'=>$page['title'], 'description'=>$page['desc'], 'publisher'=>['@id'=>$clinicId],
];
if ($page['kind'] === 'service') {
    $graph[] = [
        '@type'=>'Service', '@id'=>$url.'#service', 'name'=>$page['h1'], 'url'=>$url,
        'provider'=>['@id'=>$clinicId], 'mainEntityOfPage'=>['@id'=>$url.'#page'],
    ];
}
if ($isArticle) {
    $post = [
        '@type'=>'BlogPosting', '@id'=>$url.'#post', 'headline'=>$page['h1'],
        'description'=>$page['desc'], 'publisher'=>['@id'=>$clinicId],
        'mainEntityOfPage'=>['@id'=>$url.'#page'],
    ];
    foreach (['datePublished','dateModified','image'] as $field) {
        if (!empty($page[$field])) $post[$field] = $page[$field];
    }
    if (!empty($page['authorName'])) {
        $post['author'] = ['@type'=>'Person', 'name'=>$page['authorName']];
    }
    $graph[] = $post;
}
?>
<title><?= esc($page['title']) ?></title>
<meta name="description" content="<?= esc($page['desc']) ?>">
<link rel="canonical" href="<?= esc($url) ?>">
<?php if ($page['path'] === '/blogs' && ($service !== '' || $search !== '')): ?>
<meta name="robots" content="noindex,follow">
<?php endif ?>
<meta property="og:type" content="<?= $isArticle ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= esc(CLINIC_NAME) ?>">
<meta property="og:title" content="<?= esc($page['title']) ?>">
<meta property="og:description" content="<?= esc($page['desc']) ?>">
<meta property="og:url" content="<?= esc($url) ?>">
<meta name="twitter:card" content="summary">
<script type="application/ld+json"><?= json_encode(
    ['@context'=>'https://schema.org','@graph'=>$graph],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT |
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
) ?></script>
