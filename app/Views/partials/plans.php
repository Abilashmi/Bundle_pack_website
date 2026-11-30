<div class="plans" data-plans>
  <div class="billing" role="group" aria-label="Billing period">
    <button type="button" class="billing__btn" aria-pressed="true" data-billing="month">Monthly</button>
    <button type="button" class="billing__btn" aria-pressed="false" data-billing="year">Yearly</button>
  </div>
  <div class="plans__grid">
    <?php foreach ($plans as $p): ?>
      <article class="plan<?= $p['popular'] ? ' plan--popular' : '' ?> reveal" data-plan="<?= e($p['key']) ?>">
        <?php if ($p['badge']): ?><span class="plan__badge"><?= e($p['badge']) ?></span><?php endif; ?>
        <span class="plan__fit" data-plan-fit><?= icon('i-check') ?>Fits your store</span>
        <h3 class="plan__name"><?= e($p['name']) ?></h3>
        <p class="plan__price">
          <span data-price="month"><?= e(money($p['month'])) ?><small>/month</small></span>
          <span data-price="year" hidden><?= e(money($p['year'] ?? 0)) ?><small><?= $p['year'] ? '/year' : '/month' ?></small></span>
        </p>
        <p class="plan__note">
          <span data-note="month"><?= e($p['note']) ?></span>
          <span data-note="year" hidden><?= $p['year'] ? 'or ' . e(money($p['month'])) . ' billed monthly' : e($p['note']) ?></span>
        </p>
        <p class="plan__range"><?= e($p['range']) ?></p>
        <ul class="plan__list">
          <?php foreach ($p['features'] as $feat): ?>
            <li class="<?= !empty($feat['off']) ? 'is-off' : '' ?>">
              <?= icon(!empty($feat['off']) ? 'i-minus' : 'i-check') ?>
              <?= !empty($feat['strong']) ? '<strong>' . e($feat['text']) . '</strong>' : e($feat['text']) ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <a class="btn <?= $p['popular'] ? 'btn--primary' : 'btn--outline' ?> plan__cta" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e($p['cta']) ?> <?= icon('i-arrow-up') ?></a>
      </article>
    <?php endforeach; ?>
  </div>
</div>
