<?php
declare(strict_types=1);

function admin_page(string $view, array $data = []): never
{
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' https: data: blob:; media-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    $data['content'] = view("admin/$view", $data);
    echo view('admin/layout', $data);
    exit;
}

function deny(): never
{
    http_response_code(403);
    admin_page('message', ['title' => t('اجازت نہیں', 'No access'), 'text' => t('آپ کے کردار کو اس حصے کی اجازت نہیں۔ ایڈمن سے رابطہ کریں۔', 'Your role does not allow this. Ask an admin for access.')]);
}
function need(string $module, string $action = 'view'): void { if (!can($module, $action)) deny(); }
function need_admin(): void { if ((user()['type'] ?? '') !== 'admin') deny(); }
function missing(): never { http_response_code(404); admin_page('message', ['title' => t('نہیں ملا', 'Not found'), 'text' => t('یہ اندراج موجود نہیں۔', 'This item does not exist.')]); }
function done(string $ur, string $en, string $to): never { flash(t($ur, $en)); redirect('/admin' . $to); }
function fail(string $ur, string $en, string $to): never { flash(t($ur, $en), 'error'); redirect('/admin' . $to); }
function input(string $k, int $max = 500): string { $v = $_POST[$k] ?? ''; return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }

function admin_dispatch(string $path): void
{
    lang(($_COOKIE['admin_lang'] ?? 'ur') === 'en' ? 'en' : 'ur');
    $GLOBALS['path'] = $path;
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    if ($post) check_csrf();
    if ($path === 'login') login($post);
    if (!user()) redirect('/admin/login');

    [$a, $b, $c] = array_pad(explode('/', $path), 3, '');
    if ($a === '') dashboard();
    if ($a === 'logout' && $post) { $_SESSION = []; session_destroy(); setcookie('idarah', '', 1, '/'); redirect('/admin/login'); }
    if ($a === 'profile') profile($post);
    if ($a === 'upload' && $post) upload_chunk();
    if ($a === 'guide') { require ROOT . '/app/guide.php'; guide_page($b); }
    if ($a === 'media') media_page($post, $b, $c);
    if ($a === 'settings') { need_admin(); settings_page($post); }
    if ($a === 'users') { need_admin(); users_page($post, $b, $c); }
    if ($a === 'roles') { need_admin(); roles_page($post, $b, $c); }
    if (isset(inboxes()[$a])) inbox($a, $post, $b, $c);
    if (isset(modules()[$a])) content($a, $post, $b, $c);
    missing();
}

/* ---------- Sign in ---------- */

function login(bool $post): never
{
    if (user()) redirect('/admin');
    if ($post) {
        $email = mb_strtolower(input('email', 190));
        if (!throttle('login', 8, 15, false)) fail('بہت زیادہ کوششیں ہوئیں۔ ۱۵ منٹ بعد دوبارہ کوشش کریں۔', 'Too many attempts. Try again in 15 minutes.', '/login');
        $u = row('SELECT * FROM users WHERE email=? AND active=1', [$email]);
        // Verify against a dummy hash when the email is unknown, so timing gives nothing away.
        $ok = password_verify((string) ($_POST['password'] ?? ''), $u['password'] ?? '$2y$10$usesomesillystringforsaltdeadbeefdeadbeefdeadbeefdeadbe');
        if (!$u || !$ok) { throttle('login', 8, 15); fail('ای میل یا پاس ورڈ درست نہیں۔', 'The email or password is not correct.', '/login'); }
        session_regenerate_id(true);
        sign_in($u);
        update('users', $u['id'], ['last_login' => date('Y-m-d H:i:s')]);
        redirect('/admin');
    }
    admin_page('login', ['title' => t('لاگ اِن', 'Sign in'), 'bare' => true]);
}
function sign_in(array $u): void { start_session(); $_SESSION['uid'] = $u['id']; $_SESSION['pw'] = substr(hash('sha256', $u['password']), 0, 20); }

function dashboard(): never
{
    $counts = [];
    foreach (modules() as $k => $m) if (can($k)) $counts[$k] = (int) val("SELECT COUNT(*) FROM `$k`");
    $new = [];
    foreach (array_keys(inboxes()) as $k) if (can($k)) $new[$k] = rows("SELECT * FROM `$k` WHERE status='new' ORDER BY id DESC LIMIT 5");
    admin_page('dashboard', ['title' => t('ڈیش بورڈ', 'Dashboard'), 'counts' => $counts, 'new' => $new]);
}

