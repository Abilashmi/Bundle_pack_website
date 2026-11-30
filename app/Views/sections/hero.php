<?php
$leadCount = word_count($hero['title_lead']);
$mainCount = word_count($hero['title_main']);
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow hero__eyebrow"><?= e($hero['eyebrow']) ?></p>
      <h1 class="hero__title" id="hero-title">
        <span class="hero__lead"><?= words($hero['title_lead']) ?></span>
        <span class="hero__big"><?= words($hero['title_main'], $leadCount) ?> <span class="w w--accent" style="--i:<?= $leadCount + $mainCount ?>"><span><em><?= e($hero['title_accent']) ?></em></span></span></span>
      </h1>
      <p class="hero__sub"><?= e($hero['subtitle']) ?></p>
      <div class="hero__ctas">
        <a class="btn btn--primary btn--lg" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e(setting('install_label')) ?> <?= icon('i-arrow') ?></a>
        <a class="btn btn--ghost btn--lg" href="<?= e(url($hero['secondary']['url'])) ?>"><?= e($hero['secondary']['label']) ?></a>
      </div>
    </div>

    <div class="hero__visual">
      <p class="demo-tag"><span class="live-dot" aria-hidden="true"></span>Live demo with sample products. Add items to unlock rewards.</p>
      <?= view('partials/demo/cart', ['variant' => 'compact']) ?>
    </div>
  </div>
</section>
