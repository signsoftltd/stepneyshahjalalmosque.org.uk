/* Stepney Shah Jalal Mosque app: the website's countdown notice (admin panel > Notices > Countdown notice),
   as a card on the home screen just above the Makrooh times card. Same settings as on the website:
   GET /api/public/notices -> countdown: { enabled, title, target, done_text, button: { text, link } | null }.
   Counts down the days, hours, minutes and seconds to target; when the time comes it shows done_text
   (the API stops sending it at the end of that day), or goes if there is none. Hidden offline or when off.
   The button's link is a website page or address, opened in the phone's browser. */
(function () {
  'use strict';
  // runs each time this screen is shown; v ends its timers and listeners when it goes (nav.js)
  HIUK.view(function (v) {
    const CFG = window.HIUK_CONFIG || {};
    const { esc } = HIUK.util;
    const BASE = CFG.webBase || 'https://stepneyshahjalalmosque.org.uk/';
    const card = document.getElementById('cdCard');
    if (!card || !CFG.apiUrl) return;

    // the button's link: the full address (a page of the website, or as typed)
    function webLink(link) {
      link = String(link || '').trim();
      if (/^(mailto:|tel:)/i.test(link)) return link;
      try { return new URL(link.replace(/^\.?\//, ''), BASE).href; } catch (e) { return BASE; }
    }
    // the apps open it outside: Android.openLink(url), or { action: 'openLink', url } to the iOS script message handler
    function openLink(url) {
      if (window.Android && typeof window.Android.openLink === 'function') { window.Android.openLink(url); return true; }
      const ios = window.webkit && window.webkit.messageHandlers && window.webkit.messageHandlers.actionMessageHandler;
      if (ios) { ios.postMessage({ action: 'openLink', url }); return true; }
      return false;
    }

    function show(c) {
      const target = Date.parse(c.target);
      if (!isFinite(target)) return;
      const title = String(c.title || '').trim();
      const btn = c.button && c.button.text ? c.button : null;
      const url = btn ? webLink(btn.link) : '';
      const unit = (k, label) => `<span class="cd-u" data-cd="${k}"><b>0</b><small>${label}</small></span>`;
      card.innerHTML = `${title ? `<h2 class="cd-title">${esc(title)}</h2>` : ''}
        <div class="cd-clock" role="timer" aria-live="off">${unit('d', 'days')}${unit('h', 'hrs')}${unit('m', 'min')}${unit('s', 'sec')}</div>
        ${btn ? `<a class="btn-main cd-btn" href="${esc(url)}"${/^(mailto:|tel:)/i.test(url) ? '' : ' target="_blank" rel="noopener"'}>${esc(btn.text)}</a>` : ''}`;
      const b = card.querySelector('.cd-btn');
      if (b) b.addEventListener('click', (e) => { if (b.target === '_blank' && openLink(b.href)) e.preventDefault(); });

      const part = (k) => card.querySelector(`[data-cd="${k}"]`);
      const set = (k, n, one, many) => { const u = part(k); u.querySelector('b').textContent = k === 'd' ? String(n) : String(n).padStart(2, '0'); u.querySelector('small').textContent = n === 1 ? one : many; };
      let timer = 0;
      function done() {
        clearInterval(timer);
        const text = String(c.done_text || '').trim();
        if (!text) { card.hidden = true; card.innerHTML = ''; return; }
        const t = card.querySelector('.cd-title');
        if (t) t.remove();
        const msg = document.createElement('p');
        msg.className = 'cd-done';
        msg.textContent = text;
        card.querySelector('.cd-clock').replaceWith(msg);
      }
      function tick() {
        const left = Math.floor((target - Date.now()) / 1000);
        if (left <= 0) { done(); return; }
        const d = Math.floor(left / 86400), h = Math.floor(left % 86400 / 3600), m = Math.floor(left % 3600 / 60), s = left % 60;
        part('d').hidden = d === 0;
        set('d', d, 'day', 'days'); set('h', h, 'hr', 'hrs'); set('m', m, 'min', 'min'); set('s', s, 'sec', 'sec');
        card.querySelector('.cd-clock').setAttribute('aria-label', `${d ? d + (d === 1 ? ' day, ' : ' days, ') : ''}${h} hours, ${m} minutes`);
      }
      card.hidden = false;
      tick();
      if (card.querySelector('.cd-clock')) timer = v.every(tick, 1000);
    }

    fetch(CFG.apiUrl + '/notices', { headers: { Accept: 'application/json' } })
      .then((r) => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then((d) => { if (v.alive && d && d.success && d.countdown && d.countdown.enabled) show(d.countdown); })
      .catch(() => {}); // offline or no countdown: no card
  });
})();
