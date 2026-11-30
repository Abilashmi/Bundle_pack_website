<?php
$base = $meta['path'];
$share = urlencode($url);
$shareText = urlencode($post['title']);
?>
<article class="article">
  <header class="article-hero">
    <div class="wrap wrap--narrow">
      <?= view('partials/crumbs', ['items' => [['Home', '/'], [$meta['label'], $base], [$post['category'], $base . '/category/' . App\Content::slug($post['category'])]]]) ?>
      <?php if ($post['status'] !== 'published'): ?><p class="draft-banner">Draft · visible only because SHOW_DRAFTS is on</p><?php endif; ?>
      <p class="tags"><a class="tag" href="<?= e($base . '/category/' . App\Content::slug($post['category'])) ?>"><?= e($post['category']) ?></a><span class="tag tag--soft"><?= e($meta['singular']) ?></span></p>
      <h1 class="article-title"><?= e($post['title']) ?></h1>
      <p class="article-lead"><?= e($post['excerpt']) ?></p>
      <div class="byline">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e($post['author']['initials']) ?></span>
        <span><b><?= e($post['author']['name']) ?></b><small><time datetime="<?= e(date('Y-m-d', strtotime($post['published_at']))) ?>"><?= e(fmt_date($post['published_at'])) ?></time> · <?= reading_time($post['body']) ?> min read</small></span>
      </div>
    </div>
    <?php if ($post['cover']): ?>
      <div class="wrap wrap--mid article-cover">
        <?= view('partials/cover', ['image' => $post['cover']]) ?>
      </div>
    <?php endif; ?>
  </header>

  <div class="wrap article-layout">
    <aside class="article-share" aria-label="Share this <?= e(strtolower($meta['singular'])) ?>">
      <?= view('partials/share', ['share' => $share, 'text' => $shareText, 'url' => $url]) ?>
    </aside>
    <div class="prose article-body">
      <?= $post['body'] /* CMS HTML, sanitized when saved */ ?>
    </div>
  </div>

  <footer class="wrap wrap--narrow article-foot">
    <?php if ($post['tags']): ?>
      <ul class="article-tags" aria-label="Tags">
        <?php foreach ($post['tags'] as $t): ?><li><a class="chip" href="<?= e($base . '/tag/' . App\Content::slug($t)) ?>">#<?= e($t) ?></a></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <div class="article-cta">
      <div><b>Try it in your store</b><span>Start free with Cart Upsell and Frequently Bought Together.</span></div>
      <a class="btn btn--primary" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e(setting('install_label')) ?></a>
    </div>
  </footer>
</article>

<?php if ($related): ?>
  <section class="section section--neutral" aria-labelledby="related-title">
    <div class="wrap">
      <header class="sec-head sec-head--row">
        <div><p class="eyebrow">Keep reading</p><h2 class="sec-title" id="related-title">Related reading</h2></div>
        <a class="link-arrow" href="<?= e($base) ?>">All <?= e(strtolower($meta['label'])) ?> <?= icon('i-arrow') ?></a>
      </header>
      <div class="posts-grid">
        <?php foreach ($related as $p): ?><?= view('partials/post-card', ['p' => $p, 'showType' => true]) ?><?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
