<section class="cta-band" aria-labelledby="cta-title">
  <div class="wrap cta-band__in reveal">
    <h2 class="cta-band__title" id="cta-title"><?= e($cta['title']) ?></h2>
    <p class="cta-band__text"><?= e($cta['text']) ?></p>
    <?php if (!empty($cta['button'])): /* Page-specific button; the default is the install link. */ ?>
      <a class="btn btn--light btn--lg" href="<?= e(url($cta['button']['url'])) ?>"><?= e($cta['button']['label']) ?> <?= icon('i-arrow') ?></a>
    <?php else: ?>
      <a class="btn btn--light btn--lg" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e(setting('install_label')) ?> <?= icon('i-arrow') ?></a>
    <?php endif; ?>
  </div>
</section>
