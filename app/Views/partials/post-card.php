<?php
$types = App\Content::postTypes();
$base = $types[$p['type']]['path'];
$size = $size ?? '';
$href = $base . '/' . $p['slug'];
?>
<article class="post-card<?= $size ? ' post-card--' . e($size) : '' ?> reveal">
  <a class="post-card__art" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
    <?= view('partials/cover', ['theme' => $p['cover_theme'], 'big' => $p['category'], 'small' => $types[$p['type']]['singular'], 'image' => $p['cover']]) ?>
    <?php if ($p['status'] !== 'published'): ?><span class="draft-flag">Draft</span><?php endif; ?>
  </a>
  <div class="post-card__body">
    <p class="post-card__meta">
      <a class="tag" href="<?= e($base . '/category/' . App\Content::slug($p['category'])) ?>"><?= e($p['category']) ?></a>
      <?php if (!empty($showType)): ?><span class="tag tag--soft"><?= e($types[$p['type']]['singular']) ?></span><?php endif; ?>
      <span class="post-card__time"><?= icon('i-clock') ?><?= reading_time($p['body']) ?> min read</span>
    </p>
    <h3 class="post-card__title"><a href="<?= e($href) ?>"><?= e($p['title']) ?></a></h3>
    <?php if ($size !== 'sm'): ?><p class="post-card__excerpt"><?= e($p['excerpt']) ?></p><?php endif; ?>
    <p class="post-card__by"><span class="avatar" aria-hidden="true"><?= e($p['author']['initials']) ?></span><?= e($p['author']['name']) ?> · <?= e(fmt_date($p['published_at'])) ?></p>
  </div>
</article>
