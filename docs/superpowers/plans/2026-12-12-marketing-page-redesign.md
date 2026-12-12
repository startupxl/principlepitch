# principlepitch.com Homepage Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reskin and restructure the v2 PHP marketing CMS homepage into direction F ("Soft stack"). It gets pain-to-value section order, reference-grade motion, honest copy and a Hostinger-ready release zip.

**Architecture:**
- Unpack the milestone-2 CMS draft into `marketing-site/`.
- Rewrite the homepage view, the block definitions (`app/lib/defs.json`), CSS and JS.
- Keep the admin, installer, router, consent and security layers as they are, except for two tiny test hooks.
- Motion is plain CSS plus two small deferred scripts.
- A dependency-free PHP test runner renders the page without a database: `block()` and `setting()` already fall back to defaults when the DB is unreachable.

**Tech Stack:**
- PHP 8 (local 8.5) and MariaDB (local, running)
- Vanilla JS and CSS, self-hosted WOFF2 fonts (Inter variable, IBM Plex Mono)
- Browser checks with the built-in browser or Playwright MCP tools

**Spec:** `docs/superpowers/specs/2026-12-12-marketing-page-redesign-design.md`

## Global Constraints

- Only `marketing-site/` and `.claude/launch.json` change. `src/` (the Next.js app) is untouched.
- PHP 8.0+ compatible syntax. No Composer, no npm, no build step, no animation library.
- No Google Fonts or other font CDN. The only faces are `Inter` (variable, `assets/fonts/inter-latin-wght-normal.woff2`) and `IBM Plex Mono` 400/500. Instrument Serif is removed from CSS, preloads and the zip.
- Palette tokens, exact:
  - surfaces: `--bg:#ffffff`, `--bg-soft:#f9fafb`, `--line:#eaecf0`
  - ink: `--ink:#101828`, `--ink-2:#475467`, `--ink-3:#667085`
  - accent: `--accent:#444ce7`, `--accent-hover:#3538cd`, `--accent-tint:#eef2ff`, `--success:#12b76a`
  - glows: `--glow-1:#c7d7fe`, `--glow-2:#fde4cf`, `--glow-3:#d1fadf`
- Display type: Inter 800 with `letter-spacing:-0.04em` at hero size. Labels: IBM Plex Mono 500, uppercase, letter-spaced. Buttons: radius 999px. Cards: radius 16px.
- Light theme only. `theme-color` and manifest colours are `#ffffff`.
- Every animation:
  - leaves content visible without JS: initial hidden states only under `.js` (html class added by `site.js`)
  - is disabled under `prefers-reduced-motion: reduce`
  - animates only `transform`, `opacity`, `clip-path`, `stroke-dashoffset` and `background-size`
- Reveal timing: 0.7–0.8s duration, easing `cubic-bezier(.2,.7,.2,1)`, 14–22px rise, stagger `min(index,6) × 70ms` via `--d`.
- Count-ups: 1.2–1.4s, ease-out cubic, `aria-label` set to the final text.
- CSP is unchanged: no inline event handlers, and inline `<script>` only with `nonce()`. `style=""` attributes are allowed.
- All admin-entered output is escaped with `h()`. View files declare no functions: helpers go in `app/lib/view.php` (loaded with `require_once`), so a view can be rendered twice in one process.
- Every CTA has `data-track="<unique id>"`. The primary signup URL is `https://app.principlepitch.com/signup`, and plan CTAs keep `?plan=free|pro|team`.
- Copy follows pain-to-value: the product is named properly only from the coach section on. One number per claim. No feature lists in the hero. No invented framework names: use only the 14 draft examples plus Pyramid Principle, 5 Whys and RICE.
- The privacy FAQ answer is exactly the approved rewrite (Task 3). The phrase "sent to a third-party AI service" must not appear anywhere.
- Homepage `<title>` is 30–65 chars and the meta description is 110–160 chars. Exactly one `<h1>`.

## Review Focus

1. **JavaScript disabled or failed:** every section's text and final state must be visible: hero cards, demo end state, all picker groups, all chat messages, FAQ. Pinned by `test_css_hidden_states_scoped_to_js` (Task 2) and the no-JS check in Task 9.
2. **Admin leaves a list empty or odd:** no rotating words, no picker rows, a plan price like "Custom", blank annual prices. The page must still render cleanly with nothing broken or half-shown. Pinned by `test_hero_without_words`, `test_picker_hidden_when_empty`, `test_offers_skip_non_numeric_price` and `test_toggle_hidden_without_annual` (Tasks 4, 6 and 7).
3. **Reduced motion:** loops stop, sequences jump to their end state, and nothing stays invisible. Pinned by `test_reduced_motion_block_present` (Task 2) and the emulated check in Task 9.
4. **375px phones:** no horizontal scroll from the large headline, the card stack, the ticker or the demo board. Pinned by the `scrollWidth` check in Task 9.
5. **Keyboard and screen-reader users** on the picker chips, pricing toggle and FAQ: real buttons, `aria-pressed`, a polite live region, and an h1 that reads as one sentence. Pinned by `test_picker_buttons_accessible`, `test_toggle_accessible` and `test_h1_reads_as_sentence` (Tasks 4, 6 and 7).

---

