(() => {
  const root = document.querySelector('#demonstracao');
  const film = root.querySelector('video');
  const ui = root.querySelector('.film-ui');
  const toggle = root.querySelector('.film-toggle');
  const full = root.querySelector('.film-full');
  const steps = [...root.querySelectorAll('[data-start]')];
  const captions = [...root.querySelectorAll('.film-copy span')];
  const bar = root.querySelector('.film-progress div');
  const time = root.querySelector('.film-time');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let enabled = !reduced.matches;
  let inView = false;

  function update() {
    const t = film.currentTime;
    const active = steps.reduce((n, step, i) => t >= Number(step.dataset.start) ? i : n, 0);
    steps.forEach((step, i) => {
      step.setAttribute('aria-pressed', String(i === active));
      captions[i].hidden = i !== active;
    });
    time.textContent = '00:' + String(Math.floor(t)).padStart(2, '0') + ' / 00:20';
    bar.style.transform = 'scaleX(' + t / 20 + ')';
  }
  function labels() {
    const en = document.documentElement.lang === 'en';
    toggle.textContent = film.paused ? '▶' : 'Ⅱ';
    toggle.setAttribute('aria-label', film.paused ? (en ? 'Play' : 'Reproduzir') : (en ? 'Pause' : 'Pausar'));
    full.setAttribute('aria-label', en ? 'Full screen' : 'Ecrã inteiro');
    document.querySelectorAll('[data-alt-en]').forEach(img => {
      img.dataset.altPt ||= img.alt;
      img.alt = en ? img.dataset.altEn : img.dataset.altPt;
    });
  }
  function sync() {
    if (enabled && (inView || document.fullscreenElement === film) && !document.hidden) {
      film.play().catch(labels);
    } else film.pause();
  }
  function failed() {
    ui.hidden = true;
    film.controls = false;
    root.hidden = true;
    root.nextElementSibling.hidden = true;
  }
  film.addEventListener('error', failed);
  if (film.error) return failed();
  if (!('IntersectionObserver' in window)) return;
  film.controls = false;
  film.muted = true;
  ui.hidden = false;
  film.addEventListener('timeupdate', update);
  film.addEventListener('play', labels);
  film.addEventListener('pause', labels);
  toggle.onclick = () => {
    enabled = film.paused;
    sync();
  };
  steps.forEach(step => step.onclick = () => {
    film.currentTime = Number(step.dataset.start);
    update();
    if (!reduced.matches) enabled = true;
    sync();
  });
  if (film.requestFullscreen && document.fullscreenEnabled) {
    full.onclick = () => film.requestFullscreen().catch(() => { film.controls = true; });
    document.addEventListener('fullscreenchange', () => {
      film.controls = document.fullscreenElement === film;
      sync();
    });
  } else if (film.webkitEnterFullscreen) full.onclick = () => film.webkitEnterFullscreen();
  else full.hidden = true;
  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    sync();
  }).observe(film);
  document.addEventListener('visibilitychange', sync);
  reduced.addEventListener('change', () => { enabled = !reduced.matches; sync(); });
  new MutationObserver(labels).observe(document.documentElement, {attributes:true, attributeFilter:['lang']});
  labels();
  update();
})();
