// axe-core WCAG 2.2 AA scan of every public page, desktop and phone, plus a 200% zoom sideways-scroll check.
// Usage: cd marketing-site/tools/a11y && npm install && node scan.js http://127.0.0.1:8099
// Uses the installed Google Chrome (no browser download). Exits 1 on any serious or critical violation.
const { chromium } = require('playwright-core');
const AxeBuilder = require('@axe-core/playwright').default;
const BASE = (process.argv[2] || 'http://127.0.0.1:8099').replace(/\/$/, '');
const PATHS = ['/', '/about', '/contact', '/privacy', '/terms', '/refunds', '/shipping', '/cookies', '/accessibility', '/credits', '/thank-you', '/no-such-page'];

(async () => {
  const b = await chromium.launch({ channel: 'chrome', headless: true });
  const out = []; let failed = false;
  for (const [w, h] of [[1280, 900], [375, 812]]) {
    const ctx = await b.newContext({ viewport: { width: w, height: h }, reducedMotion: 'reduce' });
    const p = await ctx.newPage();
    for (const path of PATHS) {
      await p.goto(BASE + path, { waitUntil: 'networkidle' });
      const r = await new AxeBuilder({ page: p }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa']).analyze();
      const bad = r.violations.filter(v => ['serious', 'critical'].includes(v.impact));
      const [sw, iw] = await p.evaluate(() => [document.documentElement.scrollWidth, innerWidth]);
      if (bad.length || sw > iw) failed = true;
      out.push(`${w}px ${path}: ${r.violations.length} violations (${bad.length} serious/critical)${sw > iw ? ` SIDEWAYS SCROLL ${sw}>${iw}` : ''}`);
      for (const v of r.violations) out.push(`   [${v.impact}] ${v.id}: ${v.help} -> ${v.nodes.slice(0, 3).map(n => n.target.join(' ')).join(' | ')}`);
    }
    await ctx.close();
  }
  const z = await (await b.newContext({ viewport: { width: 640, height: 450 } })).newPage();   // 200% zoom of a 1280px window
  for (const path of ['/', '/privacy']) {
    await z.goto(BASE + path);
    const [sw, iw] = await z.evaluate(() => [document.documentElement.scrollWidth, innerWidth]);
    if (sw > iw) failed = true;
    out.push(`200% zoom ${path}: ${sw > iw ? `SIDEWAYS SCROLL ${sw}>${iw}` : 'fits'}`);
  }
  console.log(out.join('\n'));
  await b.close();
  process.exit(failed ? 1 : 0);
})().catch(e => { console.error(e); process.exit(1); });
