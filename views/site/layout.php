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
$courses = published('courses');
$latest = published('posts', '', [], 3);
$groups = array_filter([t('باقاعدہ شعبے', 'Regular programmes') => array_filter($courses, fn($c) => $c['kind'] !== 'short'), t('مختصر اور علمی کورسز', 'Short and scholarly courses') => array_filter($courses, fn($c) => $c['kind'] === 'short')]);
$publish = [['magazine', 'book', t('عرفان', 'Irfan'), t('سہ ماہی رسالہ', 'The quarterly journal')], ['blog', 'pen', t('بلاگ', 'Blog'), t('مضامین اور خبریں', 'Articles and news')], ['adab', 'books', t('گوشۂ ادب', 'Literary corner'), t('ادبی تحریریں اور تراجم', 'Literary writing and translations')], ['videos', 'play', t('ویڈیوز', 'Videos'), t('بیانات اور دروس', 'Lectures and lessons')], ['columnists', 'feather', t('کالم نگار', 'Columnists'), t('ہمارے لکھنے والے', 'The people who write for us')]];
$pop = fn(string $id, string $label, string $current) => '<button type="button" class="navlink" aria-expanded="false" aria-controls="' . $id . '"' . $current . '>' . $label . icon('chevron', 'chev size-4') . '</button>';
$all = [['departments', 'arch', t('شعبہ جات', 'Departments')], ['courses', 'cap', t('کورسز', 'Courses')], ['admissions', 'check', t('داخلہ', 'Admissions')], ['magazine', 'book', t('عرفان', 'Irfan')], ['blog', 'pen', t('بلاگ', 'Blog')], ['videos', 'play', t('ویڈیوز', 'Videos')], ['columnists', 'feather', t('کالم نگار', 'Columnists')], ['library', 'books', t('کتب خانہ', 'Library')], ['gallery', 'image', t('گیلری', 'Gallery')], ['notices', 'bell', t('اعلانات', 'Notices')], ['support', 'heart', t('تعاون', 'Support')], ['contact', 'phone', t('رابطہ', 'Contact')]];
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
<meta name="theme-color" content="#18757e">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/icon-192.png">
<?php if ($ur): ?><link rel="preload" href="/assets/fonts/mehr.woff2" as="font" type="font/woff2" crossorigin><?php endif ?>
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
<div class="topstrip max-lg:hidden">
  <div class="mx-auto grid h-11 max-w-6xl grid-cols-[1fr_auto_1fr] items-center px-5">
    <a class="flex items-center gap-2 justify-self-start" href="tel:<?= e(setting('phone')) ?>"><?= icon('phone', 'size-4') ?><bdi class="num text-sm" dir="ltr"><?= e(setting('phone')) ?></bdi></a>
    <span class="font-urdu text-[#e3cb9c]" lang="ar" dir="rtl">بسم اللہ الرحمٰن الرحیم</span>
    <span class="justify-self-end text-sm"><span data-hijri="<?= (int) setting('hijri_offset') ?>"></span><span class="mx-2 opacity-50">|</span><?= e(fdate(date('Y-m-d'))) ?></span>
  </div>
