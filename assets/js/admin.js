import { visit } from './router.js';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const ur = () => document.documentElement.lang === 'ur';
const say = (u, e) => (ur() ? u : e);
const csrf = () => $('[name="_csrf"]')?.value || $('meta[name="csrf"]').content;
let dirty = false;

/* ---------- Uploads in 1.5 MB pieces, with progress ---------- */
async function upload(file, kind, onProgress) {
  const size = 1.5 * 1024 * 1024;
  const total = Math.max(1, Math.ceil(file.size / size));
  const id = Array.from(crypto.getRandomValues(new Uint8Array(16)), (b) => b.toString(16).padStart(2, '0')).join('');
  let result;
  for (let index = 0; index < total; index++) {
    const body = new FormData();
    Object.entries({ id, index, total, kind, name: file.name, _csrf: csrf() }).forEach(([k, v]) => body.append(k, v));
    body.append('chunk', file.slice(index * size, (index + 1) * size), 'chunk');
    const res = await fetch('/admin/upload', { method: 'POST', body });
    result = await res.json().catch(() => ({ error: say('اپ لوڈ مکمل نہ ہو سکا۔', 'The upload did not finish.') }));
    if (!res.ok || result.error) throw new Error(result.error);
    onProgress?.(((index + 1) / total) * 100);
  }
  return result;
}

/* Large pictures are made smaller here first; logos also lose the empty space around them. */
async function prepare(file, trim) {
  if (!/^image\/(png|jpeg|webp)$/.test(file.type)) return file;
  const img = await createImageBitmap(file).catch(() => null);
  if (!img) return file;
  const scale = Math.min(1, 2000 / Math.max(img.width, img.height));
  if (scale === 1 && !trim) return file;
  const make = (w, h) => Object.assign(document.createElement('canvas'), { width: Math.max(1, Math.round(w)), height: Math.max(1, Math.round(h)) });
  let canvas = make(img.width * scale, img.height * scale);
  const ctx = canvas.getContext('2d', { willReadFrequently: trim });
  ctx.imageSmoothingQuality = 'high';
  ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
  if (trim) {
    const { data, width, height } = ctx.getImageData(0, 0, canvas.width, canvas.height);
    let [l, t, r, b] = [width, height, -1, -1];
    for (let y = 0; y < height; y++) for (let x = 0; x < width; x++) {
      const p = (y * width + x) * 4;
      if (data[p + 3] < 24 || (data[p] > 244 && data[p + 1] > 244 && data[p + 2] > 244)) continue;
      if (x < l) l = x; if (x > r) r = x; if (y < t) t = y; if (y > b) b = y;
    }
    if (r > l && b > t) {
      const cut = make(r - l + 1, b - t + 1);
      cut.getContext('2d').drawImage(canvas, l, t, cut.width, cut.height, 0, 0, cut.width, cut.height);
      canvas = cut;
    }
  }
  const type = file.type === 'image/jpeg' ? 'image/jpeg' : 'image/png';
  const blob = await new Promise((done) => { canvas.toBlob(done, type, 0.92); });
  return blob ? new File([blob], file.name.replace(/\.\w+$/, type === 'image/jpeg' ? '.jpg' : '.png'), { type }) : file;
}

function uploader(box) {
  const file = $('[type="file"]', box);
  const hidden = $('[type="hidden"]', box);
  const bar = $('progress', box);
  const note = $('em', box);
  const clear = $('[data-clear]', box);
  const show = () => {
    const path = hidden?.value;
    const view = $('.preview', box);
    view.replaceChildren();
    if (clear) clear.hidden = !path || file.disabled;
    if (!path) return;
    const kind = box.dataset.upload;
    const el = document.createElement(kind === 'image' ? 'img' : kind === 'video' ? 'video' : 'a');
    if (kind === 'pdf') Object.assign(el, { href: path, target: '_blank', textContent: say('پی ڈی ایف دیکھیں', 'Open the PDF') });
    else { el.src = path; el.controls = true; }
    view.append(el);
  };
  const send = async (f) => {
    if (!f) return;
    note.textContent = '';
    bar.hidden = false; bar.value = 2;
    const save = $$('button:not([type="button"])', box.closest('form') || box);
    save.forEach((b) => { b.disabled = true; });
    try {
      const done = await upload(await prepare(f, box.dataset.trim !== undefined), box.dataset.upload, (n) => { bar.value = n; });
      if (hidden) { hidden.value = done.path; dirty = true; show(); }
      if (box.dataset.refresh !== undefined) visit('/admin/media', { push: false });
    } catch (err) { note.textContent = err.message; }
    bar.hidden = true; file.value = '';
    save.forEach((b) => { b.disabled = false; });
  };
  file.addEventListener('change', () => send(file.files[0]));
  clear?.addEventListener('click', () => { hidden.value = ''; dirty = true; show(); });
  box.addEventListener('dragover', (e) => { e.preventDefault(); box.classList.add('over'); });
  box.addEventListener('dragleave', () => box.classList.remove('over'));
  box.addEventListener('drop', (e) => { e.preventDefault(); box.classList.remove('over'); if (!file.disabled) send(e.dataTransfer.files[0]); });
  show();
}

