<?php $size = $size ?? ''; ?>
<article class="case-card<?= $size ? ' case-card--' . e($size) : '' ?> reveal">
  <a class="case-card__link" href="/case-studies/<?= e($c['slug']) ?>">
    <span class="case-card__art">
      <?= view('partials/cover', ['theme' => $c['theme'], 'big' => $c['headline']['value'], 'small' => $c['headline']['label']]) ?>
      <?php if (($c['status'] ?? '') !== 'published'): ?><span class="draft-flag">Draft</span><?php endif; ?>
    </span>
    <span class="case-card__body">
      <span class="tags"><span class="tag"><?= e($c['industry']) ?></span><span class="tag tag--soft"><?= e($c['feature']) ?></span></span>
      <h3 class="case-card__title"><?= e($c['title']) ?></h3>
      <?php if ($size === 'lg'): ?><p class="case-card__sum"><?= e($c['summary']) ?></p><?php endif; ?>
      <span class="case-card__more">Read case study <?= icon('i-arrow') ?></span>
    </span>
  </a>
</article>
