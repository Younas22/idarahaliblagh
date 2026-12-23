<div class="gate">
  <form method="post" action="/admin/login" class="panel w-full max-w-md !p-8">
    <span class="mx-auto mb-2 block w-24 text-accent"><?= svg('mark') ?></span>
    <h1 class="mb-5 text-center text-xl font-bold"><?= t('انتظامیہ لاگ اِن', 'Admin sign in') ?></h1>
    <?php if ($f = flash()): ?><p role="alert" class="mb-4 rounded-xl bg-bronze px-4 py-2 text-white"><?= e($f['msg']) ?></p><?php endif ?>
    <?= csrf_field() ?>
    <label class="a-field"><span><?= t('ای میل', 'Email') ?></span><input class="a-input" type="email" name="email" dir="ltr" lang="en" required autocomplete="username"></label>
    <label class="a-field mt-4"><span><?= t('پاس ورڈ', 'Password') ?></span><span class="pass"><input class="a-input" type="password" name="password" dir="ltr" lang="en" required autocomplete="current-password"><?= eye_button() ?></span></label>
    <button class="btn-a mt-6 w-full"><?= t('داخل ہوں', 'Sign in') ?></button>
  </form>
</div>