### Task 1: Import the CMS draft, test harness, local dev server

**Files:**
- Delete: `marketing-site/index.html`
- Create: `marketing-site/**` unpacked from `Claude outputs/principlepitch-v2-milestone2.zip` (top folder `pp-v2/` stripped)
- Create: `marketing-site/.gitignore`, `marketing-site/.gitattributes`, `marketing-site/dev-router.php`
- Create: `marketing-site/tests/run.php`, `marketing-site/tests/lib.php`, `marketing-site/tests/HomeSmokeTest.php`
- Modify: `marketing-site/app/lib/core.php` (`cfg()`), `marketing-site/app/lib/blocks.php` (`block()`)
- Create/modify: `.claude/launch.json`

**Interfaces:**
- Produces, in `tests/lib.php`:
  - `test(string $name, callable $fn): void`
  - `assert_true(bool $cond, string $msg): void`
  - `assert_same(mixed $expected, mixed $actual, string $msg = ''): void`
  - `assert_contains(string $needle, string $haystack, string $msg = ''): void`
  - `assert_not_contains(string $needle, string $haystack, string $msg = ''): void`
  - `render_home(array $blocks = []): string`: the full HTML of `/`. `$blocks` maps `'home/<section>' => ['data' => array, 'visible' => bool]` and is applied as if those rows were saved in the DB.
  - `xp(string $html): DOMXPath`
  - `css(): string` (all of `assets/css/*.css` concatenated)
  - `defs(): array` (decoded `defs.json`)
- Produces: test hook `$GLOBALS['PP_TEST_BLOCKS']`, read by `block()`. Production behaviour is unchanged when it isn't set.
- Produces: the dev server at `http://127.0.0.1:8099`, launch config name `marketing-site`.

- [ ] **Step 1: Unpack and clean.** Run `unzip -q "Claude outputs/principlepitch-v2-milestone2.zip" -d /tmp/ppv2 && rsync -a /tmp/ppv2/pp-v2/ marketing-site/ && git rm -q marketing-site/index.html`. Expected: `marketing-site/index.php`, `install.php`, `app/`, `assets/` exist.

- [ ] **Step 2: Add the ignore and export rules.**
  - `.gitignore`: `app/config.php`, `app/storage/**` (keep any `.htaccess` and an empty `.gitkeep` per storage subfolder), and `uploads/*` except `uploads/.htaccess`.
  - `.gitattributes`: `tests/ export-ignore`, `tools/ export-ignore`, `dev-router.php export-ignore`, `.gitignore export-ignore`, `.gitattributes export-ignore`.

- [ ] **Step 3: Write the failing smoke test** in `tests/HomeSmokeTest.php`:

```php
test('tests never reach a database', function () {
    assert_same('127.0.0.1;port=1', cfg()['db_host']);
});
test('home renders with one h1 and no PHP notices', function () {
    $html = render_home();
    assert_same(1, xp($html)->query('//h1')->length, 'exactly one h1');
    assert_contains('</html>', $html);
});
```

- [ ] **Step 4: Write the harness.**
  - `tests/run.php`:
    - sets `putenv('PP_CONFIG=' . __DIR__ . '/fixtures/config.php')`
    - installs an error handler that throws `ErrorException` on any notice or warning
    - requires `app/lib/core.php`, `app/lib/blocks.php` and `tests/lib.php`
    - includes every `tests/*Test.php`
    - prints `N passed, M failed` and exits 1 on any failure
  - Fixture config: `db_host => '127.0.0.1;port=1'` (refused instantly), plus dummy `db_name`, `db_user`, `db_pass` and `secret`.
  - `render_home()` mirrors `render()` in `index.php`: sets `$path='/'` and the default title and description, buffers `views/home.php`, then buffers `partials/layout.php`. It sets `$GLOBALS['PP_TEST_BLOCKS']` from its argument before rendering and clears it after.

- [ ] **Step 5: Run it and confirm it fails.** Run `php marketing-site/tests/run.php`. Expected: `tests never reach a database` FAILS, because `cfg()` doesn't read `PP_CONFIG` yet.

- [ ] **Step 6: Add the hooks.**
  - `cfg()`: check `getenv('PP_CONFIG')` first, ahead of the existing two paths.
  - `block()`: when `isset($GLOBALS['PP_TEST_BLOCKS'][$k])`, use that row (`data` merged with `array_replace` over the defaults, plus `visible`) instead of the DB query, and do not cache it.

- [ ] **Step 7: Run the tests.** Run `php marketing-site/tests/run.php`. Expected: `2 passed, 0 failed`.

- [ ] **Step 8: Add the dev router and local install.**
  - `dev-router.php` serves existing files under the docroot, except that `app/`, dotfiles and `*.sql|log|md|json|lock` return 403. Everything else goes to `index.php`. `install.php` and `admin/index.php` are served directly.
  - Add `{"name":"marketing-site","runtimeExecutable":"php","runtimeArgs":["-S","127.0.0.1:8099","-t","marketing-site","marketing-site/dev-router.php"],"port":8099}` to `.claude/launch.json`.
  - Create the local DB: `mariadb -e "CREATE DATABASE IF NOT EXISTS pp_marketing CHARACTER SET utf8mb4; CREATE USER IF NOT EXISTS 'pp_marketing'@'localhost' IDENTIFIED BY '<generated>'; GRANT ALL ON pp_marketing.* TO 'pp_marketing'@'localhost';"`
  - Run `/install.php` in the browser with a generated admin login and `site_url` `http://127.0.0.1:8099`.
  - Save the generated DB and admin credentials in `marketing-site/app/storage/dev-credentials.txt` (gitignored). Never put them in chat or commits.

