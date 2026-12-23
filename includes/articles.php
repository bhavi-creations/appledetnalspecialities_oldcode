<?php
require_once __DIR__.'/site.php';

function articlePath(string $key): string
{
    return '/fullblog?id='.rawurlencode($key);
}

// The guide's versioned copy is matched only by the published public key.
// Keep CMS lifecycle, media, feedback and new posts independent of the copy edits.
function articles(): array
{
    global $conn;
    $catalog = array_filter(pages(), static fn($row) => $row['kind'] === 'article');
    $items = [];
    $where = '';
    try {
        // Avoid a Windows connection timeout when previewing the static copy without MySQL.
        if (localPreview() && !getenv('CLINIC_DB_PORT')) {
            $port = (int)ini_get('mysqli.default_port');
            $socket = @stream_socket_client("tcp://127.0.0.1:$port", $errno, $message, 0.12);
            if (!$socket) throw new mysqli_sql_exception('Offline preview');
            fclose($socket);
        }
        require dirname(__DIR__).'/db.connection/db_connection.php';
        $fields = array_column($conn->query('SHOW COLUMNS FROM blogs')->fetch_all(MYSQLI_ASSOC), 'Field');
        if (in_array('status', $fields, true)) $where = " WHERE status = 'published'";
        elseif (in_array('is_published', $fields, true)) $where = ' WHERE is_published = 1';
        elseif (in_array('published', $fields, true)) $where = ' WHERE published = 1';
        $optional = array_intersect(['slug','telugu_title','telugu_main_content','author_name','published_at'], $fields);
        $columns = implode(',', array_merge(['id','title','service','main_image','video','created_at','main_content'], $optional));
        $rows = $conn->query("SELECT $columns FROM blogs$where ORDER BY created_at DESC");
        while ($row = $rows->fetch_assoc()) {
            $slug = trim((string)($row['slug'] ?? ''));
            $key = $slug !== '' ? $slug : (string)$row['id'];
            $path = articlePath($key);
            if (isset($catalog[$path])) {
                $entry = $catalog[$path];
            } else {
                $title = plainText($row['title']);
                if ($title === '') continue;
                $lead = plainText($row['main_content']);
                $entry = [
                    'path'=>$path, 'kind'=>'article', 'id'=>null, 'record_key'=>$key,
                    'title'=>$title.' | '.CLINIC_NAME, 'h1'=>$title, 'intro'=>$lead,
                    'desc'=>mb_substr($lead ?: $title, 0, 160), 'category'=>$row['service'],
                    'paragraphs'=>[], 'faq'=>[], 'related'=>['/blogs'=>'Browse articles'],
                ];
                $telugu = plainText($row['telugu_title'] ?? '');
                if ($telugu && preg_match('/\p{Telugu}/u', $telugu)) {
                    $entry['te'] = ['h'=>$telugu, 'intro'=>plainText($row['telugu_main_content'] ?? ''), 'paragraphs'=>[]];
                }
                if (!empty($row['author_name'])) $entry['authorName'] = plainText($row['author_name']);
                $date = $row['published_at'] ?? $row['created_at'];
                if ($date && strtotime($date)) $entry['datePublished'] = date('Y-m-d', strtotime($date));
            }
            $entry['db_id'] = (int)$row['id'];
            if ($row['main_image'] && $row['main_image'] !== ($entry['cover_file'] ?? '')) {
                $entry['cover_file'] = $row['main_image'];
                $entry['cover_alt'] = '';
            }
            $entry['video'] = $row['video'];
            $items[$path] = $entry;
        }
    } catch (mysqli_sql_exception $e) {
        if (!localPreview()) {
            error_log('Article database unavailable');
            http_response_code(503);
            exit('Articles are temporarily unavailable.');
        }
    }
    // A loopback preview also works with the older SQL export, which has no slugs.
    if (localPreview() && (!isset($rows) || (!in_array('slug', $fields, true) && $where === ''))) {
        $items += $catalog;
    }
    uasort($items, static fn($a, $b) => strcmp($b['datePublished'] ?? '', $a['datePublished'] ?? ''));
    return $items;
}

