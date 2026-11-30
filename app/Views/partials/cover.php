<?php
/**
 * Cover image, or a clean typographic cover when no image is uploaded.
 * @var string $theme violet|ink|lilac
 * @var string $big   large text (a result like "+26%", or a category)
 * @var string $small optional line under it
 */
$theme = $theme ?? 'violet';
$image = $image ?? null;
?>
<?php if ($image): ?>
  <img class="cover cover--img" src="<?= e($image) ?>" alt="" loading="lazy" decoding="async">
<?php else: ?>
  <span class="cover cover--<?= e($theme) ?>" aria-hidden="true">
    <span class="cover__big"><?= e($big ?? '') ?></span>
    <?php if (!empty($small)): ?><span class="cover__small"><?= e($small) ?></span><?php endif; ?>
  </span>
<?php endif; ?>