- [ ] **Step 9: Verify in the browser.** Start the `marketing-site` preview and open `/`. Expected: the old v2 page renders with no console errors, and `/app/config.php` returns 403.

- [ ] **Step 10: Commit.**

```bash
git add marketing-site .claude/launch.json
git commit -m "feat(marketing): import v2 CMS draft with test harness and dev router"
```

---

### Task 2: Design system reskin and motion foundation

**Files:**
- Modify: `marketing-site/assets/css/site.css` (rewritten: tokens, base, nav, footer, buttons, cards, reveal, utilities)
- Create: `marketing-site/assets/css/home.css` (empty shell with section comments; filled by Tasks 4–7)
- Modify: `marketing-site/assets/js/site.js` (rewritten; consent and GA logic kept as is)
- Modify: `marketing-site/app/partials/layout.php`, `marketing-site/assets/site.webmanifest`, `marketing-site/assets/img/favicon.svg`
- Delete: `marketing-site/assets/fonts/instrument-serif-*.woff2`
- Test: `marketing-site/tests/DesignSystemTest.php`

**Interfaces:**
- Produces CSS classes for later tasks:
  - layout: `.wrap`, `.sec`, `.sec--soft`, `.eyebrow`, `.h2`, `.lead`
  - buttons: `.btn`, `.btn--ghost`, `.btn--lg`
  - cards: `.card`, `.glass`, `.pill`, `.chip`, `.chip[aria-pressed=true]`
  - motion: `.reveal` (revealed by adding `.in`), `.tilt`, `.magnetic`, `.glow` (+ `.glow--1/2/3`), `.sr-only`
  - progress bar: `.progress`
- Produces JS behaviour (all no-ops under reduced motion except nav and consent):
  - `site.js` adds `html.js`
  - reveals `.reveal` with a per-child `--d` stagger
  - counts up `[data-count]`
  - adds `.is-scrolled` to the nav after 8px
  - shows `#stickycta` between the hero and the final CTA
  - tilt and magnetic effects on `(hover:hover)` devices only
  - toggles `.is-offscreen` on `[data-loop]` elements via IntersectionObserver
- Produces a layout hook: views may set `$extra_css` (array of asset paths) and `$extra_js`, which layout links and defers.

- [ ] **Step 1: Write the failing tests** in `tests/DesignSystemTest.php`:

```php
test('no Instrument Serif anywhere', function () {
    assert_not_contains('Instrument Serif', css() . render_home());
});
test('theme colour is white', function () {
    assert_contains('<meta name="theme-color" content="#ffffff">', render_home());
});
test('css hidden states scoped to js', function () {
    // every rule declaring opacity:0 or a reveal transform must have a selector starting with ".js"
    foreach (css_rules_with('opacity:0') as $selector) {
        assert_true(str_starts_with(trim($selector), '.js') || str_contains($selector, '@keyframes'), "unscoped hidden state: $selector");
    }
});
test('reduced motion block present', function () {
    assert_true((bool)preg_match('/@media\s*\(prefers-reduced-motion:\s*reduce\)\s*\{[^@]*animation:\s*none/s', css()), 'reduced-motion block disables animations');
});
test('legal footer links hidden until pages exist', function () {
    $h = render_home();
    foreach (['/privacy', '/terms', '/cookies', '/accessibility'] as $p) assert_not_contains("href=\"$p\"", $h);
    assert_contains('id="cc-open"', $h);
});
test('palette tokens', function () {
    foreach (['--accent:#444ce7', '--ink:#101828', '--bg:#ffffff'] as $t) assert_contains($t, str_replace(' ', '', css()));
});
```

Add `css_rules_with(string $decl): array` to `tests/lib.php`. It returns the selectors of rules whose body contains `$decl`, ignoring whitespace.

- [ ] **Step 2: Run the tests and confirm they fail.** Run `php marketing-site/tests/run.php`. Expected: these 6 fail.

- [ ] **Step 3: Reskin.**
  - Rewrite `site.css` with the Global Constraints tokens, a fluid type scale (`clamp()`), the component classes above and the reduced-motion block.
  - In `layout.php`:
    - drop the Instrument Serif preload and preload Inter only
    - set `theme-color` to `#ffffff`
    - remove the four legal footer links and keep the Cookie preferences button
    - add a `<div class="progress" aria-hidden="true">` (CSS `animation-timeline: scroll(root)`, hidden via `@supports not`)
    - add the `$extra_css` / `$extra_js` hooks
  - Recolour the favicon SVG's accent strokes to `#444ce7`.
  - Set the manifest `background_color` and `theme_color` to `#ffffff`.

- [ ] **Step 4: Rewrite `site.js`** with the behaviours listed in Interfaces. The consent, `gtag` and `data-track` click code is kept as is. The count-up keeps the suffix and prefix of the original text (e.g. `72+`, `5 min`).