function profile(bool $post): never
{
    $u = user();
    if ($post) {
        $name = input('name', 120);
        $new = (string) ($_POST['new_password'] ?? '');
        $data = ['name' => $name ?: $u['name']];
        if ($new !== '') {
            if (!password_verify((string) ($_POST['password'] ?? ''), $u['password'])) fail('موجودہ پاس ورڈ درست نہیں۔', 'The current password is not correct.', '/profile');
            if (mb_strlen($new) < 10) fail('نیا پاس ورڈ کم از کم ۱۰ حروف کا ہو۔', 'The new password needs at least 10 characters.', '/profile');
            $data['password'] = password_hash($new, PASSWORD_DEFAULT);
        }
        update('users', $u['id'], $data);
        sign_in(row('SELECT * FROM users WHERE id=?', [$u['id']]));
        done('محفوظ ہو گیا۔', 'Saved.', '/profile');
    }
    admin_page('profile', ['title' => t('میرا اکاؤنٹ', 'My account'), 'u' => $u]);
}

/* ---------- Content modules: one list and one form for all of them ---------- */

function read_fields(array $fields): array
{
    $out = [];
    foreach (columns($fields) as $name => $f) {
        $out[$name] = match ($f[0]) {
            'rich' => clean_html(is_string($_POST[$name] ?? null) ? $_POST[$name] : ''),
            'textarea' => input($name, 20000),
            'number' => (int) input($name),
            'bool' => isset($_POST[$name]) ? 1 : 0,
            'date' => preg_match('/^\d{4}-\d\d-\d\d$/', input($name)) ? input($name) : null,
            'select' => isset($f[3]['options'][input($name)]) ? input($name) : array_key_first($f[3]['options']),
            'image', 'pdf', 'video' => preg_match('#^(/uploads/[\w/.-]+|https://\S+)$#', input($name)) ? input($name) : '',
            default => input($name),
        };
    }
    return $out;
}

function content(string $key, bool $post, string $id, string $act): never
{
    $m = modules()[$key];
    if ($id === '') {
        need($key);
        $term = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
        $like = '%' . addcslashes($term, '%_\\') . '%';
        $n = max(1, (int) ($_GET['p'] ?? 1));
        $items = rows("SELECT * FROM `$key` WHERE title_ur LIKE ? OR title_en LIKE ? ORDER BY {$m['order']} LIMIT 31 OFFSET " . ($n - 1) * 30, [$like, $like]);
        admin_page('list', ['title' => t($m['ur'], $m['en']), 'key' => $key, 'm' => $m, 'items' => array_slice($items, 0, 30), 'more' => count($items) > 30, 'n' => $n, 'term' => $term]);
    }
    $new = $id === 'new';
    $item = $new ? [] : (row("SELECT * FROM `$key` WHERE id=?", [(int) $id]) ?? missing());
    if ($post && $act === 'delete' && !$new) {
        need($key, 'delete');
        q("DELETE FROM `$key` WHERE id=?", [$item['id']]);
        done('حذف ہو گیا۔', 'Deleted.', "/$key");
    }
    if ($post && $act === 'toggle' && !$new) {
        need($key, 'edit');
        update($key, $item['id'], ['status' => $item['status'] === 'published' ? 'draft' : 'published']);
        done('حالت بدل گئی۔', 'Status changed.', "/$key");
    }
    if ($act !== '') missing();
    $save = can($key, $new ? 'create' : 'edit');
    if ($new && !$save) deny();
    if (!$new) need($key);
    $error = null;
    if ($post) {
        if (!$save) deny();
        $data = read_fields($m['fields']);
        $data['status'] = input('status') === 'draft' ? 'draft' : 'published';
        if ($data['title_ur'] === '' && $data['title_en'] === '') $error = t('عنوان ضروری ہے۔', 'A title is required.');
        elseif ($key === 'videos' && $data['youtube'] !== '' && !youtube_id($data['youtube'])) $error = t('یوٹیوب لنک درست نہیں۔', 'The YouTube link is not valid.');
        elseif ($key === 'videos' && $data['youtube'] === '' && $data['file'] === '') $error = t('یوٹیوب لنک دیں یا ویڈیو اپ لوڈ کریں۔', 'Add a YouTube link or upload a video.');
        elseif ($key === 'gallery' && $data['cover'] === '') $error = t('تصویر اپ لوڈ کریں۔', 'Upload a photo.');
        if (array_key_exists('slug', $data)) {
            $base = slugify($data['slug'] ?: ($data['title_en'] ?: $data['title_ur'])) ?: 'item';
            for ($slug = $base, $i = 2; val("SELECT id FROM `$key` WHERE slug=? AND id<>?", [$slug, $item['id'] ?? 0]); $i++) $slug = "$base-$i";
            $data['slug'] = $slug;
        }
        if (!$error) {
            if ($new) insert($key, $data + ['user_id' => user()['id']]);
            else update($key, $item['id'], $data);
            done('محفوظ ہو گیا۔', 'Saved.', "/$key");
        }
        $item = $data + $item;
    }
    if ($new && !$post) $item = ['published_at' => date('Y-m-d'), 'status' => 'published', 'sort' => 0];
    admin_page('form', ['title' => $new ? t('نیا اندراج', 'New') . ': ' . t($m['ur'], $m['one']) : (tr($item, 'title') ?: t($m['ur'], $m['one'])), 'key' => $key, 'm' => $m, 'item' => $item, 'new' => $new, 'save' => $save, 'error' => $error]);
}

