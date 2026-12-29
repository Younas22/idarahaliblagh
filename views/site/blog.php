<?= page_head($title, $adab ? t('ادبی تحریریں اور تراجم۔', 'Literary writing and translations.') : t('ادارے کی علمی و اصلاحی تحریریں اور خبریں۔', 'Writing and news from the Idarah.')) ?>
<div class="mx-auto max-w-6xl px-5">
  <?= $items ? view('site/_posts', ['items' => $items]) : empty_state('pen', t('ابھی کوئی مضمون شائع نہیں ہوا۔', 'No articles have been published yet.')) ?>
  <?php if ($n > 1 || $more): ?><nav class="mt-10 flex justify-center gap-3">
    <?php if ($n > 1): ?><a class="btn btn-tonal" href="<?= url(($adab ? 'adab' : 'blog') . '?p=' . ($n - 1)) ?>"><?= t('نئے مضامین', 'Newer') ?></a><?php endif ?>
    <?php if ($more): ?><a class="btn btn-tonal" href="<?= url(($adab ? 'adab' : 'blog') . '?p=' . ($n + 1)) ?>"><?= t('پرانے مضامین', 'Older') ?></a><?php endif ?>
  </nav><?php endif ?>
</div>
