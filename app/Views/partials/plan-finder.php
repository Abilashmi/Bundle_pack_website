<?php
$f = $pricing['finder'];
$max = (int) $f['max'];
$plans = $pricing['plans'];
$data = array_map(static fn($p) => [
    'name' => $p['name'], 'key' => $p['key'], 'month' => $p['month'], 'year' => $p['year'],
    'note' => $p['note'], 'range' => $p['range'], 'min' => $p['min'], 'max' => $p['max'], 'credits' => $p['credits'],
], $plans);
$start = 120;
$pos = static fn(int $v) => 'calc(12px + (100% - 24px) * ' . round($v / $max, 4) . ')';
?>
<div class="finder reveal" data-finder data-max="<?= $max ?>" data-plans="<?= e(json_encode($data)) ?>" data-contact="/contact">
  <div class="finder__head">
    <div>
      <p class="finder__title"><?= e($f['title']) ?></p>
      <p class="finder__text"><?= e($f['text']) ?></p>
    </div>
    <div class="finder__toggles" role="group" aria-label="Features you want">
      <input type="checkbox" id="want-bundles" data-want="1"><label for="want-bundles">I want bundles</label>
      <input type="checkbox" id="want-packs" data-want="2"><label for="want-packs">I want packs</label>
    </div>
  </div>

  <div class="finder__main">
    <div class="finder__meter">
      <div class="finder__count">
        <output id="finder-out" for="finder-orders" data-finder-out><?= $start ?></output>
        <label for="finder-orders">orders per month</label>
      </div>
      <div class="finder__segs" aria-hidden="true">
        <?php $prev = 0; foreach ($plans as $i => $p): ?>
          <div class="finder__seg" style="flex:<?= $p['max'] - $prev ?>" data-seg="<?= $i ?>"><i></i><span><?= e($p['name']) ?></span></div>
        <?php $prev = $p['max']; endforeach; ?>
        <div class="finder__seg finder__seg--more" style="flex:<?= $max - $prev ?>" data-seg="<?= count($plans) ?>"><i></i><span>More</span></div>
      </div>
      <input class="finder__range" type="range" id="finder-orders" min="0" max="<?= $max ?>" step="10" value="<?= $start ?>" data-finder-range>
      <div class="finder__ticks" aria-hidden="true">
        <span style="left:<?= $pos(0) ?>">0</span>
        <?php foreach ($plans as $p): ?><span style="left:<?= $pos((int) $p['max']) ?>"><?= (int) $p['max'] ?></span><?php endforeach; ?>
        <span style="left:<?= $pos($max) ?>"><?= $max ?>+</span>
      </div>
      <ul class="finder__perks" aria-label="What this plan includes">
        <?php foreach ($pricing['perks'] as $perk): ?>
          <li data-perk-tier="<?= (int) $perk['tier'] ?>">
            <?= icon('i-check', 'ic ic-on') ?><?= icon('i-lock', 'ic ic-off') ?>
            <span><?= e($perk['label']) ?></span><span class="sr-only" data-perk-state></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="finder__result" data-finder-result aria-live="polite">
      <span class="finder__k">Your plan</span>
      <span class="finder__name" data-r-name>Lite</span>
      <span class="finder__price" data-r-price>$9/month</span>
      <span class="finder__alt" data-r-alt>or $90 billed yearly</span>
      <span class="finder__credits" data-r-credits>20 AI prompt credits</span>
      <p class="finder__why" data-r-why>120 orders a month fits Lite.</p>
      <a class="btn btn--primary finder__go" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?> data-r-cta>Start Free Trial</a>
    </div>
  </div>
</div>
