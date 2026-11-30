<section class="facts" aria-label="BRIX AI at a glance">
  <div class="wrap">
    <ul class="facts__list">
      <?php foreach ($facts as $f): ?>
        <li><?= icon($f['icon']) ?><span><?= e($f['text']) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
