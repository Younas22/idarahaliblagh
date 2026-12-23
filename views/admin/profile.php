<form method="post" action="/admin/profile" class="panel max-w-xl"><?= csrf_field() ?><div class="grid gap-4">
<label class="a-field"><span><?= t('نام', 'Name') ?></span><input class="a-input" name="name" required value="<?= e($u['name']) ?>"></label>
<label class="a-field"><span><?= t('موجودہ پاس ورڈ', 'Current password') ?></span><span class="pass"><input class="a-input" type="password" name="password" dir="ltr" lang="en" autocomplete="current-password"><?= eye_button() ?></span></label>
<label class="a-field"><span><?= t('نیا پاس ورڈ (تبدیل کرنا ہو تو)', 'New password (only to change it)') ?></span><span class="pass"><input class="a-input" type="password" name="new_password" dir="ltr" lang="en" minlength="10" autocomplete="new-password"><?= eye_button() ?></span></label>
</div><button class="btn-a mt-5"><?= t('محفوظ کریں', 'Save') ?></button></form>
