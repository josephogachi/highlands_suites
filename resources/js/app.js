(function () {
  var body = document.body, loader = document.getElementById('loader'),
      burger = document.getElementById('burger'), video = document.querySelector('.hero-video');

  // The oval fills as the page loads: it creeps toward 90%, then completes once everything is ready.
  var fill = 0, tick = setInterval(function () {
    fill += (90 - fill) * 0.08; loader.style.setProperty('--p', fill.toFixed(1) + '%');
  }, 100);
  var finish = function () {
    clearInterval(tick); loader.style.setProperty('--p', '100%');
    setTimeout(function () { loader.classList.add('done'); }, 650);
  };
  window.addEventListener('load', finish);
  setTimeout(finish, 4000); // never keep visitors waiting longer than this

  function setMenu(open) {
    body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open);
  }
  burger.addEventListener('click', function () { setMenu(!body.classList.contains('menu-open')); });
  document.querySelectorAll('#menu a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 820) setMenu(false); });

  var cin = document.getElementById('checkin'), cout = document.getElementById('checkout');
  if (cin && cout) cin.addEventListener('change', function () {
    var d = new Date(cin.value); d.setDate(d.getDate() + 1);
    cout.min = d.toISOString().slice(0, 10);
    if (cout.value && cout.value < cout.min) cout.value = cout.min;
  });

  if (video && navigator.connection && navigator.connection.saveData) {
    video.removeAttribute('autoplay'); video.preload = 'none'; // Data saver on: show the poster only.
  } else if (video) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) video.pause();
    else if (video.play) video.play().catch(function () {});
  }

  document.querySelectorAll('[data-rail]').forEach(function (rail) {
    var arrows = rail.parentNode.querySelectorAll('.arrows button');
    arrows.forEach(function (b) {
      b.addEventListener('click', function () {
        rail.scrollBy({ left: b.dataset.dir * rail.clientWidth * 0.8, behavior: 'smooth' });
      });
    });
  });

  if (window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.rmedia video').forEach(function (v) {
      var card = v.closest('.rcard');
      card.addEventListener('mouseenter', function () { v.play().catch(function () {}); });
      card.addEventListener('mouseleave', function () { v.pause(); v.currentTime = 0; });
    });
  }

  var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]')),
      box = document.getElementById('lightbox'), at = 0;
  if (box && items.length) {
    var img = box.querySelector('img'), cap = box.querySelector('figcaption');
    var show = function (i) {
      at = (i + items.length) % items.length;
      img.src = items[at].dataset.full; img.alt = items[at].dataset.caption || '';
      cap.textContent = items[at].dataset.caption || '';
    };
    items.forEach(function (el, i) { el.addEventListener('click', function () { show(i); box.showModal(); }); });
    var more = document.getElementById('pgal-more');
    if (more) more.addEventListener('click', function () { items[0].click(); });
    box.querySelector('.lb-close').addEventListener('click', function () { box.close(); });
    box.querySelector('.lb-prev').addEventListener('click', function () { show(at - 1); });
    box.querySelector('.lb-next').addEventListener('click', function () { show(at + 1); });
    box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
    box.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') show(at - 1);
      if (e.key === 'ArrowRight') show(at + 1);
    });
  }

  var qr = document.getElementById('qr');
  if (qr) {
    import('qrcode').then(function (m) {
      m.default.toCanvas(qr, qr.dataset.url, { width: 320, margin: 2, color: { dark: '#3b1d17', light: '#ffffff' } }, function () {
        document.getElementById('qr-download').href = qr.toDataURL('image/png');
      });
    });
    document.getElementById('qr-print').addEventListener('click', function () { window.print(); });
  }

  // Cookie notice: remembered in this browser.
  var cookie = document.getElementById('cookie'), seen = null;
  try { seen = localStorage.getItem('hs_cookie'); } catch (e) {}
  if (cookie && !seen) { cookie.hidden = false; body.classList.add('cookie-open'); }
  if (cookie) cookie.querySelector('button').addEventListener('click', function () {
    cookie.hidden = true; body.classList.remove('cookie-open');
    try { localStorage.setItem('hs_cookie', '1'); } catch (e) {}
  });

  // Promotion pop-up: appears after a few seconds, then not again for a week.
  var pop = document.getElementById('promo-pop');
  if (pop) {
    var key = 'hs_promo_' + pop.dataset.id, last = 0;
    try { last = +localStorage.getItem(key) || 0; } catch (e) {}
    if (Date.now() - last > 6048e5) setTimeout(function () {
      if (!document.querySelector('dialog[open]')) pop.showModal();
    }, 5000);
    pop.querySelectorAll('[data-close]').forEach(function (el) { el.addEventListener('click', function () { pop.close(); }); });
    pop.addEventListener('click', function (e) { if (e.target === pop) pop.close(); });
    pop.addEventListener('close', function () { try { localStorage.setItem(key, Date.now()); } catch (e) {} });
  }

  // Pause controls for moving content.
  document.querySelectorAll('[data-pause]').forEach(function (btn) {
    var paused = false, kind = btn.dataset.pause;
    btn.addEventListener('click', function () {
      paused = !paused;
      if (kind === 'video' && video) { paused ? video.pause() : video.play().catch(function () {}); }
      if (kind === 'marquee') document.querySelector('.marquee').classList.toggle('paused', paused);
      btn.textContent = paused ? 'Play' : 'Pause';
      btn.setAttribute('aria-label', (paused ? 'Play ' : 'Pause ') + (kind === 'video' ? 'background video' : 'moving logos'));
    });
  });

  // Room page: WhatsApp availability message, with the dates if the guest picked them.
  var waLink = document.getElementById('wa-link');
  if (waLink) {
    var waIn = document.getElementById('checkin'), waOut = document.getElementById('checkout');
    var waUpdate = function () {
      var msg = 'Hello ' + waLink.dataset.hotel + ', is the ' + waLink.dataset.room + ' available' +
        (waIn.value && waOut.value ? ' from ' + waIn.value + ' to ' + waOut.value : '') + '?';
      waLink.href = 'https://wa.me/' + waLink.dataset.number + '?text=' + encodeURIComponent(msg);
    };
    waIn.addEventListener('change', waUpdate); waOut.addEventListener('change', waUpdate);
  }
})();