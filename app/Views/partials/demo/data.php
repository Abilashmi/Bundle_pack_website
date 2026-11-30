<?php /* Data for the live widget demo (read by app.js). */ ?>
<script type="application/json" id="demo-data" nonce="<?= e(csp_nonce()) ?>"><?= json_encode(App\Content::demoData(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
