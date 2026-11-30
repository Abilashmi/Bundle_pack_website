<?php
/**
 * Demo cart drawer: rewards progress bar, line items, cart upsell, totals.
 * Every instance on the page shares one cart (app.js re-renders them together).
 * This is the starting state, so the cart reads correctly before the script runs.
 */
$d = App\Content::get('demo');
$r = $d['rewards'];
$start = array_map([App\Content::class, 'demoProduct'], $d['cart']['start']);
$upsell = array_map([App\Content::class, 'demoProduct'], array_slice(array_values(array_diff($d['cart']['upsell'], $d['cart']['start'])), 0, 2));
$sub = array_sum(array_column($start, 'price'));
$count = count($start);
$max = end($r['tiers'])['at'];
$next = null;
foreach ($r['tiers'] as $t) { if ($sub < $t['at']) { $next = $t; break; } }
$timer = sprintf('%02d:%02d', intdiv($r['timer'], 60), $r['timer'] % 60);
// compact = hero (one suggestion), card = feature row (two suggestions), default = full breakdown.
$variant = $variant ?? '';
$classes = ['compact' => ' dcart--compact', 'card' => ' dcart--compact dcart--card'][$variant] ?? '';
?>
<div class="dcart<?= $classes ?>" data-demo-cart>
  <div class="dcart__head">
    <b>Your cart</b>
    <span class="dcart__count" data-dc-count><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
  </div>

  <div class="rw" data-rw>
    <div class="rw__top">
      <p class="rw__msg" data-rw-msg aria-live="polite">
        <?php if ($next): ?>Add <b><?= e(demo_money($next['at'] - $sub)) ?></b> more to unlock <b><?= e(strtolower($next['label'])) ?></b><?php endif; ?>
      </p>
      <span class="rw__timer" title="Offer countdown"><?= icon('i-clock') ?><span data-rw-timer><?= e($timer) ?></span></span>
    </div>
    <div class="rw__track">
      <span class="rw__fill" data-rw-fill style="width:<?= round(min($sub / $max, 1) * 100, 2) ?>%"></span>
      <?php foreach ($r['tiers'] as $i => $t): ?>
        <span class="rw__node<?= $sub >= $t['at'] ? ' is-on' : '' ?>" data-rw-node="<?= $i ?>" style="left:<?= round($t['at'] / $max * 100, 2) ?>%"><?= icon($t['icon']) ?></span>
      <?php endforeach; ?>
    </div>
    <ol class="rw__labels">
      <?php foreach ($r['tiers'] as $i => $t): ?>
        <li style="left:<?= round($t['at'] / $max * 100, 2) ?>%" data-rw-label="<?= $i ?>"><b><?= e($t['label']) ?></b><span><?= e(demo_money($t['at'])) ?></span></li>
      <?php endforeach; ?>
    </ol>
  </div>

  <ul class="dcart__lines" data-dc-lines>
    <?php foreach ($start as $p): ?>
      <li class="dline">
        <span class="dline__img"><?= demo_img($p, 48) ?></span>
        <span class="dline__info"><b><?= e($p['title']) ?></b><small><?= e($p['type']) ?></small>
          <span class="dqty"><button type="button" data-dc-dec="<?= e($p['handle']) ?>" aria-label="Remove one <?= e($p['title']) ?>">−</button><span>1</span><button type="button" data-dc-inc="<?= e($p['handle']) ?>" aria-label="Add one more <?= e($p['title']) ?>">+</button></span>
        </span>
        <span class="dline__price"><b><?= e(demo_money($p['price'])) ?></b></span>
        <button class="dline__x" type="button" data-dc-remove="<?= e($p['handle']) ?>" aria-label="Remove <?= e($p['title']) ?>"><?= icon('i-x') ?></button>
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="dcart__upsell" data-dc-upsell>
    <p class="dcart__k"><?= icon('i-spark') ?>You may also like</p>
    <div class="dcart__rail" data-dc-rail>
      <?php foreach ($upsell as $p): $unlocks = $next && $sub + $p['price'] >= $next['at']; ?>
        <div class="dup">
          <?= demo_img($p, 44) ?>
          <span class="dup__t"><b><?= e($p['title']) ?></b><small><?= e(demo_money($p['price'])) ?></small>
            <?php if ($unlocks): ?><em class="dup__hint"><?= icon($next['icon']) ?>Unlocks <?= e(strtolower($next['label'])) ?></em><?php endif; ?>
          </span>
          <button class="dbtn dbtn--sm" type="button" data-dc-add="<?= e($p['handle']) ?>">+ Add</button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="dcart__foot">
    <div class="dcart__row"><span>Subtotal</span><span data-dc-sub><?= e(demo_money($sub)) ?></span></div>
    <div class="dcart__row dcart__row--disc" data-dc-disc-row hidden><span data-dc-disc-label>Reward discount</span><span data-dc-disc>−$0.00</span></div>
    <div class="dcart__row"><span>Shipping</span><span data-dc-ship><?= e(demo_money($r['shipping'])) ?></span></div>
    <div class="dcart__row dcart__total"><span>Total</span><b data-dc-total><?= e(demo_money($sub + $r['shipping'])) ?></b><small class="dcart__shipnote" data-dc-shipnote>incl. <?= e(demo_money($r['shipping'])) ?> shipping</small></div>
    <div class="dcart__saved" data-dc-saved hidden><?= icon('i-gift') ?><span>You saved <b>$0.00</b> with rewards and offers</span></div>
    <button class="dbtn dbtn--block" type="button" data-dc-checkout>Checkout<span class="dcart__ctotal"> · <span data-dc-checkout-total><?= e(demo_money($sub + $r['shipping'])) ?></span></span></button>
    <p class="dcart__note" data-dc-note hidden>This is a demo store. In your store, this opens Shopify checkout.</p>
  </div>
</div>
