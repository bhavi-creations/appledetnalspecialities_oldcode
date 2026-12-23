<?php
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__).'/includes/site.php';

$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->setIndentString('  ');
$xml->startDocument('1.0','UTF-8');
$xml->startElement('urlset');
$xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
foreach (pages() as $path=>$entry) {
    if (!$entry['title'] || !$entry['desc'] || !$entry['h1']) throw new RuntimeException($path);
    if (isset($entry['record_key']) && $path !== '/fullblog?id='.rawurlencode($entry['record_key'])) {
        throw new RuntimeException("Unexpected article key for $path");
    }
    $xml->startElement('url');
    $xml->writeElement('loc', SITE_ORIGIN.$path);
    if (isset($entry['dateModified'])) $xml->writeElement('lastmod', $entry['dateModified']);
    $xml->endElement();
}
$xml->endElement();
$xml->endDocument();
file_put_contents(dirname(__DIR__).'/sitemap.xml', $xml->outputMemory());
