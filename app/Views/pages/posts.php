<?php $base = $meta['path']; ?>
<section class="page-hero page-hero--blog">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => array_values(array_filter([
        ['Home', '/'],
        ['Resources', null],
        [$meta['label'], $filterLabel ? $base : null],
        $filterLabel ? [$filterLabel, null] : null,
    ]))]) ?>
    <div class="blog-hero">
      <div>
        <p class="eyebrow">Resources</p>
        <h1 class="page-title"><?= e($filterLabel ? $filterLabel : $heading) ?></h1>
        <p class="page-lead"><?= e($meta['lead']) ?></p>
      </div>
      <form class="search" action="<?= e($base) ?>" method="get" role="search">
        <label class="sr-only" for="q">Search <?= e(strtolower($meta['label'])) ?></label>
        <?= icon('i-search') ?>
        <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search <?= e(strtolower($meta['label'])) ?>" maxlength="80">
        <button class="btn btn--primary btn--sm" type="submit">Search</button>
      </form>
    </div>
    <nav class="type-switch" aria-label="Resource type">
      <?php foreach ($allTypes as $key => $t): ?>
        <a href="<?= e($t['path']) ?>" class="<?= $key === $type ? 'is-active' : '' ?>"<?= $key === $type ? ' aria-current="page"' : '' ?>><?= e($t['label']) ?></a>
      <?php endforeach; ?>
      <a href="/case-studies">Case studies</a>
    </nav>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap">
    <?php if ($categories): ?>
      <nav class="chips" aria-label="Categories">
        <a class="chip<?= !$activeCategory ? ' is-active' : '' ?>" href="<?= e($base) ?>">All</a>
        <?php foreach ($categories as $slug => $c): ?>
          <a class="chip<?= $activeCategory === $slug ? ' is-active' : '' ?>" href="<?= e($base . '/category/' . $slug) ?>"<?= $activeCategory === $slug ? ' aria-current="page"' : '' ?>>
            <?= e($c['label']) ?> <span class="chip__n"><?= (int) $c['count'] ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php if ($q !== ''): ?>
      <p class="results-note"><?= count($posts) ?> <?= count($posts) === 1 ? 'result' : 'results' ?> for “<?= e($q) ?>” · <a href="<?= e($base) ?>">Clear search</a></p>
    <?php endif; ?>

    <?php if ($featured): ?>
      <?= view('partials/post-card', ['p' => $featured, 'size' => 'featured']) ?>
    <?php endif; ?>

    <?php if ($rest): ?>
      <div class="posts-grid">
        <?php foreach ($rest as $p): ?><?= view('partials/post-card', ['p' => $p]) ?><?php endforeach; ?>
      </div>
    <?php elseif (!$featured): ?>
      <div class="empty">
        <span class="empty__ic" aria-hidden="true"><?= icon('i-book') ?></span>
        <div>
          <?php if ($q !== ''): ?>
            <h3>Nothing matches “<?= e($q) ?>”</h3>
            <p>Try a shorter word, or browse <a href="<?= e($base) ?>">everything in <?= e($meta['label']) ?></a>.</p>
          <?php else: ?>
            <h3><?= e($meta['label']) ?> are on the way</h3>
            <p>Nothing is published here yet. In the meantime, see <a href="/how-to-use">how to use BRIX AI</a> or <a href="/case-studies">read the case studies</a>.</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
