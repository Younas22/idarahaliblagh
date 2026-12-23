<?php foreach (['regular' => t('باقاعدہ شعبے', 'Regular programmes'), 'short' => t('مختصر اور علمی کورسز', 'Short and scholarly courses')] as $kind => $label):
    $list = array_filter($items, fn($c) => ($c['kind'] ?: 'regular') === $kind);
    if (!$list) continue; ?>
<h3 class="sub reveal mt-10 mb-3 first:mt-0"><?= $label ?></h3>
<ul class="grid md:grid-cols-2 md:gap-x-12">
  <?php foreach ($list as $c): ?>
  <li id="course-<?= $c['id'] ?>" class="course reveal flex items-center justify-between gap-5 border-b border-line py-3.5">
    <span><strong class="text-lg"><?= e(tr($c, 'title')) ?></strong><?php $sub = tr($c, 'schedule') ?: tr($c, 'excerpt'); if ($sub): ?><span class="block text-[.92em] text-muted"><?= e($sub) ?></span><?php endif ?></span>
    <span class="shrink-0 rounded-full bg-tint px-4 py-1 font-semibold text-primary"><?= e(tr($c, 'duration')) ?></span>
  </li>
  <?php endforeach ?>
</ul>
<?php endforeach ?>
