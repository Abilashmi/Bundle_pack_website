<section class="section why" id="why" aria-labelledby="why-title">
  <div class="wrap">
    <div class="why__grid">
      <div class="reveal">
        <p class="eyebrow"><?= e($why['eyebrow']) ?></p>
        <h2 class="why__q" id="why-title"><?= e($why['title']) ?></h2>
        <p class="why__statement"><?= highlight($why['statement'], $why['highlight']) ?></p>
      </div>
      <div class="why__side reveal">
        <p class="why__after"><?= e($why['after']) ?></p>
        <p class="why__body"><?= e($why['body']) ?></p>
        <p class="glossary"><span class="glossary__term"><?= e($why['glossary']['term']) ?> (<abbr title="<?= e($why['glossary']['term']) ?>">AOV</abbr>)</span><?= e($why['glossary']['def']) ?></p>
      </div>
    </div>

    <ul class="benefits">
      <?php foreach ($why['benefits'] as $b): ?>
        <li class="benefit reveal">
          <span class="benefit__ic"><?= icon($b['icon']) ?></span>
          <h3><?= e($b['title']) ?></h3>
          <p><?= e($b['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
