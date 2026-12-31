<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=UTF-8');
$DATA = json_decode((string)file_get_contents(__DIR__ . '/content.json'), true);
if (!is_array($DATA)) {
    http_response_code(500);
    echo 'content.json ilegível';
    exit;
}
// Retire the previous setup link without replacing edited live copy.
foreach (['hero', 'download'] as $block) {
    if (($DATA[$block]['cta_href'] ?? '') === '/download/Monolog-1.0.0-setup.exe') {
        $DATA[$block]['cta_href'] = '/packages/Monolog-1.0.1-setup.exe';
        foreach (['cta_note', 'file'] as $field) {
            if (isset($DATA[$block][$field]) && is_string($DATA[$block][$field])) {
                $DATA[$block][$field] = str_replace('Monolog-1.0.0-setup.exe', 'Monolog-1.0.1-setup.exe', $DATA[$block][$field]);
            }
        }
    }
}
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function t(array $c, string $path): string {
    $v = $c;
    foreach (explode('.', $path) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) {
            return '';
        }
        $v = $v[$k];
    }
    return is_string($v) ? $v : '';
}
// O conteúdo editado no servidor mantém prioridade sobre as legendas da nova galeria.
function galleryText(array $data, string $key, string $fallback): string {
    static $original = [
        'kicker' => 'O programa, não um mockup inventado',
        'title' => 'Abres. Escreves. Fecha.',
        'lead' => 'Ecrãs reais do Monolog. Sem frases tuas à mostra — só a casa onde elas vivem.',
        'home_caption' => 'Home — o olhar calmo: notas, sequência, humores. Sem as tuas páginas à mostra.',
        'vault_caption' => 'Cofre — o journal trancado. Palavra-passe mestra ou PIN. O resto fica papel.',
        'calendar_caption' => 'Calendário de humores — o mês em quadrados. Só o clima do dia, sem o texto das noites.',
        'settings_caption' => 'Definições — idioma, tema papel, atalhos. O programa é teu, no teu PC.',
        'quotes_caption' => 'Citações — um sítio para frases. As que vês aqui são do próprio Monolog, não do teu caderno.',
        'tasks_caption' => 'Tarefas — lista de hoje, temporizador de foco, vazio à espera. Sem os nomes das tuas pastas.',
    ];
    $saved = t($data, 'shots.' . $key);
    return e($saved === '' || $saved === ($original[$key] ?? '') ? $fallback : $saved);
}
function p(array $c, string $path): string {
    return nl2br(e(t($c, $path)), false);
}
$dl = t($DATA, 'hero.cta_href') ?: '/packages/Monolog-1.0.1-setup.exe';
$dl2 = t($DATA, 'download.cta_href') ?: $dl;
$canon = 'https://monolog.danielpro.dev/';
$features = ['home','entries','tasks','habits','calendar','starred','archive','quotes','import','folders'];
$proofs = ['offline','aes','windows','account'];
?><!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
  <meta name="referrer" content="strict-origin">
  <meta http-equiv="Content-Security-Policy" content="base-uri 'none'; object-src 'none'">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(t($DATA,'meta.title')) ?></title>
<meta name="description" content="<?= e(t($DATA,'meta.description')) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:title" content="<?= e(t($DATA,'meta.og_title')) ?>">
<meta property="og:description" content="<?= e(t($DATA,'meta.og_description')) ?>">
<meta property="og:image" content="<?= e($canon) ?>assets/hero-3d.webp?v=2">
<meta name="theme-color" content="#F4EDE2">
<link rel="icon" href="/assets/favicon-32.png" type="image/png" sizes="32x32">
<link rel="icon" href="/favicon.ico" sizes="any">

<link rel="icon" href="/assets/favicon-48.png" type="image/png" sizes="48x48">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="apple-touch-icon" href="/assets/apple-touch.png">
<link rel="preload" href="/assets/fonts/fraunces-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/hero-3d.webp?v=2" as="image" fetchpriority="high">
<link rel="stylesheet" href="/css/site.css?v=journal-tour1">
<link rel="stylesheet" href="win-guide.css?v=1">
</head>
<body>
<div class="grain" aria-hidden="true"></div>
<a class="skip" href="#conteudo"><?= e(t($DATA,'nav.skip')) ?></a>

