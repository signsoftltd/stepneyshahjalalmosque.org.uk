<?php
/* Shared page end: the footer and the scripts. $page['scripts'] and $page['after'] add the page's own (see init.php). */
defined('HIUK') or exit;
?>
<?php if (!in_app()): /* inside the mobile app: no footer */ ?>
<!-- ============ Live audio (every page, just above the footer; also in the app's Live Stream screen) ============ -->
<!-- Always shown: this is the default player; assets/js/live-audio.js swaps in the admin panel's (Live Audio) when it is switched on -->
<section class="mixlr wrap" id="liveAudio" aria-label="Live audio">
  <div class="container site-container" id="liveAudioBox">
    <iframe src="https://channel-246140.mixlr.com/embed" title="Stepney Shahjalal Mosque live audio" frameborder="0" scrolling="no" height="200px" width="100%" loading="lazy"></iframe>
  </div>
</section>
<!-- ============ Footer ============ -->
<footer class="footer wrap on-dark">
  <div class="pattern"></div>
  <div class="container site-container footer-in">
    <div class="news" id="newsletter">
      <div class="row site-row align-items-center gy-4 gx-lg-5">
        <div class="col-12"><h2>Stay <em>connected</em></h2></div>
        <div class="col-12">
          <form id="newsForm" class="d-flex" novalidate aria-label="Newsletter sign-up">
            <label class="visually-hidden" for="n-email">Email address</label>
            <input id="n-email" class="form-control news-input" type="email" placeholder="Your email address" autocomplete="email">
            <button class="btn site-btn btn-sun" type="submit">Subscribe</button>
          </form>
          <!-- "I'm not a robot" (assets/js/recaptcha.js; appears once the visitor starts using the form) -->
          <div class="form-captcha news-captcha" id="newsCaptcha" hidden></div>
          <p class="news-status" id="newsStatus" role="status" hidden></p>
        </div>
      </div>
    </div>
    <div class="f-grid">
      <div class="row site-row gy-4 gx-lg-5">
        <div class="col-12">
          <div class="f-brand">
            <a class="brand" href="<?= home_url() ?>" aria-label="Stepney Shah Jalal Mosque, home"><img class="brand-logo" src="assets/images/logo-full.png" alt="Stepney Shahjalal Mosque &amp; Cultural Centre" width="312" height="99" loading="lazy"></a>
            <p>A mosque and community centre in Stepney Green, serving worshippers, families and neighbours through prayer, education and care since 1985. Registered charity no. 1079423.</p>
            <div class="socials d-flex">
          <a href="https://www.facebook.com/stepneyshahjalalmosque" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h-2a4 4 0 0 0-4 4v3H7v4h2v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z"/></svg></a>
          <a href="https://www.youtube.com/@stepneyshahjalalmosquecult5709" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/></svg></a>
          <a class="store" href="https://apps.apple.com/gb/app/stepney-shahjalal-mosque/id1249648979" target="_blank" rel="noopener" aria-label="Download on the App Store"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg><span><small>Download on the</small>App Store</span></a>
          <a class="store" href="https://play.google.com/store/apps/details?id=uk.co.signsoft.stepneyshahjalalmosque" target="_blank" rel="noopener" aria-label="Get it on Google Play"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#00d7fe" d="M3.6 2.2 13.4 12l-9.8 9.8c-.4-.2-.6-.6-.6-1.1V3.3c0-.5.2-.9.6-1.1z"/><path fill="#00f076" d="M3.6 2.2c.4-.2.8-.2 1.2 0L17 8.4 13.4 12z"/><path fill="#ff3a44" d="M13.4 12 17 15.6 4.8 21.8c-.4.2-.8.2-1.2 0z"/><path fill="#ffce00" d="M17 8.4l3.6 2.1c.9.5.9 1.6 0 2.1L17 15.6 13.4 12z"/></svg><span><small>Get it on</small>Google Play</span></a>
            </div>
          </div>
        </div>
        <div class="col-12 f-cols-col"><nav class="f-cols row site-row row-cols-2 row-cols-md-4" aria-label="Footer">
          <div class="col"><h3>Explore</h3><a href="about">About Us</a><a href="services">What We Do</a><a href="trustees">Trustees</a><a href="events">News</a><a href="donor-wall">Donor Wall</a><a href="timetable">Prayer Timetable</a><a href="<?= home_url('#faq') ?>">FAQs</a></div>
          <div class="col"><h3>Get involved</h3><a href="<?= home_url('#donate') ?>" data-give="Zakat">Pay Zakat</a><a href="services">Madrasa enrolment</a><a href="contact">Volunteer</a><a href="#newsletter">Newsletter</a></div>
          <?php if (is_home()): ?>
          <div class="col"><h3>Today</h3><span>Fajr <span class="tnum" data-pt="Fajr"></span></span><span>Dhuhr <span class="tnum" data-pt="Dhuhr"></span></span><span>Asr <span class="tnum" data-pt="Asr"></span></span><span>Maghrib <span class="tnum" data-pt="Maghrib"></span></span><span>Isha <span class="tnum" data-pt="Isha"></span></span></div>
<?php else: ?>
          <div class="col"><h3>Legal</h3><a href="privacy-policy">Privacy Policy</a><a href="privacy-policy#cookies">Cookies</a><button class="ck-open" type="button" data-cookie-settings>Cookie settings</button></div>
<?php endif; ?>
          <div class="col"><h3>Contact</h3><span class="f-ct"><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg><span>Stepney Shahjalal Mosque<br>81-83 Duckett Street<br>London, E1 4TD<br>United Kingdom</span></span><a class="f-ct" href="tel:+442072658603"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><span>020 7265 8603</span></a><a class="f-ct" href="tel:+447442490694"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><span>07442 490694</span></a><a class="f-ct" href="mailto:info@stepneyshahjalalmosque.org.uk"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><span>info@<wbr>stepneyshahjalalmosque.org.uk</span></a></div>
        </nav></div>
      </div>
    </div>
    <div class="legal d-flex flex-wrap justify-content-between">
      <span>© <span id="year"><?= date('Y') ?></span> Stepney Shah Jalal Mosque. All rights reserved.</span>
      <span class="credit">Designed &amp; Developed by <a href="https://www.signsoft.co.uk" target="_blank" rel="noopener">Sign Soft Ltd.</a></span>
      <nav aria-label="Legal"><a href="privacy-policy">Privacy Policy</a><button class="ck-open" type="button" data-cookie-settings>Cookie settings</button><a href="<?= home_url() ?>">Terms &amp; Conditions</a></nav>
    </div>
  </div>
</footer>
<?php endif; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="<?= asset('assets/js/config.js') ?>"></script>
<script src="<?= asset('assets/js/recaptcha.js') ?>"></script>
<?php if (!in_app()): /* inside the app: no notices popup, cookie banner or visit counting, and the app has its own prayer times */ ?>
<script src="<?= asset('assets/js/notices.js') ?>" defer></script>
<script src="<?= asset('assets/js/live-audio.js') ?>" defer></script>
<script src="<?= asset('assets/js/consent.js') ?>"></script>
<script src="<?= asset('assets/js/prayer-times.js') ?>"></script>
<?php if (!is_home()): ?>
<script src="<?= asset('assets/js/next-prayer.js') ?>"></script>
<?php endif; ?>
<?php endif; ?>
<?php foreach ($page['scripts'] ?? [] as $src): ?>
<script src="<?= asset($src) ?>"></script>
<?php endforeach; ?>
<?php if (in_app()): ?>
<script>
/* Inside the mobile app: links to other pages open outside the app (the app passes
   them to the phone's browser) instead of inside this screen. (The background pattern is set in theme.css.) */
(function () {
  'use strict';
  document.addEventListener('click', (e) => {
    const a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.target) return;
    const href = a.getAttribute('href') || '';
    if (href === '' || href.charAt(0) === '#' || /^(javascript|tel|mailto):/i.test(href)) return;
    a.target = '_blank';
    a.rel = 'noopener';
  });
})();
</script>
<?php else: ?>
<script src="<?= asset('assets/js/newsletter.js') ?>"></script>
<?php endif; ?>
<?php if (!is_home() && !in_app()): ?>
<script>
(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const y = $('#year'); if (y) y.textContent = new Date().getFullYear();
  $('#siteHeader').classList.add('solid');
})();
</script>
<?php endif; ?>
<?= $page['after'] ?? '' ?>
<?php if (!in_app()): ?>
<script src="<?= asset('assets/js/ui.js') ?>"></script>
<?php endif; ?>
<?php if (uses_donations()): /* not inside the app on pages without donation forms (no quick donate button or basket there) */ ?>
<!-- Initialize Donation App (settings in assets/js/donation.js, shared by all pages) -->
<script src="https://donations.signsoft.co.uk/web-apps/v1/live/init.js?v=0.1041"></script>
<script src="<?= asset('assets/js/donation.js') ?>"></script>
<?php endif; ?>
<?php if (!in_app()): /* inside the app, the app shows its own loading screen */ ?>
<script src="<?= asset('assets/js/loading.js') ?>"></script>
<?php endif; ?>

</body>
</html>
