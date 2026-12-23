<?php
// Run against a document-root or subdirectory staging site with php tools/check-pages.php URL.
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__).'/includes/site.php';
$base = rtrim($argv[1] ?? 'http://127.0.0.1:18763', '/');
$prefix = parse_url($base, PHP_URL_PATH) ?: '';
$errors = [];
$links = [];
function getResponse($path) {
    global $base;
    $ctx = stream_context_create(['http'=>['ignore_errors'=>true,'follow_location'=>0,'timeout'=>15]]);
    $result = file_get_contents($base.$path, false, $ctx);
    return [(int)explode(' ', $http_response_header[0])[1], $result, $http_response_header];
}
$xml = simplexml_load_file(dirname(__DIR__).'/sitemap.xml');
$locs = [];
foreach ($xml->url as $url) $locs[] = (string)$url->loc;
if ($locs !== array_map(fn($p)=>SITE_ORIGIN.$p, array_keys(pages()))) $errors[] = 'Sitemap differs from route inventory';
foreach (pages() as $path => $item) {
    [$status, $html] = getResponse($path);
    $before = count($errors);
    $check = function ($test, $msg) use (&$errors, $path) {
        if (!$test) $errors[] = "$path $msg";
    };
    $check($status === 200 && !preg_match('/(?:Fatal error|Warning|Notice)(?:<\/b>)?: |Default website description/', $html), 'response');
    foreach (['html','head','body','title','h1'] as $tag) $check(preg_match_all('/<'.$tag.'\b/i',$html) === 1, $tag);
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="utf-8">'.$html, LIBXML_NONET);
    $xp = new DOMXPath($doc);
    foreach (['//meta[@charset]','//meta[@name="viewport"]','//meta[@name="description"]','//link[@rel="canonical"]','//script[@type="application/ld+json"]','//meta[@property="og:url"]'] as $sel) {
        $check($xp->query($sel)->length === 1, $sel);
    }
    $canonical = $xp->evaluate('string(//link[@rel="canonical"]/@href)');
    $check($canonical === SITE_ORIGIN.$path, 'canonical');
    $check($xp->evaluate('string(//title)') === $item['title'], 'title text');
    $check($xp->evaluate('string(//meta[@name="description"]/@content)') === $item['desc'], 'description text');
    $check(strpos($xp->evaluate('string(//h1)'), $item['h1']) !== false, 'heading text');
    $g = json_decode($xp->evaluate('string(//script[@type="application/ld+json"])'), true)['@graph'] ?? [];
    $types = array_column($g, '@type');
    $check($types === (['home'=>['Dentist','WebPage'],'core'=>['WebPage'],'article'=>['WebPage','BlogPosting'],'service'=>['WebPage','Service']][$item['kind']]), 'schema types');
    foreach ($g as $node) {
        $check(strpos($node['@id'], SITE_ORIGIN.$path.'#') === 0, 'schema id');
        $check(($node['url'] ?? $canonical) === $canonical, 'schema url');
        if ($node['@type'] === 'Service') $check($node['provider']['@id'] === SITE_ORIGIN.'/#clinic','service provider');
        if ($node['@type'] === 'Dentist') $check($node['openingHours'][1] === 'Tu 09:00-14:00','Tuesday hours');
    }
    foreach ($item['related'] as $target=>$label) {
        $check($xp->query('//a[@href="'. $prefix.$target.'"]')->length > 0, 'missing related link '.$target);
    }
    $check($xp->query('//img[not(@alt)]')->length === 0, 'missing alt');
    $ids = [];
    foreach ($xp->query('//*[@id]') as $node) {
        $id = $node->getAttribute('id');
        $check($id && !isset($ids[$id]), 'duplicate or blank ID '.$id);
        $ids[$id] = true;
    }
    foreach ($xp->query('//img/@src | //script/@src | //link[@rel="stylesheet"]/@href') as $src) {
        if (strpos($src->value,'http') === 0) continue;
        $check(is_file(dirname(__DIR__).'/'.parse_url($src->value, PHP_URL_PATH)),'missing '.$src->value);
    }
    foreach ($xp->query('//a[@href]') as $node) {
        $href = $node->getAttribute('href');
        if (preg_match('~^(?:https?:|tel:|mailto:|#)~',$href)) continue;
        $target = substr($href,strlen($prefix));
        $check(isset(pages()[$target]), 'noncanonical link '.$href);
        $links[$target][$path] = true;
    }
    if ($item['kind'] === 'article') {
        $check($xp->evaluate('string(//*[@id="title-te"])') === $item['te']['h'], 'Telugu title');
        $check($xp->evaluate('string(//*[@id="main-en"]/p)') === $item['intro'], 'lead');
        $check(($g[1]['headline'] ?? null) === $item['h1'] && ($g[1]['datePublished'] ?? null) === $item['datePublished'], 'article graph');
        if (!empty($item['cover_file'])) $check($xp->evaluate('string(//article//img/@alt)') === $item['cover_alt'], 'cover');
    }
    foreach ($item['faq'] as $question) $check(strpos($doc->textContent, $question['q']) !== false, 'missing question');
    echo $item['id']."\t".$status."\t".$canonical."\t".(count($errors) === $before ? 'PASS' : 'FAIL')."\n";
}
foreach (pages() as $path => $item) {
    if ($item['kind'] === 'article' && (!isset($links[$path]['/blogs']) || !array_diff(array_keys($links[$path] ?? []), ['/blogs']))) $errors[] = "No inlink $path";
}
foreach (['/unknown-page','/fullblog','/fullblog?id=no-such-blog','/fullblog?id[]=81','/fullblog?id=81test'] as $path) {
    [$status,$html] = getResponse($path);
    if ($status !== 404 || strpos($html, '/blogs') === false) $errors[] = "404 $path";
}
foreach (['Home'=>'','index.php'=>'','Appointment.php'=>'appointment','Doctor'=>'doctor','Service'=>'service','Gallery'=>'gallery','Blogs'=>'blogs','About.php'=>'About','fullblog.php?id=81'=>'fullblog?id=81','fullblog_newpage.php?id=118'=>'fullblog?id=dental-crowns-vs-veneers','fullblog_newpage?id=117'=>'fullblog?id=small-tooth-problems-warning-signs','fullblog_newpage.php?id=116'=>'fullblog?id=teeth-cleaning-vs-teeth-whitening-whats-the-difference','gum_care_treatment_in_vizianagaram.php'=>'Gum-Care-Treatment-In-Vizianagaram','dental_implants_treatment_in_vizianagaram'=>'Dental-Implants-Treatment-In-Vizianagaram'] as $from=>$to) {
    foreach (['', (strpos($from,'?') === false ? '?' : '&').'utm_source=qa'] as $query) {
        [$status,,$headers] = getResponse('/'.$from.$query);
        if ($status !== 301 || !in_array('Location: '.$base.'/'.$to.$query,$headers)) $errors[] = 'redirect '.$from.$query.' '.implode(' ',preg_grep('/^Location/',$headers));
    }
}
if ($errors) {
    echo implode("\n", array_unique($errors))."\n";
    exit(1);
}
echo "PASS ".count(pages())." routes, sitemap, links, metadata, images, graphs, 404s and redirects.\n";