/* ---------- Inboxes ---------- */

function inbox(string $key, bool $post, string $id, string $act): never
{
    need($key);
    $label = inboxes()[$key];
    if ($id === '') {
        $n = max(1, (int) ($_GET['p'] ?? 1));
        $items = rows("SELECT * FROM `$key` ORDER BY status='new' DESC, id DESC LIMIT 31 OFFSET " . ($n - 1) * 30);
        admin_page('inbox', ['title' => t($label['ur'], $label['en']), 'key' => $key, 'items' => array_slice($items, 0, 30), 'more' => count($items) > 30, 'n' => $n]);
    }
    $item = row("SELECT * FROM `$key` WHERE id=?", [(int) $id]) ?? missing();
    if ($post && $act === 'delete') { need($key, 'delete'); q("DELETE FROM `$key` WHERE id=?", [$item['id']]); done('حذف ہو گیا۔', 'Deleted.', "/$key"); }
    if ($post) {
        need($key, 'edit');
        if (isset(statuses()[input('status')])) update($key, $item['id'], ['status' => input('status')]);
        done('حالت محفوظ ہو گئی۔', 'Status saved.', "/$key/{$item['id']}");
    }
    admin_page('inbox_item', ['title' => $item['name'], 'key' => $key, 'item' => $item]);
}
function statuses(): array { return ['new' => t('نیا', 'New'), 'contacted' => t('رابطہ ہو گیا', 'Contacted'), 'accepted' => t('منظور / مکمل', 'Accepted / done'), 'closed' => t('بند', 'Closed')]; }

/* ---------- Files ---------- */

function may_upload(): bool
{
    if (user()['type'] === 'admin') return true;
    foreach (user()['permissions'] as $acts) if (array_intersect(['create', 'edit'], $acts)) return true;
    return false;
}

/** Large files arrive in 1.5 MB pieces, so the host's upload limit never blocks a video. */
function upload_chunk(): never
{
    header('Content-Type: application/json');
    $out = function (array $d, int $code = 200): never { http_response_code($code); exit(json_encode($d, JSON_UNESCAPED_UNICODE)); };
    if (!may_upload()) $out(['error' => t('اجازت نہیں۔', 'No access.')], 403);
    session_write_close();
    $id = input('id', 40);
    $i = (int) input('index');
    $total = (int) input('total');
    $kind = input('kind', 10);
    $chunk = $_FILES['chunk'] ?? null;
    if (!preg_match('/^[a-f0-9-]{10,40}$/', $id) || $i < 0 || $total < 1 || $total > 1500 || $i >= $total || !$chunk || $chunk['error'] !== UPLOAD_ERR_OK || $chunk['size'] > 5_000_000) $out(['error' => t('اپ لوڈ مکمل نہ ہو سکا۔', 'The upload did not finish.')], 422);
    $dir = data_dir() . '/tmp';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    foreach (glob("$dir/*.part") ?: [] as $old) if (filemtime($old) < time() - 86400) @unlink($old);
    $part = "$dir/" . user()['id'] . "-$id.part";
    if ($i > 0 && !is_file($part)) $out(['error' => t('اپ لوڈ دوبارہ شروع کریں۔', 'Please start the upload again.')], 422);
    file_put_contents($part, file_get_contents($chunk['tmp_name']), $i ? FILE_APPEND : 0);
    if ($i + 1 < $total) $out(['next' => $i + 1]);
    try {
        $out(store_upload($part, input('name', 190), isset(UPLOAD_TYPES[$kind]) ? $kind : 'any'));
    } catch (RuntimeException $ex) {
        @unlink($part);
        $out(['error' => $ex->getMessage()], 422);
    }
}

