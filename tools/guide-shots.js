/* Retakes the numbered screenshots of the admin guide.
   Run it against a local copy with demo data only, never the live site:
   BASE=http://localhost:8000 EMAIL=... PASS=... node tools/guide-shots.js [name ...] */
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const { BASE = 'http://localhost:8000', EMAIL, PASS } = process.env;
const out = path.join(__dirname, '../assets/img/guide');
const only = process.argv.slice(2);
const shots = JSON.parse(execFileSync('php', [path.join(__dirname, 'guide-json.php')])).filter(([name]) => !only.length || only.includes(name));
const tmp = fs.mkdtempSync('/tmp/guide-');

/* Runs in the page: puts a numbered badge on each target and returns the targets it could not find. */
function mark([points, lang]) {
  const missed = [];
  const css = 'display:inline-grid;place-items:center;width:26px;height:26px;border-radius:50%;background:#896e3e;color:#fff;font:700 14px/1 Alexandria,sans-serif;box-shadow:0 0 0 3px #fff,0 2px 6px rgb(0 0 0/.35);';
  points.forEach(([target], i) => {
    const badge = Object.assign(document.createElement('b'), { textContent: i + 1 });
    let el;
    if (target.startsWith('field:')) {
      const name = target.slice(6);
      const input = document.querySelector(`main [name="${name}_${lang}"]`) || document.querySelector(`main [name="${name}"]`);
      el = input?.closest('.a-field, .a-switch');
      const label = el?.querySelector(':scope > span');
      if (label) { badge.style.cssText = `${css}margin-inline:3px 9px;vertical-align:middle;flex:none;`; label.prepend(badge); return; }
    } else el = [...document.querySelectorAll(target)].find((x) => x.offsetParent);
    if (!el) { missed.push(target); return; }
    const box = el.getBoundingClientRect();
    const rtl = document.documentElement.dir === 'rtl';
    let x = rtl ? box.right - 13 : box.left - 13;
    let y = box.top + scrollY - 13;
    if (el.closest('.topbar')) { x = box.left + box.width / 2 - 13; y = box.bottom - 9; } // under the icon
    else if (el.closest('.tools')) { x = box.left + box.width / 2 - 13; y = box.bottom + scrollY - 6; }
    else if (el.closest('.rowline') && !el.matches('.status, form')) { x = rtl ? box.right + 4 : box.left - 30; y = box.top + scrollY + box.height / 2 - 13; } // beside the name, not on it
    if (el.matches('[data-eye]')) { x = box.left - 24; y = box.top + scrollY + box.height / 2 - 13; } // inside the password box
    x = Math.min(innerWidth - 30, Math.max(4, x));
    badge.style.cssText = `${css}position:absolute;z-index:999;left:${x}px;top:${y}px;`;
    document.body.append(badge);
  });
  return missed;
}

(async () => {
  const browser = await chromium.launch();
  const login = await browser.newContext();
  const first = await login.newPage();
  await first.goto(`${BASE}/admin/login`);
  await first.fill('[name=email]', EMAIL);
  await first.fill('[name=password]', PASS);
  await Promise.all([first.waitForURL(`${BASE}/admin`), first.click('button.btn-a')]);
  const state = await login.storageState();

  const jobs = shots.flatMap((s) => ['ur', 'en'].map((lang) => [s, lang]));
  const work = async () => {
    for (let job; (job = jobs.shift());) {
      const [[name, url, , points, opt = {}], lang] = job;
      const phone = !!opt.phone;
      const context = await browser.newContext({ storageState: name === 'login' ? undefined : state, viewport: phone ? { width: 390, height: 780 } : { width: 1160, height: 720 }, deviceScaleFactor: 1.5, colorScheme: 'light', reducedMotion: 'reduce' });
      await context.addCookies([{ name: 'admin_lang', value: lang, url: `${BASE}/admin` }]);
      const page = await context.newPage();
      await page.goto(`${BASE}/admin${url && `/${url}`}`, { waitUntil: 'networkidle' });
      if (lang === 'en' && !opt.clip?.includes('data-langs')) for (const tab of await page.locator('main .a-tabs [data-lang=en]').all()) await tab.click();
      else if (lang === 'en') await page.click('main .a-tabs [data-lang=en]');
      await page.addStyleTag({ content: 'main .savebar{position:static!important}.editor .area{max-height:15rem!important;overflow:hidden!important}.sidebar{height:auto!important}' });
      if (!phone && !opt.clip && name !== 'login') {
        const height = await page.evaluate(() => Math.ceil(document.querySelector('main').getBoundingClientRect().bottom + scrollY));
        await page.setViewportSize({ width: 1160, height: Math.max(560, Math.min(height, 2600)) });
      }
      await page.evaluate(() => { scrollTo(0, 0); return document.fonts.ready; });
      const missed = await page.evaluate(mark, [points, lang]);
      if (missed.length) console.log(`${name}-${lang}: not found`, missed);
      const file = path.join(tmp, `${name}-${lang}.png`);
      if (opt.clip) {
        const box = await page.locator(opt.clip).first().boundingBox();
        const pad = 14;
        await page.screenshot({ path: file, fullPage: true, clip: { x: Math.max(0, box.x - pad), y: Math.max(0, box.y - pad), width: Math.min(1160, box.width + pad * 2), height: box.height + pad * 2 } });
      } else await page.screenshot({ path: file });
      execFileSync('php', ['-r', 'imagewebp(imagecreatefrompng($argv[1]), $argv[2], 78);', file, path.join(out, `${name}-${lang}.webp`)]);
      await context.close();
    }
  };
  await Promise.all([work(), work(), work()]);
  await browser.close();
  fs.rmSync(tmp, { recursive: true });
})();
