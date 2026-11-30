<section class="section insights" aria-labelledby="insights-title">
  <div class="wrap">
    <header class="sec-head sec-head--row reveal">
      <div>
        <p class="eyebrow">Insights</p>
        <h2 class="sec-title" id="insights-title">Ideas for bigger orders</h2>
      </div>
      <a class="link-arrow" href="/blog">Read the blog <?= icon('i-arrow') ?></a>
    </header>
    <div class="insights__grid">
      <?php foreach ($posts as $i => $p): ?>
        <?= view('partials/post-card', ['p' => $p, 'showType' => true]) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
