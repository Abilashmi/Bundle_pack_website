<section class="page-hero">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Case studies', null]]]) ?>
    <p class="eyebrow">Case studies</p>
    <h1 class="page-title">How Shopify brands grew with BRIX</h1>
    <p class="page-lead">Real stores, the problem they had, what they changed and what happened next.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap">
    <?php if (count($industries) > 1): ?>
      <nav class="chips" aria-label="Filter by industry">
        <a class="chip<?= !$active ? ' is-active' : '' ?>" href="/case-studies"<?= !$active ? ' aria-current="page"' : '' ?>>All</a>
        <?php foreach ($industries as $slug => $label): ?>
          <a class="chip<?= $active === $slug ? ' is-active' : '' ?>" href="/case-studies?industry=<?= e($slug) ?>"<?= $active === $slug ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php if ($cases): ?>
      <div class="cases__grid cases__grid--page">
        <?php foreach ($cases as $i => $c): ?>
          <?= view('partials/case-card', ['c' => $c]) ?>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <span class="empty__ic" aria-hidden="true"><?= icon('i-chart') ?></span>
        <div><h3>No case studies here yet</h3><p>Check back soon, or see <a href="/case-studies">all case studies</a>.</p></div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= view('sections/cta', ['cta' => $cta]) ?>
