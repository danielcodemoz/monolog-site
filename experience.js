(() => {
  'use strict';
  const app='monolog';
  // Fixed categories only. No visitor identifier, note text, filename or key press.
  const sent=new Set();
  function send(kind,raw=false){
    if(location.hostname!==app+'.danielpro.dev'||navigator.doNotTrack==='1'||navigator.globalPrivacyControl||sent.has(kind))return;
    sent.add(kind);
    fetch('https://danielpro.dev/platform-info.php?app='+app,{method:'POST',body:raw?kind:'exp-'+kind,credentials:'omit',referrerPolicy:'no-referrer',redirect:'error',keepalive:true}).catch(()=>{});
  }
  const ua=navigator.userAgent;
  send(/iPad|Tablet|Android(?!.*Mobile)/i.test(ua)?'tablet':/Mobile/i.test(ua)?'mobile':'desktop');
  document.addEventListener('timeupdate',event=>{
    const v=event.target;
    if(v.tagName!=='VIDEO'||document.hidden||v.paused||!(v.duration>0)||v.currentTime<1||/safety|guide/.test(v.id))return;
    const rect=v.getBoundingClientRect();
    if(rect.height>0&&rect.top<innerHeight-30&&rect.bottom>30)send('video-'+Math.min(5,1+Math.floor(5*v.currentTime/v.duration)));
  },true);
  const host=document.createElement('div');
  host.id='try-'+app;
  const root=host.attachShadow({mode:'open'});
  const $=q=>root.querySelector(q);
  const reduce=matchMedia('(prefers-reduced-motion: reduce)');
  const en=()=>document.documentElement.lang.startsWith('en');
  const t=(pt,eng)=>en()?eng:pt;
  function update(){
    root.querySelectorAll('[data-en]').forEach(el=>{
      if(!el.dataset.pt)el.dataset.pt=el.textContent;
      el.textContent=t(el.dataset.pt,el.dataset.en);
    });
    const html=document.documentElement;
    host.toggleAttribute('dark',(app==='mediapulse'&&html.dataset.theme!=='light')||html.dataset.theme==='dark'||html.classList.contains('dark')||document.body.classList.contains('dark'));
  }
  function show(anchor,colour,body,custom){
    if(!anchor)return;
    anchor.after(host);
    root.innerHTML='<style>'+base+custom+'</style>'+body;
    host.style.setProperty('--accent',colour);
    update();
    const observer=new MutationObserver(update);
    for(const node of [document.documentElement,document.body])observer.observe(node,{attributes:true,attributeFilter:['lang','class','data-theme']});
  }
  const base=`
  :host{display:block;position:relative;--bg:#fff;--ink:#1a273a;--dim:#526177;--tint:color-mix(in srgb,var(--accent) 9%,var(--bg));color:var(--ink);font:inherit;line-height:1.45}
  :host([dark]){--bg:#182132;--ink:#edf3ff;--dim:#b8c7de;--tint:#232f45}
  *{box-sizing:border-box}
  section{width:min(1100px,92%);margin:40px auto;padding:clamp(18px,3.6vw,52px);border-radius:26px;background:var(--tint);display:grid;grid-template-columns:1fr 1.12fr;gap:clamp(20px,4vw,64px);align-items:center}
  section>*{min-width:0}
  h2{font:inherit;font-size:clamp(23px,3vw,36px);font-weight:750;line-height:1.14;letter-spacing:-.03em;margin:10px 0 14px}
  small{font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase}
  p{font-size:15px;color:var(--dim);margin:8px 0 17px}
  .sheet{background:var(--bg);padding:clamp(14px,2.4vw,28px);border-radius:17px;box-shadow:0 14px 38px #152b4b12}
  button,select,textarea,input{font:inherit;color:inherit;font-size:15px;accent-color:var(--accent)}
  button,select{font-weight:600;cursor:pointer;border:1px solid #8591a657;border-radius:10px;padding:9px 14px;background:var(--bg)}
  button.main,button[aria-pressed=true]{background:var(--accent);color:white;border-color:transparent}
  button:hover{filter:brightness(.94)}button:disabled{opacity:.7;cursor:wait}
  .row{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
  :focus-visible{outline:3px solid #508af5;outline-offset:2px}
  @media(max-width:720px){section{grid-template-columns:1fr;margin:22px auto}button,select{font-size:14px;padding:9px 11px}}
  @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
  `;
  show(document.querySelector('.proof'),'#42634f',`
  <section><div><small data-en="A page of your own">Uma página tua</small>
  <h2 data-en="How was your day?">Como foi o teu dia?</h2>
  <p data-en="Try the journal. This sample stays on this page and disappears when you reload.">Experimenta o diário. O texto fica nesta página e desaparece quando a recarregares.</p>
  <div class="row"><button data-en="Calm" aria-pressed="true">Tranquilo</button><button data-en="Happy" aria-pressed="false">Feliz</button><button data-en="Reflective" aria-pressed="false">Pensativo</button></div></div>
  <div class="sheet"><div class="row"><b></b><select aria-label="Papel / Paper"><option data-en="Ivory">Marfim</option><option data-en="Mint">Menta</option><option data-en="Sky">Céu</option></select></div>
  <div class="notebook"><span data-en="Today I want to remember…">Hoje quero lembrar-me de…</span>
  <textarea aria-label="Nota / Note" spellcheck="false" autocomplete="off" maxlength="400"></textarea></div>
  <div class="row"><output>0 / 400</output><button class="main" data-en="Turn page">Virar página</button></div></div></section>`,`
  section{--tint:#e6dfd0;--ink:#372b20;--dim:#604e40;font-family:system-ui}
  h2,.notebook{font-family:Fraunces,Georgia,serif}
  .sheet{background:#fffaf0;transform-origin:left;box-shadow:4px 4px 0 #ccbcaa,8px 8px 0 #b9a28d,0 16px 28px #55371c24}
  .sheet .row{justify-content:space-between}output{font-size:12px}
  .notebook{position:relative;margin:16px 0;background:repeating-linear-gradient(transparent 0 29px,#85796142 29px 30px)}
  textarea{display:block;resize:vertical;width:100%;height:120px;background:transparent;border:0;padding:0;font:italic 17px/30px Georgia}
  .notebook span{position:absolute;pointer-events:none;font:italic 16px/30px Georgia;white-space:nowrap;overflow:hidden;max-width:100%;animation:write 3s steps(28) both;opacity:.68}
  @keyframes write{from{width:0}to{width:100%}}
  `);
  if(!$('.sheet'))return;
  const notes=['',''];let page=0;
  function paint(){
    $('textarea').value=notes[page];
    $('.notebook span').hidden=!!notes[page];
    $('output').textContent=notes[page].length+' / 400';
    $('b').textContent='0'+(page+1)+'   ·   '+['☾','☀','☁'][[...root.querySelectorAll('button[aria-pressed]')].findIndex(b=>b.ariaPressed==='true')];
  }
  paint();
  $('textarea').oninput=e=>{notes[page]=e.target.value;$('output').textContent=notes[page].length+' / 400';$('.notebook span').hidden=!!notes[page];send('note');};
  $('select').onchange=e=>{$('.sheet').style.background=['#fffaf0','#e5f7eb','#e6f0fc'][e.target.selectedIndex];send('paper');};
  root.querySelectorAll('[aria-pressed]').forEach(b=>b.onclick=()=>{root.querySelectorAll('[aria-pressed]').forEach(el=>el.ariaPressed=String(b===el));paint();send('mood');});
  $('.main').onclick=()=>{
    if(!reduce.matches)$('.sheet').animate([{transform:'perspective(750px) rotateY(0)'},{transform:'perspective(750px) rotateY(-42deg)',opacity:.6},{transform:'rotateY(0)'}],{duration:440});
    page=1-page;paint();send('demo');
  };
})();
