<?= page_head($title, trs('features')) ?>
<div class="mx-auto grid max-w-6xl gap-6 px-5 md:grid-cols-2">
  <?php foreach ($items as $i => $d): ?>
  <a href="<?= url('departments/' . rawurlencode($d['slug'])) ?>" class="card reveal grid grid-cols-[8rem_1fr] overflow-hidden" style="--i:<?= $i % 2 ?>"><?= cover($d, 'h-full min-h-44') ?><span class="p-5"><strong class="text-xl"><?= e(tr($d, 'title')) ?></strong><span class="mt-1 block text-muted"><?= e(tr($d, 'excerpt')) ?></span></span></a>
  <?php endforeach ?>
</div>
