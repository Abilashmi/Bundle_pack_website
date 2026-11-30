<?php $nav = App\Content::nav('header'); ?>
<header class="site-header" data-header>
  <div class="wrap nav-bar">
    <a class="brand" href="/" aria-label="BRIX AI home">
      <img src="<?= e(asset('img/brix-logo-dark.png')) ?>" alt="Brix" width="104" height="30">
      <span class="brand-sub">AI · Bundles &amp; Upsells</span>
    </a>

    <nav class="nav" id="site-nav" aria-label="Main" data-nav>
      <ul class="nav-list">
        <?php foreach ($nav as $i => $item): ?>
          <?php if (!empty($item['children'])):
              $menuId = 'menu-' . App\Content::slug($item['label']);
              $childActive = array_filter($item['children'], fn($c) => is_active($c['url'])); ?>
            <li class="nav-item has-menu" data-menu>
              <button class="nav-link<?= $childActive ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-controls="<?= e($menuId) ?>" data-menu-toggle>
                <?= e($item['label']) ?><?= icon('i-chevron', 'ic nav-chev') ?>
              </button>
              <div class="menu" id="<?= e($menuId) ?>" data-menu-panel>
                <ul class="menu-list">
                  <?php foreach ($item['children'] as $child): ?>
                    <li>
                      <a class="menu-link" href="<?= e(url($child['url'])) ?>"<?= is_active($child['url']) ? ' aria-current="page"' : '' ?>>
                        <span class="menu-ic"><?= icon($child['icon'] ?? 'i-arrow') ?></span>
                        <span><b><?= e($child['label']) ?></b><small><?= e($child['desc'] ?? '') ?></small></span>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <?php $latestCase = App\Content::caseStudies()[0] ?? null; if ($latestCase): ?>
                  <a class="menu-promo" href="/case-studies/<?= e($latestCase['slug']) ?>">
                    <span class="menu-promo-k">Latest case study</span>
                    <span class="menu-promo-v"><?= e($latestCase['headline']['value']) ?></span>
                    <span class="menu-promo-l"><?= e($latestCase['headline']['label']) ?></span>
                    <span class="menu-promo-t"><?= e(truncate($latestCase['title'], 70)) ?></span>
                  </a>
                <?php endif; ?>
              </div>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= e(url($item['url'])) ?>"<?= is_active($item['url']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn--primary nav-mobile-cta" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?>><?= e(setting('install_label')) ?></a>
    </nav>

    <div class="nav-actions">
      <a class="btn btn--primary btn--sm nav-cta" href="<?= e(install_url()) ?>"<?= link_attrs(install_url()) ?> data-magnetic><?= e(setting('install_label')) ?></a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu" data-nav-toggle>
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
