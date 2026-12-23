<?php
$departments = published('departments', '', [], 8);
$courses = published('courses');
$rules = published('admission_rules');
$posts = published('posts', '', [], 3);
$videos = published('videos', '', [], 3);
$issue = published('magazines', '', [], 1)[0] ?? null;
$notices = published('notices', '', [], 4);
$about = published('pages', "AND slug='about'", [], 1)[0] ?? null;
$prayers = ['fajr' => t('فجر', 'Fajr'), 'dhuhr' => t('ظہر', 'Dhuhr'), 'asr' => t('عصر', 'Asr'), 'maghrib' => t('مغرب', 'Maghrib'), 'isha' => t('عشاء', 'Isha')];
$columnists = published('columnists');
$glyphs = ['book', 'pen', 'cap', 'arch'];
?>
<section class="hero">
  <div class="relative z-10 mx-auto grid max-w-6xl items-center gap-9 px-5 pt-9 pb-8 lg:min-h-[35rem] lg:grid-cols-[1fr_1.2fr] lg:gap-14 lg:pt-10 lg:pb-16">
    <div>
      <h1 class="calli w-[min(100%,19rem)] lg:w-[26rem]"><?= svg('calligraphy') ?></h1>
      <p class="title-lg enter mt-4 font-bold"><?= e(trs('tagline')) ?></p>
      <p class="enter mt-2 max-w-lg text-white/90 lg:text-lg" style="--i:1"><?= e(trs('hero')) ?></p>
      <div class="enter mt-6 flex flex-wrap gap-3" style="--i:2">
        <a href="<?= url('admissions') ?>" class="btn btn-bronze"><?= t('داخلہ لیں', 'Apply for admission') ?></a>
        <a href="<?= url('page/about') ?>" class="btn btn-glass"><?= t('ادارے کا تعارف', 'About the Idarah') ?></a>
      </div>
    </div>
    <div class="domes" aria-hidden="true">
      <?php foreach ([1, 2, 3] as $n): ?><span class="dome" style="--i:<?= $n ?>"><span class="frame"><span class="glass"><img src="<?= asset("img/domes/$n-arch.webp") ?>" alt="" width="660" height="880" fetchpriority="high"></span></span></span><?php endforeach ?>
      <i class="ledge"></i>
    </div>
  </div>
</section>

<section class="relative z-20 mx-auto -mt-px max-w-6xl lg:-mt-7 lg:px-5" data-lat="<?= e(setting('lat')) ?>" data-lng="<?= e(setting('lng')) ?>" aria-label="<?= t('اوقاتِ نماز', 'Prayer times') ?>">
  <div class="card !rounded-none p-3 sm:p-4 lg:flex lg:items-center lg:gap-6 lg:!rounded-3xl">
    <p class="mb-2 flex items-baseline justify-between gap-3 px-2 lg:mb-0 lg:block lg:shrink-0"><strong class="block"><?= t('اوقاتِ نماز، صادق آباد', 'Prayer times, Sadiqabad') ?></strong><span class="text-sm text-muted" data-hijri="<?= (int) setting('hijri_offset') ?>"></span></p>
    <div class="grid flex-1 grid-cols-5 gap-1 text-center">
      <?php foreach ($prayers as $k => $label): ?><div class="prayer rounded-2xl px-1 py-1.5" data-prayer="<?= $k ?>"><span class="block text-sm"><?= $label ?></span><time class="num block text-lg font-bold leading-tight lg:text-xl">–</time></div><?php endforeach ?>
    </div>
  </div>
</section>

<?php if ($notices): ?>
<section class="mx-auto max-w-6xl px-5 pt-8" aria-label="<?= t('اعلانات', 'Notices') ?>">
  <ul class="grid gap-x-10 md:grid-cols-2">
    <?php foreach ($notices as $n): ?><li><a href="<?= url('notices') ?>" class="flex items-center gap-4 border-b border-line py-2.5 hover:text-primary"><i class="nuqta"></i><span class="flex-1 font-medium"><?= e(tr($n, 'title')) ?></span><?= icon('arrow', 'arrow size-5 text-muted') ?></a></li><?php endforeach ?>
  </ul>
</section>
<?php endif ?>

<?php if ($about): ?>
<section class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
  <div class="reveal grid gap-6 lg:grid-cols-[1fr_1.7fr] lg:gap-14">
    <div><h2 class="plaque"><?= e(tr($about, 'title')) ?></h2>
      <p class="sub mt-6"><?= t('نسلِ نو کے دلوں تک دین کی ابدی تعلیمات', 'The timeless teachings of Islam, for the rising generation') ?></p></div>
    <div>
      <p class="text-lg lg:text-xl <?= lang() === 'en' ? 'leading-relaxed' : '' ?>"><?= e(excerpt(tr($about, 'body'), 330)) ?></p>
      <a href="<?= url('page/about') ?>" class="mt-5 inline-flex items-center gap-2 font-semibold text-primary"><?= t('مکمل تعارف پڑھیں', 'Read the full introduction') . icon('arrow', 'arrow size-5') ?></a>
    </div>
  </div>
</section>
<?php endif ?>