- [ ] **Step 5: Run the tests.** Run `php marketing-site/tests/run.php`. Expected: all pass.

- [ ] **Step 6: Verify in the browser.** Reload `/`. Expected: white background, indigo buttons, nav gains its background after scrolling, no console errors.

- [ ] **Step 7: Commit.**

```bash
git add marketing-site
git commit -m "feat(marketing): F design system, motion foundation, hide unbuilt legal links"
```

---

### Task 3: Block definitions and copy

**Files:**
- Modify: `marketing-site/app/lib/defs.json`
- Test: `marketing-site/tests/DefsTest.php`

**Interfaces:**
- Produces, in this order: `home` sections `hero`, `problem`, `demo`, `picker`, `coach`, `how`, `library`, `social_proof`, `pricing`, `faq`, `cta`. `stats`, `solution` and `why` are removed.
- Produces these fields (types are `[type, label, default]`; repeaters are `['repeater', label, {sub}, rows]`):
  - **hero:** `badge`, `headline_before` ("Make your next"), `words` (repeater `{text}`: SWOT, pitch, OKR), `headline_after` ("impossible to ignore."), `sub`, `cta_label`, `cta_url`, `cta2_label`, `cta2_url` (`#frameworks`), `trust` (repeater `{text}`), `coach_tip`.
  - **problem:** `eyebrow`, `headline`, `sub`, `items` (repeater `{title, body}`, 4 rows: the blank doc, 40 slides no point, "so what?", the half-remembered framework).
  - **demo:**
    - `eyebrow`, `headline` ("You don't lack ideas. You lack an order."), `sub`
    - `notes` (repeater `{text}`, 5 scattered fragments)
    - `structure` (repeater `{label, text}`, 4 rows labelled S, C, Q, A)
    - `pin_label` ("Lead with this"), `time_before` ("38 min"), `time_after` ("4 min"), `time_caption` ("Example: a typical exec update")
  - **picker:** `eyebrow`, `headline` ("The decision type picks the framework."), `sub`, `groups` (repeater `{situation, frameworks}`). `frameworks` is a textarea with one line per framework, `Name | one-line why`. Defaults:
    - Decide: SWOT Analysis, Porter's Five Forces, First Principles
    - Persuade: SCQA Storytelling, The Hero's Journey, Stakeholder Mapping
    - Diagnose: 5 Whys, McKinsey 7S, Balanced Scorecard
    - Prioritise: RICE, ICE Scoring, Eisenhower Matrix
    - Plan: OKR Workshop, RACI Matrix, Sales Pipeline Kanban
  - **coach:** the existing fields plus `intro_line` (the soft "that's why we built it" sentence).
  - **how:** unchanged fields, 3 rows.
  - **library:** unchanged plus `count_frameworks` ("72+") and `count_categories` ("13").
  - **pricing:** plan repeater gains `price_annual` and `annual_note`. Section fields add `label_monthly` ("Monthly") and `label_annual` ("Annual"). The `price_annual` defaults are empty.
  - **faq:** items with the privacy answer replaced.
  - **cta:** the existing fields plus `takeaway`.

- [ ] **Step 1: Write the failing tests:**

```php
test('section order', function () {
    assert_same(['hero','problem','demo','picker','coach','how','library','social_proof','pricing','faq','cta'], array_keys(defs()['home']));
});
test('privacy answer is the approved rewrite', function () {
    $faq = array_column(defs()['home']['faq']['fields']['items'][3], 'a', 'q');
    assert_same(PRIVACY_ANSWER, $faq['Is my data private?']);
    assert_not_contains('third-party AI service', json_encode(defs()));
});
test('picker uses only known framework names', function () {
    foreach (defs()['home']['picker']['fields']['groups'][3] as $g)
        foreach (lines($g['frameworks']) as $l) assert_true(in_array(trim(explode('|', $l)[0]), KNOWN_FRAMEWORKS, true), "unknown: $l");
});
test('social proof hidden by default', function () {
    assert_same(0, defs()['home']['social_proof']['default_visible'] ?? 1);
});
```

Define these constants in `tests/lib.php`:
- `PRIVACY_ANSWER`, exact: `Your workspaces are yours. We never use your data to train AI models. When you use an AI feature, the text you choose is sent to our AI provider to generate the reply, and it isn't used to train their models either.`
- `KNOWN_FRAMEWORKS`: the 14 draft examples plus `Pyramid Principle`, `5 Whys` and `RICE`.

- [ ] **Step 2: Run the tests and confirm they fail.** Run `php marketing-site/tests/run.php`.

- [ ] **Step 3: Rewrite `defs.json`** to the Interfaces above.
  - Write the copy in pain-to-value order, StartupXL voice: blunt and specific in the problem and demo, one number per claim.
  - Keep the draft's plans, prices, features, add-ons, enterprise block and the other FAQ answers.
  - Set `social_proof` `default_visible: 0`.

- [ ] **Step 4: Run the tests.** Run `php marketing-site/tests/run.php`. Expected: the defs tests pass. The smoke test may fail until Task 4 updates the view. Mark it `skip` only if it does, and remove the skip in Task 4.

