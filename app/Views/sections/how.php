<section class="section how" id="how" aria-labelledby="how-title">
  <div class="wrap">
    <header class="sec-head sec-head--center reveal">
      <p class="eyebrow"><?= e($how['eyebrow']) ?></p>
      <h2 class="sec-title" id="how-title"><?= e($how['title']) ?></h2>
    </header>
    <ol class="steps">
      <?php foreach ($how['steps'] as $i => $s): ?>
        <li class="step reveal">
          <span class="step__num"><?= $i + 1 ?></span>
          <h3 class="step__title"><?= e($s['title']) ?></h3>
          <p class="step__text"><?= e($s['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
