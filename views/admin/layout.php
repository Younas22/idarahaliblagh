<?php
$ur = lang() === 'ur';
$here = explode('/', $GLOBALS['path'] ?? '')[0];
$bare = !empty($bare);
$build = substr(md5(implode('', array_map(fn($f) => filemtime(ROOT . "/assets/$f"), ['css/tailwind.css', 'css/admin.css', 'js/admin.js', 'js/router.js']))), 0, 8);
$groups = [];
if (!$bare) {
    $link = fn($k, $ic, $label) => can($k) ? [$k, $ic, $label] : null;
    foreach (inboxes() as $k => $m) $groups[t('موصول', 'Received')][] = $link($k, $m['icon'], t($m['ur'], $m['en']));
    foreach (modules() as $k => $m) $groups[t('مواد', 'Content')][] = $link($k, $m['icon'], t($m['ur'], $m['en']));
    $groups[t('مواد', 'Content')][] = $link('media', 'image', t('فائلیں', 'Media files'));
    if (user()['type'] === 'admin') $groups[t('انتظام', 'Administration')] = [['users', 'users', t('صارفین', 'Users')], ['roles', 'key', t('کردار و اختیارات', 'Roles')], ['settings', 'gear', t('ترتیبات', 'Settings')]];
}
$menu = function () use ($groups, $here) { ?>
  <a href="/admin" class="side"<?= $here === '' ? ' aria-current="page"' : '' ?>><?= icon('grid', 'size-5') . t('ڈیش بورڈ', 'Dashboard') ?></a>
  <a href="/admin/guide" class="side"<?= $here === 'guide' ? ' aria-current="page"' : '' ?>><?= icon('help', 'size-5') . t('گائیڈ لائن', 'Guideline') ?></a>
  <?php foreach ($groups as $label => $links): if (!$links = array_filter($links)) continue; ?>
  <p class="px-4 pt-4 pb-1 text-sm text-white/60"><?= $label ?></p>
  <?php foreach ($links as [$to, $ic, $text]): ?><a href="/admin/<?= $to ?>" class="side"<?= $here === $to ? ' aria-current="page"' : '' ?>><?= icon($ic, 'size-5') . e($text) ?></a><?php endforeach; endforeach;
};
// Opens the guide at the page the user is on. On phones it sits above the content.
$guide = function (string $class) use ($here) { ?><a href="/admin/guide/<?= e($here === 'profile' ? 'login' : ($here ?: 'dashboard')) ?>" class="btn-a guide-btn <?= $class ?>"><?= icon('help', 'size-5') . t('گائیڈ لائن', 'Guideline') ?></a><?php }; ?>
<!doctype html>
<html lang="<?= lang() ?>" dir="<?= $ur ? 'rtl' : 'ltr' ?>" data-build="<?= $build ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | <?= t('ادارہ الابلاغ ایڈمن', 'Idarah Al-Iblagh Admin') ?></title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<script src="<?= asset('js/theme.js') ?>"></script>
<link rel="stylesheet" href="<?= asset('css/tailwind.css') ?>">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<script type="module" src="/assets/js/admin.js?v=<?= $build ?>"></script>
</head>
<body>
<div id="progress"></div>
<div id="app"<?= $bare ? '' : ' class="shell"' ?>>
<?php if ($bare): ?><main id="view"><?= $content ?></main><?php else: ?>
<aside class="sidebar"><a href="/admin" class="mb-3 flex items-center gap-3 px-3"><span class="w-9 text-[#e0ae78]"><?= svg('mark') ?></span><span class="w-28"><?= svg('calligraphy') ?></span></a><?php $menu() ?></aside>
<div class="min-w-0">
  <header class="topbar">
    <button type="button" class="icon-btn lg:hidden" data-drawer aria-label="<?= t('مینیو', 'Menu') ?>"><?= icon('menu') ?></button>
    <h1 class="me-auto truncate text-lg font-bold lg:text-xl"><?= e($title) ?></h1>
    <?php if ($here !== 'guide') $guide('in-bar') ?>
    <a href="/" target="_blank" class="icon-btn" aria-label="<?= t('ویب سائٹ دیکھیں', 'View website') ?>"><?= icon('eye', 'size-5') ?></a>
    <button type="button" class="icon-btn text-sm font-bold" data-admin-lang="<?= $ur ? 'en' : 'ur' ?>"><?= $ur ? 'EN' : 'اردو' ?></button>
    <button type="button" class="icon-btn" data-theme-toggle aria-label="<?= t('لائٹ یا ڈارک موڈ', 'Light or dark mode') ?>"><?= icon('moon', 'size-5 dark:hidden') . icon('sun', 'hidden size-5 dark:block') ?></button>
    <a href="/admin/profile" class="icon-btn" aria-label="<?= t('میرا اکاؤنٹ', 'My account') ?>"><?= icon('user', 'size-5') ?></a>
    <form method="post" action="/admin/logout"><?= csrf_field() ?><button class="icon-btn" aria-label="<?= t('لاگ آؤٹ', 'Sign out') ?>"><?= icon('out', 'size-5 rtl:-scale-x-100') ?></button></form>
  </header>
  <main id="view" tabindex="-1" class="mx-auto max-w-6xl p-4 outline-none lg:p-7">
    <?php if ($f = flash()): ?><p role="<?= $f['type'] === 'ok' ? 'status' : 'alert' ?>" class="toast <?= $f['type'] === 'ok' ? 'bg-teal' : 'bg-bronze' ?>"><?= e($f['msg']) ?></p><?php endif ?>
    <?php if ($here !== 'guide') $guide('tonal in-page') ?>
    <?= $content ?>
  </main>
</div>
<dialog class="drawer" id="drawer"><?php $menu() ?></dialog>
<?php endif ?>
</div>
<meta name="csrf" content="<?= csrf() ?>">
</body>
</html>