<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="/">
      <img src="/assets/icon.webp?v=2" width="256" height="256" alt="<?= e(t($DATA,'alts.icon')) ?>">
      <span>
        <strong><?= e(t($DATA,'nav.brand')) ?></strong>
        <small><?= e(t($DATA,'nav.brand_sub')) ?></small>
      </span>
    </a>
    <nav class="nav-links" aria-label="<?= e(t($DATA,'nav.brand')) ?>">
      <a href="#programa"><span data-en="The app"><?= e(t($DATA,'nav.link_shots')) ?></span></a>
      <a href="#funcionalidades"><span data-en="Features"><?= e(t($DATA,'nav.link_features')) ?></span></a>
      <a href="#porque"><span data-en="Why offline"><?= e(t($DATA,'nav.link_why')) ?></span></a>
      <a href="#sobre"><span data-en="About"><?= e(t($DATA,'nav.link_about')) ?></span></a>
      <button type="button" class="lang-toggle" id="lang-toggle" aria-label="Toggle language">
        <span class="lang-pt active">PT</span><span class="lang-divider">/</span><span class="lang-en">EN</span>
      </button>
      <span class="nav-apoiar" data-apoiar="nav"></span>
      <a class="btn" href="#descarregar" data-en="Download"><?= e(t($DATA,'nav.cta')) ?></a>
    </nav>
  </div>
</header>

<main id="conteudo">
  <section class="hero">
    <img class="hero-img" src="/assets/hero-3d.webp?v=2" width="1536" height="1024" alt="<?= e(t($DATA,'alts.hero')) ?>" fetchpriority="high" decoding="async" sizes="100vw">
    <div class="hero-veil" aria-hidden="true"></div>
    <div class="wrap hero-copy">
      <p class="hero-kicker"><span data-en="Journal for Windows · local · no account"><?= e(t($DATA,'hero.kicker')) ?></span></p>
      <h1><span data-en="Your journal."><?= e(t($DATA,'hero.title')) ?></span><?php if (t($DATA,'hero.title_em') !== ''): ?> <em><span data-en="Only on your computer."><?= e(t($DATA,'hero.title_em')) ?></span></em><?php endif; ?></h1>
      <p class="lead"><?= p($DATA,'hero.lead') ?></p>
      <div class="hero-actions">
        <a class="btn btn-lg" href="<?= e($dl) ?>"><span data-en="Download for Windows"><?= e(t($DATA,'hero.cta')) ?></span></a>
        <a class="scroll" href="#programa"><span data-en="See the app"><?= e(t($DATA,'hero.scroll')) ?></span></a>
      </div>
      <p class="cta-note"><span data-en="Monolog-1.0.1-setup.exe · portable version also available"><?= e(t($DATA,'hero.cta_note')) ?></span></p>
    </div>
  </section>

  <section class="proof" aria-label="<?= e(t($DATA,'proof.aria')) ?>">
    <div class="wrap proof-in">
<?php foreach ($proofs as $k): ?>
    <article>
      <h3><span data-en="<?= e(['offline'=>'Offline','aes'=>'AES Vault','windows'=>'Windows','account'=>'No account'][$k] ?? '') ?>"><?= e(t($DATA,"proof.{$k}_label")) ?></span></h3>
      <p><span data-en="<?= e(['offline'=>'Works without Wi-Fi. Always. The network is not invited.','aes'=>'Your password. Your disk. Nobody else has the key.','windows'=>'A program on your computer. Not a website with a login.','account'=>'No signup. We do not track you. There is no server.'][$k] ?? '') ?>"><?= e(t($DATA,"proof.{$k}_text")) ?></span></p>
    </article>
