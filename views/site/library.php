<?= page_head($title, t('کلاسیکی عربی متون کے اردو تراجم اور ادارے کی مطبوعات۔', 'Urdu translations of classical Arabic texts, and publications of the Idarah.')) ?>
<div class="mx-auto max-w-6xl px-5">
<?php if ($items): ?><div class="grid gap-6 md:grid-cols-2">
  <?php foreach ($items as $b): ?><article class="card reveal grid grid-cols-[7.5rem_1fr] overflow-hidden"><?= cover($b, 'h-full min-h-44') ?><div class="p-5"><h2 class="text-xl"><?= e(tr($b, 'title')) ?></h2><p class="text-accent"><?= e(tr($b, 'author')) ?></p><p class="mt-1 text-muted"><?= e(tr($b, 'excerpt')) ?></p><?php if ($b['file']): ?><a class="btn btn-tonal mt-3" href="<?= e($b['file']) ?>" target="_blank"><?= icon('book', 'size-5') . t('پڑھیں', 'Read') ?></a><?php endif ?></div></article><?php endforeach ?>
</div><?php else: echo empty_state('books', t('کتابیں جلد یہاں شامل کی جائیں گی۔', 'Books will be added here soon.')); endif ?>
</div>
