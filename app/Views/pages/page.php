<?php $hasBody = trim(strip_tags($page['body'])) !== ''; ?>
<section class="page-hero">
  <div class="wrap wrap--narrow">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], [$page['title'], null]]]) ?>
    <h1 class="page-title"><?= e($page['title']) ?></h1>
    <?php if ($page['lead']): ?><p class="page-lead"><?= e($page['lead']) ?></p><?php endif; ?>
  </div>
</section>
<section class="section section--tight">
  <div class="wrap wrap--narrow">
    <?php if ($hasBody): ?>
      <div class="prose"><?= $page['body'] /* CMS HTML, sanitized when saved */ ?></div>
    <?php else: ?>
      <div class="notice">
        <p><b>This page is being updated.</b></p>
        <p>For questions in the meantime, <?php if ($email = setting('contact_email')): ?>email <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a> or <?php endif; ?><a href="/contact">send us a message</a>.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
