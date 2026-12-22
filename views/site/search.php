<?= page_head($title) ?>
<div class="mx-auto max-w-3xl px-5">
  <form action="<?= url('search') ?>" class="flex gap-3"><input class="input flex-1" type="search" name="q" value="<?= e($term) ?>" aria-label="<?= t('تلاش', 'Search') ?>" placeholder="<?= t('کورس، مضمون یا صفحہ', 'A course, article or page') ?>" required minlength="2"><button class="btn btn-primary"><?= t('تلاش کریں', 'Search') ?></button></form>
  <?php if ($term !== ''): ?><ul class="mt-6"><?php foreach ($found as $f): ?><li><a class="flex items-center gap-4 border-b border-line py-3 hover:text-primary" href="<?= e($f['url']) ?>"><i class="nuqta"></i><strong class="flex-1"><?= e($f['title']) ?></strong><span class="text-sm text-muted"><?= e($f['kind']) ?></span></a></li><?php endforeach ?></ul>
  <?php if (!$found): ?><p class="mt-8 text-muted"><?= t('کچھ نہیں ملا۔ کوئی دوسرا لفظ آزمائیں۔', 'Nothing found. Try another word.') ?></p><?php endif; endif ?>
</div>
