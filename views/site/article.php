<?php
$back = ['posts' => ['blog', t('تمام مضامین', 'All articles')], 'magazines' => ['magazine', t('تمام شمارے', 'All issues')], 'departments' => ['departments', t('تمام شعبے', 'All departments')], 'pages' => ['', t('سرورق', 'Home')]][$table];
$meta = array_filter([tr($item, 'category'), tr($item, 'author'), $table === 'magazines' ? tr($item, 'issue') : '', in_array($table, ['posts', 'magazines']) ? fdate($item['published_at']) : '']);
if ($table === 'posts' && is_adab($item)) $back = ['adab', t('گوشۂ ادب', 'Literary corner')];
?>
<?= page_head($title, implode(t('، ', ', '), $meta), back_link(...$back)) ?>
<article class="mx-auto max-w-3xl px-5">
  <?php if (!empty($item['cover'])): ?><img src="<?= e($item['cover']) ?>" alt="" class="mb-7 w-full rounded-3xl"><?php endif ?>
  <?php $urduOnly = lang() === 'en' && !trim((string) ($item['body_en'] ?? '')); if ($urduOnly): ?><p class="mb-6 rounded-2xl bg-tint px-5 py-3">This article is available in Urdu.</p><?php endif ?>
  <div class="prose enter text-lg"<?= $urduOnly ? ' lang="ur" dir="rtl"' : '' ?> style="--i:1"><?= tr($item, 'body') ?></div>
  <?php if (!empty($item['file'])): ?>
  <div class="mt-8 flex flex-wrap gap-3"><a class="btn btn-primary" href="<?= e($item['file']) ?>" target="_blank"><?= icon('book', 'size-5') . t('پڑھیں', 'Read') ?></a><a class="btn btn-tonal" href="<?= e($item['file']) ?>" download><?= icon('download', 'size-5') . t('پی ڈی ایف ڈاؤن لوڈ', 'Download PDF') ?></a></div>
  <?php endif ?>
  <?php if ($table === 'departments'): ?><div class="mt-9 flex flex-wrap gap-3"><a class="btn btn-primary" href="<?= url('admissions') ?>"><?= t('داخلہ لیں', 'Apply for admission') ?></a><a class="btn btn-tonal" href="<?= url('courses') ?>"><?= t('کورسز کی مدت', 'Course durations') ?></a></div><?php endif ?>
</article>
<?php $writer = $table === 'posts' && $item['author_ur'] ? published('columnists', 'AND title_ur=?', [$item['author_ur']], 1)[0] ?? null : null; if ($writer): ?>
<aside class="mx-auto mt-10 max-w-3xl px-5"><a class="card flex items-center gap-5 p-5" href="<?= url('columnists/' . rawurlencode($writer['slug'])) ?>"><span class="w-20 shrink-0"><?= writer_photo($writer) ?></span><span><strong class="text-lg"><?= e(tr($writer, 'title')) ?></strong><span class="block text-muted"><?= e(excerpt(tr($writer, 'body'), 110)) ?></span></span></a></aside>
<?php endif ?>
<?php if ($table === 'posts' && ($more = published('posts', 'AND id<>?', [$item['id']], 3))): ?>
<section class="mx-auto max-w-6xl px-5 pt-16"><?= heading(t('مزید مضامین', 'More articles'), 'blog') . view('site/_posts', ['items' => $more]) ?></section>
<?php endif ?>
