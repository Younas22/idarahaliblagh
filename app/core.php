<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Karachi');

/* ---------- Config: kept outside git so a deploy never overwrites it ---------- */

function config_paths(): array
{
    // One level above public_html is safest; inside the project is the fallback.
    return [dirname(ROOT) . '/idarah-config.php', ROOT . '/config.local.php'];
}

function config(): ?array
{
    static $config;
    if ($config !== null) return $config;
    foreach (config_paths() as $file) {
        if (@is_file($file)) return $config = require $file;
    }
    return null;
}

/** Uploads live beside the config, because a Hostinger deploy empties public_html. */
function data_dir(): string
{
    return @is_file(config_paths()[0]) ? dirname(ROOT) . '/idarah-data' : ROOT . '/storage/data';
}

/** Turns a stored path such as /uploads/2026/12/ab.webp into its place on disk. */
function upload_file(string $path): string { return data_dir() . $path; }

/* ---------- Database ---------- */

function connect(array $c): PDO
{
    return new PDO("mysql:host=localhost;dbname={$c['db_name']};charset=utf8mb4", $c['db_user'], $c['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function db(?PDO $set = null): PDO
{
    static $pdo;
    if ($set) $pdo = $set;
    return $pdo ??= connect(config());
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function row(string $sql, array $p = []): ?array { return q($sql, $p)->fetch() ?: null; }
function val(string $sql, array $p = []): mixed { return q($sql, $p)->fetchColumn(); }

function insert(string $table, array $data): int
{
    $cols = array_keys($data);
    q("INSERT INTO `$table` (`" . implode('`,`', $cols) . '`) VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')', array_values($data));
    return (int) db()->lastInsertId();
}

function update(string $table, int $id, array $data): void
{
    $set = implode(',', array_map(fn($c) => "`$c`=?", array_keys($data)));
    q("UPDATE `$table` SET $set WHERE id=?", [...array_values($data), $id]);
}

/* ---------- Settings ---------- */

function settings(bool $fresh = false): array
{
    static $all;
    if ($all === null || $fresh) $all = q('SELECT name, value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    return $all;
}

function setting(string $name, string $default = ''): string { return (string) (settings()[$name] ?? $default); }

function save_setting(string $name, string $value): void
{
    q('INSERT INTO settings (name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value=VALUES(value)', [$name, $value]);
}

/* ---------- Language ---------- */

function lang(?string $set = null): string
{
    static $lang = 'ur';
    if ($set) $lang = $set;
    return $lang;
}

/** Interface text written inline as t('اردو', 'English'). */
function t(string $ur, string $en): string { return lang() === 'ur' ? $ur : $en; }

/** Bilingual column: falls back to the other language when one is empty. */
function tr(array $row, string $field): string
{
    $other = lang() === 'ur' ? 'en' : 'ur';
    $value = trim((string) ($row[$field . '_' . lang()] ?? ''));
    return $value !== '' ? $value : (string) ($row[$field . '_' . $other] ?? '');
}

function trs(string $name): string { return tr(settings(), $name); }

/* ---------- Output helpers ---------- */

function e(mixed $v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return (lang() === 'en' ? '/en' : '') . '/' . ltrim($path, '/'); }
function asset(string $path): string
{
    $file = ROOT . '/assets/' . $path;
    return '/assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : 0);
}
function svg(string $name): string { return (string) file_get_contents(ROOT . "/assets/img/$name.svg"); }
function base_url(): string
{
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'idarahaliblagh.org');
}
function excerpt(string $html, int $len = 160): string
{
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($text) <= $len) return $text;
    $cut = mb_substr($text, 0, $len);
    return mb_substr($cut, 0, mb_strrpos($cut, ' ') ?: $len) . '…';
}
function fdate(?string $date): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    if (lang() === 'en') return date('j F Y', $ts);
    $months = ['جنوری', 'فروری', 'مارچ', 'اپریل', 'مئی', 'جون', 'جولائی', 'اگست', 'ستمبر', 'اکتوبر', 'نومبر', 'دسمبر'];
    return date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}
function youtube_id(?string $url): ?string
{
    return preg_match('#(?:youtu\.be/|v=|embed/|shorts/|live/)([\w-]{11})#', (string) $url, $m) ? $m[1] : null;
}
function slugify(string $s): string
{
    return mb_substr(trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', mb_strtolower($s)), '-'), 0, 150);
}
function icon(string $name, string $class = 'size-6'): string
{
    static $icons;
    $icons ??= require ROOT . '/app/icons.php';
    return '<svg class="' . $class . ' shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$name] ?? '') . '</svg>';
}

function view(string $file, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . "/views/$file.php";
    return ob_get_clean();
}

function redirect(string $to): never { header('Location: ' . $to, true, 303); exit; }

/* ---------- Session, CSRF, flash ---------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('idarah');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => str_starts_with(base_url(), 'https'), 'path' => '/']);
    session_start();
}
function csrf(): string { start_session(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(24)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function check_csrf(): void
{
    $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf(), $sent)) {
        http_response_code(419);
        exit('Session expired. Please go back, refresh and try again.');
    }
}
function flash(?string $msg = null, string $type = 'ok'): ?array
{
    start_session();
    if ($msg !== null) { $_SESSION['flash'] = compact('msg', 'type'); return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Simple per-IP limiter. Returns false once $max hits happened inside $minutes. */
function throttle(string $action, int $max, int $minutes, bool $hit = true): bool
{
    $key = $action . ':' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
    q('DELETE FROM throttle WHERE created_at < NOW() - INTERVAL 1 DAY');
    $n = (int) val("SELECT COUNT(*) FROM throttle WHERE name=? AND created_at > NOW() - INTERVAL $minutes MINUTE", [$key]);
    if ($n >= $max) return false;
    if ($hit) insert('throttle', ['name' => $key]);
    return true;
}

/* ---------- Clean HTML coming from the editor ---------- */

function clean_html(string $html): string
{
    if (trim($html) === '') return '';
    $allowed = ['p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'blockquote' => [], 'a' => ['href'], 'img' => ['src', 'alt'], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [], 'hr' => []];
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="utf-8"><div id="root">' . $html . '</div>', LIBXML_NOERROR | LIBXML_NONET);
    $root = $doc->getElementById('root');
    if (!$root) return e(strip_tags($html));
    $walk = function (DOMNode $node) use (&$walk, $allowed, $doc) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMText) continue;
            if (!$child instanceof DOMElement) { $node->removeChild($child); continue; }
            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'template', 'noscript'], true)) { $node->removeChild($child); continue; }
            $walk($child);
            if (!isset($allowed[$tag])) {
                $block = $tag === 'div' ? $doc->createElement('p') : null;
                while ($child->firstChild) $block ? $block->appendChild($child->firstChild) : $node->insertBefore($child->firstChild, $child);
                $block ? $node->replaceChild($block, $child) : $node->removeChild($child);
                continue;
            }
            foreach (iterator_to_array($child->attributes) as $attr) {
                $ok = in_array($attr->name, $allowed[$tag], true);
                if ($ok && in_array($attr->name, ['href', 'src'], true)) $ok = (bool) preg_match('#^(https?://|/(?!/)|mailto:|tel:|\#)#i', trim($attr->value));
                if (!$ok) $child->removeAttribute($attr->name);
            }
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim($out);
}

