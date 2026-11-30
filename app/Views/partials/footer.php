<?php
$product = App\Content::nav('footer_product');
$legal = App\Content::nav('footer_legal');
$cases = App\Content::caseStudies();
$social = (array) setting('social', []);
$socialNames = ['x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'instagram' => 'Instagram'];
$isLocal = config('env') === 'local';
$news = setting('newsletter');
?>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <a class="footer-logo" href="/" aria-label="BRIX AI home">
        <img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="Brix" width="104" height="30" loading="lazy">
      </a>
      <p class="footer-tagline"><?= e(setting('tagline')) ?></p>
      <a class="footer-badge" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?> aria-label="Get BRIX AI on the Shopify App Store">
        <img src="<?= e(asset('img/badge-shopify-app-store-dark.svg')) ?>" alt="Available on the Shopify App Store" width="166" height="44" loading="lazy">
      </a>
      <ul class="footer-social" aria-label="BRIX on social media">
        <?php foreach ($socialNames as $key => $name):
            $href = trim((string) ($social[$key] ?? ''));
            if ($href !== ''): ?>
          <li><a href="<?= e($href) ?>" target="_blank" rel="noopener me" aria-label="<?= e($name) ?>"><?= icon('s-' . $key) ?></a></li>
          <?php elseif ($isLocal): ?>
          <li><span class="is-unset" title="Add the <?= e($name) ?> link in settings. Hidden on the live site until then."><?= icon('s-' . $key) ?><span class="sr-only"><?= e($name) ?> link not set</span></span></li>
          <?php endif;
        endforeach; ?>
      </ul>
    </div>

    <nav class="footer-col" aria-label="Product">
      <p class="footer-h">Product</p>
      <ul>
        <?php foreach ($product as $l): ?>
          <li><a href="<?= e(url($l['url'])) ?>"><?= e($l['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <nav class="footer-col footer-col--cases" aria-label="Case studies">
      <p class="footer-h">Case studies</p>
      <ul>
        <li><a href="/case-studies">All case studies</a></li>
        <?php foreach ($cases as $c): ?>
          <li><a href="/case-studies/<?= e($c['slug']) ?>" title="<?= e($c['title']) ?>"><?= e($c['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="footer-news">
      <p class="footer-h"><?= e($news['title']) ?></p>
      <p class="footer-news-text"><?= e($news['text']) ?></p>
      <form class="news-form" action="/newsletter" method="post" data-newsletter>
        <label class="sr-only" for="news-email">Email address</label>
        <input id="news-email" type="email" name="email" placeholder="you@store.com" autocomplete="email" required maxlength="190">
        <button class="btn btn--primary" type="submit">Subscribe</button>
      </form>
      <p class="footer-fine" data-newsletter-msg aria-live="polite"><?= e($news['fine']) ?></p>
    </div>
  </div>

  <div class="wrap footer-base">
    <span><?= e(setting('copyright')) ?></span>
    <nav aria-label="Company">
      <ul class="footer-legal">
        <?php foreach ($legal as $l): ?>
          <li><a href="<?= e(url($l['url'])) ?>"><?= e($l['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</footer>
