<section class="page-hero">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Resources', null], ['How to use', null]]]) ?>
    <p class="eyebrow">How to use</p>
    <h1 class="page-title">From install to a live offer in three steps</h1>
    <p class="page-lead">BRIX AI works inside your Shopify store. Here is the whole path, from adding the app to showing your first offer to shoppers.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap">
    <ol class="steps steps--page">
      <?php foreach ($how['steps'] as $i => $s): ?>
        <li class="step reveal">
          <span class="step__num"><?= $i + 1 ?></span>
          <h2 class="step__title"><?= e($s['title']) ?></h2>
          <p class="step__text"><?= e($s['text']) ?></p>
          <?php if ($i === 0): ?>
            <a class="link-arrow" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e(setting('install_label')) ?> <?= icon('i-arrow') ?></a>
          <?php elseif ($i === 1): ?>
            <a class="link-arrow" href="/#features">See what you can offer <?= icon('i-arrow') ?></a>
          <?php else: ?>
            <a class="link-arrow" href="/pricing">Check what your plan includes <?= icon('i-arrow') ?></a>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section section--lilac" aria-labelledby="looks-title">
  <div class="wrap try-band reveal">
    <div>
      <p class="eyebrow">Step 3, live</p>
      <h2 class="sec-title" id="looks-title">See what shoppers see</h2>
      <p class="sec-lead">Try the bundle builder, packs, Frequently Bought Together, cart upsell and AI offers in a working demo store.</p>
    </div>
    <a class="btn btn--primary btn--lg" href="/#features">Try the live demo <?= icon('i-arrow') ?></a>
  </div>
</section>

<section class="section section--neutral" aria-labelledby="tut-title">
  <div class="wrap">
    <header class="sec-head sec-head--row reveal">
      <div>
        <p class="eyebrow">Tutorials</p>
        <h2 class="sec-title" id="tut-title">Step-by-step tutorials</h2>
      </div>
      <?php if ($tutorials): ?><a class="link-arrow" href="/tutorials">All tutorials <?= icon('i-arrow') ?></a><?php endif; ?>
    </header>
    <?php if ($tutorials): ?>
      <div class="posts-grid">
        <?php foreach (array_slice($tutorials, 0, 3) as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty reveal">
        <span class="empty__ic" aria-hidden="true"><?= icon('i-play') ?></span>
        <div>
          <h3>Tutorials are on the way</h3>
          <p>Until they are published, the guides below and our team can help you set up your first offer.</p>
          <a class="link-arrow" href="/contact">Ask us a question <?= icon('i-arrow') ?></a>
        </div>
      </div>
    <?php endif; ?>
    <?php if ($guides): ?>
      <h3 class="sub-title">Guides</h3>
      <div class="posts-grid posts-grid--2">
        <?php foreach ($guides as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= view('sections/cta', ['cta' => $cta]) ?>
