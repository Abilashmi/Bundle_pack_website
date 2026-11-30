<?php
$k = App\Content::get('demo')['packs'];
$p = App\Content::demoProduct($k['product']);
?>
<div class="dw dpacks" data-demo-packs>
  <div class="dw__head dw__head--center">
    <div><b class="dw__title">Choose your pack</b><small>Buy more and save more.</small></div>
  </div>
  <div class="dpacks__product"><?= demo_img($p, 52) ?><span><b><?= e($p['title']) ?></b><small><?= e($p['type']) ?> · <?= e(demo_money($p['price'])) ?> each</small></span></div>
  <div class="dpacks__tiers" role="radiogroup" aria-label="Pack size">
    <?php foreach ($k['tiers'] as $i => $t):
        $full = $p['price'] * $t['qty'];
        $save = $full - $t['price']; ?>
      <button class="dtier" type="button" role="radio" aria-checked="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-tier="<?= $i ?>">
        <?php if (!empty($t['best'])): ?><span class="dtier__best">Best price</span><?php endif; ?>
        <span class="dtier__top"><b>Buy <?= (int) $t['qty'] ?></b><span class="dtier__radio"></span></span>
        <small><?= (int) $t['qty'] ?> <?= $t['qty'] === 1 ? 'item' : 'items' ?></small>
        <span class="dtier__price"><?= e(demo_money($t['price'])) ?><?php if ($save > 0): ?> <s><?= e(demo_money($full)) ?></s><?php endif; ?></span>
        <span class="dtier__save"><?= $save > 0 ? 'Save ' . e(demo_money($save)) : '&nbsp;' ?></span>
      </button>
    <?php endforeach; ?>
  </div>
  <div class="dpacks__foot">
    <span><small>Pack total</small><b data-dp-total><?= e(demo_money($k['tiers'][0]['price'])) ?></b></span>
    <button class="dbtn" type="button" data-dp-add>Add pack to cart</button>
  </div>
</div>
