<?php $rules = published('admission_rules'); $faqs = published('faqs'); $open = setting('admissions_open') === '1'; ?>
<?= page_head(setting('show_fees') === '1' ? t('داخلہ: اہلیت، کاغذات اور فیس', 'Admission: eligibility, documents and fees') : t('داخلہ: اہلیت اور کاغذات', 'Admission: eligibility and documents')) ?>
<div class="mx-auto max-w-6xl px-5">
  <?= notice_bar() ?>
  <div class="card p-5 lg:p-9"><?= view('site/_rules', ['rules' => $rules]) ?></div>
  <div class="mt-14 grid gap-12 lg:grid-cols-[1.35fr_1fr]">
    <section id="apply">
      <h2 class="title-lg mb-5"><?= t('آن لائن داخلہ فارم', 'Online admission form') ?></h2>
      <?php if ($open): ?>
      <form method="post" action="<?= url('admissions') ?>" class="grid gap-5 sm:grid-cols-2">
        <?= csrf_field() ?>
        <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <label class="field"><span><?= t('طالب علم کا نام', 'Student’s name') ?></span><input class="input" name="name" required maxlength="120"></label>
        <label class="field"><span><?= t('والد کا نام', 'Father’s name') ?></span><input class="input" name="father" required maxlength="120"></label>
        <label class="field"><span><?= t('تاریخِ پیدائش', 'Date of birth') ?></span><input class="input num" type="date" name="birth_date" max="<?= date('Y-m-d') ?>"></label>
        <label class="field"><span><?= t('شعبہ', 'Department') ?></span><select class="input" name="department" required><option value=""><?= t('انتخاب کریں', 'Choose') ?></option>
          <?php foreach ($rules as $r): ?><option value="<?= e($r['title_ur']) ?>"><?= e(tr($r, 'title')) ?></option><?php endforeach ?>
          <?php foreach (published('courses', "AND kind='short'") as $c): ?><option value="<?= e($c['title_ur']) ?>"><?= e(tr($c, 'title')) ?></option><?php endforeach ?></select></label>
        <label class="field"><span><?= t('سابقہ تعلیم', 'Previous education') ?></span><input class="input" name="education" maxlength="255"></label>
        <label class="field"><span><?= t('سرپرست کا فون نمبر', 'Guardian’s phone number') ?></span><input class="input num" dir="ltr" type="tel" name="phone" required maxlength="60" autocomplete="tel"></label>
        <label class="field sm:col-span-2"><span><?= t('پتہ', 'Address') ?></span><input class="input" name="address" maxlength="255"></label>
        <label class="field sm:col-span-2"><span><?= t('کوئی اور بات', 'Anything else') ?></span><textarea class="input" name="note" rows="3" maxlength="3000"></textarea></label>
        <button class="btn btn-primary sm:justify-self-start"><?= t('درخواست بھیجیں', 'Send application') ?></button>
      </form>
      <?php else: ?><p class="card p-6"><?= t('آن لائن داخلہ فارم فی الحال بند ہے۔ معلومات کے لیے فون کریں۔', 'The online form is closed at present. Please call for information.') ?></p><?php endif ?>
    </section>
    <?php if ($faqs): ?><section><h2 class="title-lg mb-3"><?= t('عام سوالات', 'Common questions') ?></h2>
      <?php foreach ($faqs as $f): ?><details class="faq border-b border-line"><summary class="flex items-center gap-4 py-3.5 font-semibold"><i class="nuqta"></i><?= e(tr($f, 'title')) ?></summary><div class="prose ps-6 pb-4 text-muted"><?= tr($f, 'body') ?></div></details><?php endforeach ?>
    </section><?php endif ?>
  </div>
</div>
