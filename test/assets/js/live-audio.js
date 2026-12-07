/* Stepney Shah Jalal Mosque: live audio player (e.g. Mixlr) just above the footer (includes/footer.php).
   The player and its on/off switch are set in the admin panel (Live Audio):
   GET /api/public/live-audio -> { success, enabled, show, src, height }.
   Hidden when it is switched off, has no embed code, or can't be loaded. */
(function () {
  'use strict';
  const sec = document.getElementById('liveAudio');
  const box = document.getElementById('liveAudioBox');
  if (!sec || !box) return;
  const API = (window.HIUK_API || 'https://manage.stepneyshahjalalmosque.org.uk/api/public') + '/live-audio';

  fetch(API, { headers: { Accept: 'application/json' } })
    .then((r) => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then((d) => {
      if (!d || !d.success || !d.show || !/^https:\/\//i.test(d.src || '')) return;
      // the iframe is built here from the address and height only
      const f = document.createElement('iframe');
      f.src = d.src;
      f.title = 'Stepney Shahjalal Mosque live audio';
      f.setAttribute('frameborder', '0');
      f.setAttribute('scrolling', 'no');
      f.setAttribute('width', '100%');
      f.style.height = /^\d{2,4}(px|%)$/.test(d.height || '') ? d.height : '200px';
      f.loading = 'lazy';
      box.replaceChildren(f);
      sec.hidden = false;
    })
    .catch(() => {});
})();
