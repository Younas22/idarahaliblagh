<div class="panel !p-0">
<?php foreach ($items as $x): ?>
  <div class="rowline"><i class="dot <?= $x['status'] === 'new' ? '' : 'opacity-0' ?>"></i>
    <a href="/admin/<?= $key ?>/<?= $x['id'] ?>" class="min-w-0 flex-1"><strong class="block truncate"><?= e($x['name']) ?></strong><span class="block truncate text-sm text-muted"><?= e($x['department'] ?? excerpt($x['body'], 90)) ?></span></a>
    <span class="hidden text-sm text-muted sm:block"><?= e(fdate($x['created_at'])) ?></span><span class="status"><?= statuses()[$x['status']] ?? '' ?></span>
  </div>
<?php endforeach ?>
<?php if (!$items): ?><p class="p-10 text-center text-muted"><?= t('ابھی کچھ موصول نہیں ہوا۔', 'Nothing has been received yet.') ?></p><?php endif ?>
</div>
<?= pager($key, $n, $more) ?>
