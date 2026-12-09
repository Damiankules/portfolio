<?php
// (08) Contact: the e-mail and phone tiles (with WhatsApp) and the contact form (sent to contact.php).
// The form is sent only with the privacy policy box ticked (checked again in contact.php).
$email = (string) config('email');
$phone = (string) config('phone');
$statusClass = $formCode === 'ok' ? ' ok' : ($formMessage !== '' ? ' err' : '');
?>
  <section id="contact" class="contact"<?= empty($first) ? ' style="padding-top:0"' : '' ?>>
    <div class="wrap">
      <div class="sec-top" style="margin-bottom:24px"><span class="lbl" data-i="ct_l"><?= t('ct_l') ?></span><span></span></div>
      <<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="ct_h"><?= t('ct_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>>
      <p class="intro" data-i="ct_p"><?= t('ct_p') ?></p>
      <div class="ways">
        <div class="way way-mail rv">
          <span class="way-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7.5l8 6 8-6"/></svg></span><span class="way-bg" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7.5l8 6 8-6"/></svg></span>
          <div class="way-main"><span class="lbl">E-mail</span><a class="val" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></div>
          <div class="acts"><button class="cp" type="button" data-copy="<?= e($email) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8.5" y="8.5" width="11.5" height="11.5" rx="2.5"/><path d="M15.5 8.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7.5a2 2 0 0 0 2 2h2.5"/></svg><span class="cp-t" data-i="copy"><?= t('copy') ?></span></button><a class="go" href="mailto:<?= e($email) ?>"><span data-i="w_mail"><?= t('w_mail') ?></span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></a></div>
        </div>
        <div class="way way-tel rv">
          <span class="way-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5.2 3.8h3.1l1.6 4-2 1.3a11 11 0 0 0 5 5l1.3-2 4 1.6v3.1a2 2 0 0 1-2.1 2A15.6 15.6 0 0 1 3.2 5.9a2 2 0 0 1 2-2.1z"/></svg></span><span class="way-bg" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5.2 3.8h3.1l1.6 4-2 1.3a11 11 0 0 0 5 5l1.3-2 4 1.6v3.1a2 2 0 0 1-2.1 2A15.6 15.6 0 0 1 3.2 5.9a2 2 0 0 1 2-2.1z"/></svg></span>
          <div class="way-main"><span class="lbl" data-i="phone"><?= t('phone') ?></span><a class="val" href="<?= e(tel_href($phone)) ?>"><?= e($phone) ?></a></div>
          <div class="acts"><button class="cp" type="button" data-copy="<?= e($phone) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8.5" y="8.5" width="11.5" height="11.5" rx="2.5"/><path d="M15.5 8.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7.5a2 2 0 0 0 2 2h2.5"/></svg><span class="cp-t" data-i="copy"><?= t('copy') ?></span></button><a class="go go-wa" href="<?= e(wa_href($phone, (string) (texts()['wa_msg'] ?? ''))) ?>" target="_blank" rel="noopener"><span>WhatsApp</span></a><a class="go" href="<?= e(tel_href($phone)) ?>"><span data-i="w_tel"><?= t('w_tel') ?></span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></a></div>
        </div>
      </div>
      <div class="reach">
        <form class="cform" id="cform" action="<?= e(base_path()) ?>contact.php" method="post" novalidate>
          <div class="cf-bar" aria-hidden="true"><span class="cf-dots"><i></i><i></i><i></i></span><span class="cf-new" data-i="f_new"><?= t('f_new') ?></span><span class="cf-av"><i></i><span data-i="status"><?= t('status') ?></span></span></div>
          <div class="cf-body">
          <div class="cf-head"><h3><?= t('f_title') ?></h3><span class="cf-to" data-i="f_to"><?= t('f_to') ?></span></div>
          <input type="hidden" name="lang" value="<?= e($lang) ?>">
          <input type="hidden" name="page" value="<?= e($page) ?>">
          <input type="hidden" name="token" value="<?= e(form_token()) ?>">
          <div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
          <div class="f-row">
            <label class="fld" for="f-name"><span><b>01</b><?= t('f_name') ?></span><input id="f-name" name="name" type="text" required maxlength="80" autocomplete="name"></label>
            <label class="fld" for="f-biz"><span><b>02</b><?= t('f_biz') ?></span><input id="f-biz" name="business" type="text" maxlength="120" autocomplete="organization"></label>
          </div>
          <label class="fld" for="f-contact"><span><b>03</b><?= t('f_contact') ?></span><input id="f-contact" name="contact" type="text" required maxlength="120" autocomplete="email"></label>
          <div class="cf-chips" role="group" aria-label="<?= t('f_pick') ?>">
            <span class="cf-pick" data-i="f_pick"><?= t('f_pick') ?></span>
            <?php foreach (['f_c1', 'f_c2', 'f_c3', 'f_c4'] as $c): ?><button type="button" class="cf-chip" aria-pressed="false" data-i="<?= $c ?>"><?= t($c) ?></button><?php endforeach; ?>
          </div>
          <label class="fld" for="f-msg"><span><b>04</b><?= t('f_msg') ?></span><textarea id="f-msg" name="message" rows="5" required maxlength="3000" placeholder="<?= t('f_ph') ?>"></textarea></label>
          <label class="f-check" for="f-privacy"><input id="f-privacy" name="privacy" type="checkbox" value="1" required><span><?= str_replace('{link}', '<a href="' . e(page_url('privacy', $lang)) . '" target="_blank" rel="noopener">' . t('f_agree_l') . '</a>', t('f_agree')) ?></span></label>
          <div class="f-foot">
            <button class="btn" type="submit"><span class="f-send"><?= t('f_send') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></button>
            <p class="f-status<?= $statusClass ?>" id="fStatus" role="status" aria-live="polite"><?= e($formMessage) ?></p>
          </div>
          <p class="f-note"><?= t('f_note') ?></p>
          </div>
        </form>
      </div>
    </div>
  </section>