function plainText(string $html): string
{
    return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function articleMedia(array $item, string $type = 'photos'): ?string
{
    $name = $item[$type === 'photos' ? 'cover_file' : 'video'] ?? '';
    if (!$name || $name !== basename($name) || !preg_match('/^[\w .-]+\.(?:jpg|jpeg|png|webp|mp4)$/iD', $name)) return null;
    $file = 'admin/uploads/'.$type.'/'.$name;
    return is_file(dirname(__DIR__).'/'.$file) ? $file : null;
}

function articleCard(array $item, bool $compact = false): void {
    $cover = articleMedia($item); ?>
    <a class="article-card" href="<?= esc(sitePath($item['path'])) ?>">
        <?php if ($cover): ?>
            <img src="<?= esc($cover) ?>" <?= mediaDimensions($cover) ?> alt="" loading="lazy" decoding="async">
        <?php else: ?>
            <div class="article-icon" aria-hidden="true"><i class="<?= articleMedia($item, 'videos') ? 'icon-play-circle' : 'icon-file-text-o' ?>"></i></div>
        <?php endif ?>
        <div class="p-3">
            <?php if (!empty($item['datePublished'])): ?>
                <time datetime="<?= esc($item['datePublished']) ?>"><?= date('j M Y', strtotime($item['datePublished'])) ?></time>
            <?php endif ?>
            <?php if ($compact): ?>
                <h3 class="h5"><?= esc($item['h1']) ?></h3>
            <?php else: ?>
                <h2 class="h4"><?= esc($item['h1']) ?></h2>
                <p><?= esc($item['intro']) ?></p>
            <?php endif ?>
        </div>
    </a>
<?php }

// Normalize known clinic destinations only inside article content, never in policy text.
function articleLink(string $href): ?string
{
    $parts = parse_url(trim($href));
    if (!$parts || isset($parts['user']) || isset($parts['pass'])) return null;
    $scheme = strtolower($parts['scheme'] ?? '');
    if ($scheme !== '' && !in_array($scheme, ['http','https'], true)) return null;
    $host = strtolower($parts['host'] ?? '');
    $external = $host !== '' && $scheme !== '' ? $href : null;
    if (!in_array($host, ['', 'appledentalspecialities.in', 'www.appledentalspecialities.in',
                           'appledentalvzm.in', 'www.appledentalvzm.in'], true)) return $external;
    $path = '/'.ltrim($parts['path'] ?? '', './');
    $path = preg_replace('/\.php$/', '', $path);
    $aliases = [
        '/Home'=>'/', '/index'=>'/', '/about1'=>'/About',
        '/Appointment'=>'/appointment', '/Service'=>'/service', '/Doctor'=>'/doctor',
        '/Blogs'=>'/blogs', '/Gallery'=>'/gallery',
        '/tooth_extraction'=>'/Tooth-Extraction-Treatment-In-Vizianagaram',
        '/laser_dentistry'=>'/Laser-Dentistry-Treatment-In-Vizianagaram',
        '/dentalcrown_bridge_treatment_in_vizianagaram'=>'/Dental-Crown-Bridge-Treatment-In-Vizianagaram',
    ];
    foreach (treatments() as $route => $treatment) {
        $aliases[strtolower(str_replace('-', '_', $route))] = $route;
    }
    $path = $aliases[$path] ?? $path;
    if ($path === '/fullblog' || $path === '/fullblog_newpage') {
        parse_str($parts['query'] ?? '', $params);
        $key = $params['id'] ?? '';
        if (!is_string($key) || $key === '') return null;
        $oldKeys = ['118'=>'dental-crowns-vs-veneers', '117'=>'small-tooth-problems-warning-signs',
                    '116'=>'teeth-cleaning-vs-teeth-whitening-whats-the-difference'];
        $path = articlePath($oldKeys[$key] ?? $key);
    }
    return isset(pages()[$path]) ? sitePath($path) : $external;
}

// Additional CMS posts retain their text and lists. Never pass editor HTML through unescaped.
function articleBody(string $html): string
{
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>', LIBXML_NONET);
    $render = static function ($node) use (&$render) {
        if ($node instanceof DOMText) return esc($node->nodeValue);
        $tag = $node->nodeName;
        if (in_array($tag, ['style','script','iframe','object'], true)) return '';
        if ($tag === 'br') return '<br>';
        $inner = '';
        foreach ($node->childNodes as $child) $inner .= $render($child);
        if ($tag === 'a') {
            $href = articleLink($node->getAttribute('href'));
            if ($href !== null) return '<a href="'.esc($href).'">'.$inner.'</a>';
        }
        if (in_array($tag, ['h1','h2','h3','h4','h5','h6'])) {
            if (plainText($inner) === '') return '';
            $tag = $tag === 'h1' ? 'h2' : 'h3';
        }
        if (!in_array($tag, ['h2','h3','li','ul','ol','p','strong','em','b','i','blockquote'], true)) return $inner;
        return "<$tag>$inner</$tag>";
    };
    return $render($doc->getElementsByTagName('body')->item(0));
}
