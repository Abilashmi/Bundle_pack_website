<?= view('sections/hero', ['hero' => $hero]) ?>
<?= view('sections/facts', ['facts' => $facts]) ?>
<?= view('sections/why', ['why' => $why]) ?>
<?= view('sections/features', ['intro' => $intro, 'features' => $features]) ?>
<?= view('sections/how', ['how' => $how]) ?>
<?= view('sections/who', ['who' => $who]) ?>
<section class="section section--neutral pricing" id="pricing" aria-labelledby="pricing-title">
  <div class="wrap">
    <header class="sec-head sec-head--center reveal">
      <p class="eyebrow"><?= e($pricing['eyebrow']) ?></p>
      <h2 class="sec-title" id="pricing-title"><?= e($pricing['title']) ?></h2>
      <p class="sec-lead"><?= e($pricing['lead']) ?></p>
    </header>
    <?= view('partials/plan-finder', ['pricing' => $pricing]) ?>
    <?= view('partials/plans', ['plans' => $pricing['plans']]) ?>
    <p class="pricing__more"><a class="link-arrow" href="/pricing">Compare every plan in detail <?= icon('i-arrow') ?></a></p>
  </div>
</section>
<?php if ($cases): ?>
<?= view('sections/cases', ['cases' => $cases]) ?>
<?php endif; ?>
<?php if ($testimonials): ?>
<?= view('sections/testimonials', ['testimonials' => $testimonials, 'logos' => $logos]) ?>
<?php endif; ?>
<?php if ($posts): ?>
<?= view('sections/insights', ['posts' => $posts]) ?>
<?php endif; ?>
<?= view('sections/faq', ['faqs' => $faqs, 'title' => 'Common Questions']) ?>
<?= view('sections/cta', ['cta' => $cta]) ?>
<?= view('partials/demo/data') ?>
