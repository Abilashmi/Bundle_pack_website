<section class="section faq" id="faq" aria-labelledby="faq-title">
  <div class="wrap faq__grid">
    <header class="faq__head reveal">
      <p class="eyebrow">FAQ</p>
      <h2 class="sec-title" id="faq-title"><?= e($title) ?></h2>
      <p class="sec-lead">Still have a question? <a href="/contact">Send us a message</a> and we will help.</p>
    </header>
    <div class="faq__list">
      <?php foreach ($faqs as $i => $f): ?>
        <details class="faq__item" name="faq"<?= $i === 0 ? ' open' : '' ?>>
          <summary><span><?= e($f['q']) ?></span><span class="faq__icon" aria-hidden="true"></span></summary>
          <div class="faq__a"><p><?= e($f['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
