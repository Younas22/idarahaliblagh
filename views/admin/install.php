<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Set up Idarah Al-Iblagh</title>
<link rel="icon" href="/assets/img/favicon.svg"><script src="/assets/js/theme.js"></script><link rel="stylesheet" href="/assets/css/tailwind.css"><link rel="stylesheet" href="/assets/css/admin.css"></head>
<body><div class="gate">
<form method="post" class="panel w-full max-w-lg !p-8">
  <span class="mx-auto mb-2 block w-24 text-accent"><?= svg('mark') ?></span>
  <h1 class="text-center text-xl font-bold">Set up the website</h1>
  <p class="mt-1 mb-5 text-center text-muted">Fill this once. Both passwords stay on your own server.</p>
  <?php foreach ($errors as $x): ?><p role="alert" class="mb-3 rounded-xl bg-bronze px-4 py-2 text-white"><?= e($x) ?></p><?php endforeach ?>
  <?= csrf_field() ?>
  <h2 class="mb-2 font-bold text-primary">Database</h2>
  <div class="grid gap-4">
    <label class="a-field"><span>Database name</span><input class="a-input" name="db_name" required value="<?= e($in('db_name')) ?>"></label>
    <label class="a-field"><span>Database username</span><input class="a-input" name="db_user" required value="<?= e($in('db_user')) ?>"></label>
    <label class="a-field"><span>Database password</span><input class="a-input" type="password" name="db_pass" required autocomplete="off"></label>
  </div>
  <h2 class="mt-6 mb-2 font-bold text-primary">Your admin account</h2>
  <div class="grid gap-4">
    <label class="a-field"><span>Name</span><input class="a-input" name="name" required value="<?= e($in('name')) ?>"></label>
    <label class="a-field"><span>Email</span><input class="a-input" type="email" name="email" required value="<?= e($in('email')) ?>"></label>
    <label class="a-field"><span>New password (10 characters or more)</span><input class="a-input" type="password" name="password" required minlength="10" autocomplete="new-password"></label>
  </div>
  <button class="btn-a mt-6 w-full">Finish setup</button>
</form></div></body></html>
