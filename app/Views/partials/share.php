<ul class="share__list">
  <li><a class="share__btn" href="https://twitter.com/intent/tweet?url=<?= $share ?>&amp;text=<?= $text ?>" target="_blank" rel="noopener" aria-label="Share on X"><?= icon('s-x') ?></a></li>
  <li><a class="share__btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $share ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><?= icon('s-linkedin') ?></a></li>
  <li><a class="share__btn" href="https://www.facebook.com/sharer/sharer.php?u=<?= $share ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><?= icon('s-facebook') ?></a></li>
  <li><button class="share__btn" type="button" data-copy="<?= e($url) ?>" aria-label="Copy link"><?= icon('i-link') ?></button></li>
</ul>