- [ ] **Step 5: Commit.**

```bash
git add marketing-site/app/lib/defs.json marketing-site/tests
git commit -m "feat(marketing): restructure homepage blocks and copy in pain-to-value order"
```

---

### Task 4: Hero, problem, how-it-works, library

**Files:**
- Modify: `marketing-site/app/views/home.php` (rebuilt top to bottom; Tasks 5–7 add their sections in order)
- Create: `marketing-site/app/lib/view.php`
- Modify: `marketing-site/assets/css/home.css`
- Test: `marketing-site/tests/HeroSectionsTest.php`

**Interfaces:**
- Consumes: Task 2 classes and `[data-loop]`; Task 3 fields.
- Produces, in `app/lib/view.php`:
  - `framework_lines(string $text): array`, returning `[['name'=>string,'why'=>string], …]`
  - `price_number(string $price): ?string` (`"$19"` → `"19"`, `"Custom"` → `null`)
- Produces section ids: `#top` (hero), `#problem`, `#how`, `#frameworks`.

- [ ] **Step 1: Write the failing tests:**

```php
test('h1 reads as sentence', function () {
    $h1 = xp(render_home())->query('//h1')->item(0);
    $text = trim(preg_replace('/\s+/', ' ', visible_text($h1)));   // visible_text skips aria-hidden subtrees
    assert_same('Make your next SWOT impossible to ignore.', $text);
});
test('hero without words', function () {
    $html = render_home(['home/hero' => ['data' => ['words' => []], 'visible' => true]]);
    assert_same('Make your next impossible to ignore.', trim(preg_replace('/\s+/', ' ', visible_text(xp($html)->query('//h1')->item(0)))));
});
test('hero loops are pausable', function () {
    assert_true(xp(render_home())->query('//*[@id="top"]//*[@data-loop]')->length >= 2, 'word track and card stack carry data-loop');
});
test('primary ctas tracked', function () {
    $h = render_home();
    foreach (['cta_nav', 'cta_hero', 'cta_hero_secondary'] as $id) assert_contains("data-track=\"$id\"", $h);
});
test('library counts and ticker', function () {
    $x = xp(render_home());
    assert_same(2, $x->query('//*[@id="frameworks"]//*[@data-count]')->length);
    assert_true($x->query('//*[@id="frameworks"]//*[contains(@class,"ticker")]//*[@aria-hidden="true"]')->length === 1, 'duplicate ticker track is aria-hidden');
});
```

Add `visible_text(DOMNode $n): string` to `tests/lib.php`. It concatenates text nodes and skips any element with `aria-hidden="true"`.

- [ ] **Step 2: Run the tests and confirm they fail.** Run `php marketing-site/tests/run.php`.

- [ ] **Step 3: Build the hero.**
  - The h1 is: `headline_before`, a `.sr-only` first word, an `aria-hidden` rotating track (`data-loop`) holding all the words plus the first one repeated, then `headline_after`.
  - Render at most the first 6 words.
  - The track gets class `rot--N` (N = 2–6). `home.css` defines one keyframe set per N that holds each word, then slides `translateY(-100%/(N+1) × i)`, ending on the repeated first word so the loop is seamless. The total cycle is `N × 2s`.
  - With 0 words, no track is rendered. With 1 word, it's static.
  - The card stack (`data-loop`, `aria-hidden`) holds three glass framework cards dealt by a 6s CSS loop, plus the coach tip bob and three `.glow` blobs.
  - CTAs are `data-track="cta_hero"` and `cta_hero_secondary`. The nav CTA becomes `cta_nav` in layout.
  - The h1 box never animates; it is the LCP element.

- [ ] **Step 4: Build the other three sections.**
  - **Problem:** 4 `.card.reveal.tilt` items.
  - **How it works:** 3 steps on a track. The connector line draws with `animation-timeline: view()` inside `@supports (animation-timeline: view())`. Otherwise `.in` on the section triggers a 1s `scaleX` transition.
  - **Library:** 2 `[data-count]` figures, category chips (display only) and a ticker. The ticker is two identical tracks, the second `aria-hidden="true"`, with a 30s linear loop, `data-loop`, paused on hover.

- [ ] **Step 5: Run the tests.** Run `php marketing-site/tests/run.php`. Expected: all pass, including the smoke test (remove any skip).

- [ ] **Step 6: Verify in the browser.** Expected:
  - The rotating word cycles and the cards deal.
  - Scrolling reveals the problem cards with a stagger, the how-it-works line draws and the counts run.
  - At 375px there is no horizontal scroll (`document.documentElement.scrollWidth <= innerWidth` in `javascript_tool` returns `true`).

- [ ] **Step 7: Commit.**

```bash
git add marketing-site
git commit -m "feat(marketing): hero card stack, problem, how-it-works and library sections"
```

---

### Task 5: Mess → structure demo (signature sequence)

**Files:**
- Modify: `marketing-site/app/views/home.php` (insert after `#problem`), `marketing-site/assets/css/home.css`
- Create: `marketing-site/assets/js/home.js` (loaded via `$extra_js` on home only)
- Test: `marketing-site/tests/DemoTest.php`

