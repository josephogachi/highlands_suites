(function () {
  var root = document.documentElement, hero = document.getElementById('top'),
      clock = document.getElementById('clock'), loader = document.getElementById('loader');

  window.addEventListener('load', function () {
    setTimeout(function () { loader.classList.add('done'); }, 1500);
  });

  function frame() {
    var max = hero.offsetHeight - window.innerHeight,
        t = Math.min(Math.max(window.scrollY / max, 0), 1),
        mins = Math.round((6 + t * 15) * 60), h = Math.floor(mins / 60), m = mins % 60;
    root.style.setProperty('--sky', t.toFixed(3));
    clock.textContent = ((h + 11) % 12 + 1) + ':' + String(m).padStart(2, '0') + (h < 12 ? ' am' : ' pm');
  }
  var ticking = false;
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(function () { frame(); ticking = false; }); }
  }, { passive: true });
  frame();
})();