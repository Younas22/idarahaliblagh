<?php
$ur = lang() === 'ur';
$here = $GLOBALS['path'] ?? '';
$name = t('ادارہ الابلاغ', 'Idarah Al-Iblagh');
$full = isset($title) ? "$title | $name" : $name . ' | ' . trs('tagline');
$other = $ur ? rtrim('/en/' . $here, '/') : '/' . $here;
$enc = fn($p) => implode('/', array_map('rawurlencode', explode('/', $p)));
$canonical = base_url() . $enc(rtrim(url($here), '/') ?: '/');
$desc = $desc ?? trs('hero');
$cur = fn(string ...$p) => in_array(explode('/', $here)[0], $p, true) ? ' aria-current="page"' : '';
$menuPages = published('pages', 'AND in_menu=1');
$build = substr(md5(filemtime(ROOT . '/assets/css/tailwind.css') . filemtime(ROOT . '/assets/css/site.css') . filemtime(ROOT . '/assets/js/site.js') . filemtime(ROOT . '/assets/js/router.js')), 0, 8);
$nav = [['courses', t('کورسز', 'Courses')], ['admissions', t('داخلہ', 'Admissions')], ['magazine', t('عرفان', 'Irfan')], ['blog', t('بلاگ', 'Blog')], ['videos', t('ویڈیوز', 'Videos')], ['contact', t('رابطہ', 'Contact')]];
$all = [['departments', 'arch', t('شعبہ جات', 'Departments')], ['courses', 'cap', t('کورسز', 'Courses')], ['admissions', 'check', t('داخلہ', 'Admissions')], ['magazine', 'book', t('عرفان', 'Irfan')], ['blog', 'pen', t('بلاگ', 'Blog')], ['videos', 'play', t('ویڈیوز', 'Videos')], ['library', 'books', t('کتب خانہ', 'Library')], ['gallery', 'image', t('گیلری', 'Gallery')], ['notices', 'bell', t('اعلانات', 'Notices')], ['support', 'heart', t('تعاون', 'Support')], ['contact', 'phone', t('رابطہ', 'Contact')], ['search', 'search', t('تلاش', 'Search')]];
$social = array_filter(['youtube' => setting('youtube'), 'facebook' => setting('facebook'), 'instagram' => setting('instagram'), 'tiktok' => setting('tiktok')]);
$wa = 'https://wa.me/92' . ltrim(preg_replace('/\D/', '', setting('phone')), '0');
?>
<!doctype html>
<html lang="<?= lang() ?>" dir="<?= $ur ? 'rtl' : 'ltr' ?>" data-build="<?= $build ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($noindex) || http_response_code() === 404): ?><meta name="robots" content="noindex"><?php endif ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="<?= $ur ? 'en' : 'ur' ?>" href="<?= e(base_url() . $enc($other)) ?>">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e(base_url() . (($image ?? '') ?: '/assets/img/og.png')) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta name="theme-color" content="#13767b">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/icon-192.png">
<?php if ($ur): ?><link rel="preload" href="/assets/fonts/nastaliq.woff2" as="font" type="font/woff2" crossorigin><?php endif ?>
<script src="<?= asset('js/theme.js') ?>"></script>
<link rel="stylesheet" href="<?= asset('css/tailwind.css') ?>">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<script type="module" src="/assets/js/site.js?v=<?= $build ?>"></script>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'EducationalOrganization', 'name' => 'ادارہ الابلاغ', 'alternateName' => 'Idarah Al-Iblagh', 'url' => base_url(), 'logo' => base_url() . '/assets/img/icon-512.png', 'foundingDate' => '2025', 'telephone' => setting('phone'), 'address' => trs('address'), 'sameAs' => array_values($social)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body>
<div id="progress"></div>
<svg width="0" height="0" class="absolute" aria-hidden="true"><clipPath id="arch" clipPathUnits="objectBoundingBox"><path d="M0 .97V.33C0 .2 .22 .11 .5 0 .78 .11 1 .2 1 .33V.97C1 .987 .987 1 .955 1H.045C.013 1 0 .987 0 .97Z"/></clipPath></svg>
<div id="app">
<a href="#view" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-surface focus:px-4 focus:py-2"><?= t('مواد پر جائیں', 'Skip to content') ?></a>
<header class="appbar">
  <div class="mx-auto flex h-16 max-w-6xl items-center gap-2 px-4 lg:h-20 lg:px-5">
    <a href="<?= url() ?>" class="me-auto flex items-center gap-3" aria-label="<?= e($name) ?>">
      <span class="w-9 text-accent lg:w-11"><?= svg('mark') ?></span>
      <span class="w-28 text-primary lg:w-36"><?= svg('calligraphy') ?></span>
    </a>
    <nav class="hidden items-center lg:flex" aria-label="<?= t('مرکزی مینیو', 'Main menu') ?>">
      <div class="has-pop relative">
        <a href="<?= url('page/about') ?>" class="navlink"<?= $cur('page', 'departments') ?>><?= t('ادارہ', 'About') ?></a>
        <div class="menu-pop absolute start-0 top-full z-50 w-64 pt-3"><div class="card p-2">
          <?php foreach ($menuPages as $p): ?><a class="ripple block rounded-xl px-4 py-1.5 hover:bg-tint" href="<?= url('page/' . rawurlencode($p['slug'])) ?>"><?= e(tr($p, 'title')) ?></a><?php endforeach ?>
          <a class="ripple block rounded-xl px-4 py-1.5 hover:bg-tint" href="<?= url('departments') ?>"><?= t('شعبہ جات', 'Departments') ?></a>
        </div></div>
      </div>
      <?php foreach ($nav as [$to, $label]): ?><a href="<?= url($to) ?>" class="navlink"<?= $cur($to) ?>><?= $label ?></a><?php endforeach ?>
    </nav>
    <a href="<?= e($enc($other)) ?>" hreflang="<?= $ur ? 'en' : 'ur' ?>" lang="<?= $ur ? 'en' : 'ur' ?>" class="icon-btn text-sm font-bold <?= $ur ? 'latin' : 'font-urdu' ?>"><?= $ur ? 'EN' : 'اردو' ?></a>
    <button type="button" class="icon-btn" data-theme-toggle aria-label="<?= t('لائٹ یا ڈارک موڈ', 'Light or dark mode') ?>"><?= icon('moon', 'size-5 dark:hidden') . icon('sun', 'hidden size-5 dark:block') ?></button>
    <button type="button" class="icon-btn max-lg:!hidden" data-sheet="menu" aria-label="<?= t('تمام صفحات', 'All pages') ?>"><?= icon('grid', 'size-5') ?></button>
  </div>
