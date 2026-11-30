<?php
$f = App\Content::get('demo')['fbt'];
$main = App\Content::demoProduct($f['main']);
?>
<div class="dw dfbt" data-demo-fbt>
  <div class="dfbt__main">
    <span class="dfbt__img"><?= demo_img($main, 320) ?></span>
    <div class="dfbt__info">
      <small><?= e($main['type']) ?></small>
      <b><?= e($main['title']) ?></b>
      <span class="dfbt__price"><?= e(demo_money($main['price'])) ?></span>
      <button class="dbtn dbtn--ghost" type="button" data-fbt-add="<?= e($main['handle']) ?>" data-fbt-main><span class="add-label">Add to cart</span><span class="added-label"><?= icon('i-check') ?>Added</span></button>
    </div>
  </div>
  <div class="dfbt__list">
    <p class="dw__title">Frequently Bought Together</p>
    <?php foreach ($f['items'] as $h): $p = App\Content::demoProduct($h); ?>
      <div class="dfbt__row">
        <?= demo_img($p, 64) ?>
        <span class="dfbt__t"><b><?= e($p['title']) ?></b><small><?= e($p['type']) ?></small><span class="dfbt__p"><?= e(demo_money($p['price'])) ?></span></span>
        <button class="dbtn dbtn--sm" type="button" data-fbt-add="<?= e($h) ?>"><span class="add-label">Add</span><span class="added-label"><?= icon('i-check') ?>Added</span></button>
      </div>
    <?php endforeach; ?>
  </div>
</div>
