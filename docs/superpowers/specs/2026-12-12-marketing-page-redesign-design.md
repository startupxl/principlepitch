# Marketing Page Redesign (principlepitch.com) — Design Spec

Date: 2026-12-12
Status: Approved (2026-12-12)

## Intent

Principle Pitch's marketing site at `principlepitch.com` is being rebuilt for the **planned v2 product**: 72+ frameworks, an AI coach inside every framework, and Free / Pro $19 / Team $39 plans. The goal is a homepage that turns visitors into sign-ups at `app.principlepitch.com/signup`. It should apply Rabbit's standing standards: website-build-standard, discoverability-standard, the pain-to-value narrative and the ui-ux/frontend-design principles. Its motion and craft should match two reference sites, genuinecro.com and eddiegear.com.

The page sells the v2 product, so it goes live when v2 ships (Rabbit's decision, 2026-12-12). Until then every claim on it is a v2 claim. The parity rule applies against v2 as shipped.

## Goals

- A light, modern homepage in **direction F, "Soft stack"**. The direction was chosen from seven mockups in the brainstorm (`.superpowers/brainstorm/…/light-variations-v3.html`).
- Story order follows pain-to-value: customer problem → insight → solution → product → takeaway. The product is named properly only from the AI-coach section onward.
- Motion is at the reference sites' level: scroll reveals, a scroll-triggered "mess → structure" sequence, an interactive framework picker, count-ups, a ticker, and a scroll-drawn progress line. All of it uses plain CSS and JS, with no animation library.
- Conversion basics:
  - one primary CTA ("Start free"), repeated in the nav, hero, coach section, pricing, final CTA and a sticky mobile button
  - every CTA tagged `data-track`
  - consent-gated GA4 and Clarity
- Discoverability:
  - unique title and description, one `h1`, a JSON-LD `@graph` (Organization, WebSite, SoftwareApplication with offers matching the pricing section, FAQPage)
  - robots.txt and sitemap already in the draft; Core Web Vitals in the good band on mobile

## Non-goals

- Changes to the Next.js app (`app.principlepitch.com`). Untouched.
- Finishing the rest of the CMS that website-build-standard expects, such as media library, inbox, backups, SMTP, llms.txt, Markdown-on-request, legal pages and revision history. The v2 draft is at milestone 2 (public site + admin sections editor + 2FA). Those modules are the next milestones and are tracked separately. **Exception:** the footer currently links to `/privacy`, `/terms`, `/cookies` and `/accessibility`, which 404 in the draft. This redesign hides those links until the pages exist, so the page ships with no broken links.
- Testimonials. The `social_proof` section stays hidden (no seeded quotes) until real ones exist. No invented stats, logos or reviews.
- Any deploy or upload. Delivery is a zip in `Claude outputs/` that Rabbit uploads to Hostinger by hand, matching the existing manual-upload path for `principlepitch.com`.

## Anti-goals (failure even if it "works")

- It looks templated, like a generic SaaS gradient page. F's identity comes from the framework-card stack, the rotating framework word and the interactive picker, not from blobs alone.
- Motion that hurts speed or accessibility: layout shift from animations, content hidden when JS fails, motion that ignores `prefers-reduced-motion`, or an LCP element that waits on an animation.
- Copy that leads with features, or a feature-dump hero.
- Lifting copy, assets or exact compositions from genuinecro.com or eddiegear.com. They are references for techniques, not sources.

## Constraints

- Stack is fixed by the v2 draft: PHP 8 + MySQL, no framework, no build step, Hostinger shared hosting, CSP with nonces, no inline event handlers.
- Self-hosted fonts only, no Google Fonts CDN. The draft already bundles Inter (variable), Instrument Serif and IBM Plex Mono. F's display face is set in **Inter variable at weight 800 with tight tracking** instead of Inter Tight, so nothing new has to be downloaded. Instrument Serif is dropped from the page. IBM Plex Mono is kept for eyebrows and labels.
- All section copy stays editable from the admin through `app/lib/defs.json`. New sections and fields go through the same `[type, label, default]` definitions, so the admin form updates itself.
- Every animation:
  - is progressive: content is visible without JS (`js-off` body class already exists)
  - is disabled under `prefers-reduced-motion: reduce`
  - animates only `transform`, `opacity`, `clip-path` and `stroke-dashoffset`, so it never causes layout shift

## Approaches considered

| Approach | Trade-off | Verdict |
|---|---|---|
| A. Build on the v2 PHP/MySQL CMS draft (`Claude outputs/principlepitch-v2-milestone2.zip`) | Already meets most of website-build-standard: admin, installer, consent, schema, editable blocks. Needs a full visual reskin and copy restructure. | **Chosen by Rabbit** |
| B. Rework the static `marketing-site/index.html` | Simplest hosting, but no admin. Most sections and all standards work rebuilt from zero. | Rejected |

Visual direction: seven mockups were shown. Three in the first round, A Blueprint (dark), B Marked up and C Decision file. Four light ones in the second round: D Light blueprint, E Notebook, F Soft stack and G Editorial poster. **Rabbit picked F.**

## Decided design

### Where the code lives

The milestone-2 zip is unpacked into `marketing-site/` in this repo, replacing the old static `index.html`, which stays in git history. `marketing-site/` becomes the source of truth for principlepitch.com, and a release zip is produced from it into `Claude outputs/`.

### Two sites, two deploy paths (confirmed by Rabbit, 2026-12-12)

| | principlepitch.com (this redesign) | app.principlepitch.com |
|---|---|---|
| What | PHP/MySQL marketing site with admin | Next.js app in `src/` |
| Deploy | Rabbit uploads a zip to Hostinger `public_html` and runs `install.php` once | GitHub `startupxl/principlepitch` auto-deploys via Hostinger, pushed from this repo when ready |
| Day-to-day updates | Rabbit edits copy, sections, prices and settings in `/admin` on Hostinger. Content lives in Hostinger's MySQL, not in git. | Code changes committed and pushed from here |
| This redesign touches it? | Yes | **No.** `src/` untouched. |

- `marketing-site/` in this repo is only the *source* for principlepitch.com. It doesn't affect the app's build: Next.js builds from `src/` only, and the folder has no `.ts` or test files.
- Committing it to GitHub keeps version history. It does not deploy the marketing site.
- **Code updates after launch** (a later redesign or new section) ship as a new zip uploaded over `public_html`. It must never overwrite `app/config.php`, `app/storage/` or `uploads/`, and saved admin content stays in MySQL. The README in the zip spells this out, and `install.php` stays locked after the first run.

### Visual system (direction F)

- **Palette:**
  - background `#ffffff`, soft section background `#f9fafb`, lines `#eaecf0`
  - ink `#101828`, body `#475467`, muted `#667085`
  - accent indigo `#444ce7` (hover `#3538cd`, tint `#eef2ff`), success `#12b76a`
  - glow pastels `#c7d7fe` / `#fde4cf` / `#d1fadf`
  - body text must pass WCAG AA (4.5:1) on every background used
- **Type:**
  - display: Inter 800 with tight tracking (≈ -0.04em at hero size)
  - body: Inter 400/500/600
  - labels and eyebrows: IBM Plex Mono 500, uppercase, letter-spaced
  - fluid type scale with `clamp()`
- **Shape:** buttons are pills (radius 999px). Cards use 16px radius, 1px line borders and soft long shadows. Glass cards use `backdrop-filter` where it renders and fall back to near-opaque white.
- **Theme:** light only. No dark mode in this redesign.

### Page sections, in order

Each maps to a pain-to-value beat. Existing defs.json sections are reused where they fit. `stats`, `solution` and `why` are retired from the page: their useful content folds into the hero trust line, the library and the FAQ, and their defs entries are removed.

1. **Hero** (`hero`, Promise)
   - Pill badge: "New: AI coach in every framework".
   - Headline: "Make your next {SWOT / pitch / OKR} impossible to ignore." The rotating words become an editable repeater.
   - Sub-headline, primary CTA "Start free, no card", secondary "Explore frameworks" (anchor to the library), trust line with three short items.
   - Right side: a stack of three framework cards (SWOT, Pyramid·SCQA, OKRs) and a floating AI-coach tip.
   - Motion: the word rotates, the cards deal through the stack and the pastel glows drift. The cards and words are CSS-only loops that pause when off-screen or when reduced motion is set.
   - The headline text is the LCP element. It renders in its final state immediately: only the rotating word's inner track moves, the h1 box does not.
2. **Problem** (`problem`, Relate/Pain)
   - "You know the feeling." with four situation cards in the visitor's words.
   - Motion: staggered rise on scroll and a subtle 3D tilt on pointer hover (pointer devices only).
3. **Mess → structure demo** (new section `demo`, Friction/Consequence)
   - Headline along the lines of "You don't lack ideas. You lack an order."
   - Left: scattered sticky notes. Right: an SCQA/pyramid structure.
   - Plays **once** when 35% visible:
     1. notes snap from scattered positions into the structure
     2. connector lines draw
     3. a red-pen circle draws around the answer
     4. a "Lead with this" pin pops in
     5. a time figure counts up, e.g. a before/after minutes comparison
   - The minutes figure is illustrative and labelled as such ("example").
   - This is the page's GenuineCRO-grade signature moment.
4. **Framework picker** (new section `picker`, Insight)
   - "The decision type picks the framework."
   - Chips (Decide / Persuade / Diagnose / Prioritise / Plan) each map to 3 framework cards. Picking a chip re-sorts the cards with a FLIP slide animation.
   - It must work with keyboard and screen readers: real buttons, `aria-pressed`, live region.
   - The mapping is editable in the admin (repeater: situation → frameworks + one-line why).
   - It gives value without sign-up.
5. **AI coach** (`coach`, Solution/Product)
   - First proper product mention, as one soft "that's why we built it" line, then the existing points.
   - Chat bubbles appear in sequence with a typing indicator when the section enters view.
6. **How it works** (`how`)
   - Three steps on a horizontal track. A connecting progress line draws as the section scrolls (CSS scroll-driven animation where supported, IntersectionObserver fallback).
7. **Framework library** (`library`, anchor `#frameworks`)
   - "72+ / 13" count up. Category chips. An infinite ticker of framework names.
   - The ticker duplicates its content with `aria-hidden` on the copy and pauses on hover and under reduced motion.
8. **Social proof** (`social_proof`): hidden by default, as today.
9. **Pricing** (`pricing`)
   - Three plans from the draft plus the Enterprise block.
   - A monthly/annual toggle with a sliding indicator, which needs new `price_annual` fields per plan. If Rabbit has no annual prices yet, the toggle hides itself when every annual field is empty.
   - The featured plan gets a soft indigo glow.
   - SoftwareApplication `offers` in JSON-LD are generated from these same plan fields, so price parity is automatic.
10. **FAQ** (`faq`): `<details>` accordion with a smooth height animation (CSS `interpolate-size` where supported, otherwise instant). Generates the FAQPage schema (existing).
11. **Final CTA** (`cta`, Takeaway)
    - A standalone takeaway line above the headline (new field `takeaway`).
    - Headline, CTA button with the existing magnetic effect, drifting glows.

### Site-wide behaviour

- The nav gets a background and shadow after 8px of scroll.
- A thin scroll-progress bar sits at the top, via CSS `animation-timeline: scroll()` where supported and hidden otherwise.
- The sticky mobile "Start free" button appears after the hero and hides near the final CTA (existing logic).
- Section reveal uses one IntersectionObserver with a per-child stagger (`--d`), matching the reference sites:
  - 0.7–0.8s duration
  - easing `cubic-bezier(.2,.7,.2,1)`
  - 14–22px rise
  - stagger capped at 6 children × 70ms
- Count-ups use 1.2–1.4s with an ease-out cubic, and set `aria-label` to the final value.
- `theme-color` changes to white. The OG image is regenerated to match F (1200×630).
- Nav links: Frameworks, AI Coach, How it works, Pricing, FAQ. Legal footer links are hidden until those pages exist (see Non-goals).

### Copy

Section copy is rewritten in pain-to-value order under StartupXL brand voice:

- blunt and specific in the problem beats
- one number per claim
- no feature-dump in the product beat

The hero headline, meta title and meta description are rewritten to meet the 30–65 / 110–160 character rules. All copy remains editable in the admin.

### Source of product facts

The v2 draft's `app/lib/defs.json` is the canonical source for every v2 claim:

- 72+ frameworks, 13 categories with their counts
- the 14 named example frameworks
- plan features and AI-assist allowances. **Changed 2026-12-12 (owner decision): AI is paid-only.** The Free plan has no AI coach and no AI-assist actions; the coach and allowances come with Pro (150/month) and Team (400/user/month). Copy that implied free AI ("Try the coach free", "20 AI-assist actions / month" on Free, "Every plan also includes optional AI-assist features") was rewritten, and `tests/PaidAiCopyTest.php` guards it.
- add-on packs and the FAQ answers

The picker and the ticker use only framework names that appear in the draft or in the current app (Pyramid·SCQA, SWOT, 5 Whys, RICE). No new framework names are invented. *(Builder's call.)*

### Rabbit's answers from the review (2026-12-12)

- **Privacy FAQ rewritten honestly.** The draft's "nothing you enter is sent to a third-party AI service" is removed. New answer: workspaces are yours; your data is never used to train models; when you use an AI feature, the text you choose is sent to the AI provider to generate the reply and is not used for their training. Any copy elsewhere on the page or in llms/schema must not contradict this.
- **Never installed anywhere.** It ships as a fresh install, and the new copy goes in as `defs.json` defaults. No migration or reset step is needed.

### Builder's calls from the review

- **Signup links:** plan CTAs keep the draft's `?plan=` links. The monthly/annual toggle stays hidden unless annual prices are entered. If it shows, plan CTAs add `&billing=annual` while annual is selected. Picker cards are information only (no deep links), because the app reads no framework parameter today.
- **Review before launch:** happens locally (PHP built-in server + local MySQL via the installer). No staging site, and nothing is uploaded until Rabbit approves. The release zip is a fresh-install package (includes `install.php`).

## Verification (definition of done)

- Runs locally (PHP built-in server + local MySQL via the installer) with no PHP warnings or console errors.
- Visually checked at 375px, 768px and 1280px+. Every animation is checked playing, and checked off under reduced motion.
- With JS disabled, every section's content is visible and readable.
- Lighthouse mobile: Performance ≥ 90, Accessibility ≥ 95, SEO 100, CLS < 0.1.
- JSON-LD parses, and its offers match the visible prices. One `h1`. Title and description lengths are within range.
- No broken links on the page.
- The release zip is in `Claude outputs/`.

## Left to the builder

- Exact copy wording within the rules above (Rabbit reviews it in the admin and in the preview).
- Exact framework → situation mapping for the picker (sensible defaults from the v2 library categories).
- Exact keyframe timings within the ranges above.
- How to split CSS between `site.css` and a page-specific file.
