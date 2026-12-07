/* Stepney Shah Jalal Mosque: live audio player (e.g. Mixlr) just above the footer (includes/footer.php).
   The page starts with the default player; the admin panel (Live Audio) says which player to show:
   GET /api/public/live-audio -> { success, enabled, custom, src, height } (the default player when the
   switch is off or there is no code). The player is always shown; if the settings can't be loaded the
   default stays. */
(function () {
  'use strict';
  const box = document.getElementById('liveAudioBox');
  if (!box) return;
  const API = (window.HIUK_API || 'https://manage.stepneyshahjalalmosque.org.uk/api/public') + '/live-audio';

  fetch(API, { headers: { Accept: 'application/json' } })
    .then((r) => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then((d) => {
      if (!d || !d.success || !/^https:\/\//i.test(d.src || '')) return;
      const height = /^\d{2,4}(px|%)$/.test(d.height || '') ? d.height : '200px';
      let f = box.querySelector('iframe');
      if (!f || f.getAttribute('src') !== d.src) {
        // the iframe is built here from the address and height only
        f = document.createElement('iframe');
        f.src = d.src;
        f.title = 'Stepney Shahjalal Mosque live audio';
        f.setAttribute('frameborder', '0');
        f.setAttribute('scrolling', 'no');
        f.setAttribute('width', '100%');
        f.loading = 'lazy';
        box.replaceChildren(f);
      }
      f.setAttribute('height', height);
    })
    .catch(() => {}); // keep the default player
})();
