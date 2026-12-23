<?= page_head($title, t('ادارے کے لیے لکھنے والے اہلِ قلم اور ان کا تعارف۔', 'The people who write for the Idarah, and what they work on.')) ?>
<div class="mx-auto max-w-6xl px-5">
<?php if ($items): echo view('site/_columnists', ['items' => $items]); else: echo empty_state('feather', t('کالم نگاروں کا تعارف جلد یہاں شامل کیا جائے گا۔', 'Our columnists will be introduced here soon.')); endif ?>
</div>
