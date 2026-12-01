<?php
/** Coupons widget (/features): the store's coupons as shoppers see them in the cart. */
$coupons = App\Content::get('demo')['coupons'];
?>
<div class="dw dcoupons">
  <div class="dw__head">
    <div><span class="dw__title">Your coupons</span><small>Shown in the cart before checkout</small></div>
    <span class="dw__pill"><?= count($coupons) ?> offers</span>
  </div>
  <ul class="dcoupons__list">
    <?php foreach ($coupons as $c): ?>
      <li class="dcoupon">
        <span class="dcoupon__ic"><?= icon('i-percent') ?></span>
        <span class="dcoupon__t"><b class="dcoupon__code"><?= e($c['code']) ?></b><small><?= e($c['text']) ?></small></span>
        <button class="dbtn dbtn--sm dbtn--ghost" type="button" data-coupon="<?= e($c['code']) ?>" aria-label="Copy code <?= e($c['code']) ?>">
          <span class="add-label">Copy code</span><span class="added-label"><?= icon('i-check') ?>Copied</span>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>
  <p class="dcoupons__note">Sample coupons for the demo store. You set your own in the app.</p>
</div>
