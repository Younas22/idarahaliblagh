<?php
declare(strict_types=1);

function published(string $table, string $extra = '', array $params = [], int $limit = 200, int $offset = 0): array
{
    $m = modules()[$table];
    $live = isset($m['fields']['published_at']) ? ' AND (published_at IS NULL OR published_at <= CURDATE())' : '';
    return rows("SELECT * FROM `$table` WHERE status='published'$live $extra ORDER BY {$m['order']} LIMIT $limit OFFSET $offset", $params);
}

function one(string $table, string $slug): array
{
    return published($table, 'AND slug=?', [$slug], 1)[0] ?? not_found();
}

function not_found(): never
{
    http_response_code(404);
    page('404', ['title' => t('صفحہ نہیں ملا', 'Page not found')]);
}

function page(string $view, array $data = []): never
{
    $data['content'] = view("site/$view", $data);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' https: data:; media-src 'self'; frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; form-action 'self'");
    echo view('site/layout', $data);
    exit;
}

function site_dispatch(string $path): void
{
    if ($path === 'en' || str_starts_with($path, 'en/')) {
        lang('en');
        $path = trim(substr($path, 2), '/');
    }
    [$section, $slug] = array_pad(explode('/', $path, 2), 2, '');
    $GLOBALS['path'] = $path;

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        check_csrf();
        match ($path) { 'contact' => save_message(), 'admissions' => save_application(), default => not_found() };
    }

    if ($slug !== '' && !in_array($section, ['blog', 'magazine', 'departments', 'page', 'columnists'], true)) not_found();

    match ($section) {
        '' => page('home', ['desc' => trs('hero')]),
        'blog' => $slug !== '' ? show_article('posts', $slug) : blog_list(),
        'adab' => blog_list(true),
        'magazine' => $slug !== '' ? show_article('magazines', $slug) : page('magazine', ['title' => t('سہ ماہی عرفان', 'The quarterly Irfan'), 'items' => published('magazines')]),
        'departments' => $slug !== '' ? show_article('departments', $slug) : page('departments', ['title' => t('شعبہ جات', 'Departments'), 'items' => published('departments')]),
        'columnists' => $slug !== '' ? show_columnist($slug) : page('columnists', ['title' => t('کالم نگار', 'Columnists'), 'items' => published('columnists')]),
        'page' => $slug !== '' ? show_article('pages', $slug) : not_found(),
        'videos' => page('videos', ['title' => t('ویڈیوز', 'Videos'), 'items' => published('videos')]),
        'courses' => page('courses', ['title' => t('کورسز اور مدتِ تعلیم', 'Courses and duration'), 'items' => published('courses')]),
        'admissions' => page('admissions', ['title' => t('داخلہ', 'Admissions')]),
        'library' => page('library', ['title' => t('کتب خانہ', 'Library'), 'items' => published('books')]),
        'gallery' => page('gallery', ['title' => t('تصویری گیلری', 'Gallery'), 'items' => published('gallery')]),
        'notices' => page('notices', ['title' => t('اعلانات', 'Notices'), 'items' => published('notices')]),
        'contact' => page('contact', ['title' => t('رابطہ', 'Contact')]),
        'support' => page('support', ['title' => t('ادارے کے معاون بنیں', 'Support the Idarah')]),
        'search' => search_page(),
        'sitemap.xml' => sitemap(),
        'robots.txt' => robots(),
        'manifest.webmanifest' => manifest(),
        default => not_found(),
    };
}

function show_article(string $table, string $slug): never
{
    $item = one($table, $slug);
    page('article', ['title' => tr($item, 'title'), 'desc' => excerpt(tr($item, 'excerpt') ?: tr($item, 'body')), 'image' => $item['cover'] ?? null, 'item' => $item, 'table' => $table]);
}

