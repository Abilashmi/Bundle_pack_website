<?php /** @var array<int, array{0:string,1:?string}> $items label, path (null = current page) */ ?>
<nav class="crumbs" aria-label="Breadcrumb">
  <ol>
    <?php foreach ($items as [$label, $path]): ?>
      <li><?php if ($path): ?><a href="<?= e($path) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?></li>
    <?php endforeach; ?>
  </ol>
</nav>