**Interfaces:**
- Consumes: the `demo` fields (Task 3).
- Produces: `#demo` with `data-sequence`. `home.js` adds `.is-playing` once, at 35% visibility.
- Produces the `home.js` module pattern that Tasks 6 and 7 extend: one IIFE, with one init function per section (`initDemo`, `initPicker`, `initChat`, `initPricing`), each a no-op when its root is missing.

- [ ] **Step 1: Write the failing tests:**

```php
test('demo renders end state in markup', function () {
    $x = xp(render_home());
    assert_same(4, $x->query('//*[@id="demo"]//*[contains(@class,"structure")]/*')->length);
    assert_contains('Example', visible_text($x->query('//*[@id="demo"]')->item(0)), 'time figure labelled as example');
});
test('demo hidden when section hidden', function () {
    assert_same(0, xp(render_home(['home/demo' => ['data' => [], 'visible' => false]]))->query('//*[@id="demo"]')->length);
});
```

- [ ] **Step 2: Run the tests and confirm they fail.**

- [ ] **Step 3: Implement the sequence.**
  - The markup is in the final, structured state. The scattered start positions apply only under `.js #demo:not(.is-playing)`, via per-note `--sx/--sy/--r` custom properties.
  - On `.is-playing`, in order:
    1. notes snap into the structure (1s, `cubic-bezier(.7,0,.2,1)`)
    2. connector lines draw (`stroke-dashoffset`, 0.5s at 1.0s)
    3. a red-pen ellipse draws around the answer (0.8s at 1.5s, colour `#c8361c`)
    4. the pin pops (0.35s at 2.3s, `cubic-bezier(.3,1.6,.5,1)`)
    5. the time figure counts from `time_before` to `time_after` (starts at 2.6s)
  - Under reduced motion, `.is-playing` is applied with no transitions.

- [ ] **Step 4: Run the tests.** Expected: all pass.

- [ ] **Step 5: Verify in the browser.** Scroll to `#demo`. Expected: it plays once, matches the mockup feel and doesn't replay when scrolling back. At 375px the board stacks and there is no overflow.

- [ ] **Step 6: Commit.**

```bash
git add marketing-site
git commit -m "feat(marketing): scroll-triggered mess-to-structure demo"
```

---

### Task 6: Framework picker (interactive insight)

**Files:**
- Modify: `marketing-site/app/views/home.php` (after `#demo`), `marketing-site/assets/css/home.css`, `marketing-site/assets/js/home.js` (`initPicker`)
- Test: `marketing-site/tests/PickerTest.php`

**Interfaces:**
- Consumes: `framework_lines()` (Task 4); `groups` (Task 3).
- Produces: `#picker`. Chips are `<button type="button" class="chip" aria-pressed>` with `data-group="<slug>"`. The card grid is `.picker-grid`, with one `.fw-card` per unique framework name and `data-groups="slug slug"`. There is a live region `<p class="sr-only" aria-live="polite">`.

- [ ] **Step 1: Write the failing tests:**

```php
test('picker buttons accessible', function () {
    $x = xp(render_home());
    $chips = $x->query('//*[@id="picker"]//button[contains(@class,"chip")]');
    assert_same(5, $chips->length);
    assert_same('true', $chips->item(0)->getAttribute('aria-pressed'));
    assert_same(1, $x->query('//*[@id="picker"]//*[@aria-live="polite"]')->length);
});
test('picker cards unique and grouped', function () {
    $x = xp(render_home());
    $names = array_map(fn($n) => trim($n->textContent), iterator_to_array($x->query('//*[@id="picker"]//*[contains(@class,"fw-card")]//h3')));
    assert_same(count($names), count(array_unique($names)));
});
test('picker hidden when empty', function () {
    assert_same(0, xp(render_home(['home/picker' => ['data' => ['groups' => []], 'visible' => true]]))->query('//*[@id="picker"]')->length);
});
```

- [ ] **Step 2: Run the tests and confirm they fail.**

- [ ] **Step 3: Implement.**
  - Without JS, every card shows with its group labels.
  - With JS:
    - the first chip is active
    - matching cards sort to the front with `.is-match`, others get `.is-dim`
    - order changes are animated FLIP style: record each card's `getBoundingClientRect().top/left`, reorder, then `el.animate` from the delta, 650ms `cubic-bezier(.6,0,.2,1)`, skipped under reduced motion
    - the live region announces `"<Situation>: A, B, C"`
  - Arrow keys move between chips (roving `tabindex`).
  - Each chip click fires `gtag('event','picker_select',{group})` only when consent is granted (reuse the site.js consent check).

- [ ] **Step 4: Run the tests.** Expected: all pass.

- [ ] **Step 5: Verify in the browser.** Click each chip. Expected: cards slide into the new order. Keyboard Tab plus arrow keys work. The screen-reader text updates (`read_page` shows the new live text).

- [ ] **Step 6: Commit.**

```bash
git add marketing-site
git commit -m "feat(marketing): interactive framework picker with FLIP reorder"
```

---

### Task 7: Coach chat, pricing toggle and offers parity, FAQ, final CTA

**Files:**
- Modify: `marketing-site/app/views/home.php` (sections `coach`, `social_proof`, `pricing`, `faq`, `cta`), `marketing-site/app/partials/layout.php` (offers), `marketing-site/assets/css/home.css`, `marketing-site/assets/js/home.js` (`initChat`, `initPricing`)
- Test: `marketing-site/tests/ConversionTest.php`

