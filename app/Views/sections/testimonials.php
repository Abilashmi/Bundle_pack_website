<?php /* Shown only when at least one testimonial is published. */ ?>
<section class="section section--neutral testimonials" aria-labelledby="ts-title">
  <div class="wrap">
    <header class="sec-head sec-head--center reveal">
      <p class="eyebrow">Merchants</p>
      <h2 class="sec-title" id="ts-title">What store owners say</h2>
    </header>
    <div class="ts" data-quotes>
      <?php foreach ($testimonials as $i => $t): ?>
        <figure class="ts__item"<?= $i === 0 ? '' : ' hidden' ?> data-quote>
          <?= icon('i-quote', 'ic ts__mark') ?>
          <blockquote><p><?= e($t['quote']) ?></p></blockquote>
          <figcaption>
            <?php if (!empty($t['photo'])): ?><img src="<?= e($t['photo']) ?>" alt="" width="56" height="56" loading="lazy"><?php endif; ?>
            <span><b><?= e($t['name']) ?></b><small><?= e($t['role'] ?? '') ?><?= !empty($t['store']) ? ', ' . e($t['store']) : '' ?></small></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
      <?php if (count($testimonials) > 1): ?>
        <div class="ts__nav">
          <?php foreach ($testimonials as $i => $t): ?>
            <button type="button" class="ts__dot" aria-label="Show quote <?= $i + 1 ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" data-quote-go="<?= $i ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($logos): ?>
      <ul class="logos" aria-label="Stores using BRIX AI">
        <?php foreach ($logos as $l): ?>
          <li><img src="<?= e($l['image']) ?>" alt="<?= e($l['name']) ?>" loading="lazy" height="32"></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
