<?php
$back = ['posts' => ['blog', t('تمام مضامین', 'All articles')], 'magazines' => ['magazine', t('تمام شمارے', 'All issues')], 'departments' => ['departments', t('تمام شعبے', 'All departments')], 'pages' => ['', t('سرورق', 'Home')]][$table];
$meta = array_filter([tr($item, 'category'), tr($item, 'author'), $table === 'magazines' ? tr($item, 'issue') : '', in_array($table, ['posts', 'magazines']) ? fdate($item['published_at']) : '']);
?>
<article class="mx-auto max-w-3xl px-5 pt-8 lg:pt-14">
  <a href="<?= url($back[0]) ?>" class="inline-flex items-center gap-2 font-semibold text-primary"><?= icon('arrow', 'size-5 ltr:rotate-180') . $back[1] ?></a>
  <h1 class="title-xl enter mt-4"><?= e($title) ?></h1>
  <?php if ($meta): ?><p class="enter mt-2 text-muted" style="--i:1"><?= e(implode(t('، ', ', '), $meta)) ?></p><?php endif ?>
  <?php if (!empty($item['cover'])): ?><img src="<?= e($item['cover']) ?>" alt="" class="mt-7 w-full rounded-3xl"><?php endif ?>
  <div class="prose enter mt-7 text-lg" style="--i:2"><?= tr($item, 'body') ?></div>
  <?php if (!empty($item['file'])): ?>
  <div class="mt-8 flex flex-wrap gap-3"><a class="btn btn-primary" href="<?= e($item['file']) ?>" target="_blank"><?= icon('book', 'size-5') . t('پڑھیں', 'Read') ?></a><a class="btn btn-tonal" href="<?= e($item['file']) ?>" download><?= icon('download', 'size-5') . t('پی ڈی ایف ڈاؤن لوڈ', 'Download PDF') ?></a></div>
  <?php endif ?>
  <?php if ($table === 'departments'): ?><div class="mt-9 flex flex-wrap gap-3"><a class="btn btn-primary" href="<?= url('admissions') ?>"><?= t('داخلہ لیں', 'Apply for admission') ?></a><a class="btn btn-tonal" href="<?= url('courses') ?>"><?= t('کورسز کی مدت', 'Course durations') ?></a></div><?php endif ?>
</article>
<?php if ($table === 'posts' && ($more = published('posts', 'AND id<>?', [$item['id']], 3))): ?>
<section class="mx-auto max-w-6xl px-5 pt-16"><?= heading(t('مزید مضامین', 'More articles'), 'blog') . view('site/_posts', ['items' => $more]) ?></section>
<?php endif ?>