**Interfaces:**
- Consumes: `price_number()` (Task 4); the pricing and cta fields (Task 3).
- Produces:
  - `home.php` sets `$offers_ld`: a list of `['@type'=>'Offer','name'=>…,'price'=>…,'priceCurrency'=>'USD']`, built from the plans with numeric prices.
  - `layout.php` uses `$offers_ld` for the SoftwareApplication `offers` when it's set, and falls back to the current single `$0` offer.
  - Pricing toggle: `<div class="billing" role="group">` holding two `<button type="button" aria-pressed>`.

- [ ] **Step 1: Write the failing tests:**

```php
test('offers match visible prices', function () {
    $h = render_home();
    $ld = json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true);
    $app = array_values(array_filter($ld['@graph'], fn($n) => $n['@type'] === 'SoftwareApplication'))[0];
    assert_same(['0', '19', '39'], array_column($app['offers'], 'price'));
});
test('offers skip non numeric price', function () {
    $plans = defs()['home']['pricing']['fields']['plans'][3]; $plans[2]['price'] = 'Custom';
    $h = render_home(['home/pricing' => ['data' => ['plans' => $plans], 'visible' => true]]);
    $ld = json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true);
    $app = array_values(array_filter($ld['@graph'], fn($n) => $n['@type'] === 'SoftwareApplication'))[0];
    assert_same(2, count($app['offers']));
});
test('toggle hidden without annual', function () {
    assert_same(0, xp(render_home())->query('//*[contains(@class,"billing")]')->length);
});
test('toggle accessible', function () {
    $plans = defs()['home']['pricing']['fields']['plans'][3];
    foreach ($plans as $i => $p) $plans[$i]['price_annual'] = ['$0', '$15', '$31'][$i];
    $x = xp(render_home(['home/pricing' => ['data' => ['plans' => $plans], 'visible' => true]]));
    assert_same(2, $x->query('//*[contains(@class,"billing")]//button[@aria-pressed]')->length);
});
test('faq privacy and schema', function () {
    $h = render_home();
    assert_contains(h(PRIVACY_ANSWER), $h);
    assert_contains('"FAQPage"', $h);
});
test('final takeaway and ctas tracked', function () {
    $h = render_home();
    foreach (['cta_coach', 'cta_plan_free', 'cta_plan_pro', 'cta_plan_team', 'cta_final', 'cta_sticky'] as $id) assert_contains("data-track=\"$id\"", $h);
    assert_true(xp($h)->query('//*[contains(@class,"final")]//*[contains(@class,"takeaway")]')->length === 1, 'takeaway line present');
});
```

- [ ] **Step 2: Run the tests and confirm they fail.**

- [ ] **Step 3: Coach.** `intro_line`, then points, then a CTA. Chat bubbles are visible in the markup. Under `.js`, they start hidden and `initChat` reveals them one at a time with a 600ms typing indicator between each, once, at 40% visibility.

- [ ] **Step 4: Pricing.**
  - The plans show monthly prices. The featured plan gets the indigo glow (`box-shadow` using `--accent-tint` and an accent shadow).
  - The toggle renders only if any `price_annual` is non-empty. Switching swaps each `.price` text and `annual_note` with a 200ms opacity cross-fade. While annual is selected, plan CTA hrefs get `&billing=annual`.
  - The enterprise block and add-ons line stay.

- [ ] **Step 5: FAQ and final CTA.**
  - FAQ uses `<details>`, with a smooth open via `interpolate-size: allow-keywords` inside `@supports`.
  - The final section shows the `takeaway` line above the headline, then the magnetic CTA and glows.
  - The sticky CTA is `data-track="cta_sticky"`.

- [ ] **Step 6: Run the tests.** Expected: all pass.

- [ ] **Step 7: Verify in the browser.** Expected:
  - The chat plays once.
  - In the admin (Pricing section), entering annual prices makes the toggle appear on the site, and links switch to `&billing=annual`. Clear them again afterwards.
  - FAQ opens smoothly.

- [ ] **Step 8: Commit.**

```bash
git add marketing-site
git commit -m "feat(marketing): coach chat, pricing toggle with offer parity, FAQ, final CTA"
```

---

### Task 8: SEO meta, OG image, README, release zip

**Files:**
- Modify: `marketing-site/app/views/home.php` (`$page_title`, `$page_desc`), `marketing-site/app/partials/layout.php` (`og:image` dimensions, nav labels)
- Create: `marketing-site/assets/img/og.png` (1200×630), `marketing-site/assets/img/icon-512.png`, `marketing-site/assets/img/apple-touch-icon.png` (180), `marketing-site/README.md`
- Create: `marketing-site/tools/og.html`, `marketing-site/tools/build-release.sh`
- Modify: `marketing-site/assets/site.webmanifest` (PNG icons)
- Test: `marketing-site/tests/SeoTest.php`

**Interfaces:**
- Produces: running `bash marketing-site/tools/build-release.sh` creates `Claude outputs/principlepitch-com-YYYY-MM-DD.zip` from `git archive HEAD:marketing-site`, which respects `export-ignore`.

