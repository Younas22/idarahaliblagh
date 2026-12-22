<div class="mb-4 flex flex-wrap items-center gap-3">
  <a class="btn-a tonal me-auto" href="/admin/guide"><?= icon('grid', 'size-5') . t('تمام رہنمائی', 'All topics') ?></a>
  <?= view('admin/_guide_lang') ?>
</div>
<div class="mb-8 flex flex-wrap items-center gap-4">
  <p class="min-w-64 flex-1 text-lg"><?= e(t(...$topic['intro'])) ?></p>
  <?php if (($topic['open'] ?? null) !== null): ?><a class="btn-a" href="/admin<?= $topic['open'] ? '/' . $topic['open'] : '' ?>"><?= t('یہ صفحہ کھولیں', 'Open this page') . icon('arrow', 'size-5 rtl:-scale-x-100') ?></a><?php endif ?>
</div>
<?php foreach ($topic['shots'] as [$name, , $head, $points]): $file = "img/guide/$name-" . lang() . '.webp'; $size = @getimagesize(ROOT . "/assets/$file"); $phone = !empty($size) && $size[1] > $size[0] * 1.6 && $size[0] < 900; ?>
<section class="panel mb-6">
  <h2 class="mb-4 text-xl font-bold text-primary"><?= e(t(...$head)) ?></h2>
  <?php if ($size): ?><button type="button" class="guide-shot<?= $phone ? ' phone' : '' ?>" data-zoom aria-label="<?= t('تصویر بڑی کریں', 'Enlarge the picture') ?>"><img src="<?= asset($file) ?>" width="<?= $size[0] ?>" height="<?= $size[1] ?>" loading="lazy" alt="<?= e(t(...$topic['title']) . ': ' . t(...$head)) ?>"></button><?php endif ?>
  <ol class="guide-points"><?php foreach ($points as $i => [, $hu, $he, $tu, $te]): ?><li><b class="guide-num"><?= $i + 1 ?></b><p><strong><?= e(t($hu, $he)) ?></strong><span class="block text-muted"><?= e(t($tu, $te)) ?></span></p></li><?php endforeach ?></ol>
</section>
<?php endforeach ?>
<?php if (!empty($topic['tips'])): ?><section class="mb-6 rounded-2xl bg-tint p-5"><h2 class="mb-1 text-lg font-bold text-accent"><?= t('یاد رکھیں', 'Remember') ?></h2><ul class="grid gap-1"><?php foreach ($topic['tips'] as $tip): ?><li class="flex gap-3"><i class="dot mt-[.95em]"></i><span><?= e(t(...$tip)) ?></span></li><?php endforeach ?></ul></section><?php endif ?>
<nav class="flex flex-wrap justify-between gap-3">
  <?php if ($before): ?><a class="btn-a tonal" href="/admin/guide/<?= $before ?>"><?= icon('arrow', 'size-5 ltr:-scale-x-100') . e(t(...$topics[$before]['title'])) ?></a><?php endif ?>
  <?php if ($after): ?><a class="btn-a tonal ms-auto" href="/admin/guide/<?= $after ?>"><?= e(t(...$topics[$after]['title'])) . icon('arrow', 'size-5 rtl:-scale-x-100') ?></a><?php endif ?>
</nav>
