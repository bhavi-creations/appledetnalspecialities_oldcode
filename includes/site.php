<?php
const SITE_ORIGIN = 'https://appledentalspecialities.in';
const CLINIC_NAME = 'Apple Dental Specialities';
const CLINIC_STREET = 'D.No. 22-1-10, 1st Floor, A.G. Complex, Phool Baugh Road, near Ambatisatram Junction';
const CLINIC_CITY = 'Vizianagaram, Andhra Pradesh 535002';
const CLINIC_HOURS = 'Mon and Wed–Sun 9 am–8 pm. Tue 9 am–2 pm.';
const CLINIC_CLOSE = [1=>20, 2=>14, 3=>20, 4=>20, 5=>20, 6=>20, 7=>20];
const CLINIC_TIMEZONE = 'Asia/Kolkata';

// Retain the existing entry points independently until reception confirms ownership.
function clinicNumber(string $placement = 'header'): string
{
    $confirmed = getenv('CLINIC_PHONE');
    if ($confirmed && preg_match('/^\+91\d{10}$/D', $confirmed)) {
        return $confirmed;
    }
    return $placement === 'contact' ? '+919293056083' : '+919494193344';
}

function phoneLink(string $placement = 'header'): string
{
    $phone = clinicNumber($placement);
    return '<a class="clinic-phone" href="tel:'.$phone.'">+91 '.substr($phone, 3).'</a>';
}

function whatsappUrl(): string
{
    $digits = getenv('CLINIC_WHATSAPP');
    return 'https://wa.me/'.(preg_match('/^91\d{10}$/D', (string)$digits) ? $digits : '919494193344');
}

function esc($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Apache may serve the project from a subdirectory on XAMPP.
function sitePath(string $path): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return ($dir === '.' ? '' : rtrim($dir, '/')).$path;
}

function pages(): array
{
    static $pages;
    if ($pages === null) {
        $pages = json_decode(file_get_contents(__DIR__.'/pages.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($pages as $path => &$entry) {
            $entry['path'] = $path;
        }
        unset($entry);
    }
    return $pages;
}

function treatments(): array
{
    return array_filter(pages(), static fn($item) => isset($item['card']));
}

function treatmentName(array $item): string
{
    return str_replace(' in Vizianagaram', '', $item['h1']);
}

function pageForScript(): ?array
{
    $name = basename($_SERVER['SCRIPT_FILENAME'], '.php');
    return pages()[$name === 'Home' ? '/' : '/'.$name] ?? null;
}

function mediaDimensions(string $path): string
{
    $size = getimagesize(dirname(__DIR__).'/'.$path);
    return $size ? $size[3] : '';
}

function unavailable(): void
{
    http_response_code(404);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Page unavailable</title></head>';
    echo '<body><main><h1>Page unavailable</h1><a href="'.esc(sitePath('/blogs')).'">Browse articles</a></main></body></html>';
    exit;
}

function localPreview(): bool
{
    return in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost','127.0.0.1','::1'], true)
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)
        && in_array($_SERVER['SERVER_ADDR'] ?? '', ['127.0.0.1','::1'], true);
}