/* ---------- Small rich text editor ---------- */
function editor(box) {
  const store = $('textarea', box);
  const area = document.createElement('div');
  area.className = 'area';
  area.contentEditable = !store.disabled;
  area.lang = store.lang; area.dir = store.dir;
  area.role = 'textbox'; area.ariaMultiLine = 'true';
  area.innerHTML = store.value;
  const sync = () => { store.value = area.textContent.trim() || $('img', area) ? area.innerHTML : ''; dirty = true; };
  area.addEventListener('input', sync);
  area.addEventListener('paste', (e) => {
    e.preventDefault();
    const text = e.clipboardData.getData('text/plain');
    const p = document.createElement('p');
    const html = text.split(/\n\s*\n/).map((t) => { p.textContent = t.trim(); return `<p>${p.innerHTML.replace(/\n/g, '<br>')}</p>`; }).join('');
    document.execCommand('insertHTML', false, text.includes('\n') ? html : (p.textContent = text, p.innerHTML));
  });
  box.prepend(area);
  if (store.disabled) return;
  document.execCommand('defaultParagraphSeparator', false, 'p');
  const run = (cmd, arg) => () => { area.focus(); document.execCommand(cmd, false, arg); sync(); };
  const tools = document.createElement('div');
  tools.className = 'tools'; tools.dir = 'ltr';
  const picker = Object.assign(document.createElement('input'), { type: 'file', accept: '.jpg,.jpeg,.png,.webp,.gif', hidden: true });
  let range = null;
  const keep = () => { const s = getSelection(); range = s.rangeCount && area.contains(s.anchorNode) ? s.getRangeAt(0) : null; };
  const restore = () => { area.focus(); if (range) { getSelection().removeAllRanges(); getSelection().addRange(range); } };
  picker.addEventListener('change', async () => {
    try { const f = await upload(await prepare(picker.files[0], false), 'image'); restore(); document.execCommand('insertImage', false, f.path); sync(); }
    catch (err) { link.textContent = err.message; link.hidden = false; }
    picker.value = '';
  });
  const link = document.createElement('div');
  link.hidden = true; link.className = 'flex w-full gap-2 p-1';
  const url = Object.assign(document.createElement('input'), { className: 'a-input', placeholder: 'https://', dir: 'ltr' });
  const ok = Object.assign(document.createElement('button'), { type: 'button', textContent: 'OK' });
  const addLink = () => { restore(); if (/^(https?:\/\/|\/|mailto:|tel:)/.test(url.value)) document.execCommand('createLink', false, url.value); link.hidden = true; url.value = ''; sync(); };
  ok.addEventListener('click', addLink);
  url.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); addLink(); } });
  link.append(url, ok);
  [['B', 'Bold', run('bold')], ['I', 'Italic', run('italic')], ['H2', 'Heading', run('formatBlock', 'h2')], ['H3', 'Small heading', run('formatBlock', 'h3')], ['¶', 'Paragraph', run('formatBlock', 'p')], ['•', 'List', run('insertUnorderedList')], ['1.', 'Numbered list', run('insertOrderedList')], ['❝', 'Quote', run('formatBlock', 'blockquote')],
    ['Link', 'Link', () => { keep(); link.replaceChildren(url, ok); link.hidden = !link.hidden; if (!link.hidden) url.focus(); }], ['Image', 'Image', () => { keep(); picker.click(); }], ['Clear', 'Clear formatting', run('removeFormat')]].forEach(([text, label, fn]) => {
    const b = Object.assign(document.createElement('button'), { type: 'button', textContent: text, title: label, ariaLabel: label });
    b.addEventListener('mousedown', (e) => e.preventDefault());
    b.addEventListener('click', fn);
    tools.append(b);
  });
  tools.append(link, picker);
  box.prepend(tools);
}

