<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($items as $i => $p): ?>
  <a href="<?= url('blog/' . rawurlencode($p['slug'])) ?>" class="card reveal flex flex-col overflow-hidden" style="--i:<?= $i % 3 ?>">
    <?= cover($p) ?>
    <span class="flex flex-1 flex-col p-5">
      <span class="text-sm text-muted"><?= e(implode(t('، ', ', '), array_filter([tr($p, 'category'), fdate($p['published_at'])]))) ?></span>
      <strong class="mt-1 text-lg <?= lang() === 'en' ? 'leading-snug' : '' ?>"><?= e(tr($p, 'title')) ?></strong>
      <span class="mt-2 text-[.95em] text-muted"><?= e(excerpt(tr($p, 'excerpt') ?: tr($p, 'body'), 120)) ?></span>
    </span>
  </a>
  <?php endforeach ?>
</div>