<?php endforeach; ?>
    </div>
  </section>

  <section class="section" id="programa">
    <div class="wrap">
      <p class="kicker" data-en="Inside Monolog"><?= galleryText($DATA, 'kicker', 'Por dentro do Monolog') ?></p>
      <h2 data-en="A day in your journal."><?= galleryText($DATA, 'title', 'Um dia no teu diário.') ?></h2>
      <figure class="journal-film" id="demonstracao">
        <figcaption>
          <span class="film-copy" id="film-caption"><span data-en="Pick up your last note.">Retoma a última nota.</span>
            <span hidden data-en="Write about your day.">Escreve sobre o teu dia.</span>
            <span hidden data-en="Explore your mood calendar.">Consulta o calendário de humores.</span>
            <span hidden data-en="Check off a task.">Marca uma tarefa como concluída.</span>
            <span hidden data-en="Lock your journal when you leave.">Bloqueia o diário ao sair.</span></span>
          <span class="film-time" aria-hidden="true">00:00 / 00:20</span>
        </figcaption>
        <video muted playsinline loop preload="none" controls width="1440" height="900"
          src="/assets/tour/diario.mp4" poster="/assets/tour/home.webp"
          aria-label="Monolog" aria-describedby="film-caption"></video>
        <div class="film-ui" hidden>
          <div class="film-progress"><div></div></div>
          <div class="film-buttons">
            <button type="button" class="film-toggle" aria-label="Reproduzir">▶</button>
            <div class="chapters"><button type="button" data-start="0" data-en="Home">Início</button>
              <button type="button" data-start="4" data-en="Writing">Escrita</button>
              <button type="button" data-start="8" data-en="Moods">Humores</button>
              <button type="button" data-start="12" data-en="Tasks">Tarefas</button>
              <button type="button" data-start="16" data-en="Vault">Cofre</button></div>
            <button type="button" class="film-full" aria-label="Ecrã inteiro">
              <svg viewBox="0 0 24 24" width="19" height="19" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M3 9V3H9M15 3H21V9M21 15V21H15M9 21H3V15"/></svg>
            </button>
          </div>
        </div>
      </figure>
      <p class="film-note" data-en="Illustrated tour with sample entries · 20 seconds"><?= galleryText($DATA, 'lead', 'Demonstração com entradas de exemplo · 20 segundos') ?></p>
      <h3 class="album-title" data-en="Explore the app">Explora a aplicação</h3>
      <p class="album-hint" data-en="Select a screen to enlarge it.">Escolhe uma captura para a ampliar.</p>
      <div class="shots-grid">
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/home.webp" width="1440" height="900" alt="Monolog · Início" data-alt-en="Monolog · Home" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Home">Início</strong><span data-en="Resume a recent note or start a new page."><?= galleryText($DATA, 'home_caption', 'Retoma uma nota recente ou começa uma nova página.') ?></span></figcaption>
        </figure>
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/calendar.webp" width="1440" height="900" alt="Monolog · Calendário de humores" data-alt-en="Monolog · Mood calendar" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Mood calendar">Calendário de humores</strong><span data-en="See how you felt throughout the month."><?= galleryText($DATA, 'calendar_caption', 'Vê como te sentiste ao longo do mês.') ?></span></figcaption>
        </figure>
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/quotes.webp" width="1440" height="900" alt="Monolog · Citações" data-alt-en="Monolog · Quotes" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Quotes">Citações</strong><span data-en="Keep favourite quotes and search by author."><?= galleryText($DATA, 'quotes_caption', 'Guarda as tuas frases preferidas e pesquisa por autor.') ?></span></figcaption>
        </figure>
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/tasks.webp" width="1440" height="900" alt="Monolog · Tarefas" data-alt-en="Monolog · Tasks" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Tasks">Tarefas</strong><span data-en="Plan the day and start a focus session."><?= galleryText($DATA, 'tasks_caption', 'Organiza o dia e inicia uma sessão de foco.') ?></span></figcaption>
        </figure>
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/settings.webp" width="1440" height="900" alt="Monolog · Definições" data-alt-en="Monolog · Settings" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Settings">Definições</strong><span data-en="Choose the language and look of your journal."><?= galleryText($DATA, 'settings_caption', 'Escolhe o idioma e o tema do teu caderno.') ?></span></figcaption>
        </figure>
        <figure class="shot">
          <div class="chrome">
            <img src="/assets/tour/vault.webp" width="1440" height="900" alt="Monolog · Cofre" data-alt-en="Monolog · Vault" loading="lazy" decoding="async">
          </div>
          <figcaption><strong data-en="Vault">Cofre</strong><span data-en="Lock your journal with a password or PIN."><?= galleryText($DATA, 'vault_caption', 'Bloqueia o diário com palavra-passe ou PIN.') ?></span></figcaption>
        </figure>
      </div>
    </div>
  </section>

  <dialog id="viewer" aria-labelledby="viewer-label">
    <div class="viewer-bar">
      <strong id="viewer-label"></strong>
      <button type="button" data-step="-1" aria-label="Anterior">←</button>
      <button type="button" data-step="1" aria-label="Seguinte">→</button>
      <button type="button" data-close aria-label="Fechar">×</button>
    </div>
    <img alt="">
  </dialog>
  <script>
  (() => {
    const viewer = document.querySelector('#viewer');
    if (!viewer.showModal) return;
    const photo = viewer.querySelector('img');
    const shots = [...document.querySelectorAll('.shot img')];
    let current = 0;
    function show(index) {
      current = (index + shots.length) % shots.length;
      const img = shots[current];
      photo.src = img.src;
      photo.alt = img.alt;
      document.getElementById('viewer-label').textContent = (current + 1) + ' / ' + shots.length + ' · Monolog';
      const labels = document.documentElement.lang === 'en' ? ['Previous', 'Next', 'Close'] : ['Anterior', 'Seguinte', 'Fechar'];
      viewer.querySelectorAll('button').forEach((btn, i) => btn.setAttribute('aria-label', labels[i]));
      if (!viewer.open) viewer.showModal();
    }
    shots.forEach((img, i) => {
      const open = document.createElement('button');
      open.type = 'button';
      open.className = 'shot-open';
      open.setAttribute('aria-haspopup', 'dialog');
      img.replaceWith(open);
      open.append(img);
      open.onclick = () => show(i);
    });
    viewer.querySelectorAll('[data-step]').forEach(btn => btn.onclick = () => show(current + Number(btn.dataset.step)));
    viewer.onkeydown = event => {
      if (event.key === 'ArrowLeft') show(current - 1);
      if (event.key === 'ArrowRight') show(current + 1);
    };
    viewer.onclick = event => {
      if (event.target === viewer || event.target.hasAttribute('data-close')) viewer.close();
    };
  })();
  </script>

  <section class="section features" id="funcionalidades">
    <div class="wrap">
      <p class="kicker"><span data-en="What's inside"><?= e(t($DATA,'features.kicker')) ?></span></p>
      <h2><span data-en="A notebook with drawers. The drawer is not in the cloud."><?= e(t($DATA,'features.title')) ?></span></h2>
      <p class="lead"><?= p($DATA,'features.lead') ?></p>
      <div class="feat-grid">