- [ ] **Step 1: Write the failing tests:**

```php
test('title and description lengths', function () {
    $x = xp(render_home());
    $t = $x->query('//title')->item(0)->textContent;
    $d = $x->query('//meta[@name="description"]')->item(0)->getAttribute('content');
    assert_true(mb_strlen($t) >= 30 && mb_strlen($t) <= 65, "title length " . mb_strlen($t));
    assert_true(mb_strlen($d) >= 110 && mb_strlen($d) <= 160, "description length " . mb_strlen($d));
});
test('json-ld parses and og image sized', function () {
    $h = render_home();
    assert_true(is_array(json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true)), 'json-ld parses');
    assert_contains('og:image:width" content="1200"', $h);
    assert_true(is_file(ROOT_DIR . '/assets/img/og.png') && is_file(ROOT_DIR . '/assets/img/icon-512.png'), 'og and icon files exist');
});
test('no in-page links to missing anchors', function () {
    $x = xp(render_home());
    foreach ($x->query('//a[starts-with(@href,"/#") or starts-with(@href,"#")]') as $a) {
        $id = ltrim(strstr($a->getAttribute('href'), '#'), '#');
        if ($id !== '') assert_same(1, $x->query("//*[@id='$id']")->length, "missing #$id");
    }
});
```

- [ ] **Step 2: Run the tests and confirm they fail.**

- [ ] **Step 3: Meta and images.**
  - Write the title (e.g. "Principle Pitch: 72+ frameworks with an AI coach", within 30–65) and the description (110–160) in pain-to-value voice.
  - Add `og:image:width` and `og:image:height`.
  - `tools/og.html` is a static 1200×630 F-style card: headline, card stack, logo. Screenshot it with the browser tool at 1200×630 to `assets/img/og.png`.
  - Render the favicon SVG to 512 and 180 PNGs the same way. Update the manifest icons.
  - Nav anchors must match the section ids: `#frameworks`, `#coach`, `#how`, `#pricing`, `#faq`.

- [ ] **Step 4: Write the README.**
  - **First install:** in hPanel, create a MySQL DB and user. Upload the zip contents to `public_html`. Visit `/install.php`. Log in at `/admin/`. Enable 2FA.
  - **Editing content:** Admin → Sections, each with show/hide and revisions.
  - **Updating code later:** upload the new zip over `public_html`, but never overwrite `app/config.php`, `app/storage/` or `uploads/`.
  - **Going live:** the page claims v2 features, so launch only when v2 ships.
  - **Cloudflare (optional):** SSL Full (strict).

- [ ] **Step 5: Write `build-release.sh`.** It refuses to run with uncommitted changes under `marketing-site/` and writes the dated zip to `Claude outputs/`.

- [ ] **Step 6: Run the tests.** Run `php marketing-site/tests/run.php`. Expected: all pass.

- [ ] **Step 7: Commit and build.**

```bash
git add marketing-site
git commit -m "feat(marketing): SEO meta, OG image, icons, README and release script"
bash marketing-site/tools/build-release.sh && unzip -l "Claude outputs/principlepitch-com-$(date +%F).zip" | grep -E "tests/|dev-router|tools/|config.php" || echo "clean"
```

Expected: `clean`.

---

### Task 9: Full verification pass

**Files:** none (fixes go back to the owning task's files, committed as `fix(marketing): …`)

- [ ] **Step 1: Run the PHP tests and lint.** Run `php marketing-site/tests/run.php && find marketing-site -name '*.php' -not -path '*/tests/*' -exec php -l {} \; | grep -v "No syntax errors" || true`. Expected: all tests pass, no lint output.

- [ ] **Step 2: Check viewports.** Use `resize_window` at 375×812, 768×1024 and 1280×800, with a screenshot of each section. Expected: no overlap and `scrollWidth <= innerWidth` at each size.

- [ ] **Step 3: Check reduced motion.** Emulate `prefers-reduced-motion: reduce` (Playwright `browser_emulate_media` or chrome-devtools `emulate`) and reload. Expected:
  - nothing animates
  - every section is in its final state
  - all chat messages are visible
  - the picker still reorders, without the slide

- [ ] **Step 4: Check with JS off.** Load the page in a context with JavaScript disabled, or fetch `/` with `curl` and check that no element's visibility depends on `.js`. Expected: all text is present and visible, and the demo shows its structured end state.

- [ ] **Step 5: Run Lighthouse.** Run a mobile Lighthouse audit (chrome-devtools `lighthouse_audit`) on `http://127.0.0.1:8099/`. Expected: Performance ≥ 90, Accessibility ≥ 95, SEO 100, CLS < 0.1. Fix and re-run until met.

- [ ] **Step 6: Check the console and network.** Expected: zero console errors, no requests to third-party hosts before consent, and no 404s.

- [ ] **Step 7: Check the admin round trip.** Edit the hero badge in `/admin/` → Sections → Hero and save. Expected: the site shows the edit. Use "Reset to launch copy" to restore the default.

- [ ] **Step 8: Build the final release.** Run `bash marketing-site/tools/build-release.sh`. Expected: a fresh dated zip in `Claude outputs/` for Rabbit to upload. Do not upload or deploy it.