function show_columnist(string $slug): never
{
    if (in_array($slug, ['basit-patafi', 'abdul-basit'], true)) redirect(url('columnists/basit-pitafi')); // older addresses
    $item = one('columnists', $slug);
    // Articles belong to a columnist when the post's author is the same name.
    page('columnist', ['title' => tr($item, 'title'), 'desc' => excerpt(tr($item, 'body')), 'image' => $item['cover'], 'item' => $item, 'posts' => published('posts', "AND author_ur=? AND author_ur<>''", [$item['title_ur']], 12)]);
}

/** All blog posts, or only the literary corner (گوشۂ ادب): the posts whose category has that name, in any of its spellings. */
function blog_list(bool $adab = false): never
{
    $n = max(1, (int) ($_GET['p'] ?? 1));
    $items = published('posts', $adab ? "AND category_ur LIKE 'گوش%ادب%'" : '', [], 13, ($n - 1) * 12);
    page('blog', ['title' => $adab ? t('گوشۂ ادب', 'Literary corner') : t('بلاگ', 'Blog'), 'adab' => $adab, 'items' => array_slice($items, 0, 12), 'more' => count($items) > 12, 'n' => $n]);
}

function is_adab(array $post): bool { return (bool) preg_match('/^\s*گوش.*ادب/u', (string) ($post['category_ur'] ?? '')); }

function search_page(): never
{
    $term = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
    $found = [];
    if (mb_strlen($term) > 1) {
        $like = '%' . addcslashes($term, '%_\\') . '%';
        foreach (['posts' => 'blog/', 'magazines' => 'magazine/', 'departments' => 'departments/', 'pages' => 'page/', 'columnists' => 'columnists/', 'courses' => 'courses', 'videos' => 'videos', 'books' => 'library', 'notices' => 'notices'] as $table => $to) {
            foreach (published($table, 'AND (title_ur LIKE ? OR title_en LIKE ?)', [$like, $like], 10) as $r)
                $found[] = ['title' => tr($r, 'title'), 'kind' => t(...array_values(array_intersect_key(modules()[$table], ['ur' => 1, 'en' => 1]))), 'url' => url($to . (str_ends_with($to, '/') ? $r['slug'] : ''))];
        }
    }
    page('search', ['title' => t('تلاش', 'Search'), 'term' => $term, 'found' => $found, 'noindex' => true]);
}

function post_text(string $k, int $max): string { return mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max); }

function save_message(): never
{
    $d = ['name' => post_text('name', 120), 'phone' => post_text('phone', 60), 'email' => post_text('email', 190), 'body' => post_text('body', 5000)];
    if (post_text('website', 10) !== '') redirect(url('contact'));
    if ($d['name'] === '' || $d['body'] === '' || ($d['phone'] === '' && $d['email'] === '')) flash(t('نام، پیغام، اور فون یا ای میل میں سے ایک ضروری ہے۔', 'Please give your name, a message, and a phone number or email.'), 'error');
    elseif (!throttle('contact', 5, 60)) flash(t('بہت زیادہ پیغامات بھیجے گئے۔ کچھ دیر بعد کوشش کریں۔', 'Too many messages. Please try again later.'), 'error');
    else { insert('messages', $d); flash(t('آپ کا پیغام پہنچ گیا۔ ہم جلد رابطہ کریں گے۔', 'Your message has been received. We will contact you soon.')); }
    redirect(url('contact'));
}

