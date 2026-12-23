<?php
$facts = ['age' => t('عمر', 'Age'), 'fee' => t('ماہانہ فیس', 'Monthly fee'), 'dates' => t('داخلے کی تاریخ', 'Admission dates')];
if (setting('show_fees') !== '1') unset($facts['fee']);
$soft = !empty($onDark) ? 'text-white/75' : 'text-muted'; $idle = !empty($onDark) ? '!text-white' : ''; ?>
<div role="tablist" class="mb-6 inline-flex max-w-full gap-1 overflow-x-auto rounded-full p-1 <?= !empty($onDark) ? 'bg-white/10' : 'bg-tint' ?>">
  <?php foreach ($rules as $i => $r): ?><button type="button" role="tab" id="tab<?= $r['id'] ?>" aria-controls="rule<?= $r['id'] ?>" aria-selected="<?= $i ? 'false' : 'true' ?>" tabindex="<?= $i ? -1 : 0 ?>" class="chip ripple <?= $idle ?>"><?= e(tr($r, 'title')) ?></button><?php endforeach ?>
</div>
<?php foreach ($rules as $i => $r): ?>
<div role="tabpanel" id="rule<?= $r['id'] ?>" aria-labelledby="tab<?= $r['id'] ?>"<?= $i ? ' hidden' : '' ?>>
  <dl class="grid gap-x-10 gap-y-4 border-b pb-6 <?= count($facts) === 3 ? 'sm:grid-cols-3' : 'sm:grid-cols-2' ?> <?= !empty($onDark) ? 'border-white/20' : 'border-line' ?>">
    <?php foreach ($facts as $f => $label): ?>
    <div><dt class="<?= $soft ?>"><?= $label ?></dt><dd class="text-lg font-bold lg:text-xl"><?= e(tr($r, $f)) ?></dd></div>
    <?php endforeach ?>
  </dl>
  <div class="mt-6 grid gap-8 md:grid-cols-2">
    <div class="prose"><h3 class="mb-2 font-bold"><?= t('اہلیت و شرائط', 'Eligibility') ?></h3><?= tr($r, 'body') ?></div>
    <div class="prose"><h3 class="mb-2 font-bold"><?= t('ضروری کاغذات', 'Required documents') ?></h3><ul><?php foreach (array_filter(array_map('trim', explode("\n", tr($r, 'documents')))) as $d): ?><li><?= e($d) ?></li><?php endforeach ?></ul></div>
  </div>
</div>
<?php endforeach ?>
