/* Stepney Shah Jalal Mosque: live audio player (e.g. Mixlr) just above the footer (includes/footer.php).
   Always shown. Same rules as the app's Live Stream screen (app/assets/js/live.js), from the admin panel (Live Audio):
   GET /api/public/live-audio -> { success, enabled, custom, src, height }
     switch on (enabled) and embed code entered (custom): that player
     switch off, no code, or the settings can't be loaded: the default player (as in footer.php) */
(function () {
  'use strict';
  const box = document.getElementById('liveAudioBox');
  if (!box) return;
  const API = (window.HIUK_API || 'https://manage.stepneyshahjalalmosque.org.uk/api/public') + '/live-audio';
  const DEFAULT = { src: 'https://channel-246140.mixlr.com/embed', height: '200px' };

  function player(p) {
    let f = box.querySelector('iframe');
    if (!f || f.getAttribute('src') !== p.src) {
      // the iframe is built here from the address and height only
      f = document.createElement('iframe');
      f.src = p.src;
      f.title = 'Stepney Shahjalal Mosque live audio';
      f.setAttribute('frameborder', '0');
      f.setAttribute('scrolling', 'no');
      f.setAttribute('width', '100%');
      f.loading = 'lazy';
      box.replaceChildren(f);
    }
    f.setAttribute('height', p.height);
  }

  fetch(API, { headers: { Accept: 'application/json' } })
    .then((r) => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then((d) => {
      const own = d && d.success && d.enabled && d.custom && /^https:\/\//i.test(d.src || '');
      player(own ? { src: d.src, height: /^\d{2,4}(px|%)$/.test(d.height || '') ? d.height : '200px' } : DEFAULT);
    })
    .catch(() => player(DEFAULT));
})();
