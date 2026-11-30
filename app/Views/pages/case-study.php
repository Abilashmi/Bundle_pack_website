<?php
$sections = [
    'overview'       => 'Overview',
    'challenge'      => 'The challenge',
    'solution'       => 'The solution',
    'implementation' => 'Implementation',
    'results'        => 'Results',
    'why'            => 'Why it worked',
    'practices'      => 'Best practices',
    'conclusion'     => 'Conclusion',
];
$sections = array_filter($sections, static fn($k) => trim(strip_tags($cs[$k] ?? '')) !== '', ARRAY_FILTER_USE_KEY);
$num = static function (string $v): ?float {
    if (!preg_match('/-?\d[\d,]*\.?\d*/', $v, $m)) {
        return null;
    }
    return (float) str_replace(',', '', $m[0]);
};
$share = urlencode($url);
$shareText = urlencode($cs['title']);
?>
<article class="cs">
  <header class="cs-hero cs-hero--<?= e($cs['theme']) ?>">
    <div class="wrap">
      <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Case studies', '/case-studies'], [$cs['industry'], null]]]) ?>
      <div class="cs-hero__grid">
        <div class="cs-hero__copy">
          <p class="tags"><span class="tag"><?= e($cs['industry']) ?></span><span class="tag tag--soft"><?= e($cs['feature']) ?></span></p>
          <h1 class="cs-hero__title"><?= e($cs['title']) ?></h1>
          <p class="cs-hero__lead"><?= e($cs['summary']) ?></p>
          <p class="cs-hero__client"><?= icon('i-store') ?><?= e($cs['client']) ?></p>
        </div>
        <div class="cs-hero__art">
          <?= view('partials/cover', ['theme' => $cs['theme'], 'big' => $cs['headline']['value'], 'small' => $cs['headline']['label']]) ?>
        </div>
      </div>
    </div>
  </header>

  <?php if ($cs['metrics']): ?>
    <section class="cs-metrics" aria-labelledby="cs-metrics-title">
      <div class="wrap">
        <h2 class="sr-only" id="cs-metrics-title">Results at a glance</h2>
        <ul class="metrics">
          <?php foreach ($cs['metrics'] as $m):
              $b = $num($m['before']);
              $a = $num($m['after']);
              $max = max((float) $b, (float) $a) ?: 1;
              $hasBefore = $b !== null && trim($m['before']) !== '-'; ?>
            <li class="metric reveal">
              <span class="metric__label"><?= e($m['label']) ?></span>
              <span class="metric__after"><?= e($m['after']) ?></span>
              <span class="metric__bars" aria-hidden="true">
                <?php if ($hasBefore): ?><span class="metric__bar metric__bar--before" style="--w:<?= round(($b / $max) * 100, 1) ?>%"></span><?php endif; ?>
                <?php if ($a !== null): ?><span class="metric__bar metric__bar--after" style="--w:<?= round(($a / $max) * 100, 1) ?>%"></span><?php endif; ?>
              </span>
              <span class="metric__before"><?= $hasBefore ? 'Before: ' . e($m['before']) : 'New with BRIX' ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <div class="wrap cs-layout">
    <aside class="cs-aside">
      <nav class="toc" aria-label="On this page">
        <p class="toc__h">On this page</p>
        <ol>
          <?php foreach ($sections as $key => $label): ?><li><a href="#<?= e($key) ?>" data-toc-link><?= e($label) ?></a></li><?php endforeach; ?>
          <?php if ($cs['faqs']): ?><li><a href="#faqs" data-toc-link>FAQs</a></li><?php endif; ?>
        </ol>
      </nav>
      <div class="share">
        <p class="toc__h">Share</p>
        <?= view('partials/share', ['share' => $share, 'text' => $shareText, 'url' => $url]) ?>
      </div>
    </aside>

    <div class="cs-body">
      <?php foreach ($sections as $key => $label): ?>
        <section class="cs-section prose" id="<?= e($key) ?>">
          <h2><?= e($label) ?></h2>
          <?= $cs[$key] /* imported Markdown, escaped at import */ ?>
        </section>
      <?php endforeach; ?>

      <?php if ($cs['faqs']): ?>
        <section class="cs-section" id="faqs">
          <h2 class="cs-faq-title">FAQs</h2>
          <div class="faq__list">
            <?php foreach ($cs['faqs'] as $f): ?>
              <details class="faq__item" name="cs-faq">
                <summary><span><?= e($f['q']) ?></span><span class="faq__icon" aria-hidden="true"></span></summary>
                <div class="faq__a"><p><?= e($f['a']) ?></p></div>
              </details>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($others): ?>
    <section class="section section--neutral" aria-labelledby="more-cases">
      <div class="wrap">
        <header class="sec-head sec-head--row">
          <div><p class="eyebrow">Keep reading</p><h2 class="sec-title" id="more-cases">More case studies</h2></div>
          <a class="link-arrow" href="/case-studies">All case studies <?= icon('i-arrow') ?></a>
        </header>
        <div class="cases__grid cases__grid--2">
          <?php foreach ($others as $c): ?><?= view('partials/case-card', ['c' => $c]) ?><?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
</article>
<?= view('sections/cta', ['cta' => App\Content::get('cta')]) ?>