function save_application(): never
{
    if (post_text('website', 10) !== '' || setting('admissions_open') !== '1') redirect(url('admissions'));
    $d = ['name' => post_text('name', 120), 'father' => post_text('father', 120), 'department' => post_text('department', 190), 'education' => post_text('education', 255), 'phone' => post_text('phone', 60), 'address' => post_text('address', 255), 'note' => post_text('note', 3000)];
    $born = post_text('birth_date', 10);
    $d['birth_date'] = preg_match('/^\d{4}-\d\d-\d\d$/', $born) && strtotime($born) && $born < date('Y-m-d') ? $born : null;
    if ($d['name'] === '' || $d['father'] === '' || $d['department'] === '' || !preg_match('/\d{7,}/', preg_replace('/\D/', '', $d['phone']))) flash(t('نام، والد کا نام، شعبہ اور درست فون نمبر ضروری ہیں۔', 'Name, father’s name, department and a valid phone number are required.'), 'error');
    elseif (!throttle('apply', 5, 60)) flash(t('بہت زیادہ درخواستیں بھیجی گئیں۔ کچھ دیر بعد کوشش کریں۔', 'Too many applications. Please try again later.'), 'error');
    else { insert('applications', $d); flash(t('درخواست موصول ہو گئی۔ ادارہ آپ سے فون پر رابطہ کرے گا۔', 'Application received. The Idarah will contact you by phone.')); }
    redirect(url('admissions'));
}

function sitemap(): never
{
    $paths = ['', 'departments', 'courses', 'admissions', 'blog', 'adab', 'magazine', 'videos', 'columnists', 'library', 'gallery', 'notices', 'contact', 'support'];
    foreach (['posts' => 'blog/', 'magazines' => 'magazine/', 'departments' => 'departments/', 'columnists' => 'columnists/', 'pages' => 'page/'] as $table => $base)
        foreach (published($table) as $r) $paths[] = $base . rawurlencode($r['slug']);
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';
    foreach ($paths as $p) {
        $ur = e(base_url() . '/' . $p); $en = e(rtrim(base_url() . '/en/' . $p, '/'));
        foreach ([$ur, $en] as $loc) echo "<url><loc>$loc</loc><xhtml:link rel=\"alternate\" hreflang=\"ur\" href=\"$ur\"/><xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"$en\"/></url>";
    }
    exit('</urlset>');
}

function robots(): never
{
    header('Content-Type: text/plain');
    exit("User-agent: *\nDisallow: /admin\nDisallow: /search\nSitemap: " . base_url() . "/sitemap.xml\n");
}

