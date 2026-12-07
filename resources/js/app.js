(function () {
  var body = document.body, loader = document.getElementById('loader'),
      burger = document.getElementById('burger'), video = document.querySelector('.hero-video');

  // Hide the loader shortly after the page loads, and never keep visitors waiting more than 3.5 seconds.
  var hideLoader = function () { loader.classList.add('done'); };
  window.addEventListener('load', function () { setTimeout(hideLoader, 1000); });
  setTimeout(hideLoader, 3500);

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
})();