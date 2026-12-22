<?php $wa = 'https://wa.me/92' . ltrim(preg_replace('/\D/', '', setting('phone')), '0'); ?>
<?= page_head($title, t('داخلے، کورسز یا کسی بھی سوال کے لیے ہم سے رابطہ کریں۔', 'Contact us about admissions, courses or any question.')) ?>
<div class="mx-auto grid max-w-6xl gap-10 px-5 lg:grid-cols-[1fr_1.3fr]">
  <div class="grid content-start gap-3">
    <?php foreach ([['phone', t('فون', 'Phone'), setting('phone'), 'tel:' . setting('phone'), 'num'], ['whatsapp', t('واٹس ایپ', 'WhatsApp'), setting('phone'), $wa, 'num'], ['mail', t('ای میل', 'Email'), setting('email'), 'mailto:' . setting('email'), 'latin text-sm break-all'], ['pin', t('پتہ', 'Address'), trs('address'), 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Samdani Road, Sadiqabad, Pakistan'), '']] as [$ic, $label, $text, $to, $cls]): ?>
    <a href="<?= e($to) ?>"<?= str_starts_with($to, 'http') ? ' target="_blank" rel="noopener"' : '' ?> class="card ripple flex items-center gap-4 p-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-tint text-primary"><?= icon($ic) ?></span><span class="min-w-0"><span class="block text-sm text-muted"><?= $label ?></span><bdi class="block font-semibold <?= $cls ?>"><?= e($text) ?></bdi></span></a>
    <?php endforeach ?>
  </div>
  <form method="post" action="<?= url('contact') ?>" class="card grid gap-5 p-6 sm:grid-cols-2 lg:p-8">
    <div class="sm:col-span-2"><?= notice_bar() ?><h2 class="text-xl"><?= t('پیغام بھیجیں', 'Send a message') ?></h2></div>
    <?= csrf_field() ?>
    <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
    <label class="field sm:col-span-2"><span><?= t('نام', 'Name') ?></span><input class="input" name="name" required maxlength="120" autocomplete="name"></label>
    <label class="field"><span><?= t('فون', 'Phone') ?></span><input class="input num" dir="ltr" type="tel" name="phone" maxlength="60" autocomplete="tel"></label>
    <label class="field"><span><?= t('ای میل', 'Email') ?></span><input class="input latin" dir="ltr" type="email" name="email" maxlength="190" autocomplete="email"></label>
    <label class="field sm:col-span-2"><span><?= t('پیغام', 'Message') ?></span><textarea class="input" name="body" rows="5" required maxlength="5000"></textarea></label>
    <button class="btn btn-primary sm:justify-self-start"><?= t('پیغام بھیجیں', 'Send message') ?></button>
  </form>
</div>
