<?php
$text = static function (array $f, string $tag = 'h3'): string {
    return '<span class="plan-chip">' . icon('i-tag') . e($f['plan']) . '</span>'
        . "<$tag class=\"feat__title\">" . e($f['title']) . "</$tag>"
        . '<dl class="feat__dl"><div><dt>What it is</dt><dd>' . e($f['what']) . '</dd></div>'
        . '<div><dt>Why it helps</dt><dd>' . e($f['why']) . '</dd></div></dl>';
};
// The cart in a feature row uses the shorter "card" layout; other widgets have one size.
$stage = static fn(array $f): string =>
    '<div class="demo-stage">'
    . '<p class="demo-tag"><span class="live-dot" aria-hidden="true"></span>Live demo</p>'
    . view('partials/demo/' . $f['widget'], ['variant' => $f['widget'] === 'cart' ? 'card' : ''])
    . '</div>';
$split = 0;
?>
<section class="section section--lilac features" id="features" aria-labelledby="features-title">
  <div class="wrap">
    <header class="sec-head sec-head--split reveal">
      <div>
        <p class="eyebrow"><?= e($intro['eyebrow']) ?></p>
        <h2 class="sec-title" id="features-title"><?= e($intro['title']) ?></h2>
      </div>
      <div class="features__intro">
        <p class="sec-lead"><?= e($intro['lead']) ?></p>
        <p class="game-note"><?= icon('i-gift') ?><span><b>Every widget below works.</b> Add items and watch the demo cart unlock free shipping, a free gift and 10% off.</span></p>
      </div>
    </header>

    <div class="feats">
      <?php foreach ($features as $f): ?>
        <?php if ($f['layout'] === 'card'): ?>
          <?php /* Text beside the widget, alternating sides. */ ?>
          <article class="feat feat--split<?= $split++ % 2 ? ' is-rev' : '' ?> reveal" id="feature-<?= e($f['key']) ?>">
            <div class="feat__text feat__text--split"><?= $text($f) ?></div>
            <?= $stage($f) ?>
          </article>
        <?php elseif ($f['layout'] === 'wide'): ?>
          <article class="feat feat--wide reveal" id="feature-<?= e($f['key']) ?>">
            <div class="feat__text feat__text--row"><?= $text($f) ?></div>
            <?= $stage($f) ?>
          </article>
        <?php else: ?>
          <article class="feat feat--ai reveal" id="<?= $f['key'] === 'ai' ? 'ai' : 'feature-' . e($f['key']) ?>">
            <div class="feat__text"><?= $text($f) ?></div>
            <?= view('partials/demo/' . $f['widget']) ?>
          </article>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
