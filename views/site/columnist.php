<?= page_head($title, tr($item, 'role'), back_link('columnists', t('تمام کالم نگار', 'All columnists'))) ?>
<article class="mx-auto grid max-w-5xl gap-8 px-5 md:grid-cols-[16rem_1fr] md:gap-14">
  <div class="writer-side enter"><?= writer_photo($item) ?></div>
  <div><h2 class="sub"><?= t('تعارف', 'About') ?></h2><div class="prose enter mt-5 text-lg" style="--i:1"><?= tr($item, 'body') ?></div></div>
</article>
<?php if ($posts): ?><section class="mx-auto max-w-6xl px-5 pt-16"><?= heading(t('ان کے مضامین', 'Their articles')) . view('site/_posts', ['items' => $posts]) ?></section><?php endif ?>
