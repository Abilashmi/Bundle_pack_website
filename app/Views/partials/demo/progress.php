<?php
/**
 * Progress bar widget (/features): the cart's rewards bar on its own, with quick adds.
 * It reads and changes the same shared demo cart as every other widget on the page.
 */
$d = App\Content::get('demo');
$adds = array_map([App\Content::class, 'demoProduct'], $d['progress']['add']);
$sub = array_sum(array_map(static fn($h) => $d['products'][$h]['price'], $d['cart']['start']));
?>
<div class="dw dprog">
  <div class="dw__head">
    <div><span class="dw__title">Your cart</span><small>Rewards unlock as the cart grows</small></div>
    <span class="dw__pill" data-rw-sub><?= e(demo_money($sub)) ?></span>
  </div>
  <?= view('partials/demo/rewards') ?>
  <p class="dprog__k">Add an item and watch the bar move</p>
  <ul class="dprog__adds">
    <?php foreach ($adds as $p): ?>
      <li class="dup">
        <?= demo_img($p, 40) ?>
        <span class="dup__t"><b><?= e($p['title']) ?></b><small><?= e(demo_money($p['price'])) ?></small></span>
        <button class="dbtn dbtn--sm" type="button" data-dc-add="<?= e($p['handle']) ?>">+ Add</button>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