<?php foreach ($features as $k): ?>
        <article class="feat">
          <h3><?= e(t($DATA,"features.{$k}_title")) ?></h3>
          <p><?= e(t($DATA,"features.{$k}_text")) ?></p>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="porque">
    <div class="wrap">
      <p class="kicker"><span data-en="Manifesto"><?= e(t($DATA,'why.kicker')) ?></span></p>
      <h2><span data-en="Why offline. Why only on your computer."><?= e(t($DATA,'why.title')) ?></span></h2>
      <div class="why-grid">
        <div class="why-copy">
          <p><?= p($DATA,'why.p1') ?></p>
          <p><?= p($DATA,'why.p2') ?></p>
          <p><?= p($DATA,'why.p3') ?></p>
        </div>
        <div class="why-cards">
          <article class="why-card">
            <img src="/assets/vault-3d.webp?v=2" width="1400" height="933" alt="<?= e(t($DATA,'alts.vault3d')) ?>" loading="lazy" decoding="async">
            <div>
              <h3><?= e(t($DATA,'why.vault_title')) ?></h3>
              <p><?= e(t($DATA,'why.vault_text')) ?></p>
            </div>
          </article>
          <article class="why-card">
            <img src="/assets/offline-3d.webp?v=2" width="1400" height="933" alt="<?= e(t($DATA,'alts.offline3d')) ?>" loading="lazy" decoding="async">
            <div>
              <h3><?= e(t($DATA,'why.offline_title')) ?></h3>
              <p><?= e(t($DATA,'why.offline_text')) ?></p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>


  <section class="section about" id="sobre">
    <div class="wrap">
      <p class="kicker"><?= e(t($DATA,'about.kicker')) ?></p>
      <h2><?= e(t($DATA,'about.title')) ?></h2>
      <div class="about-grid">
        <aside class="about-card">
          <img src="/assets/icon.webp?v=2" width="256" height="256" alt="<?= e(t($DATA,'alts.icon')) ?>">
          <strong><?= e(t($DATA,'about.name')) ?></strong>
          <span><?= e(t($DATA,'about.role')) ?></span>
        </aside>
        <div class="about-copy">
          <p><?= p($DATA,'about.p1') ?></p>
          <p><?= p($DATA,'about.p2') ?></p>
          <p><?= p($DATA,'about.p3') ?></p>
          <p><a class="btn" href="<?= e(t($DATA,'about.cta_href')) ?>"><?= e(t($DATA,'about.cta')) ?></a></p>
        </div>
      </div>
    </div>
  </section>

  <section class="download" id="descarregar">
    <div class="wrap">
      <p class="kicker"><span data-en="Windows 10 and 11"><?= e(t($DATA,'download.kicker')) ?></span></p>
      <h2><span data-en="Take the notebook to disk."><?= e(t($DATA,'download.title')) ?></span></h2>
      <p class="lead"><?= p($DATA,'download.lead') ?></p>
      <p><a class="btn btn-lg btn-ghost" href="<?= e($dl2) ?>"><span data-en="Download Monolog 1.0"><?= e(t($DATA,'download.cta')) ?></span></a></p>
      <p class="file"><?= e(t($DATA,'download.file')) ?></p>
      <p class="note"><span data-en="A portable version is also available: the journal can live on a USB stick."><?= e(t($DATA,'download.note')) ?></span></p>
      <p class="note"><span data-en="Windows. No account. No cloud. No server permission."><?= e(t($DATA,'download.reqs')) ?></span></p>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <div>
      <strong><?= e(t($DATA,'footer.brand')) ?></strong>
      <span class="tag"><?= e(t($DATA,'footer.tag')) ?></span>
    </div>
    <p class="foot-line"><span data-en="Local journal for Windows. Your words stay where you wrote them."><?= e(t($DATA,'footer.line')) ?></span></p>
    <p class="foot-meta"><span data-en="A desktop program. Not a service."><?= e(t($DATA,'footer.credit')) ?></span></p>
    <p class="foot-meta"><?= e(t($DATA,'footer.url')) ?></p>
    <p class="foot-meta" data-apoiar></p>
  </div>
