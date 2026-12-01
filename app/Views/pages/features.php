<?php /** @var array $page features_page content */ ?>
<section class="page-hero page-hero--center">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Features', null]]]) ?>
    <p class="eyebrow"><?= e($page['eyebrow']) ?></p>
    <h1 class="page-title page-title--wide"><?= e($page['title']) ?> <em><?= e($page['accent']) ?></em></h1>
    <p class="page-lead"><?= e($page['lead']) ?></p>
    <div class="page-hero__ctas">
      <a class="btn btn--primary" href="/pricing">See Pricing <?= icon('i-arrow') ?></a>
      <a class="btn btn--outline" href="#<?= e($page['items'][0]['id']) ?>">Explore Features</a>
    </div>
    <nav class="fjump" aria-label="Jump to a feature">
      <ul>
        <?php foreach ($page['items'] as $f): ?>
          <li><a href="#<?= e($f['id']) ?>"><?= e($f['eyebrow']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</section>

<?php
// Bundle builder and FBT need the full width; the other widgets sit beside their text.
$wideWidgets = ['bundle', 'fbt'];
foreach ($page['items'] as $i => $f):
    $wide = in_array($f['widget'], $wideWidgets, true);
    $row = $wide ? ' fpage__row--wide' : ($i % 2 ? ' is-rev' : '');
?>
<section class="section fpage<?= $i % 2 ? ' section--neutral' : '' ?>" id="<?= e($f['id']) ?>" aria-labelledby="<?= e($f['id']) ?>-title">
  <div class="wrap fpage__row<?= $row ?>">
    <div class="fpage__text<?= $wide ? ' fpage__text--wide' : '' ?> reveal">
      <p class="eyebrow"><?= e($f['eyebrow']) ?></p>
      <h2 class="sec-title" id="<?= e($f['id']) ?>-title"><?= e($f['title']) ?></h2>
      <dl class="fpage__card">
        <div><dt>What it is</dt><dd><?= e($f['what']) ?></dd></div>
        <div><dt>Why it helps</dt><dd><?= e($f['why']) ?></dd></div>
        <div><dt>Example</dt><dd><?= e($f['example']) ?></dd></div>
      </dl>
      <span class="plan-chip"><?= icon('i-tag') ?><?= e($f['plan']) ?></span>
    </div>
    <div class="demo-stage fpage__demo reveal">
      <p class="demo-tag"><span class="live-dot" aria-hidden="true"></span>Live demo</p>
      <?= view('partials/demo/' . $f['widget'], ['variant' => $f['widget'] === 'cart' ? 'card' : '']) ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?= view('sections/cta', ['cta' => $page['cta']]) ?>
<?= view('partials/demo/data') ?>
