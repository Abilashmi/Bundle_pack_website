<?php $a = App\Content::get('demo')['ai']; ?>
<div class="chat" data-demo-chat>
  <div class="chat__head">
    <span class="chat__av"><?= icon('i-spark') ?></span>
    <span class="chat__who"><b>BRIX AI</b><small><span class="chat__dot" aria-hidden="true"></span>Offer assistant</small></span>
    <span class="chat__credits" title="Each message uses one credit"><?= icon('i-spark') ?><span data-chat-credits><?= (int) $a['credits'] ?></span> credits</span>
  </div>

  <div class="chat__log" data-chat-log aria-live="polite">
    <div class="cm cm--ai">
      <span class="cm__av"><?= icon('i-spark') ?></span>
      <div class="cm__stack"><div class="cm__b"><?= e($a['greeting']) ?></div></div>
    </div>
  </div>

  <div class="chat__chips" data-chat-chips>
    <?php foreach ($a['suggestions'] as $s): ?>
      <button type="button" class="chip-ai" data-chat-chip><?= e($s) ?></button>
    <?php endforeach; ?>
  </div>

  <form class="chat__form" data-chat-form>
    <label class="sr-only" for="chat-input">Ask BRIX AI for an offer</label>
    <input id="chat-input" type="text" maxlength="120" autocomplete="off" placeholder="Try “bundle my serums”" data-chat-input>
    <button class="chat__send" type="submit" aria-label="Send"><?= icon('i-arrow') ?></button>
  </form>
  <p class="chat__note">Demo chat: replies are scripted from the sample store's catalog.</p>
</div>
