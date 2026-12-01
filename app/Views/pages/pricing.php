<?php
$page = $pricing['page'];
$which = $pricing['which'];
$plansByKey = array_column($pricing['plans'], null, 'key');
?>
<section class="page-hero page-hero--center">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Pricing', null]]]) ?>
    <p class="eyebrow"><?= e($pricing['eyebrow']) ?></p>
    <h1 class="page-title"><?= e($page['title']) ?> <em><?= e($page['accent']) ?></em></h1>
    <p class="page-lead"><?= e($page['lead']) ?></p>
    <div class="page-hero__ctas">
      <a class="btn btn--primary" href="#plans">View Plans</a>
      <a class="btn btn--outline" href="/features">See Features <?= icon('i-arrow') ?></a>
    </div>
  </div>
</section>

<section class="section section--tight section--neutral pricing" id="plans" aria-label="Plans">
  <div class="wrap">
    <?= view('partials/plans', ['plans' => $pricing['plans']]) ?>
  </div>
</section>

<section class="section compare" aria-labelledby="compare-title">
  <div class="wrap">
    <header class="sec-head sec-head--center reveal">
      <p class="eyebrow">Compare</p>
      <h2 class="sec-title" id="compare-title">Compare BRIX AI Plans</h2>
    </header>
    <div class="table-wrap compare__wrap">
      <table class="compare__table">
        <thead>
          <tr>
            <th scope="col">Feature</th>
            <?php foreach ($pricing['plans'] as $p): ?>
              <th scope="col" class="<?= $p['popular'] ? 'is-popular' : '' ?>"><?= e($p['name']) ?><?php if ($p['popular']): ?><small><?= e($p['badge']) ?></small><?php endif; ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pricing['compare'] as $row): ?>
            <tr>
              <th scope="row"><?= e($row['label']) ?></th>
              <?php foreach ($row['values'] as $i => $v): ?>
                <td class="<?= $pricing['plans'][$i]['popular'] ? 'is-popular' : '' ?>">
                  <?php if ($v === true): ?><?= icon('i-check', 'ic ic-yes') ?><span class="sr-only">Included</span>
                  <?php elseif ($v === false): ?><?= icon('i-minus', 'ic ic-no') ?><span class="sr-only">Not included</span>
                  <?php else: ?><?= e($v) ?><?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section section--neutral which" aria-labelledby="which-title">
  <div class="wrap">
    <header class="sec-head sec-head--center reveal">
      <p class="eyebrow"><?= e($which['eyebrow']) ?></p>
      <h2 class="sec-title" id="which-title"><?= e($which['title']) ?></h2>
    </header>
    <div class="which__grid">
      <?php foreach ($which['items'] as $w): $p = $plansByKey[$w['plan']]; ?>
        <article class="which__card<?= $p['popular'] ? ' is-popular' : '' ?> reveal">
          <span class="plan-chip"><?= e($p['name']) ?> · <?= e(money($p['month'])) ?>/month</span>
          <h3 class="which__title"><?= e($w['title']) ?></h3>
          <p><?= e($w['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= view('sections/faq', ['faqs' => $faqs, 'title' => 'Common Questions']) ?>
<?= view('sections/cta', ['cta' => $pricing['cta']]) ?>