<section class="bg-tint py-16 lg:py-24">
  <div class="mx-auto max-w-6xl px-5">
    <?= heading(t('شعبہ جات', 'Departments'), 'departments') ?>
    <div class="snap-row">
      <?php foreach ($departments as $i => $d): ?>
      <a href="<?= url('departments/' . rawurlencode($d['slug'])) ?>" class="door reveal<?= $d['cover'] ? ' has-photo' : '' ?>" style="--i:<?= $i ?>"><span>
        <?php if ($d['cover']): ?><img class="photo" src="<?= e($d['cover']) ?>" alt="" loading="lazy"><?php else: ?><i class="glyph"><?= icon($glyphs[$i % 4], 'w-full') ?></i><?php endif ?>
        <strong class="text-xl font-bold"><?= e(tr($d, 'title')) ?></strong>
        <span class="mt-1 mb-3 text-[.95em] opacity-85"><?= e(tr($d, 'excerpt')) ?></span>
        <?= icon('arrow', 'arrow mt-auto size-6') ?>
      </span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
  <?= heading(t('کورسز', 'Courses'), 'courses', t('تمام کورسز', 'All courses'), t('چالیس دن سے چھ سال تک', 'From forty days to six years')) ?>
  <?= view('site/_courses', ['items' => $courses]) ?>
</section>

<?php if ($rules): ?>
<section class="on-dark bg-[#0b3f45] py-16 text-white lg:py-24">
  <div class="mx-auto max-w-6xl px-5">
    <div class="reveal mb-7 flex flex-wrap items-center justify-between gap-4"><h2 class="plaque bronze"><?= setting('show_fees') === '1' ? t('داخلہ: شرائط، کاغذات اور فیس', 'Admission: conditions, documents and fees') : t('داخلہ: شرائط اور کاغذات', 'Admission: conditions and documents') ?></h2><a class="btn btn-bronze" href="<?= url('admissions') ?>"><?= t('آن لائن درخواست', 'Apply online') ?></a></div>
    <div class="reveal"><?= view('site/_rules', ['rules' => $rules, 'onDark' => true]) ?></div>
  </div>
</section>
<?php endif ?>

<section class="mx-auto max-w-4xl px-5 py-16 text-center lg:py-28">
  <figure class="reveal">
    <h2 class="plaque mb-8"><?= t('پیغامِ مہتمم', 'From the director') ?></h2>
    <?php if (setting('director_photo')): ?><img src="<?= e(setting('director_photo')) ?>" alt="" class="mx-auto mb-6 size-28 rounded-full object-cover"><?php endif ?>
    <blockquote class="title-xl font-bold text-primary"><?= e(trs('director_quote')) ?></blockquote>
    <figcaption class="mt-5"><strong class="text-lg"><?= e(trs('director')) ?></strong><span class="block text-muted"><?= t('مہتمم', 'Director (Muhtamim)') ?></span></figcaption>
    <a href="<?= url('page/director-message') ?>" class="btn btn-tonal mt-6"><?= t('مکمل پیغام پڑھیں', 'Read the full message') ?></a>
  </figure>
</section>

<?php if ($videos): ?>
<section class="mx-auto max-w-6xl px-5 pb-16 lg:pb-24">
  <?= heading(t('ویڈیوز', 'Videos'), 'videos') ?>
  <div class="grid gap-5 lg:grid-cols-[2fr_1fr]">
    <div class="reveal"><?= video_box($videos[0], 'rounded-3xl') ?><h3 class="mt-3 text-lg"><?= e(tr($videos[0], 'title')) ?></h3></div>
    <div class="grid grid-cols-2 content-start gap-5 lg:grid-cols-1">
      <?php foreach (array_slice($videos, 1) as $v): ?><div class="reveal" style="--i:1"><?= video_box($v) ?><h3 class="mt-2"><?= e(tr($v, 'title')) ?></h3></div><?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="bg-tint py-16 lg:py-24">
  <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-[auto_1fr] lg:gap-20">
    <div class="reveal mx-auto w-56 lg:w-72"><?= view('site/_issue', ['issue' => $issue]) ?></div>
    <div class="reveal" style="--i:1">
      <h2 class="plaque"><?= t('سہ ماہی «عرفان»', 'Irfan, our quarterly') ?></h2>
      <p class="mt-5 max-w-xl text-lg text-muted"><?= t('تحقیقی اور تعلیمی مضامین کا رسالہ، جو اہلِ علم اور عام قارئین دونوں کی رہنمائی کرتا ہے۔', 'A journal of research and educational articles, for scholars and general readers alike.') ?></p>
      <a href="<?= url('magazine') ?>" class="btn btn-primary mt-6"><?= t('شمارے دیکھیں', 'Browse issues') ?></a>
    </div>
  </div>
</section>

<?php if ($posts): ?>
<section class="mx-auto max-w-6xl px-5 pt-16 lg:pt-24">
  <?= heading(t('تازہ مضامین', 'Latest articles'), 'blog') ?>
  <?= view('site/_posts', ['items' => $posts]) ?>
</section>
<?php endif ?>

<?php if ($columnists): ?>
<section class="mx-auto max-w-6xl px-5 pt-16 lg:pt-24">
  <?= heading(t('کالم نگار', 'Columnists'), 'columnists') ?>
  <?= view('site/_columnists', ['items' => $columnists]) ?>
</section>
<?php endif ?>
