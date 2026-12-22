<p class="mb-5 text-lg"><?= t('السلام علیکم، ', 'Assalamu alaikum, ') . e(user()['name']) ?></p>
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
<?php foreach ($new as $k => $list): $m = inboxes()[$k]; ?>
  <section class="panel"><div class="mb-2 flex items-center gap-3"><span class="text-primary"><?= icon($m['icon']) ?></span><h2 class="me-auto text-lg font-bold"><?= t($m['ur'], $m['en']) ?></h2><a class="font-semibold text-primary" href="/admin/<?= $k ?>"><?= t('سب دیکھیں', 'See all') ?></a></div>
  <?php foreach ($list as $x): ?><a href="/admin/<?= $k ?>/<?= $x['id'] ?>" class="flex items-center gap-3 border-t border-line py-2 hover:text-primary"><i class="dot"></i><strong class="flex-1 truncate"><?= e($x['name']) ?></strong><span class="truncate text-sm text-muted"><?= e($x['department'] ?? excerpt($x['body'], 40)) ?></span></a><?php endforeach ?>
  <?php if (!$list): ?><p class="border-t border-line py-3 text-muted"><?= t('کوئی نئی چیز نہیں۔', 'Nothing new.') ?></p><?php endif ?></section>
<?php endforeach ?>
</div>
<h2 class="mt-8 mb-3 text-lg font-bold"><?= t('مواد', 'Content') ?></h2>
<div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
<?php foreach ($counts as $k => $n): $m = modules()[$k]; ?>
  <div class="panel flex items-center gap-3 !p-3"><a href="/admin/<?= $k ?>" class="flex min-w-0 flex-1 items-center gap-3"><span class="grid size-11 shrink-0 place-items-center rounded-xl bg-tint text-primary max-sm:hidden"><?= icon($m['icon'], 'size-5') ?></span><span class="min-w-0"><b class="num block text-xl leading-tight"><?= $n ?></b><span class="block truncate text-sm text-muted"><?= t($m['ur'], $m['en']) ?></span></span></a><?php if (can($k, 'create')): ?><a class="icon-btn text-primary" href="/admin/<?= $k ?>/new" aria-label="<?= t('نیا', 'New') ?>: <?= t($m['ur'], $m['one']) ?>"><?= icon('plus', 'size-5') ?></a><?php endif ?></div>
<?php endforeach ?>
</div>
