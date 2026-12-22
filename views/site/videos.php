<?= page_head($title, t('ادارے کے بیانات، دروس اور پروگرام۔', 'Lectures, lessons and programmes of the Idarah.')) ?>
<div class="mx-auto max-w-6xl px-5">
<?php if ($items): ?><div class="grid gap-x-6 gap-y-9 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($items as $i => $v): ?><div class="reveal <?= $i ? '' : 'sm:col-span-2' ?>"><?= video_box($v, $i ? 'rounded-2xl' : 'rounded-3xl') ?><h2 class="mt-3 text-lg"><?= e(tr($v, 'title')) ?></h2><p class="text-muted"><?= e(tr($v, 'excerpt') ?: tr($v, 'category')) ?></p></div><?php endforeach ?>
</div><?php else: echo empty_state('play', t('ابھی کوئی ویڈیو شامل نہیں کی گئی۔', 'No videos have been added yet.')); endif ?>
<?php if (setting('youtube')): ?><a class="btn btn-bronze mt-10" href="<?= e(setting('youtube')) ?>" target="_blank" rel="noopener"><?= icon('youtube', 'size-5') . t('یوٹیوب چینل', 'YouTube channel') ?></a><?php endif ?>
</div>