/* ---------- Uploads ---------- */

const UPLOAD_TYPES = [
    'image' => ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'],
    'video' => ['mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime'],
    'pdf' => ['pdf' => 'application/pdf'],
];

/** Moves a finished temp file into /uploads after checking its real type. */
function store_upload(string $tmp, string $original, string $kind): array
{
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $mime = (string) (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $kinds = $kind === 'any' ? array_keys(UPLOAD_TYPES) : [$kind];
    $found = null;
    foreach ($kinds as $k) {
        $want = UPLOAD_TYPES[$k][$ext] ?? null;
        if ($want && ($want === $mime || ($k === 'video' && str_starts_with($mime, 'video/')))) $found = $k;
    }
    if (!$found) throw new RuntimeException('یہ فائل قبول نہیں۔ This file type is not allowed.');
    $dir = '/uploads/' . date('Y/m');
    if (!is_dir(upload_file($dir)) && !@mkdir(upload_file($dir), 0755, true)) throw new RuntimeException('Could not create the uploads folder.');
    $path = $dir . '/' . bin2hex(random_bytes(8)) . '.' . $ext;
    if ($found === 'image' && $ext !== 'gif') $path = shrink_image($tmp, upload_file($path), $path);
    elseif (!rename($tmp, upload_file($path))) throw new RuntimeException('Could not save the file.');
    @chmod(upload_file($path), 0644);
    $id = insert('media', ['path' => $path, 'kind' => $found, 'name' => mb_substr(basename($original), 0, 190), 'size' => filesize(upload_file($path)), 'user_id' => user()['id'] ?? null]);
    return ['id' => $id, 'path' => $path, 'kind' => $found];
}

/** Sends an uploaded file. Videos are answered in 4 MB ranges, so seeking works and no request runs long. */
function serve_upload(string $path): never
{
    $file = upload_file($path);
    $ext = pathinfo($path, PATHINFO_EXTENSION);
    $mime = array_merge(...array_values(UPLOAD_TYPES))[$ext] ?? null;
    if (!$mime || !preg_match('#^/uploads/\d{4}/\d{2}/[a-f0-9]{16}\.\w+$#', $path) || !is_file($file)) {
        http_response_code(404);
        exit('Not found');
    }
    while (ob_get_level()) ob_end_clean();
    $size = filesize($file);
    $tag = '"' . basename($path, ".$ext") . '"';
    header("Content-Type: $mime");
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=31536000, s-maxage=3600, immutable');
    header("ETag: $tag");
    header('Accept-Ranges: bytes');
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $tag) {
        http_response_code(304);
        exit;
    }
    [$from, $to] = [0, $size - 1];
    if (preg_match('/^bytes=(\d*)-(\d*)$/', $_SERVER['HTTP_RANGE'] ?? '', $m) && $m[1] . $m[2] !== '') {
        $from = $m[1] === '' ? max(0, $size - (int) $m[2]) : (int) $m[1];
        $to = min($m[1] === '' || $m[2] === '' ? $size - 1 : (int) $m[2], $size - 1, $from + 4_194_303);
        if ($from > $to) {
            http_response_code(416);
            header("Content-Range: bytes */$size");
            exit;
        }
        http_response_code(206);
        header("Content-Range: bytes $from-$to/$size");
    }
    header('Content-Length: ' . ($to - $from + 1));
    if ($_SERVER['REQUEST_METHOD'] === 'HEAD') exit;
    $in = fopen($file, 'rb');
    fseek($in, $from);
    for ($left = $to - $from + 1; $left > 0 && !feof($in) && !connection_aborted(); $left -= strlen($part)) {
        echo $part = (string) fread($in, min(262144, $left));
        flush();
    }
    exit;
}

