<section class="section section--neutral who" id="who" aria-labelledby="who-title">
  <div class="wrap">
    <header class="sec-head reveal">
      <p class="eyebrow"><?= e($who['eyebrow']) ?></p>
      <h2 class="sec-title" id="who-title"><?= e($who['title']) ?></h2>
      <p class="sec-lead"><?= e($who['lead']) ?></p>
    </header>
    <ul class="who__grid">
      <?php foreach ($who['stores'] as $s): ?>
        <li class="who__card reveal">
          <span class="who__ic"><?= icon($s['icon']) ?></span>
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
