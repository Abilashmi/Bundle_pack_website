<?php
$b = App\Content::get('demo')['bundle'];
$n = count($b['steps']);
?>
<div class="dw dbundle" data-demo-bundle data-discount="<?= (int) $b['discount'] ?>">
  <div class="dw__head">
    <div><b class="dw__title"><?= e($b['title']) ?></b><small>Pick one from each step and save <?= (int) $b['discount'] ?>%</small></div>
    <span class="dw__pill" data-db-count>0 of <?= $n ?> picked</span>
  </div>
  <div class="dbundle__steps">
    <?php foreach ($b['steps'] as $i => $step): ?>
      <div class="dstep">
        <p class="dstep__h"><span><?= $i + 1 ?></span><?= e($step['label']) ?></p>
        <div class="dstep__opts">
          <?php foreach ($step['items'] as $h): $p = App\Content::demoProduct($h); ?>
            <button class="dopt" type="button" data-db-pick="<?= $i ?>" data-handle="<?= e($h) ?>" aria-pressed="false">
              <span class="dopt__img"><?= demo_img($p, 120) ?><span class="dopt__check"><?= icon('i-check') ?></span></span>
              <span class="dopt__t"><b><?= e($p['title']) ?></b><small><?= e($p['type']) ?></small></span>
              <span class="dopt__p"><?= e(demo_money($p['price'])) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="dbundle__bar">
    <div class="dbundle__slots">
      <?php for ($i = 0; $i < $n; $i++): ?><span class="dslot" data-db-slot="<?= $i ?>"><span><?= $i + 1 ?></span></span><?php endfor; ?>
    </div>
    <div class="dbundle__price">
      <span><s data-db-compare hidden></s> <b data-db-total><?= e(demo_money(0)) ?></b></span>
      <small data-db-note>Pick <?= $n ?> to save <?= (int) $b['discount'] ?>%</small>
    </div>
    <button class="dbtn" type="button" data-db-add disabled>Add bundle to cart</button>
  </div>
</div>