</footer>
<script data-accent="#3F5C45" data-variant="free" src="/assets/apoiar.js?v=3.0.0" data-theme="light" defer></script>

<script>
(function () {
  var toggle = document.getElementById('lang-toggle');
  if (!toggle) return;
  var ptBtn = toggle.querySelector('.lang-pt');
  var enBtn = toggle.querySelector('.lang-en');
  var lang = localStorage.getItem('lang') || 'pt';
  function apply(langCode) {
    lang = langCode;
    localStorage.setItem('lang', lang);
    ptBtn.classList.toggle('active', lang === 'pt');
    enBtn.classList.toggle('active', lang === 'en');
    document.documentElement.lang = lang === 'en' ? 'en' : 'pt';
    document.querySelectorAll('[data-en]').forEach(function (el) {
      if (!el.hasAttribute('data-pt')) el.setAttribute('data-pt', el.textContent);
      el.textContent = lang === 'en' ? el.getAttribute('data-en') : el.getAttribute('data-pt');
    });
  }
  toggle.addEventListener('click', function () { apply(lang === 'pt' ? 'en' : 'pt'); });
  if (lang === 'en') apply('en');
})();
</script>

<script defer src="/assets/journal-tour.js?v=1"></script>
<script defer src="/dp-site.js?v=3"></script>
<script defer src="win-guide.js?v=2"></script>
<script defer src="./experience.js?v=1"></script>
</body>
</html>
