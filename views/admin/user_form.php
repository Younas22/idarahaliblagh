<?php if ($error): ?><p role="alert" class="toast bg-bronze"><?= e($error) ?></p><?php endif ?>
<form method="post" action="/admin/users/<?= $new ? 'new' : $u['id'] ?>" class="panel" data-dirty><?= csrf_field() ?>
<div class="a-grid">
  <label class="a-field"><span><?= t('نام', 'Name') ?></span><input class="a-input" name="name" required value="<?= e($u['name']) ?>"></label>
  <label class="a-field"><span><?= t('ای میل', 'Email') ?></span><input class="a-input" type="email" name="email" dir="ltr" lang="en" required value="<?= e($u['email']) ?>"></label>
  <label class="a-field"><span><?= $new ? t('پاس ورڈ', 'Password') : t('نیا پاس ورڈ (خالی ہو تو پرانا رہے گا)', 'New password (leave empty to keep)') ?></span><span class="pass"><input class="a-input" type="password" name="password" dir="ltr" lang="en" minlength="10" autocomplete="new-password"<?= $new ? ' required' : '' ?>><?= eye_button() ?></span></label>
  <label class="a-field"><span><?= t('قسم', 'Type') ?></span><select class="a-input" name="type" data-usertype><option value="manager"<?= $u['type'] === 'manager' ? ' selected' : '' ?>><?= t('مینیجر', 'Manager') ?></option><option value="admin"<?= $u['type'] === 'admin' ? ' selected' : '' ?>><?= t('ایڈمن (مکمل اختیار)', 'Admin (full access)') ?></option></select></label>
  <label class="a-field" data-role<?= $u['type'] === 'admin' ? ' hidden' : '' ?>><span><?= t('مینیجر کا کردار', 'Manager’s role') ?></span><select class="a-input" name="role_id"><option value=""><?= t('انتخاب کریں', 'Choose') ?></option><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"<?= (int) $u['role_id'] === $r['id'] ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach ?></select></label>
  <label class="a-switch"><input type="checkbox" name="active" value="1"<?= $u['active'] ? ' checked' : '' ?>><i></i><span><?= t('اکاؤنٹ فعال', 'Account is active') ?></span></label>
</div>
<div class="savebar"><a class="btn-a tonal ms-auto" href="/admin/users"><?= t('واپس', 'Back') ?></a><button class="btn-a"><?= t('محفوظ کریں', 'Save') ?></button></div></form>
