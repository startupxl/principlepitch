# principlepitch.com — marketing site

PHP 8 + MySQL site with a small admin for editing every homepage section. No build step, no Composer, no Node.
This folder is the whole site. The app at app.principlepitch.com is a separate project (`src/` in the repo root) and is deployed separately.

## What's in the release zip

Everything in this folder except `tests/`, `tools/`, `dev-router.php` and git files (see `.gitattributes`).
Build it from the repo root with:

```bash
bash marketing-site/tools/build-release.sh
```

It writes `Claude outputs/principlepitch-com-YYYY-MM-DD.zip` and refuses to run if `marketing-site/` has uncommitted changes.

## First install on Hostinger

1. hPanel → Databases → MySQL: create a database and a user with full rights on it. Note the host, name, user and password
   (Hostinger prefixes both with your account number, e.g. `u123456789_pp`, and the user can differ from the database name).
   Make sure SSL is on for the domain (hPanel → Security → SSL) before you install.
2. hPanel → File Manager → `public_html`: **delete the old static site first** (the old `index.html` and its asset files, plus any old
   `robots.txt`, `sitemap.xml` or `llms.txt`), so the old page and its outdated claims aren't left reachable and old files don't
   shadow the generated ones. Then upload the **zip itself** and extract it there (so `index.php` sits directly in `public_html`).
   Don't upload the unzipped files: Finder and File Manager hide `.htaccess`, so it gets left behind, and then only the homepage and
   `/admin/` work. Every other address shows Hostinger's own 404.
3. **Straight away**, visit `https://principlepitch.com/install.php`, enter the database details and create your admin account.
   Until you do, anyone who finds the installer could run it, so don't leave a gap between extracting and installing.
   The installer writes `app/config.php` and locks itself; it can't be run again.
4. Log in at `https://principlepitch.com/admin/`.
5. Account → turn on two-factor authentication.
6. Admin → **Settings**: check the site name and address, then add what you have (all optional, leave the rest empty):
   - **Google Analytics 4** measurement ID (`G-…`) and **Microsoft Clarity** project ID. Neither loads until a visitor clicks Accept on the cookie banner.
   - **Google Search Console** and **Bing Webmaster Tools** verification codes (pasting the whole `<meta>` tag works). Then submit
     `https://principlepitch.com/sitemap.xml` in both.
   - **Official social profiles**, one link per line. They appear in the footer and tell search engines which profiles are yours. Real ones only.
   - **Social share image**, if you want something other than the built-in one.
   - **Company**: prefilled with Weekend Launchpad (OPC) Private Limited, https://wkndlp.com and its CIN (from wkndlp.com). It's the registered umbrella company,
     named only as the legal entity in the footer credit and structured data; contact, support and socials stay Principle Pitch's own. The legal pages name the company in their text, so edit those too if it ever changes.
7. Admin → **Pages**: read the essential pages (About, Contact, Privacy Policy, Terms of Service, Refund & Cancellation, Shipping &
   Delivery, Cookie Policy, Accessibility Statement, Credits & licences). The policy text is a plain-language draft, not legal advice:
   have a lawyer review it, especially the refund policy, then edit and save. They're always linked in the footer.
8. Delete `install.php` in File Manager (it's locked anyway, but there's no reason to keep it).
9. Check it's live: open the homepage, `/privacy`, `/robots.txt`, `/sitemap.xml`, `/llms.txt` and `/mcp/server-card`, and `/health` (should say `"status":"ok"`).

## Editing content

Admin → Page sections. Each homepage section has its own form, a Show/Hide switch, and revisions you can restore.
Lists (pain points, picker situations, plans, FAQ, chat lines) are rows you can add, remove and reorder.

Things to know:

- **Picker:** one line per framework, written `Name | why it fits`. A framework listed under two situations shows once, tagged with both.
- **Hero rotating word:** up to 6 words. The first one is what search engines and screen readers see.
- **Pricing:** fill in "Annual price" on any plan to show a Monthly/Annual switch. Leave all of them empty to hide it.
  Plan prices also feed Google's structured data, so keep them as plain amounts like `$19`.
- **Social proof:** hidden until you add real quotes and switch the section on. Never add invented ones.

## Settings, legal pages and files for search engines