function media_page(bool $post, string $id, string $act): never
{
    need('media');
    if ($post && $act === 'delete') {
        need('media', 'delete');
        $f = row('SELECT * FROM media WHERE id=?', [(int) $id]) ?? missing();
        $real = realpath(upload_file($f['path']));
        if ($real && str_starts_with($real, realpath(upload_file('/uploads')) . '/')) unlink($real);
        q('DELETE FROM media WHERE id=?', [$f['id']]);
        done('فائل حذف ہو گئی۔', 'File deleted.', '/media');
    }
    $n = max(1, (int) ($_GET['p'] ?? 1));
    $items = rows('SELECT * FROM media ORDER BY id DESC LIMIT 41 OFFSET ' . ($n - 1) * 40);
    admin_page('media', ['title' => t('فائلیں', 'Media files'), 'items' => array_slice($items, 0, 40), 'more' => count($items) > 40, 'n' => $n]);
}

/* ---------- Admin only ---------- */

function settings_page(bool $post): never
{
    if ($post) {
        $fields = array_merge(...array_column(setting_groups(), 2));
        foreach (read_fields($fields) as $k => $v) save_setting($k, (string) $v);
        done('ترتیبات محفوظ ہو گئیں۔', 'Settings saved.', '/settings');
    }
    admin_page('settings', ['title' => t('ترتیبات', 'Settings')]);
}

function last_admin(array $u): bool
{
    return $u['type'] === 'admin' && !val("SELECT COUNT(*) FROM users WHERE type='admin' AND active=1 AND id<>?", [$u['id']]);
}

