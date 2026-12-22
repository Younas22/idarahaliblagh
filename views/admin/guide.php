<div class="mb-6 flex flex-wrap items-center gap-4">
  <p class="min-w-64 flex-1 text-muted"><?= t('جس صفحے کا طریقہ سیکھنا ہو اسے دبائیں۔ ہر صفحے کی تصویر پر نمبر لگے ہیں، اور نیچے ہر نمبر کا مطلب لکھا ہے۔', 'Press the page you want to learn. Each picture has numbers on it, and every number is explained below.') ?></p>
  <?= view('admin/_guide_lang') ?>
</div>
<?php foreach (guide_groups() as $g => $label): if (!$list = array_filter($topics, fn($x) => $x['group'] === $g)) continue; ?>
<h2 class="mt-8 mb-3 text-lg font-bold text-primary"><?= t(...$label) ?></h2>
<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($list as $k => $x): ?><a href="/admin/guide/<?= $k ?>" class="guide-card panel"><span class="grid size-11 shrink-0 place-items-center rounded-xl bg-tint text-primary"><?= icon($x['icon'], 'size-5') ?></span><span class="min-w-0"><strong class="block"><?= e(t(...$x['title'])) ?></strong><span class="line-clamp-2 text-sm text-muted"><?= e(t(...$x['intro'])) ?></span></span></a><?php endforeach ?>
</div>
<?php endforeach ?>
