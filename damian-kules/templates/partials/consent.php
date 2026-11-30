<?php
// Consent banner. Shown by assets/js/consent.js until the visitor chooses; analytics loads only after "Accept".
?>
<div class="consent" id="consent" role="region" aria-label="<?= t('c_title') ?>" hidden>
  <b><?= t('c_title') ?></b>
  <p><?= e(str_replace('{tools}', analytics_names(), (string) (texts()['c_text'] ?? ''))) ?> <a href="<?= e(page_url('privacy', $lang)) ?>"><?= t('privacy') ?></a></p>
  <div class="c-acts">
    <button type="button" class="c-yes" data-consent="yes"><?= t('c_accept') ?></button>
    <button type="button" class="c-no" data-consent="no"><?= t('c_reject') ?></button>
  </div>
</div>
<script type="application/json" id="dk-consent-cfg"><?= json_for_script(analytics()) ?></script>
<script src="<?= e(asset('js/consent.js')) ?>" defer></script>
