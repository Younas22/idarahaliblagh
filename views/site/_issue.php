<div class="issue">
<?php if (!empty($issue['cover'])): ?><img src="<?= e($issue['cover']) ?>" alt="" class="size-full object-cover" loading="lazy">
<?php else: ?>
  <span class="absolute -bottom-[6%] start-[14%] w-[95%] text-white/10"><?= svg('mark') ?></span>
  <span class="relative flex h-full flex-col items-center p-6 pt-10 text-center">
    <span class="font-urdu text-5xl leading-[2.1] font-bold text-[#e9bd8b] lg:text-6xl lg:leading-[2.1]" lang="ur">عرفان</span>
    <span class="mt-1"><?= $issue ? e(tr($issue, 'issue')) : t('سہ ماہی علمی رسالہ', 'Quarterly journal') ?></span>
    <span class="mt-auto w-28"><?= svg('calligraphy') ?></span>
  </span>
<?php endif ?>
</div>
