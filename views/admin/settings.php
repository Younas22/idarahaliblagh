<form method="post" action="/admin/settings" class="grid gap-5" data-dirty>
  <?= csrf_field() ?>
  <?php foreach (setting_groups() as [$gu, $ge, $fields]): ?><section class="panel"><h2 class="mb-3 text-lg font-bold text-primary"><?= t($gu, $ge) ?></h2><?= field_sets($fields, settings()) ?></section><?php endforeach ?>
  <div class="savebar panel !mt-0"><button class="btn-a ms-auto"><?= t('ترتیبات محفوظ کریں', 'Save settings') ?></button></div>
</form>