function users_page(bool $post, string $id, string $act): never
{
    if ($id === '') admin_page('users', ['title' => t('صارفین', 'Users'), 'items' => rows('SELECT u.*, r.name role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id ORDER BY u.type, u.name')]);
    $new = $id === 'new';
    $u = $new ? ['type' => 'manager', 'active' => 1, 'name' => '', 'email' => '', 'role_id' => null] : (row('SELECT * FROM users WHERE id=?', [(int) $id]) ?? missing());
    if ($post && $act === 'delete' && !$new) {
        if ($u['id'] === user()['id'] || last_admin($u)) fail('یہ اکاؤنٹ حذف نہیں ہو سکتا۔', 'This account cannot be deleted.', '/users');
        q('DELETE FROM users WHERE id=?', [$u['id']]);
        done('صارف حذف ہو گیا۔', 'User deleted.', '/users');
    }
    $error = null;
    if ($post) {
        $d = ['name' => input('name', 120), 'email' => mb_strtolower(input('email', 190)), 'type' => input('type') === 'admin' ? 'admin' : 'manager', 'active' => isset($_POST['active']) ? 1 : 0];
        $d['role_id'] = $d['type'] === 'manager' && val('SELECT id FROM roles WHERE id=?', [(int) input('role_id')]) ? (int) input('role_id') : null;
        $pass = (string) ($_POST['password'] ?? '');
        if ($d['name'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $error = t('نام اور درست ای میل ضروری ہے۔', 'A name and a valid email are required.');
        elseif (val('SELECT id FROM users WHERE email=? AND id<>?', [$d['email'], $u['id'] ?? 0])) $error = t('یہ ای میل پہلے سے موجود ہے۔', 'This email is already in use.');
        elseif (($new || $pass !== '') && mb_strlen($pass) < 10) $error = t('پاس ورڈ کم از کم ۱۰ حروف کا ہو۔', 'The password needs at least 10 characters.');
        elseif ($d['type'] === 'manager' && !$d['role_id']) $error = t('مینیجر کے لیے کردار منتخب کریں۔', 'Choose a role for the manager.');
        elseif (!$new && last_admin($u) && ($d['type'] !== 'admin' || !$d['active'])) $error = t('کم از کم ایک فعال ایڈمن ضروری ہے۔', 'At least one active admin is required.');
        else {
            if ($pass !== '') $d['password'] = password_hash($pass, PASSWORD_DEFAULT);
            if ($new) insert('users', $d);
            else {
                update('users', $u['id'], $d);
                if ($u['id'] === user()['id']) sign_in(row('SELECT * FROM users WHERE id=?', [$u['id']]));
            }
            done('صارف محفوظ ہو گیا۔', 'User saved.', '/users');
        }
        $u = $d + $u;
    }
    admin_page('user_form', ['title' => $new ? t('نیا صارف', 'New user') : $u['name'], 'u' => $u, 'new' => $new, 'error' => $error, 'roles' => rows('SELECT * FROM roles ORDER BY name')]);
}

function roles_page(bool $post, string $id, string $act): never
{
    if ($id === '') admin_page('roles', ['title' => t('کردار و اختیارات', 'Roles and permissions'), 'items' => rows('SELECT r.*, (SELECT COUNT(*) FROM users u WHERE u.role_id=r.id) users FROM roles r ORDER BY name')]);
    $new = $id === 'new';
    $r = $new ? ['name' => '', 'permissions' => '[]'] : (row('SELECT * FROM roles WHERE id=?', [(int) $id]) ?? missing());
    if ($post && $act === 'delete' && !$new) {
        if (val('SELECT COUNT(*) FROM users WHERE role_id=?', [$r['id']])) fail('یہ کردار استعمال میں ہے۔ پہلے صارفین کا کردار بدلیں۔', 'This role is in use. Change those users first.', '/roles');
        q('DELETE FROM roles WHERE id=?', [$r['id']]);
        done('کردار حذف ہو گیا۔', 'Role deleted.', '/roles');
    }
    if ($post) {
        $perm = [];
        foreach (permission_map() as $mod => $acts) {
            $got = array_values(array_intersect($acts, (array) ($_POST['perm'][$mod] ?? [])));
            if ($got) $perm[$mod] = array_values(array_unique(['view', ...$got]));
        }
        $name = input('name', 120);
        if ($name === '') fail('کردار کا نام ضروری ہے۔', 'A role name is required.', "/roles/$id");
        $d = ['name' => $name, 'permissions' => json_encode($perm)];
        $new ? insert('roles', $d) : update('roles', $r['id'], $d);
        done('کردار محفوظ ہو گیا۔', 'Role saved.', '/roles');
    }
    admin_page('role_form', ['title' => $new ? t('نیا کردار', 'New role') : $r['name'], 'r' => $r, 'new' => $new, 'perm' => json_decode($r['permissions'], true) ?: []]);
}

/* ---------- Form pieces ---------- */

function field_html(string $name, array $f, mixed $value, string $code = '', bool $off = false): string
{
    [$type, $ur, $en] = $f;
    $opt = $f[3] ?? [];
    $label = e(t($ur, $en)) . (!empty($opt['required']) ? ' <b class="text-accent">*</b>' : '');
    $dir = $code === 'en' || !empty($opt['ltr']) || $type === 'slug' ? 'dir="ltr" lang="en"' : ($code === 'ur' ? 'dir="rtl" lang="ur"' : 'dir="auto"');
    $dis = $off ? ' disabled' : '';
    $v = e($value);
    $wide = in_array($type, ['textarea', 'rich', 'image', 'pdf', 'video'], true) ? ' wide' : '';
    if ($type === 'bool') return "<label class=\"a-switch\"><input type=\"checkbox\" name=\"$name\" value=\"1\"" . ($value ? ' checked' : '') . "$dis><i></i><span>$label</span></label>";
    if ($type === 'rich') return "<div class=\"a-field wide\"><span>$label</span><div class=\"editor\" data-editor><textarea name=\"$name\" $dir hidden$dis>$v</textarea></div></div>";
    if (in_array($type, ['image', 'pdf', 'video'], true)) {
        $accept = implode(',', array_map(fn($x) => ".$x", array_keys(UPLOAD_TYPES[$type])));
        return "<div class=\"a-field wide\"><span>$label</span><div class=\"uploader\" data-upload=\"$type\"" . (!empty($opt['trim']) ? ' data-trim' : '') . "><input type=\"hidden\" name=\"$name\" value=\"$v\"><div class=\"preview\"></div><label class=\"btn-a tonal\"><input type=\"file\" accept=\"$accept\" class=\"sr-only\"$dis>" . icon('plus', 'size-5') . t('فائل منتخب کریں', 'Choose a file') . '</label><button type="button" class="btn-a danger" data-clear hidden>' . t('ہٹائیں', 'Remove') . '</button><progress max="100" value="0" hidden></progress><em role="alert"></em></div></div>';
    }
    $control = match ($type) {
        'textarea' => "<textarea class=\"a-input\" name=\"$name\" rows=\"4\" $dir$dis>$v</textarea>",
        'select' => "<select class=\"a-input\" name=\"$name\"$dis>" . implode('', array_map(fn($k) => "<option value=\"$k\"" . ($k === $value ? ' selected' : '') . '>' . e(t(...$opt['options'][$k])) . '</option>', array_keys($opt['options']))) . '</select>',
        'date' => "<input class=\"a-input num\" type=\"date\" name=\"$name\" value=\"$v\"$dis>",
        'number' => "<input class=\"a-input num\" type=\"number\" name=\"$name\" value=\"" . (int) $value . "\"$dis>",
        default => "<input class=\"a-input\" name=\"$name\" value=\"$v\" maxlength=\"" . ($type === 'slug' ? 150 : 500) . "\" $dir" . ($type === 'slug' ? ' placeholder="' . t('خود بن جائے گا', 'Made automatically') . '"' : '') . "$dis>",
    };
    return "<label class=\"a-field$wide\"><span>$label</span>$control</label>";
}

/** Bilingual fields go under Urdu and English tabs; the rest sit beside them. */
function field_sets(array $fields, array $item, bool $off = false): string
{
    $sets = ['ur' => '', 'en' => ''];
    $common = '';
    foreach ($fields as $name => $f) {
        if (!empty($f[3]['tr'])) foreach (['ur', 'en'] as $c) $sets[$c] .= field_html("{$name}_$c", $f, $item["{$name}_$c"] ?? '', $c, $off);
        else $common .= field_html($name, $f, $item[$name] ?? '', '', $off);
    }
    $out = '';
    if ($sets['ur']) $out = '<div data-langs><div class="a-tabs"><button type="button" aria-pressed="true" data-lang="ur" class="font-urdu">اردو</button><button type="button" aria-pressed="false" data-lang="en">English</button></div><div class="a-grid" data-pane="ur">' . $sets['ur'] . '</div><div class="a-grid" data-pane="en" hidden>' . $sets['en'] . '</div></div>';
    return $out . ($common ? '<div class="a-grid mt-5">' . $common . '</div>' : '');
}

function delete_button(string $to): string
{
    return '<form method="post" action="/admin/' . $to . '/delete" data-confirm="' . t('کیا آپ واقعی حذف کرنا چاہتے ہیں؟ یہ واپس نہیں ہو سکے گا۔', 'Delete this? It cannot be undone.') . '">' . csrf_field() . '<button class="icon-btn text-[#b3402e] dark:text-[#f0907f]" aria-label="' . t('حذف کریں', 'Delete') . '">' . icon('trash', 'size-5') . '</button></form>';
}
/** The eye inside a password box: shows or hides what was typed. */
function eye_button(): string
{
    return '<button type="button" class="eye" data-eye aria-pressed="false" aria-label="' . t('پاس ورڈ دکھائیں', 'Show password') . '" title="' . t('پاس ورڈ دکھائیں', 'Show password') . '">' . icon('eye', 'size-5') . icon('eye-off', 'size-5') . '</button>';
}

function pager(string $to, int $n, bool $more): string
{
    if ($n < 2 && !$more) return '';
    return '<nav class="mt-5 flex justify-center gap-3">' . ($n > 1 ? "<a class=\"btn-a tonal\" href=\"/admin/$to?p=" . ($n - 1) . '">' . t('پچھلا', 'Previous') . '</a>' : '') . ($more ? "<a class=\"btn-a tonal\" href=\"/admin/$to?p=" . ($n + 1) . '">' . t('اگلا', 'Next') . '</a>' : '') . '</nav>';
}
