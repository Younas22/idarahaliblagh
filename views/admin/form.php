<?php if ($error): ?><p role="alert" class="toast bg-bronze"><?= e($error) ?></p><?php endif ?>
<form method="post" action="/admin/<?= $key ?>/<?= $new ? 'new' : $item['id'] ?>" class="panel" data-dirty>
  <?= csrf_field() . field_sets($m['fields'], $item, !$save) ?>
  <div class="savebar">
    <label class="a-switch me-auto"><input type="hidden" name="status" value="draft"><input type="checkbox" name="status" value="published"<?= $item['status'] === 'published' ? ' checked' : '' ?>><i></i><span><?= t('ویب سائٹ پر شائع', 'Published on the website') ?></span></label>
    <a class="btn-a tonal" href="/admin/<?= $key ?>"><?= t('واپس', 'Back') ?></a>
    <?php if ($save): ?><button class="btn-a"><?= t('محفوظ کریں', 'Save') ?></button><?php endif ?>
  </div>
</form>
