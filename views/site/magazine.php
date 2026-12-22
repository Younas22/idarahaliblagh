<?= page_head($title, t('ادارے کا رسالہ، تحقیقی اور تعلیمی مضامین کے ساتھ۔', 'The journal of the Idarah, with research and educational articles.')) ?>
<div class="mx-auto max-w-6xl px-5">
<?php if ($items): ?>
  <div class="grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3 lg:grid-cols-4">
    <?php foreach ($items as $i => $m): ?><a href="<?= url('magazine/' . rawurlencode($m['slug'])) ?>" class="reveal block" style="--i:<?= $i % 4 ?>"><?= view('site/_issue', ['issue' => $m]) ?><strong class="mt-4 block text-lg"><?= e(tr($m, 'title')) ?></strong><span class="text-muted"><?= e(tr($m, 'issue')) ?></span></a><?php endforeach ?>
  </div>
<?php else: ?>
  <div class="grid items-center gap-10 md:grid-cols-[auto_1fr] lg:gap-16"><div class="enter mx-auto w-56 lg:w-72"><?= view('site/_issue', ['issue' => null]) ?></div>
  <div><p class="text-lg"><?= t('عرفان کے شمارے جلد یہاں پڑھنے اور ڈاؤن لوڈ کرنے کے لیے دستیاب ہوں گے۔', 'Issues of Irfan will soon be available here to read and download.') ?></p><a class="btn btn-primary mt-6" href="<?= url('blog') ?>"><?= t('مضامین پڑھیں', 'Read articles') ?></a></div></div>
<?php endif ?>
</div>
