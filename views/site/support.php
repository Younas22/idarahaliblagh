<?= page_head($title, t('آئیے، ادارے کے علمی، تعلیمی، دینی اور اصلاحی کاموں میں معاون بنیں۔', 'Join us and support the scholarly, educational, religious and reformative work of the Idarah.')) ?>
<div class="mx-auto max-w-3xl px-5">
  <?php if (trs('donation')): ?><div class="card mb-6 p-6 text-lg"><?= nl2br(e(trs('donation'))) ?></div><?php endif ?>
  <p class="text-lg"><?= t('تعاون کے طریقے اور تفصیل جاننے کے لیے ادارے سے براہِ راست رابطہ کریں۔', 'Contact the Idarah directly to learn how you can help.') ?></p>
  <div class="mt-6 flex flex-wrap gap-3"><a class="btn btn-primary" href="tel:<?= e(setting('phone')) ?>"><?= icon('phone', 'size-5') ?><bdi class="num" dir="ltr"><?= e(setting('phone')) ?></bdi></a><a class="btn btn-tonal" href="<?= url('contact') ?>"><?= t('پیغام بھیجیں', 'Send a message') ?></a></div>
</div>