/** Large photos become a 1800px WebP so pages stay light on mobile data. */
function shrink_image(string $tmp, string $dest, string $path): string
{
    $info = getimagesize($tmp);
    if (!$info || $info[0] * $info[1] > 40_000_000) throw new RuntimeException(t('تصویر خراب ہے یا بہت بڑی ہے۔ چھوٹی تصویر اپ لوڈ کریں۔', 'The image is damaged or too large. Upload a smaller one.'));
    $img = @imagecreatefromstring((string) file_get_contents($tmp));
    if (!$img) throw new RuntimeException('Image could not be read.');
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $turn = [3 => 180, 6 => -90, 8 => 90][(@exif_read_data($tmp) ?: [])['Orientation'] ?? 0] ?? 0;
        if ($turn) $img = imagerotate($img, $turn, 0);
    }
    if (!imageistruecolor($img)) imagepalettetotruecolor($img);
    if (max(imagesx($img), imagesy($img)) > 1800) {
        $r = 1800 / max(imagesx($img), imagesy($img));
        $img = imagescale($img, (int) (imagesx($img) * $r), (int) (imagesy($img) * $r));
    }
    imagesavealpha($img, true);
    $swap = fn($p) => preg_replace('/\.\w+$/', '.webp', $p);
    if (!imagewebp($img, $swap($dest), 84)) throw new RuntimeException('Image could not be saved.');
    @unlink($tmp);
    return $swap($path);
}

/* ---------- Users and permissions ---------- */

function user(): ?array
{
    static $user = false;
    if ($user !== false) return $user;
    if (empty($_COOKIE['idarah'])) return $user = null;
    start_session();
    $id = $_SESSION['uid'] ?? 0;
    $u = $id ? row('SELECT u.*, r.permissions, r.name role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.active=1', [$id]) : null;
    // A password change signs out every older session.
    if ($u && !hash_equals($_SESSION['pw'] ?? '', substr(hash('sha256', $u['password']), 0, 20))) $u = null;
    if ($u) $u['permissions'] = json_decode($u['permissions'] ?? '[]', true) ?: [];
    return $user = $u;
}

/** can('posts', 'edit'). Admins can do everything; managers only what their role lists. */
function can(string $module, string $action = 'view'): bool
{
    $u = user();
    if (!$u) return false;
    if ($u['type'] === 'admin') return true;
    if (in_array($module, ['users', 'roles', 'settings'], true)) return false;
    return in_array($action, $u['permissions'][$module] ?? [], true);
}
