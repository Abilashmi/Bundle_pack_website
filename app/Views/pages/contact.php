<section class="page-hero">
  <div class="wrap">
    <?= view('partials/crumbs', ['items' => [['Home', '/'], ['Contact us', null]]]) ?>
    <p class="eyebrow">Contact</p>
    <h1 class="page-title">Talk to the BRIX team</h1>
    <p class="page-lead">Questions about plans, setting up an offer, or something else? Send a message and we will reply by email.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap contact">
    <form class="form card" action="/contact" method="post" novalidate data-contact-form>
      <div class="form__row">
        <div class="field">
          <label for="c-name">Your name</label>
          <input id="c-name" name="name" type="text" autocomplete="name" required maxlength="120">
        </div>
        <div class="field">
          <label for="c-email">Email</label>
          <input id="c-email" name="email" type="email" autocomplete="email" required maxlength="190">
        </div>
      </div>
      <div class="form__row">
        <div class="field">
          <label for="c-store">Store URL <span class="opt">(optional)</span></label>
          <input id="c-store" name="store_url" type="url" inputmode="url" placeholder="https://yourstore.com" maxlength="255">
        </div>
        <div class="field">
          <label for="c-topic">Topic</label>
          <select id="c-topic" name="topic" required>
            <option value="plans">Plans and pricing</option>
            <option value="setup">Setting up BRIX AI</option>
            <option value="offers">Bundles, packs and upsells</option>
            <option value="other">Something else</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="c-message">Message</label>
        <textarea id="c-message" name="message" rows="6" required maxlength="5000"></textarea>
      </div>
      <div class="hp" aria-hidden="true"><label for="c-website">Leave this empty</label><input id="c-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
      <button class="btn btn--primary btn--lg" type="submit">Send message</button>
    </form>

    <aside class="contact__aside">
      <?php if ($email = setting('contact_email')): ?>
        <div class="contact__card">
          <span class="contact__ic"><?= icon('i-mail') ?></span>
          <p><b>Email us directly</b><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
        </div>
      <?php endif; ?>
      <div class="contact__card contact__card--plain">
        <p><b>Quick answers</b></p>
        <ul class="contact__links">
          <li><a href="/how-to-use">How to use BRIX AI <?= icon('i-arrow') ?></a></li>
          <li><a href="/pricing">Plans and pricing <?= icon('i-arrow') ?></a></li>
          <li><a href="/#faq">Common questions <?= icon('i-arrow') ?></a></li>
        </ul>
      </div>
    </aside>
  </div>
</section>
