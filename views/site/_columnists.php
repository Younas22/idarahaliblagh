<div class="writers">
  <?php foreach ($items as $i => $w): ?>
  <a href="<?= url('columnists/' . rawurlencode($w['slug'])) ?>" class="writer reveal" style="--i:<?= $i % 5 ?>">
    <?= writer_photo($w) ?>
    <strong class="mt-4 text-xl"><?= e(tr($w, 'title')) ?></strong>
    <span class="text-accent"><?= e(tr($w, 'role')) ?></span>
    <span class="mt-2 text-[.92em] text-muted"><?= e(excerpt(tr($w, 'body'), 90)) ?></span>
  </a>
  <?php endforeach ?>
</div>