- **Admin → Settings** holds the site name and address, analytics and Clarity IDs, search-engine verification, social profiles,
  the share image, and whether AI companies may train models on the site's text (off by default; AI search engines can still read and cite it).
  Every save is recorded in My account → Recent activity.
- **Admin → Pages** edits the essential pages: `/about`, `/contact`, `/privacy`, `/terms`, `/refunds`, `/shipping`, `/cookies`,
  `/accessibility` and `/credits` (Markdown: `## Heading`, `- list`, `**bold**`, `` `code` ``, `[link](https://…)`).
  They are **always live**: there's no switch to hide them, they're always in the footer and the sitemap, and if a page is saved
  empty the launch copy shows. Each page keeps its last 10 saves. Payment providers (Razorpay, Stripe and others) check for the
  contact, terms, privacy, refund and shipping pages when they review the site.
- `/.well-known/security.txt` tells security researchers where to report a problem (hello@principlepitch.com).
  Keep the privacy wording in step with the "Is my data private?" FAQ answer.
- `/robots.txt`, `/sitemap.xml`, `/llms.txt` and `/llms-full.txt` are generated from the live content, so they update by themselves.
  AI agents can also get any page as Markdown (`/index.md`, `/privacy.md`, … or by asking for `text/markdown`).
  After uploading, make sure no old static `robots.txt`, `sitemap.xml` or `llms.txt` file is left in `public_html`: it would be served instead.

## Tools for AI agents

- `POST /mcp` is a small MCP server with three read-only tools: `find_frameworks`, `get_pricing` and `read_page`. It answers from the live
  homepage sections and pages, needs no sign-in, stores nothing and can't reach app accounts. Hide the picker or pricing section and its tool goes too.
- `/mcp/server-card`, `/.well-known/mcp/server-card.json` and `/.well-known/ai-catalog.json` tell agents the server exists.
- The same tools, plus `open_signup` (opens the sign-up page for a plan, nothing more), are registered in browsers that support WebMCP
  (`assets/js/webmcp.js`). Both standards are young, so recheck them now and then: SEP-2127 for the card, the W3C WebMCP draft for the browser part.
- The code is in `app/lib/mcp.php`. Raise `MCP_VERSION` when a tool changes.

## If pages show "not found"

If the homepage works but `/about` or `/robots.txt` shows Hostinger's 404, the `.htaccess` file is missing or was replaced. Admin → Dashboard
shows a warning with a button that writes the correct one (it keeps a backup and any lines your host added). `app/htaccess.txt` is the spare copy:
after editing `.htaccess`, run `cp .htaccess app/htaccess.txt` (a test checks they match).

## Updating the site later

1. Build a new zip (above).
2. Upload and extract it over `public_html`, overwriting files.
3. **Never delete** `app/config.php`, `app/storage/` or `uploads/`. The zip has no `config.php` and only empty placeholder files in the other two, so extracting over the site keeps your data; just don't delete `public_html` first.

The zip also contains `.htaccess` and `install.php`. Overwriting `.htaccess` is expected (it's part of the code; don't hand-edit it on the server).
`install.php` comes back with every update but stays locked after the first install; you can delete it again afterwards.

Content you edited in the admin lives in the database and is not touched by code updates.

## Going live

The page describes Principle Pitch v2 (72+ frameworks, AI coach in every framework on Pro and Team, Free/Pro/Team plans; the Free plan has no AI features).
Publish it when v2 is live in the app, so every claim on the page is true on the day people read it.

## Cloudflare (optional)

If the domain goes through Cloudflare, set SSL/TLS to **Full (strict)**. The site already understands Cloudflare's HTTPS headers.

## Social image

`assets/img/og.png` (1200×630) is a screenshot of `tools/og.html`. To change it, edit that file and re-render:

```bash
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new --hide-scrollbars --force-device-scale-factor=1 --window-size=1200,630 --virtual-time-budget=2000 --screenshot="$PWD/marketing-site/assets/img/og.png" "file://$PWD/marketing-site/tools/og.html"
```

## Local development

```bash
php -S 127.0.0.1:8099 -t marketing-site marketing-site/dev-router.php
```

Tests (no database needed):

```bash
php marketing-site/tests/run.php
```

Accessibility scan (axe-core, WCAG 2.2 AA, desktop + phone + 200% zoom; uses your installed Google Chrome; run with the dev server up):

```bash
cd marketing-site/tools/a11y && npm install && node scan.js http://127.0.0.1:8099
```