</div>
<header class="appbar">
  <div class="mx-auto flex h-16 max-w-6xl items-center gap-1 px-4 lg:h-20 lg:px-5">
    <a href="<?= url() ?>" class="me-auto flex items-center gap-3" aria-label="<?= e($name) ?>">
      <?= logo_html('nav') ?>
    </a>
    <nav class="mainnav" aria-label="<?= t('مرکزی مینیو', 'Main menu') ?>">
      <div class="has-pop">
        <?= $pop('pop-about', t('ادارہ', 'About'), $cur('page', 'departments', 'library', 'gallery', 'notices', 'support')) ?>
        <div class="menu-pop" id="pop-about">
          <?php foreach ($menuPages as $p): ?><a href="<?= url('page/' . rawurlencode($p['slug'])) ?>"><?= e(tr($p, 'title')) ?></a><?php endforeach ?>
          <?php foreach ([['departments', t('شعبہ جات', 'Departments')], ['library', t('کتب خانہ', 'Library')], ['gallery', t('تصویری گیلری', 'Gallery')], ['notices', t('اعلانات', 'Notices')], ['support', t('ادارے کے معاون بنیں', 'Support the Idarah')]] as [$to, $label]): ?><a href="<?= url($to) ?>"><?= $label ?></a><?php endforeach ?>
        </div>
      </div>
      <div class="has-pop">
        <?= $pop('pop-courses', t('کورسز', 'Courses'), $cur('courses')) ?>
        <div class="menu-pop wide" id="pop-courses">
          <?php foreach ($groups as $label => $list): ?><div><p class="pop-title"><?= $label ?></p>
            <?php foreach ($list as $c): ?><a href="<?= url('courses') ?>#course-<?= $c['id'] ?>"><?= e(tr($c, 'title')) ?><small><?= e(tr($c, 'duration')) ?></small></a><?php endforeach ?></div><?php endforeach ?>
          <a class="pop-all" href="<?= url('courses') ?>"><?= t('تمام کورسز دیکھیں', 'See all courses') . icon('arrow', 'arrow size-5') ?></a>
        </div>
      </div>
      <a href="<?= url('admissions') ?>" class="navlink"<?= $cur('admissions') ?>><?= t('داخلہ', 'Admissions') ?></a>
      <div class="has-pop">
        <?= $pop('pop-publish', t('نشر و اشاعت', 'Publications'), $cur('magazine', 'blog', 'adab', 'videos', 'columnists')) ?>
        <div class="menu-pop wide end" id="pop-publish">
          <div><?php foreach ($publish as [$to, $ic, $label, $note]): ?><a class="pop-main" href="<?= url($to) ?>"><?= icon($ic) ?><span><?= $label ?><small><?= $note ?></small></span></a><?php endforeach ?></div>
          <?php if ($latest): ?><div><p class="pop-title"><?= t('تازہ بلاگ', 'Latest from the blog') ?></p>
            <?php foreach ($latest as $p): ?><a class="pop-post" href="<?= url('blog/' . rawurlencode($p['slug'])) ?>"><?= cover($p, 'pop-thumb') ?><span><?= e(tr($p, 'title')) ?></span></a><?php endforeach ?></div><?php endif ?>
        </div>
      </div>
      <a href="<?= url('contact') ?>" class="navlink"<?= $cur('contact') ?>><?= t('رابطہ', 'Contact') ?></a>
    </nav>
    <a href="<?= url('search') ?>" class="searchbtn" aria-label="<?= t('تلاش', 'Search') ?>"><?= icon('search', 'size-5') ?></a>
    <a href="<?= e($enc($other)) ?>" hreflang="<?= $ur ? 'en' : 'ur' ?>" lang="<?= $ur ? 'en' : 'ur' ?>" class="icon-btn text-sm font-bold <?= $ur ? 'latin' : 'font-urdu' ?>"><?= $ur ? 'EN' : 'اردو' ?></a>
    <button type="button" class="icon-btn" data-theme-toggle aria-label="<?= t('لائٹ یا ڈارک موڈ', 'Light or dark mode') ?>"><?= icon('moon', 'size-5 dark:hidden') . icon('sun', 'hidden size-5 dark:block') ?></button>
  </div>
</header>

<main id="view" tabindex="-1" class="min-h-[60vh] outline-none"><?= $content ?></main>

