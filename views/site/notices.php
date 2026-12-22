<?= page_head($title) ?>
<div class="mx-auto max-w-3xl px-5">
<?php if ($items): foreach ($items as $n): ?>
  <article class="reveal border-b border-line py-6"><p class="flex items-center gap-3 text-sm text-muted"><i class="nuqta"></i><?= e(fdate($n['published_at'])) ?></p><h2 class="mt-1 text-xl"><?= e(tr($n, 'title')) ?></h2><div class="prose mt-1 text-muted"><?= tr($n, 'body') ?></div><?php if ($n['file']): ?><a class="btn btn-tonal mt-3" href="<?= e($n['file']) ?>" target="_blank"><?= icon('download', 'size-5') . t('فائل دیکھیں', 'Open file') ?></a><?php endif ?></article>
<?php endforeach; else: echo empty_state('bell', t('فی الحال کوئی اعلان نہیں۔', 'There are no notices at present.')); endif ?>
</div>
