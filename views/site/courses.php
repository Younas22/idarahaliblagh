<?= page_head($title, t('ہر کورس کی مدت اور کلاسوں کا انداز ایک نظر میں۔', 'The length and format of every course at a glance.')) ?>
<div class="mx-auto max-w-6xl px-5"><?= view('site/_courses', ['items' => $items]) ?>
<a class="btn btn-primary mt-10" href="<?= url('admissions') ?>"><?= t('داخلہ لیں', 'Apply for admission') ?></a></div>