function manifest(): never
{
    header('Content-Type: application/manifest+json');
    exit(json_encode(['name' => 'ادارہ الابلاغ', 'short_name' => 'الابلاغ', 'start_url' => '/', 'display' => 'standalone', 'dir' => 'rtl', 'lang' => 'ur', 'background_color' => '#0b3f45', 'theme_color' => '#18757e',
        'icons' => [['src' => '/assets/img/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'], ['src' => '/assets/img/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable']]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

/* ---------- Small view pieces ---------- */

/** The logo for the top bar ('nav') or the footer ('foot'), as chosen in Settings. */
function logo_html(string $place): string
{
    $pick = setting("logo_$place") ?: 'ur';
    $langs = match ($pick) { 'both' => ['ur', 'en'], 'auto' => [lang()], default => [$pick] };
    $nav = $place === 'nav';
    $out = '';
    foreach ($langs as $i => $l) {
        $file = setting("logo_$l");
        if ($file) { $out .= '<img src="' . e($file) . '" alt="" class="logo-img' . ($nav ? '' : ' logo-foot') . '">'; continue; }
        $mark = '<span class="' . ($nav ? 'w-9 text-accent lg:w-11' : 'w-14 text-[#d8bd8a]') . '">' . svg('mark') . '</span>';
        // The arches appear once, even when both built-in logos are shown.
        $hasMark = $i > 0 && !setting('logo_ur');
        $out .= $l === 'ur'
            ? ($nav ? $mark : '') . '<span class="' . ($nav ? 'w-28 text-primary lg:w-36' : 'w-56 text-[#d8bd8a]') . '">' . svg('calligraphy') . '</span>'
            : ($hasMark ? '' : $mark) . '<span dir="ltr" class="logo-text text-start ' . ($nav ? 'text-primary' : 'text-[#d8bd8a] text-xl') . ($nav && count($langs) > 1 ? ' max-sm:!text-[.8rem]' : '') . '">Idarah<br>Al-Iblagh</span>';
    }
    return $out;
}

function cover(array $r, string $class = 'aspect-[16/10]'): string
{
    $img = $r['cover'] ?? '';
    return '<span class="cover block v' . ($r['id'] % 3) . ' ' . $class . '">' . ($img ? '<img src="' . e($img) . '" alt="" loading="lazy">' : '<span class="art">' . svg('mark') . '</span>') . '</span>';
}

/** A columnist's round photo in its star frame, or the pen while there is no photo. */
function writer_photo(array $w): string
{
    return '<span class="writer-photo"><span>' . ($w['cover'] ? '<img src="' . e($w['cover']) . '" alt="" loading="lazy">' : icon('feather', 'size-12')) . '</span></span>';
}

function back_link(string $to, string $label): string
{
    return '<a href="' . url($to) . '" class="mb-2 inline-flex items-center gap-2 font-semibold text-[#e3cb9c]">' . icon('arrow', 'size-5 ltr:rotate-180') . e($label) . '</a>';
}

function video_box(array $v, string $class = 'rounded-2xl'): string
{
    $title = e(tr($v, 'title'));
    if ($id = youtube_id($v['youtube'])) {
        $img = e($v['cover'] ?: "https://i.ytimg.com/vi/$id/hqdefault.jpg");
        return "<button type=\"button\" class=\"yt $class\" data-yt=\"$id\" aria-label=\"$title\"><img src=\"$img\" alt=\"\" loading=\"lazy\"><span class=\"playbtn\">" . '<svg viewBox="0 0 24 24" class="w-1/2" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg>' . '</span></button>';
    }
    if ($v['file']) return "<div class=\"yt $class\"><video controls preload=\"metadata\" src=\"" . e($v['file']) . '"' . ($v['cover'] ? ' poster="' . e($v['cover']) . '"' : '') . '></video></div>';
    return '';
}

/** A section title in its shaped plaque, with an optional line below and link beside it. */
function heading(string $text, string $to = '', string $link = '', string $sub = ''): string
{
    return '<div class="reveal mb-7 flex flex-wrap items-center gap-x-5 gap-y-3 lg:mb-9"><h2 class="plaque">' . e($text) . '</h2><i class="rule"></i>'
        . ($to ? '<a href="' . url($to) . '" class="flex shrink-0 items-center gap-2 font-semibold text-primary">' . e($link ?: t('سب دیکھیں', 'See all')) . icon('arrow', 'arrow size-5') . '</a>' : '')
        . ($sub ? '<p class="w-full text-lg text-muted">' . e($sub) . '</p>' : '') . '</div>';
}

/** The top of every page except the home page: one of the three dome pictures beside the title. */
function page_head(string $title, string $lead = '', string $above = ''): string
{
    $photo = crc32($GLOBALS['path'] ?? '') % 3 + 1;
    return '<header class="pagehead"><img src="' . asset("img/domes/$photo.webp") . '" alt="" width="1280" height="853" fetchpriority="high"><div class="mx-auto max-w-6xl px-5"><div class="pagehead-text">' . $above
        . '<h1 class="title-xl enter">' . e($title) . '</h1>' . ($lead ? '<p class="enter mt-2 text-white/90 lg:text-lg" style="--i:1">' . e($lead) . '</p>' : '') . '</div></div></header>';
}

function empty_state(string $icon, string $text): string
{
    return '<div class="card mx-auto grid max-w-xl justify-items-center gap-3 px-8 py-14 text-center text-muted"><span class="text-primary">' . icon($icon, 'size-12') . '</span><p>' . e($text) . '</p></div>';
}

function notice_bar(): string
{
    $f = flash();
    return $f ? '<p role="' . ($f['type'] === 'ok' ? 'status' : 'alert') . '" class="mb-6 rounded-2xl px-5 py-3 font-semibold text-white ' . ($f['type'] === 'ok' ? 'bg-teal' : 'bg-bronze') . '">' . e($f['msg']) . '</p>' : '';
}
