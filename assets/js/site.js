import './router.js';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];

/* ---------- Prayer times: University of Islamic Sciences Karachi, Hanafi Asr ---------- */
const rad = Math.PI / 180;
function prayerTimes(lat, lng, date) {
  const parts = Object.fromEntries(new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Karachi', year: 'numeric', month: 'numeric', day: 'numeric' }).formatToParts(date).map((p) => [p.type, +p.value]));
  const d = Date.UTC(parts.year, parts.month - 1, parts.day, 7) / 864e5 + 2440587.5 - 2451545;
  const g = (357.529 + 0.98560028 * d) * rad;
  const mean = 280.459 + 0.98564736 * d;
  const l = (mean + 1.915 * Math.sin(g) + 0.02 * Math.sin(2 * g)) * rad;
  const tilt = (23.439 - 0.00000036 * d) * rad;
  const ra = Math.atan2(Math.cos(tilt) * Math.sin(l), Math.cos(l)) / rad / 15;
  const dec = Math.asin(Math.sin(tilt) * Math.sin(l));
  let eq = (mean / 15 - ra) % 24;
  if (eq > 12) eq -= 24; if (eq < -12) eq += 24;
  const noon = 12 + 5 - lng / 15 - eq;
  const angle = (deg) => Math.acos((-Math.sin(deg * rad) - Math.sin(lat * rad) * Math.sin(dec)) / (Math.cos(lat * rad) * Math.cos(dec))) / rad / 15;
  const asr = -Math.atan(1 / (2 + Math.tan(Math.abs(lat * rad - dec)))) / rad;
  return { fajr: noon - angle(18), sunrise: noon - angle(0.833), dhuhr: noon + 1 / 60, asr: noon + angle(asr), maghrib: noon + angle(0.833), isha: noon + angle(18) };
}
const clock = (h) => { const m = Math.round(h * 60); const hr = Math.floor(m / 60) % 12 || 12; return `${hr}:${String(m % 60).padStart(2, '0')}`; };
const hourNow = () => { const [h, m] = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Karachi', hour: '2-digit', minute: '2-digit', hour12: false }).format(new Date()).split(':'); return (+h % 24) + m / 60; };

function prayers() {
  const el = $('[data-lat]');
  if (!el) return;
  const t = prayerTimes(+el.dataset.lat, +el.dataset.lng, new Date());
  const now = hourNow();
  const order = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'];
  const next = order.find((k) => t[k] > now) || 'fajr';
  $$('[data-prayer]').forEach((p) => {
    p.classList.toggle('next', p.dataset.prayer === next);
    $('time', p).textContent = clock(t[p.dataset.prayer]);
  });
}

function hijriDate() {
  const all = $$('[data-hijri]');
  if (all.length) {
    const date = new Date(Date.now() + (+all[0].dataset.hijri || 0) * 864e5);
    const part = Object.fromEntries(new Intl.DateTimeFormat('en-u-ca-islamic-umalqura-nu-latn', { timeZone: 'Asia/Karachi', day: 'numeric', month: 'numeric', year: 'numeric' }).formatToParts(date).map((p) => [p.type, p.value]));
    const ur = ['محرم', 'صفر', 'ربیع الاول', 'ربیع الثانی', 'جمادی الاولیٰ', 'جمادی الثانیہ', 'رجب', 'شعبان', 'رمضان', 'شوال', 'ذیقعدہ', 'ذوالحجہ'];
    const en = ['Muharram', 'Safar', 'Rabi al-Awwal', 'Rabi al-Thani', 'Jumada al-Ula', 'Jumada al-Akhirah', 'Rajab', 'Shaban', 'Ramadan', 'Shawwal', 'Dhu al-Qadah', 'Dhu al-Hijjah'];
    const names = document.documentElement.lang === 'ur' ? ur : en;
    all.forEach((el) => { el.textContent = `${part.day} ${names[part.month - 1]} ${part.year}`; });
  }
}
setInterval(() => { prayers(); hijriDate(); }, 60000);

/* ---------- Reveal on scroll ---------- */
const seen = new IntersectionObserver((items) => items.forEach((i) => { if (i.isIntersecting) { i.target.classList.add('seen'); seen.unobserve(i.target); } }), { rootMargin: '0px 0px -8% 0px' });
const onScroll = () => document.documentElement.classList.toggle('scrolled', scrollY > 8);
addEventListener('scroll', onScroll, { passive: true });

function init() {
  $$('.reveal').forEach((el) => seen.observe(el));
  prayers();
  hijriDate();
  onScroll();
}
document.addEventListener('page', init);
init();

/* ---------- Top menu: opens on hover (CSS), and on tap or Enter here ---------- */
const openPop = (pop) => $$('.has-pop').forEach((p) => { const on = p === pop; p.classList.toggle('open', on); $('button', p).setAttribute('aria-expanded', on); });
document.addEventListener('click', (e) => {
  const button = e.target.closest('.has-pop > button');
  const pop = button?.parentElement;
  openPop(pop && !pop.classList.contains('open') ? pop : null);
});
document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;
  $('.has-pop.open > button')?.focus();
  openPop(null);
});
document.addEventListener('focusin', (e) => { if (!e.target.closest('.has-pop.open')) openPop(null); });

document.addEventListener('click', (e) => {
  const yt = e.target.closest('[data-yt]');
  if (yt) {
    const frame = document.createElement('iframe');
    frame.src = `https://www.youtube-nocookie.com/embed/${yt.dataset.yt}?autoplay=1&rel=0`;
    frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    frame.allowFullscreen = true;
    frame.title = yt.getAttribute('aria-label') || 'Video';
    const box = document.createElement('div');
    box.className = yt.className;
    box.append(frame);
    yt.replaceWith(box);
    return;
  }
  const open = e.target.closest('[data-sheet]');
  if (open) { $('#' + open.dataset.sheet)?.showModal(); return; }
  if (e.target.matches('dialog') || e.target.closest('[data-close]')) { e.target.closest('dialog')?.close(); return; }
  const tab = e.target.closest('[role="tab"]');
  if (tab) pick(tab);
});
function pick(tab) {
  $$('[role="tab"]', tab.parentElement).forEach((x) => {
    const on = x === tab;
    x.setAttribute('aria-selected', on);
    x.tabIndex = on ? 0 : -1;
    document.getElementById(x.getAttribute('aria-controls')).hidden = !on;
  });
}
document.addEventListener('keydown', (e) => {
  const tab = e.target.closest?.('[role="tab"]');
  if (!tab || !['ArrowLeft', 'ArrowRight'].includes(e.key)) return;
  const all = $$('[role="tab"]', tab.parentElement);
  const step = (e.key === 'ArrowRight') === (document.documentElement.dir === 'ltr') ? 1 : -1;
  const to = all[(all.indexOf(tab) + step + all.length) % all.length];
  pick(to); to.focus();
});

if ('serviceWorker' in navigator && location.protocol === 'https:') navigator.serviceWorker.register('/sw.js');
