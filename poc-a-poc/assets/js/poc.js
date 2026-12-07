const decision = document.getElementById('decisione-pitagorica');
const panel = document.getElementById('pitagorica');
function openDecision(){if(location.hash === '#pitagorica' && decision && panel){panel.hidden=false;decision.open=true;}}
window.addEventListener('hashchange',openDecision); openDecision();
document.querySelectorAll('a[href="#pitagorica"]').forEach(a=>a.addEventListener('click',()=>{if(decision && panel){panel.hidden=false;decision.open=true;}}));


// Carosello delle testimonianze, indipendente dal diario fotografico.
(() => {
  const root = document.querySelector('.voice-slider');
  if (!root) return;
  const cards = [...root.querySelectorAll('.voice-card')];
  const controls = root.querySelector('.voice-controls');
  const status = root.querySelector('.voice-status');
  const desktop = matchMedia('(min-width: 992px)');
  const tablet = matchMedia('(min-width: 768px)');
  let first = 0;
  const count = () => desktop.matches ? 4 : tablet.matches ? 2 : 1;
  function render() {
    const n = count();
    first = Math.floor(first / n) * n;
    cards.forEach((card,i) => { card.hidden = i < first || i >= first+n; });
    status.textContent = `${Math.floor(first/n)+1} / ${Math.ceil(cards.length/n)}`;
  }
  function move(dir) {
    const n = count(), pages = Math.ceil(cards.length/n);
    first = ((Math.floor(first/n)+dir+pages)%pages)*n;
    render();
  }
  root.querySelector('.voice-prev').addEventListener('click',()=>move(-1));
  root.querySelector('.voice-next').addEventListener('click',()=>move(1));
  root.addEventListener('keydown',e=>{
    if (!['ArrowLeft','ArrowRight'].includes(e.key)) return;
    e.preventDefault(); move(e.key==='ArrowLeft'?-1:1);
  });
  let start = null;
  const track = root.querySelector('.voice-track');
  track.addEventListener('touchstart',e=>{start=e.touches[0];},{passive:true});
  track.addEventListener('touchcancel',()=>{start=null;});
  track.addEventListener('touchend',e=>{
    if (!start) return;
    const end=e.changedTouches[0], dx=end.clientX-start.clientX, dy=end.clientY-start.clientY;
    start=null;
    if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy)*1.5) move(dx<0?1:-1);
  },{passive:true});
  desktop.addEventListener('change',render); tablet.addEventListener('change',render);
  controls.hidden=false; render();
})();

// Menu mobile
(() => {
  const navbar = document.querySelector('.navbar-poc');
  if (!navbar) return;

  const toggler = navbar.querySelector('.navbar-toggler');
  const menu = navbar.querySelector('#menu');

  if (!toggler || !menu) return;

  function setMenu(open) {
    menu.classList.toggle('show', open);

    document.body.classList.toggle(
        'poc-menu-open', open
    );

    toggler.setAttribute('aria-expanded', String(open));

    toggler.setAttribute(
        'aria-label',
        open ? 'Chiudi menu' : 'Apri menu'
    );
  }

  toggler.addEventListener('click', () => {
    setMenu(!menu.classList.contains('show'));
  });

  menu.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => setMenu(false));
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') setMenu(false);
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 992) setMenu(false);
  });
})();