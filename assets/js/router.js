/* Page changes without a reload, for the website and the admin panel.
   Every page is still a normal server-rendered URL, so links can be shared,
   search engines can read them, and the site works if this file fails. */
const root = document.documentElement;
const cache = new Map();
let current = location.pathname + location.search;
let ticket = 0;

const sameApp = (url) => url.origin === location.origin && url.pathname.startsWith('/admin') === location.pathname.startsWith('/admin');
const isFile = (url) => /\.\w{2,5}$/.test(url.pathname) || url.pathname.startsWith('/uploads');

async function load(href, options) {
  const res = await fetch(href, { credentials: 'same-origin', ...options, headers: { 'X-Router': '1', ...options?.headers } });
  const type = res.headers.get('content-type') || '';
  return { url: res.url, html: type.includes('text/html') ? await res.text() : null };
}

export function prefetch(href) {
  const hit = cache.get(href);
  if (hit && Date.now() - hit.at < 20000) return hit.page;
  const page = load(href);
  cache.set(href, { at: Date.now(), page });
  page.catch(() => cache.delete(href));
  return page;
}

function swap({ html }) {
  const next = new DOMParser().parseFromString(html, 'text/html');
  const app = next.getElementById('app');
  // After a deploy the assets change; a real load picks up the new files.
  if (!app || next.documentElement.dataset.build !== root.dataset.build) return false;
  document.title = next.title;
  root.lang = next.documentElement.lang;
  root.dir = next.documentElement.dir;
  document.getElementById('app').replaceWith(app);
  return true;
}

/** Goes to the saved position, or to the item a link such as /courses#course-3 points at. */
function land(top, hash) {
  const item = hash && document.getElementById(hash.slice(1));
  if (!item) { scrollTo({ top, behavior: 'instant' }); return; }
  item.classList.add('target');
  item.scrollIntoView({ block: 'center', behavior: 'instant' });
}

export async function visit(href, { push = true, scroll = 0, hash = '', options } = {}) {
  const mine = ++ticket;
  root.classList.add('loading');
  try {
    const page = options ? await load(href, options) : await prefetch(href);
    if (mine !== ticket) return;
    if (options) cache.clear();
    if (!page.html) { location.assign(href); return; }
    let ok = true;
    const run = () => { ok = swap(page); if (ok) land(scroll, hash); };
    if (document.startViewTransition && !document.hidden) {
      const change = document.startViewTransition(run);
      change.ready.catch(() => {}); // a faster second click may skip the animation
      change.finished.catch(() => {});
      await change.updateCallbackDone;
    } else run();
    if (!ok) { location.assign(page.url); return; }
    const final = new URL(page.url);
    const target = final.pathname + final.search;
    if (push && target !== current) history.pushState({ y: 0 }, '', target);
    else history.replaceState({ y: scroll }, '', target);
    current = target;
    document.dispatchEvent(new Event('page'));
    document.getElementById('view')?.focus({ preventScroll: true });
  } catch {
    if (options) alertBar(); else location.assign(href);
  } finally {
    if (mine === ticket) root.classList.remove('loading');
  }
}

function alertBar() {
  const bar = document.createElement('p');
  bar.role = 'alert';
  bar.className = 'fixed inset-x-4 top-4 z-[99] rounded-2xl bg-bronze px-5 py-3 text-center font-semibold text-white shadow-lg';
  bar.textContent = root.lang === 'ur' ? 'انٹرنیٹ کا رابطہ نہیں ہو سکا۔ دوبارہ کوشش کریں۔' : 'Could not connect. Please try again.';
  document.body.append(bar);
  setTimeout(() => bar.remove(), 5000);
}

const linkOf = (e) => {
  const a = e.target.closest?.('a[href]');
  if (!a || a.target || a.hasAttribute('download') || a.dataset.reload !== undefined) return null;
  const url = new URL(a.href);
  return sameApp(url) && !isFile(url) ? url : null;
};

document.addEventListener('click', (e) => {
  if (e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
  const url = linkOf(e);
  if (!url || (url.hash && url.pathname === location.pathname)) return;
  e.preventDefault();
  history.replaceState({ y: scrollY }, '');
  document.querySelectorAll('dialog[open]').forEach((d) => d.close());
  visit(url.pathname + url.search, { hash: url.hash });
});

if (!location.pathname.startsWith('/admin')) {
  const warm = (e) => { const url = linkOf(e); if (url && !navigator.connection?.saveData) prefetch(url.pathname + url.search); };
  document.addEventListener('pointerover', warm, { passive: true });
  document.addEventListener('touchstart', warm, { passive: true });
}

document.addEventListener('submit', (e) => {
  const form = e.target;
  if (e.defaultPrevented || form.dataset.reload !== undefined || form.method === 'dialog') return;
  e.preventDefault();
  const data = new FormData(form, e.submitter);
  const url = new URL(form.action);
  if (form.method === 'get') { url.search = new URLSearchParams(data); visit(url.pathname + url.search); return; }
  e.submitter?.setAttribute('disabled', '');
  visit(url.pathname + url.search, { options: { method: 'POST', body: data } }).finally(() => e.submitter?.removeAttribute('disabled'));
});

history.scrollRestoration = 'manual';
addEventListener('popstate', (e) => {
  if (location.pathname + location.search === current) return;
  visit(location.pathname + location.search, { push: false, scroll: e.state?.y || 0 });
});

/* Shared material ripple and theme switch */
document.addEventListener('pointerdown', (e) => {
  const el = e.target.closest?.('.btn, .icon-btn, .ripple');
  if (!el) return;
  const box = el.getBoundingClientRect();
  const size = Math.max(box.width, box.height) * 2.2;
  const wave = document.createElement('i');
  wave.className = 'wave';
  wave.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - box.left - size / 2}px;top:${e.clientY - box.top - size / 2}px`;
  el.append(wave);
  setTimeout(() => wave.remove(), 650);
});
document.addEventListener('click', (e) => {
  if (!e.target.closest?.('[data-theme-toggle]')) return;
  const flip = () => localStorage.setItem('theme', root.classList.toggle('dark') ? 'dark' : 'light');
  document.startViewTransition ? document.startViewTransition(flip) : flip();
});