</header>

<main id="view" tabindex="-1" class="min-h-[60vh] outline-none"><?= $content ?></main>

<footer class="mt-20 bg-[#082f33] text-[#d7e7e6]">
  <div class="mx-auto grid max-w-6xl gap-10 px-5 py-12 md:grid-cols-[1.1fr_.8fr_1.3fr]">
    <div>
      <span class="block w-56 text-[#e0ae78]"><?= svg('calligraphy') ?></span>
      <p class="mt-4 text-lg font-semibold"><?= e(trs('tagline')) ?></p>
      <p class="mt-1 text-sm opacity-80"><?= t('سالِ قیام ۲۰۲۵', 'Established 2025') ?></p>
      <div class="mt-5 flex gap-2">
        <?php foreach ($social as $s => $link): ?><a href="<?= e($link) ?>" target="_blank" rel="noopener" class="icon-btn bg-white/10" aria-label="<?= ucfirst($s) ?>"><?= icon($s, 'size-5') ?></a><?php endforeach ?>
      </div>
    </div>
    <nav class="grid content-start gap-1" aria-label="<?= t('ادارہ', 'About') ?>">
      <?php foreach ($menuPages as $p): ?><a class="hover:text-white hover:underline" href="<?= url('page/' . rawurlencode($p['slug'])) ?>"><?= e(tr($p, 'title')) ?></a><?php endforeach ?>
      <a class="hover:text-white hover:underline" href="<?= url('library') ?>"><?= t('کتب خانہ', 'Library') ?></a>
      <a class="hover:text-white hover:underline" href="<?= url('support') ?>"><?= t('ادارے کے معاون بنیں', 'Support the Idarah') ?></a>
    </nav>
    <address class="grid content-start gap-3 not-italic">
      <span class="flex items-start gap-3"><span class="mt-1.5"><?= icon('pin', 'size-5') ?></span><?= e(trs('address')) ?></span>
      <a class="flex items-center gap-3" href="tel:<?= e(setting('phone')) ?>"><?= icon('phone', 'size-5') ?><bdi class="num" dir="ltr"><?= e(setting('phone')) ?></bdi></a>
      <a class="flex items-start gap-3 text-sm" href="mailto:<?= e(setting('email')) ?>"><?= icon('mail', 'size-5') ?><bdi class="latin wrap-anywhere"><?= e(setting('email')) ?></bdi></a>
    </address>
  </div>
  <p class="border-t border-white/10 px-5 py-4 text-center text-sm opacity-80"><?= t('جملہ حقوق محفوظ ہیں', 'All rights reserved') ?> <span class="num">© <?= date('Y') ?></span> <?= e($name) ?></p>
</footer>

<nav class="bottomnav grid grid-cols-5 lg:hidden" aria-label="<?= t('موبائل مینیو', 'Mobile menu') ?>">
  <?php foreach ([['', 'home', t('سرورق', 'Home')], ['courses', 'cap', t('کورسز', 'Courses')], ['admissions', 'check', t('داخلہ', 'Admission')], ['videos', 'play', t('ویڈیوز', 'Videos')]] as [$to, $ic, $label]): ?>
  <a href="<?= url($to) ?>" class="tab ripple"<?= $cur($to) ?>><span class="pill"><?= icon($ic) ?></span><?= $label ?></a>
  <?php endforeach ?>
  <button type="button" class="tab ripple" data-sheet="menu"><span class="pill"><?= icon('menu') ?></span><?= t('مزید', 'More') ?></button>
</nav>

<dialog id="menu" class="sheet" aria-label="<?= t('تمام صفحات', 'All pages') ?>">
  <div class="grid grid-cols-4 gap-x-2 gap-y-4">
    <?php foreach ($all as [$to, $ic, $label]): ?>
    <a href="<?= url($to) ?>" class="ripple grid justify-items-center gap-1 rounded-2xl py-1 text-center text-sm font-medium"><span class="grid size-13 place-items-center rounded-2xl bg-tint text-primary"><?= icon($ic) ?></span><?= $label ?></a>
    <?php endforeach ?>
  </div>
  <div class="mt-5 border-t border-line pt-3">
    <?php foreach ($menuPages as $p): ?><a class="ripple flex items-center gap-3 rounded-xl px-2 py-1.5 hover:bg-tint" href="<?= url('page/' . rawurlencode($p['slug'])) ?>"><i class="nuqta"></i><?= e(tr($p, 'title')) ?></a><?php endforeach ?>
  </div>
  <div class="mt-4 flex gap-3">
    <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-primary flex-1"><?= icon('whatsapp', 'size-5') . t('واٹس ایپ', 'WhatsApp') ?></a>
    <button type="button" data-close class="btn btn-tonal"><?= t('بند کریں', 'Close') ?></button>
  </div>
</dialog>
</div>
</body>
</html>
