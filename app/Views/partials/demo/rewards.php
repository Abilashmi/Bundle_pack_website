<?php
/**
 * Rewards progress bar. Used inside the demo cart and on its own in the progress
 * widget; app.js updates every [data-rw] on the page from the one shared cart.
 * This is the starting state, so the bar reads correctly before the script runs.
 */
$d = App\Content::get('demo');
$r = $d['rewards'];
$sub = array_sum(array_map(static fn($h) => $d['products'][$h]['price'], $d['cart']['start']));
$max = end($r['tiers'])['at'];
$next = null;
foreach ($r['tiers'] as $t) { if ($sub < $t['at']) { $next = $t; break; } }
$timer = sprintf('%02d:%02d', intdiv($r['timer'], 60), $r['timer'] % 60);
?>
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
