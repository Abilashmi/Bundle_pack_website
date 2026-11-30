<section class="page-hero page-hero--center">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Pricing', null]]]) ?>
    <p class="eyebrow"><?= e($pricing['eyebrow']) ?></p>
    <h1 class="page-title"><?= e($pricing['title']) ?></h1>
    <p class="page-lead"><?= e($pricing['lead']) ?></p>
  </div>
</section>

<section class="section section--tight section--neutral pricing" id="plans" aria-label="Plans">
  <div class="wrap">
    <?= view('partials/plan-finder', ['pricing' => $pricing]) ?>
    <?= view('partials/plans', ['plans' => $pricing['plans']]) ?>
  </div>
</section>

<section class="section compare" aria-labelledby="compare-title">
  <div class="wrap">
    <header class="sec-head reveal">
      <p class="eyebrow">Compare</p>
      <h2 class="sec-title" id="compare-title">Every plan, side by side</h2>
    </header>
    <div class="table-wrap compare__wrap">
      <table class="compare__table">
        <thead>
          <tr>
            <th scope="col"><span class="sr-only">Feature</span></th>
            <?php foreach ($pricing['plans'] as $p): ?>
              <th scope="col" class="<?= $p['popular'] ? 'is-popular' : '' ?>"><?= e($p['name']) ?><?php if ($p['popular']): ?><small><?= e($p['badge']) ?></small><?php endif; ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pricing['compare'] as $row): ?>
            <tr>
              <th scope="row"><?= e($row['label']) ?></th>
              <?php foreach ($row['values'] as $i => $v): ?>
                <td class="<?= $pricing['plans'][$i]['popular'] ? 'is-popular' : '' ?>">
                  <?php if ($v === true): ?><?= icon('i-check', 'ic ic-yes') ?><span class="sr-only">Included</span>
                  <?php elseif ($v === false): ?><?= icon('i-minus', 'ic ic-no') ?><span class="sr-only">Not included</span>
                  <?php elseif ($v === ''): ?><span class="muted" aria-label="Not stated">–</span>
                  <?php else: ?><?= e($v) ?><?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?= view('sections/faq', ['faqs' => $faqs, 'title' => 'Questions about plans']) ?>
<?= view('sections/cta', ['cta' => $cta]) ?>
