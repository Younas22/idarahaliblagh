<?= page_head($title) ?>
<div class="mx-auto max-w-6xl px-5">
<?php if ($items): ?><div class="columns-2 gap-4 lg:columns-3">
  <?php foreach ($items as $g): ?><a class="reveal mb-4 block overflow-hidden rounded-2xl" href="<?= e($g['cover']) ?>" target="_blank"><img class="w-full" src="<?= e($g['cover']) ?>" alt="<?= e(tr($g, 'title')) ?>" loading="lazy"><span class="block bg-surface px-4 py-2"><?= e(tr($g, 'title')) ?></span></a><?php endforeach ?>
</div><?php else: echo empty_state('image', t('تصاویر جلد یہاں شامل کی جائیں گی۔', 'Photos will be added here soon.')); endif ?>
</div>
