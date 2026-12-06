(function () {
  var body = document.body, loader = document.getElementById('loader'),
      burger = document.getElementById('burger'), video = document.querySelector('.hero-video');

  window.addEventListener('load', function () {
    setTimeout(function () { loader.classList.add('done'); }, 1200);
  });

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

  if (video) {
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
})();