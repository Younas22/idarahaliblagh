<div class="mb-4 flex flex-wrap gap-3">
  <form action="/admin/<?= $key ?>" class="flex min-w-56 flex-1"><input class="a-input" type="search" name="q" value="<?= e($term) ?>" placeholder="<?= t('عنوان سے تلاش', 'Search by title') ?>" aria-label="<?= t('تلاش', 'Search') ?>"></form>
  <?php if (can($key, 'create')): ?><a class="btn-a" href="/admin/<?= $key ?>/new"><?= icon('plus', 'size-5') . t('نیا شامل کریں', 'Add new') ?></a><?php endif ?>
</div>
<div class="panel !p-0">
<?php foreach ($items as $x): ?>
  <div class="rowline">
    <?php if (!empty($x['cover'])): ?><img src="<?= e($x['cover']) ?>" alt="" class="size-12 shrink-0 rounded-xl object-cover"><?php else: ?><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-tint text-primary"><?= icon($m['icon'], 'size-5') ?></span><?php endif ?>
    <a href="/admin/<?= $key ?>/<?= $x['id'] ?>" class="min-w-0 flex-1"><strong class="block truncate"><?= e(tr($x, 'title')) ?></strong><span class="block truncate text-sm text-muted"><?= e(!empty($x['published_at']) ? fdate($x['published_at']) : ($x['duration_' . lang()] ?? $x['title_en'] ?? '')) ?></span></a>
    <?php if (can($key, 'edit')): ?><form method="post" action="/admin/<?= $key ?>/<?= $x['id'] ?>/toggle"><?= csrf_field() ?><button class="status <?= $x['status'] ?>"><?= $x['status'] === 'published' ? t('شائع', 'Live') : t('مسودہ', 'Draft') ?></button></form><?php endif ?>
    <?php if (can($key, 'delete')) echo delete_button("$key/{$x['id']}") ?>
  </div>
<?php endforeach ?>
<?php if (!$items): ?><p class="p-10 text-center text-muted"><?= $term ? t('اس نام سے کچھ نہیں ملا۔', 'Nothing matches that search.') : t('ابھی کچھ شامل نہیں کیا گیا۔', 'Nothing has been added yet.') ?></p><?php endif ?>
</div>
<?= pager($key, $n, $more) ?>