/* ---------- Page wiring ---------- */
function init() {
  dirty = false;
  $$('[data-upload]').forEach(uploader);
  $$('[data-editor]').forEach(editor);
}
document.addEventListener('page', init);
init();

document.addEventListener('input', (e) => { if (e.target.closest('[data-dirty]')) dirty = true; });
document.addEventListener('change', (e) => { if (e.target.matches('[data-usertype]')) $('[data-role]').hidden = e.target.value === 'admin'; });
addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });

/* Capture phase, so these run before the router sees the event. */
const ask = (text) => new Promise((done) => {
  const box = document.createElement('dialog');
  box.className = 'panel m-auto w-[min(92vw,26rem)] text-ink';
  const p = Object.assign(document.createElement('p'), { textContent: text, className: 'mb-5 text-lg' });
  const row = Object.assign(document.createElement('form'), { method: 'dialog', className: 'flex gap-3' });
  const yes = Object.assign(document.createElement('button'), { className: 'btn-a', value: 'yes', textContent: say('جی ہاں', 'Yes') });
  const no = Object.assign(document.createElement('button'), { className: 'btn-a tonal', value: 'no', textContent: say('نہیں', 'Cancel') });
  row.append(yes, no); box.append(p, row);
  box.addEventListener('close', () => { done(box.returnValue === 'yes'); box.remove(); });
  $('#app').append(box); box.showModal(); no.focus();
});
document.addEventListener('submit', async (e) => {
  const form = e.target;
  if (form.dataset.confirm && !form.dataset.sure) {
    e.preventDefault(); e.stopImmediatePropagation();
    if (await ask(form.dataset.confirm)) { form.dataset.sure = '1'; form.requestSubmit(); }
    return;
  }
  dirty = false;
}, true);
/* ---------- Show or hide a password ---------- */
document.addEventListener('click', (e) => {
  const eye = e.target.closest('[data-eye]');
  if (!eye) return;
  const input = $('input', eye.parentElement);
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  eye.setAttribute('aria-pressed', show);
  eye.title = show ? say('پاس ورڈ چھپائیں', 'Hide password') : say('پاس ورڈ دکھائیں', 'Show password');
  eye.setAttribute('aria-label', eye.title);
  input.focus();
});

document.addEventListener('click', async (e) => {
  const a = e.target.closest('a[href^="/admin"]');
  if (a && dirty && !a.target) {
    e.preventDefault(); e.stopImmediatePropagation();
    if (await ask(say('تبدیلیاں محفوظ نہیں ہوئیں۔ چھوڑ کر جائیں؟', 'Your changes are not saved. Leave anyway?'))) { dirty = false; a.click(); }
    return;
  }
  const tab = e.target.closest('[data-lang]');
  if (tab) {
    const box = tab.closest('[data-langs]');
    $$('[data-lang]', box).forEach((b) => b.setAttribute('aria-pressed', b === tab));
    $$('[data-pane]', box).forEach((p) => { p.hidden = p.dataset.pane !== tab.dataset.lang; });
  }
  const shot = e.target.closest('[data-zoom]');
  if (shot) {
    const box = Object.assign(document.createElement('dialog'), { className: 'zoom' });
    const img = Object.assign(document.createElement('img'), { src: $('img', shot).src, alt: $('img', shot).alt, className: shot.classList.contains('phone') ? 'phone' : '' });
    const close = Object.assign(document.createElement('button'), { type: 'button', className: 'btn-a', textContent: say('بند کریں', 'Close') });
    box.append(img, close);
    box.addEventListener('click', () => box.close());
    box.addEventListener('close', () => box.remove());
    $('#app').append(box); box.showModal();
  }
  if (e.target.closest('[data-drawer]')) $('#drawer').showModal();
  if (e.target.matches('#drawer')) e.target.close();
  const copy = e.target.closest('[data-copy]');
  if (copy) navigator.clipboard.writeText(location.origin + copy.dataset.copy).then(() => { copy.classList.add('text-accent'); });
  const lang = e.target.closest('[data-admin-lang]');
  if (lang) { document.cookie = `admin_lang=${lang.dataset.adminLang}; path=/admin; max-age=31536000; samesite=lax`; visit(location.pathname + location.search, { push: false, options: {} }); }
}, true);
