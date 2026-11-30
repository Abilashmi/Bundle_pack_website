<?php
declare(strict_types=1);

use App\Content;
use App\Core\Config;
use App\Core\View;

/** Escape for HTML text and attributes. Use on every value that isn't trusted HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, $default = null)
{
    return Config::get($key, $default);
}

/** Render a partial to a string. */
function view(string $template, array $data = []): string
{
    return View::make($template, $data);
}

/** Site-relative URL. External, anchor and mailto links pass through unchanged. */
function url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        return '/';
    }
    if (preg_match('~^(https?:|mailto:|tel:|#)~i', $path)) {
        return $path;
    }
    return '/' . ltrim($path, '/');
}

function abs_url(string $path = '/'): string
{
    $u = url($path);
    return preg_match('~^https?:~i', $u) ? $u : config('url') . $u;
}

/** Asset URL with a file-time version so browsers can cache it for a long time. */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = BASE_PATH . '/public/assets/' . $path;
    return '/assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= base64_encode(random_bytes(16));
}

function setting(string $key, $default = null)
{
    return Content::setting($key, $default);
}

/** Where every "Install Free" button points. Falls back to pricing until the App Store link is set. */
function install_url(): string
{
    $u = trim((string) setting('install_url', ''));
    return $u !== '' ? $u : url('/pricing');
}

function is_external(string $u): bool
{
    return (bool) preg_match('~^https?://~i', $u);
}

/** rel/target attributes for links that leave the site. */
function link_attrs(string $u): string
{
    return is_external($u) ? ' target="_blank" rel="noopener"' : '';
}

function current_path(): string
{
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($p, '/') ?: '/';
}

/** True when the nav link points at the current page or one of its children. */
function is_active(string $u): bool
{
    if ($u === '' || $u[0] === '#' || str_contains($u, '#') || is_external($u)) {
        return false;
    }
    $p = current_path();
    $u = rtrim($u, '/') ?: '/';
    return $u === '/' ? $p === '/' : ($p === $u || str_starts_with($p, $u . '/'));
}

function reading_time(string $html): int
{
    return max(1, (int) ceil(str_word_count(strip_tags($html)) / 220));
}

function fmt_date(?string $date): string
{
    return $date ? date('j M Y', strtotime($date)) : '';
}

/** Inline icon from the sprite in partials/sprite.php. */
function icon(string $name, string $class = 'ic'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#' . e($name) . '"/></svg>';
}

/** Wrap each word for the headline rise animation. Text stays readable as one phrase. */
function words(string $text, int $start = 0): string
{
    $out = [];
    foreach (preg_split('/\s+/', trim($text)) as $i => $w) {
        $out[] = '<span class="w" style="--i:' . ($start + $i) . '"><span>' . e($w) . '</span></span>';
    }
    return implode(' ', $out);
}

function word_count(string $text): int
{
    return count(preg_split('/\s+/', trim($text)));
}

function money(int|float $amount): string
{
    return '$' . number_format($amount, $amount == (int) $amount ? 0 : 2);
}

/** Store-style price with cents, for the live widget demo. */
function demo_money(float $amount): string
{
    return App\Content::get('demo')['currency'] . number_format($amount, 2);
}

/** Product photo for the live widget demo. */
function demo_img(array $p, int $w = 96, string $class = ''): string
{
    $h = (int) round($w * 596 / 480);
    return '<img' . ($class ? ' class="' . e($class) . '"' : '') . ' src="' . e($p['img']) . '" alt="' . e($p['title'] . ', ' . $p['type'])
        . '" width="' . $w . '" height="' . $h . '" loading="lazy">';
}

/** Wrap one phrase inside already-escaped text in a highlight span. */
function highlight(string $text, string $phrase, string $class = 'hl'): string
{
    $safe = e($text);
    if ($phrase === '') {
        return $safe;
    }
    $p = e($phrase);
    return str_replace($p, '<span class="' . e($class) . '">' . $p . '</span>', $safe);
}

function truncate(string $text, int $chars): string
{
    $text = trim($text);
    return mb_strlen($text) > $chars ? rtrim(mb_substr($text, 0, $chars - 1)) . '…' : $text;
}