<footer class="mt-20 bg-[#082f33] text-[#d7e7e6]">
  <div class="mx-auto grid max-w-6xl grid-cols-2 gap-x-6 gap-y-9 px-5 py-12 md:grid-cols-[1.1fr_.8fr_1.3fr] md:gap-10">
    <div class="col-span-2 grid grid-cols-2 items-center gap-x-6 md:col-span-1 md:block">
      <div class="flex flex-wrap items-center gap-5"><?= logo_html('foot') ?></div>
      <div>
      <p class="text-lg md:mt-4 font-semibold"><?= e(trs('tagline')) ?></p>
      <p class="mt-1 text-sm opacity-80"><?= t('سالِ قیام ۲۰۲۵', 'Established 2025') ?></p>
      <div class="footsocial">
        <?php foreach ($social as $s => $link): ?><a href="<?= e($link) ?>" target="_blank" rel="noopener" class="icon-btn bg-white/10" aria-label="<?= ucfirst($s) ?>"><?= icon($s, 'size-5') ?></a><?php endforeach ?>
      </div>
      </div>
    </div>
    <nav class="grid content-start gap-1" aria-label="<?= t('ادارہ', 'About') ?>">
      <?php foreach ($menuPages as $p): ?><a class="hover:text-white hover:underline" href="<?= url('page/' . rawurlencode($p['slug'])) ?>"><?= e(tr($p, 'title')) ?></a><?php endforeach ?>
      <a class="hover:text-white hover:underline" href="<?= url('library') ?>"><?= t('کتب خانہ', 'Library') ?></a>
      <a class="hover:text-white hover:underline" href="<?= url('support') ?>"><?= t('ادارے کے معاون بنیں', 'Support the Idarah') ?></a>
    </nav>
    <address class="grid min-w-0 content-start gap-2 md:gap-3 not-italic">
      <span class="flex items-start gap-2 md:gap-3"><span class="mt-1.5"><?= icon('pin', 'size-5') ?></span><?= e(trs('address')) ?></span>
      <a class="flex items-center gap-2 md:gap-3" href="tel:<?= e(setting('phone')) ?>"><?= icon('phone', 'size-5') ?><bdi class="num max-md:text-sm" dir="ltr"><?= e(setting('phone')) ?></bdi></a>
      <a class="flex items-start gap-3 text-sm max-md:hidden" href="mailto:<?= e(setting('email')) ?>"><?= icon('mail', 'size-5') ?><bdi class="latin wrap-anywhere"><?= e(setting('email')) ?></bdi></a>
    </address>
    <?php /* On phones the address is too long for half the width, so it gets the full row. */ ?>
    <a class="col-span-2 flex items-center justify-center gap-2 text-sm md:hidden" href="mailto:<?= e(setting('email')) ?>"><?= icon('mail', 'size-5') ?><bdi class="latin wrap-anywhere"><?= e(setting('email')) ?></bdi></a>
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
  <div class="mt-5 border-t border-line pt-1">
    <details class="faq border-b border-line"><summary class="flex items-center gap-3 px-2 py-3 font-semibold"><i class="nuqta"></i><?= t('تمام کورسز', 'All courses') ?><?= icon('chevron', 'chev ms-auto size-5') ?></summary>
      <?php foreach ($courses as $c): ?><a class="ripple flex justify-between gap-3 rounded-xl py-1.5 ps-8 pe-2 hover:bg-tint" href="<?= url('courses') ?>#course-<?= $c['id'] ?>"><?= e(tr($c, 'title')) ?><span class="shrink-0 text-sm text-muted"><?= e(tr($c, 'duration')) ?></span></a><?php endforeach ?></details>
    <?php if ($latest): ?><details class="faq mb-3 border-b border-line"><summary class="flex items-center gap-3 px-2 py-3 font-semibold"><i class="nuqta"></i><?= t('تازہ بلاگ', 'Latest from the blog') ?><?= icon('chevron', 'chev ms-auto size-5') ?></summary>
      <?php foreach ($latest as $p): ?><a class="ripple block rounded-xl py-1.5 ps-8 pe-2 hover:bg-tint" href="<?= url('blog/' . rawurlencode($p['slug'])) ?>"><?= e(tr($p, 'title')) ?></a><?php endforeach ?></details><?php endif ?>
    <a class="ripple flex items-center gap-3 rounded-xl px-2 py-1.5 hover:bg-tint" href="<?= url('adab') ?>"><i class="nuqta"></i><?= t('گوشۂ ادب', 'Literary corner') ?></a>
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
