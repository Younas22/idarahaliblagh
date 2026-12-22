<form method="post" action="/admin/roles/<?= $new ? 'new' : $r['id'] ?>" class="panel" data-dirty><?= csrf_field() ?>
<label class="a-field max-w-md"><span><?= t('کردار کا نام', 'Role name') ?></span><input class="a-input" name="name" required maxlength="120" value="<?= e($r['name']) ?>" dir="auto"></label>
<div class="mt-5 overflow-x-auto"><table class="perm"><thead><tr><th><?= t('حصہ', 'Section') ?></th><?php foreach (ACTIONS as [$au, $ae]): ?><th><?= t($au, $ae) ?></th><?php endforeach ?></tr></thead><tbody>
<?php foreach (permission_map() as $mod => $acts): $label = t(...module_label($mod)); ?><tr><th scope="row"><?= e($label) ?></th><?php foreach (ACTIONS as $a => [$au, $ae]): ?><td><?php if (in_array($a, $acts, true)): ?><input type="checkbox" name="perm[<?= $mod ?>][]" value="<?= $a ?>" aria-label="<?= e($label) . ' ' . t($au, $ae) ?>"<?= in_array($a, $perm[$mod] ?? [], true) ? ' checked' : '' ?>><?php endif ?></td><?php endforeach ?></tr><?php endforeach ?>
</tbody></table></div>
<div class="savebar"><a class="btn-a tonal ms-auto" href="/admin/roles"><?= t('واپس', 'Back') ?></a><button class="btn-a"><?= t('محفوظ کریں', 'Save') ?></button></div></form>
