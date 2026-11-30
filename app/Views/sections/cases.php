<section class="section cases" id="case-studies" aria-labelledby="cases-title">
  <div class="wrap">
    <header class="sec-head sec-head--row reveal">
      <div>
        <p class="eyebrow">Case studies</p>
        <h2 class="sec-title" id="cases-title">How Shopify brands grew with BRIX</h2>
      </div>
      <a class="link-arrow" href="/case-studies">All case studies <?= icon('i-arrow') ?></a>
    </header>
    <div class="cases__grid">
      <?php foreach ($cases as $i => $c): ?>
        <?= view('partials/case-card', ['c' => $c]) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
